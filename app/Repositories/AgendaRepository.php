<?php

namespace App\Repositories;

use App\Models\Agenda;
use App\Models\AgendaRequest;
use App\Models\AgendaStatusHistory;
use App\Models\MeetingType;
use App\Models\Location;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AgendaRepository
{
    public function requests(array $filters = [], ?int $applicantId = null, ?int $leaderId = null)
    {
        return AgendaRequest::with(['applicant', 'leader', 'meetingType', 'agenda'])
            ->when($applicantId, fn(Builder $q) => $q->where('user_id', $applicantId))
            ->when($leaderId, fn(Builder $q) => $q->where('leader_id', $leaderId))
            ->when($filters['status'] ?? null, function (Builder $q, $status) {
                if (in_array($status, ['selesai', 'dibatalkan'], true)) {
                    $q->whereHas('agenda', fn(Builder $agendaQuery) => $agendaQuery->where('execution_status', $status));
                } else {
                    $q->where('status', $status);
                }
            })
            ->when($filters['search'] ?? null, function (Builder $q, $search) {
                $q->where(function (Builder $q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('institution', 'like', "%{$search}%");
                });
            })
            ->when($filters['month'] ?? null, function (Builder $q, $month) {
                $start = Carbon::createFromFormat('Y-m-d', $month . '-01')
                    ->startOfMonth();

                $q->whereBetween('agenda_date', [
                    $start->toDateString(),
                    $start->copy()->endOfMonth()->toDateString()
                ]);
            })
            ->latest()->paginate(10)->withQueryString();
    }

    public function requestReport(array $filters = [])
    {
        return AgendaRequest::with(['applicant', 'leader'])
            ->when($filters['status'] ?? null, function (Builder $q, $status) {
                if (in_array($status, ['selesai', 'dibatalkan'], true)) {
                    $q->whereHas('agenda', fn(Builder $agendaQuery) => $agendaQuery->where('execution_status', $status));
                } else {
                    $q->where('status', $status);
                }
            })
            ->when($filters['search'] ?? null, function (Builder $q, $search) {
                $q->where(function (Builder $q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('institution', 'like', "%{$search}%");
                });
            })
            ->when($filters['month'] ?? null, function (Builder $q, $month) {
                $start = Carbon::createFromFormat('Y-m-d', $month . '-01')
                    ->startOfMonth();

                $q->whereBetween('agenda_date', [
                    $start->toDateString(),
                    $start->copy()->endOfMonth()->toDateString()
                ]);
            })
            ->orderBy('agenda_date')->orderBy('start_time')->get();
    }

    public function agendas(array $filters = [], ?int $leaderId = null)
    {
        return Agenda::with(['leader', 'request.applicant', 'request.meetingType'])
            ->when($leaderId, fn(Builder $q) => $q->where('leader_id', $leaderId))
            ->when($filters['status'] ?? null, fn(Builder $q, $status) => $q->where('execution_status', $status))
            ->when($filters['from'] ?? null, fn(Builder $q, $date) => $q->whereDate('agenda_date', '>=', $date))
            ->when($filters['to'] ?? null, fn(Builder $q, $date) => $q->whereDate('agenda_date', '<=', $date))
            ->when($filters['search'] ?? null, fn(Builder $q, $search) => $q->where('title', 'like', "%{$search}%"))
            ->orderByDesc('agenda_date')->orderBy('start_time')->paginate(10)->withQueryString();
    }

    public function publicAgendas()
    {
        return Agenda::with('leader')
            ->where('execution_status', 'terjadwal')
            ->whereDate('agenda_date', '>=', today())
            ->orderBy('agenda_date')
            ->orderBy('start_time')
            ->get();
    }

    public function agendaHistory(?int $applicantId = null, ?string $month = null)
    {
        return $this->historyQuery($month, $applicantId)
            ->orderByDesc('agenda_date')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();
    }

    public function agendaReport(?string $month = null)
    {
        return $this->historyQuery($month)
            ->orderByDesc('agenda_date')
            ->orderBy('start_time')
            ->get();
    }

    private function historyQuery(?string $month, ?int $applicantId = null): Builder
    {
        return Agenda::with('request')
            ->whereIn('execution_status', ['selesai', 'dibatalkan'])
            ->when($month, function (Builder $query) use ($month) {
                $start = Carbon::createFromFormat('Y-m-d', $month . '-01')->startOfMonth();
                $query->whereBetween('agenda_date', [$start->toDateString(), $start->copy()->endOfMonth()->toDateString()]);
            })
            ->when($applicantId, fn(Builder $query) => $query->whereHas(
                'request',
                fn(Builder $requestQuery) => $requestQuery->where('user_id', $applicantId)
            ));
    }

    public function activeLeaders()
    {
        return DB::table('master_pimpinans')->join('users', 'users.id', '=', 'master_pimpinans.user_id')
            ->where('users.is_active', true)->orderBy('users.name')
            ->get(['users.id', 'users.name', 'master_pimpinans.position']);
    }

    public function activeMeetingTypes()
    {
        return MeetingType::where('is_active', true)
            ->orderByRaw('CASE WHEN LOWER(TRIM(name)) = ? THEN 1 ELSE 0 END', ['lainnya'])
            ->orderBy('name')
            ->get();
    }

    public function activeLocations()
    {
        return Location::where('is_active', true)->orderBy('name')->get();
    }

    public function activeLocation(int $id): Location
    {
        return Location::whereKey($id)
            ->where('is_active', true)
            ->firstOrFail();
    }

    public function requestConflict(int $leaderId, string $date, string $start, string $end, ?int $exceptRequest = null): bool
    {
        return Agenda::where('execution_status', 'terjadwal')->whereDate('agenda_date', $date)
            ->where('leader_id', $leaderId)->where('start_time', '<', $end)->where('end_time', '>', $start)
            ->when($exceptRequest, fn(Builder $q) => $q->where('agenda_request_id', '!=', $exceptRequest))->exists();
    }

    public function locationConflict(string $location, string $date, string $start, string $end, ?int $exceptAgenda = null): bool
    {
        return Agenda::where('execution_status', 'terjadwal')->whereDate('agenda_date', $date)
            ->whereRaw('LOWER(location) = ?', [mb_strtolower($location)])
            ->where('start_time', '<', $end)->where('end_time', '>', $start)
            ->when($exceptAgenda, fn(Builder $q) => $q->whereKeyNot($exceptAgenda))->exists();
    }

    public function lockRequest(int $id): AgendaRequest
    {
        return AgendaRequest::with('agenda')->lockForUpdate()->findOrFail($id);
    }

    public function requestDetail(int $id): AgendaRequest
    {
        return AgendaRequest::with([
            'applicant',
            'leader',
            'meetingType',
            'agenda',
            'statusHistories.actor',
        ])->findOrFail($id);
    }

    public function createRequest(array $data): AgendaRequest
    {
        return AgendaRequest::create($data);
    }

    public function updateRequest(AgendaRequest $request, array $data): bool
    {
        return $request->update($data);
    }

    public function deleteRequest(AgendaRequest $request): bool
    {
        return $request->delete();
    }

    public function createAgenda(array $data): Agenda
    {
        return Agenda::create($data);
    }

    public function updateAgenda(Agenda $agenda, array $data): bool
    {
        return $agenda->update($data);
    }

    public function syncAgendaRequest(Agenda $agenda, array $data): bool
    {
        return $agenda->request()->update($data);
    }

    public function createStatusHistory(array $data): AgendaStatusHistory
    {
        return AgendaStatusHistory::create($data);
    }
}
