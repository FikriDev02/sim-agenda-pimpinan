<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\DashboardRepository;

class DashboardService
{
    public function __construct(protected DashboardRepository $repository) {}

    public function superadminData(): array
    {
        $month = [now()->startOfMonth(), now()->endOfMonth()];

        return [
            'stats' => [
                'menungguVerifikasi' => $this->repository->countRequests(['menunggu_verifikasi_staff']),
                'agendaHariIni' => $this->repository->countAgendas('terjadwal', date: today()->toDateString()),
                'agendaDisetujui' => $this->repository->countRequests(['disetujui'], decidedBetween: $month),
                'agendaDitolak' => $this->repository->countRequests(['ditolak_staff', 'ditolak_pimpinan']),
                'agendaSelesai' => $this->repository->countAgendas('selesai'),
            ],
            'recentRequests' => $this->repository->recentRequests(),
        ];
    }

    public function roleData(string $role, User $user): array
    {
        $applicantId = $role === 'pemohon' ? $user->id : null;
        $leaderId = $role === 'pimpinan' ? $user->id : null;

        $stats = match ($role) {
            'staff_pimpinan' => [
                ['label' => 'Menunggu Verifikasi', 'value' => $this->repository->countRequests(['menunggu_verifikasi_staff']), 'tone' => 'amber'],
                ['label' => 'Diteruskan ke Pimpinan', 'value' => $this->repository->countRequests(['menunggu_persetujuan_pimpinan']), 'tone' => 'sky'],
                ['label' => 'Jadwal Hari Ini', 'value' => $this->repository->countAgendas('terjadwal', date: today()->toDateString()), 'tone' => 'indigo'],
                ['label' => 'Agenda Selesai', 'value' => $this->repository->countAgendas('selesai'), 'tone' => 'green'],
            ],
            'pimpinan' => [
                ['label' => 'Menunggu Persetujuan', 'value' => $this->repository->countRequests(['menunggu_persetujuan_pimpinan'], leaderId: $leaderId), 'tone' => 'amber'],
                ['label' => 'Jadwal Mendatang', 'value' => $this->repository->countAgendas('terjadwal', leaderId: $leaderId, from: today()->toDateString()), 'tone' => 'sky'],
                ['label' => 'Agenda Selesai', 'value' => $this->repository->countAgendas('selesai', leaderId: $leaderId), 'tone' => 'green'],
                ['label' => 'Agenda Dibatalkan', 'value' => $this->repository->countAgendas('dibatalkan', leaderId: $leaderId), 'tone' => 'red'],
            ],
            default => [
                ['label' => 'Total Permohonan', 'value' => $this->repository->countRequests(applicantId: $applicantId), 'tone' => 'sky'],
                ['label' => 'Sedang Diproses', 'value' => $this->repository->countRequests(['menunggu_verifikasi_staff', 'menunggu_persetujuan_pimpinan'], applicantId: $applicantId), 'tone' => 'amber'],
                ['label' => 'Disetujui', 'value' => $this->repository->countRequests(['disetujui'], applicantId: $applicantId), 'tone' => 'green'],
                ['label' => 'Ditolak', 'value' => $this->repository->countRequests(['ditolak_staff', 'ditolak_pimpinan'], applicantId: $applicantId), 'tone' => 'red'],
            ],
        };

        return [
            'stats' => $stats,
            'upcoming' => $this->repository->upcomingAgendas($applicantId, $leaderId),
            'pendingRequests' => $role === 'staff_pimpinan' ? $this->repository->pendingRequests() : collect(),
        ];
    }
}
