<?php

namespace App\Services;

use App\Models\Agenda;
use App\Models\AgendaRequest;
use App\Models\User;
use App\Repositories\AgendaRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AgendaService
{
    public function __construct(protected AgendaRepository $repository) {}

    public function requests(array $filters = [], ?User $user = null)
    {
        return $this->repository->requests(
            $filters,
            $user?->can('agenda_requests.own.view')
                && ! $user->can('agenda_requests.inbox.view')
                && ! $user->can('agenda_requests.approval.view')
                ? $user->id
                : null,
            $user?->can('agenda_requests.approval.view')
                && ! $user->can('agenda_requests.inbox.view')
                && ! $user->can('agendas.edit')
                ? $user->id
                : null
        );
    }

    public function inboxReport(array $filters = [])
    {
        return $this->repository->requestReport($filters);
    }

    public function agendas(array $filters = [], ?User $user = null)
    {
        return $this->repository->agendas(
            $filters,
            $user?->can('agenda_requests.approval.view')
                && ! $user->can('agendas.edit')
                ? $user->id
                : null
        );
    }

    public function publicAgendas()
    {
        return $this->repository->publicAgendas();
    }

    public function agendaHistory(?User $user = null, ?string $month = null)
    {
        $applicantId = $user?->hasRole('pemohon') ? $user->id : null;

        return $this->repository->agendaHistory($applicantId, $month);
    }

    public function agendaReport(?string $month = null)
    {
        return $this->repository->agendaReport($month);
    }

    public function leaders()
    {
        return $this->repository->activeLeaders();
    }

    public function meetingTypes()
    {
        return $this->repository->activeMeetingTypes();
    }

    public function locations()
    {
        return $this->repository->activeLocations();
    }

    public function requestDetail(AgendaRequest $request, User $user): AgendaRequest
    {
        $detail = $this->repository->requestDetail($request->id);

        $isOwnRequestOnly = $user->can('agenda_requests.own.view')
            && ! $user->can('agenda_requests.inbox.view')
            && ! $user->can('agenda_requests.approval.view');

        $isLeaderOnly = $user->can('agenda_requests.approval.view')
            && ! $user->can('agenda_requests.inbox.view')
            && ! $user->can('agendas.edit');

        if ($isOwnRequestOnly && $detail->user_id !== $user->id) {
            abort(403);
        }

        if ($isLeaderOnly && $detail->leader_id !== $user->id) {
            abort(403);
        }

        return $detail;
    }

    public function createRequest(User $user, array $data): AgendaRequest
    {
        $this->validateSchedule($data);

        $data['location_id'] = null;
        $data['location'] = null;
        $this->ensureNoScheduledConflict($data);

        return DB::transaction(function () use ($user, $data) {
            $request = $this->repository->createRequest($data + [
                'user_id' => $user->id,
                'status' => 'menunggu_verifikasi_staff',
            ]);

            $this->recordStatus(
                $request,
                $user,
                null,
                'menunggu_verifikasi_staff',
                'Permohonan agenda diajukan dan menunggu verifikasi staf.'
            );

            return $request;
        });
    }

    public function updateRequest(AgendaRequest $request, User $user, array $data): void
    {
        if ((! $user->hasRole('superadmin') && $request->user_id !== $user->id)
            || ! in_array($request->status, ['menunggu_verifikasi_staff', 'menunggu_persetujuan_pimpinan'], true)
        ) {
            throw ValidationException::withMessages(['agenda' => 'Permohonan ini tidak dapat diubah.']);
        }

        $this->validateSchedule($data);

        $data['location_id'] = null;
        $data['location'] = null;
        $this->ensureNoScheduledConflict($data, $request->id);

        DB::transaction(function () use ($request, $user, $data) {
            $oldStatus = $request->status;
            $this->repository->updateRequest($request, $data + [
                'status' => 'menunggu_verifikasi_staff',
                'staff_reviewed_at' => null,
                'leader_decided_at' => null,
                'rejection_reason' => null,
                'rejected_by' => null,
            ]);
            $this->recordStatus(
                $request,
                $user,
                $oldStatus,
                'menunggu_verifikasi_staff',
                'Permohonan diperbarui dan dikembalikan untuk verifikasi staf.'
            );
        });
    }

    public function deleteRequest(AgendaRequest $request, User $user): void
    {
        if ((! $user->hasRole('superadmin') && $request->user_id !== $user->id)
            || ! in_array($request->status, ['menunggu_verifikasi_staff', 'menunggu_persetujuan_pimpinan'], true)
        ) {
            throw ValidationException::withMessages(['agenda' => 'Permohonan ini tidak dapat dihapus.']);
        }

        $this->repository->deleteRequest($request);
    }

    public function forward(
        AgendaRequest $request,
        User $actor,
        int $locationId
    ): void {
        DB::transaction(function () use ($request, $actor, $locationId) {

            $locked = $this->repository->lockRequest($request->id);

            $this->ensureStatus($locked, 'menunggu_verifikasi_staff');

            // Mengambil lokasi aktif dari Master Lokasi
            $location = $this->repository->activeLocation($locationId);

            // Menentukan lokasi sebelum pemeriksaan benturan
            $locked->location_id = $location->id;
            $locked->location = $location->name;

            // Memeriksa benturan jadwal pimpinan dan lokasi
            $this->ensureNoConflict($locked);

            // Menyimpan lokasi dan memperbarui status permohonan
            $this->repository->updateRequest($locked, [
                'location_id' => $location->id,
                'location' => $location->name,
                'status' => 'menunggu_persetujuan_pimpinan',
                'staff_reviewed_at' => now(),
            ]);

            // Mencatat riwayat perubahan status
            $this->recordStatus(
                $locked,
                $actor,
                'menunggu_verifikasi_staff',
                'menunggu_persetujuan_pimpinan',
                'Permohonan diverifikasi dan diteruskan kepada pimpinan.'
            );
        });
    }

    public function reject(AgendaRequest $request, User $actor, string $reason, string $expectedStatus): void
    {
        DB::transaction(function () use ($request, $actor, $reason, $expectedStatus) {
            $locked = $this->repository->lockRequest($request->id);
            $this->ensureStatus($locked, $expectedStatus);
            if (
                $expectedStatus === 'menunggu_persetujuan_pimpinan'
                && ! $actor->hasRole('superadmin')
                && $locked->leader_id !== $actor->id
            ) {
                throw ValidationException::withMessages(['agenda' => 'Permohonan ini bukan ditujukan kepada Anda.']);
            }

            $this->repository->updateRequest($locked, [
                'status' => $expectedStatus === 'menunggu_verifikasi_staff' ? 'ditolak_staff' : 'ditolak_pimpinan',
                'rejection_reason' => $reason,
                'rejected_by' => $actor->id,
                ($expectedStatus === 'menunggu_verifikasi_staff' ? 'staff_reviewed_at' : 'leader_decided_at') => now(),
            ]);
            $newStatus = $expectedStatus === 'menunggu_verifikasi_staff'
                ? 'ditolak_staff'
                : 'ditolak_pimpinan';
            $this->recordStatus($locked, $actor, $expectedStatus, $newStatus, $reason);
        });
    }

    public function approve(AgendaRequest $request, User $actor): void
    {
        DB::transaction(function () use ($request, $actor) {
            $locked = $this->repository->lockRequest($request->id);
            $this->ensureStatus($locked, 'menunggu_persetujuan_pimpinan');
            if (! $actor->hasRole('superadmin') && $locked->leader_id !== $actor->id) {
                throw ValidationException::withMessages(['agenda' => 'Permohonan ini bukan ditujukan kepada Anda.']);
            }

            $this->ensureNoConflict($locked);
            if ($locked->agenda) {
                throw ValidationException::withMessages(['agenda' => 'Agenda untuk permohonan ini sudah dibuat.']);
            }
            $this->repository->updateRequest($locked, ['status' => 'disetujui', 'leader_decided_at' => now()]);
            $agenda = $this->repository->createAgenda([
                'agenda_request_id' => $locked->id,
                'leader_id' => $locked->leader_id,
                'title' => $locked->title,
                'location' => $locked->location,
                'agenda_date' => $locked->agenda_date,
                'start_time' => $locked->start_time,
                'end_time' => $locked->end_time,
                'execution_status' => 'terjadwal',
                'managed_by' => $actor->id,
            ]);
            $this->recordStatus(
                $locked,
                $actor,
                'menunggu_persetujuan_pimpinan',
                'disetujui',
                'Permohonan disetujui pimpinan dan agenda telah dibuat.',
                $agenda->id
            );
        });
    }

    public function updateAgenda(Agenda $agenda, array $data, User $actor): void
    {
        if ($agenda->execution_status !== 'terjadwal') {
            throw ValidationException::withMessages([
                'agenda' => 'Hanya agenda terjadwal yang dapat diubah.',
            ]);
        }

        $this->validateSchedule($data);

        // Mengambil lokasi aktif dari Master Lokasi
        $location = $this->repository->activeLocation(
            (int) $data['location_id']
        );

        // Menyimpan nama lokasi berdasarkan data master
        $data['location'] = $location->name;

        // Tabel agendas tidak memiliki kolom location_id
        unset($data['location_id']);

        // Memeriksa benturan penggunaan lokasi
        if ($this->repository->locationConflict(
            $data['location'],
            $data['agenda_date'],
            $data['start_time'],
            $data['end_time'],
            $agenda->id
        )) {
            throw ValidationException::withMessages([
                'location_id' => 'Lokasi sudah digunakan pada waktu tersebut.',
            ]);
        }

        // Memeriksa benturan jadwal pimpinan
        if ($this->repository->requestConflict(
            $agenda->leader_id,
            $data['agenda_date'],
            $data['start_time'],
            $data['end_time'],
            $agenda->agenda_request_id
        )) {
            throw ValidationException::withMessages([
                'agenda_date' => 'Jadwal pimpinan bertabrakan dengan agenda lain.',
            ]);
        }

        DB::transaction(function () use ($agenda, $data, $actor, $location) {

            // Mengidentifikasi informasi yang berubah
            $changedFields = collect([
                'title',
                'location',
                'agenda_date',
                'start_time',
                'end_time'
            ])
                ->filter(function (string $field) use ($agenda, $data) {

                    $currentValue = match ($field) {
                        'agenda_date' => $agenda->agenda_date->format('Y-m-d'),

                        'start_time', 'end_time' => substr(
                            (string) $agenda->{$field},
                            0,
                            5
                        ),

                        default => (string) $agenda->{$field},
                    };

                    return $currentValue !== (string) $data[$field];
                })
                ->map(fn(string $field) => match ($field) {
                    'agenda_date' => 'tanggal',
                    'start_time', 'end_time' => 'waktu',
                    default => $field === 'title' ? 'judul' : 'lokasi',
                })
                ->unique()
                ->implode(', ');

            // Memperbarui agenda terjadwal
            $this->repository->updateAgenda(
                $agenda,
                $data + [
                    'managed_by' => $actor->id,
                ]
            );

            // Menyinkronkan data permohonan
            $this->repository->syncAgendaRequest(
                $agenda,
                $data + [
                    'location_id' => $location->id,
                ]
            );

            // Menentukan catatan perubahan agenda
            $notes = $actor->hasRole('staff_pimpinan')
                && $changedFields === 'waktu'
                ? 'Waktu agenda diperbarui staf.'
                : 'Data agenda diperbarui'
                . ($changedFields ? ": {$changedFields}." : '.');

            // Mencatat riwayat perubahan
            $this->recordStatus(
                $agenda->request,
                $actor,
                $agenda->execution_status,
                $agenda->execution_status,
                $notes,
                $agenda->id
            );
        });
    }

    public function setExecutionStatus(Agenda $agenda, string $status, User $actor): void
    {
        if ($agenda->execution_status !== 'terjadwal') {
            throw ValidationException::withMessages(['agenda' => 'Status agenda ini sudah final.']);
        }
        DB::transaction(function () use ($agenda, $status, $actor) {
            $oldStatus = $agenda->execution_status;
            $this->repository->updateAgenda($agenda, [
                'execution_status' => $status,
                'completed_at' => $status === 'selesai' ? now() : null,
                'managed_by' => $actor->id,
            ]);
            $this->recordStatus(
                $agenda->request,
                $actor,
                $oldStatus,
                $status,
                $status === 'selesai' ? 'Agenda ditandai selesai.' : 'Agenda dibatalkan.',
                $agenda->id
            );
        });
    }

    private function validateSchedule(array $data): void
    {
        if ($data['start_time'] < '07:00' || $data['end_time'] > '20:00') {
            throw ValidationException::withMessages([
                'start_time' => 'Jam kerja pimpinan hanya tersedia pukul 07.00 sampai 20.00.',
                'end_time' => 'Jam kerja pimpinan hanya tersedia pukul 07.00 sampai 20.00.',
            ]);
        }

        if ($data['end_time'] <= $data['start_time']) {
            throw ValidationException::withMessages(['end_time' => 'Waktu selesai harus setelah waktu mulai.']);
        }
    }

    private function ensureNoScheduledConflict(array $data, ?int $exceptRequest = null): void
    {
        if ($this->repository->requestConflict(
            $data['leader_id'],
            $data['agenda_date'],
            $data['start_time'],
            $data['end_time'],
            $exceptRequest
        )) {
            throw ValidationException::withMessages([
                'agenda_date' => 'Pimpinan sudah memiliki agenda terjadwal pada waktu tersebut.',
            ]);
        }
    }

    private function ensureStatus(AgendaRequest $request, string $status): void
    {
        if ($request->status !== $status) {
            throw ValidationException::withMessages(['agenda' => 'Status permohonan sudah berubah. Muat ulang halaman.']);
        }
    }

    private function ensureNoConflict(AgendaRequest $request): void
    {
        if (blank($request->location)) {
            throw ValidationException::withMessages([
                'agenda' => 'Lokasi pertemuan harus ditentukan terlebih dahulu.',
            ]);
        }

        if ($this->repository->requestConflict($request->leader_id, $request->agenda_date->format('Y-m-d'), $request->start_time, $request->end_time, $request->id)) {
            throw ValidationException::withMessages(['agenda' => 'Jadwal pimpinan bertabrakan dengan agenda lain.']);
        }

        if ($this->repository->locationConflict($request->location, $request->agenda_date->format('Y-m-d'), $request->start_time, $request->end_time)) {
            throw ValidationException::withMessages(['agenda' => 'Lokasi telah digunakan pada waktu tersebut.']);
        }
    }

    private function recordStatus(
        AgendaRequest $request,
        User $actor,
        ?string $oldStatus,
        string $newStatus,
        string $notes,
        ?int $agendaId = null
    ): void {
        $this->repository->createStatusHistory([
            'agenda_request_id' => $request->id,
            'agenda_id' => $agendaId,
            'user_id' => $actor->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'notes' => $notes,
        ]);
    }
}
