<?php

namespace App\Repositories;

use App\Models\Agenda;
use App\Models\AgendaRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DashboardRepository
{
    public function recentRequests(): Collection
    {
        return AgendaRequest::with(['applicant', 'leader'])
            ->latest()
            ->limit(8)
            ->get();
    }

    public function countRequests(
        array $statuses = [],
        ?int $applicantId = null,
        ?int $leaderId = null,
        ?array $decidedBetween = null,
    ): int {
        return $this->requestsQuery($applicantId, $leaderId)
            ->when($statuses !== [], fn (Builder $query) => $query->whereIn('status', $statuses))
            ->when($decidedBetween, fn (Builder $query) => $query->whereBetween('leader_decided_at', $decidedBetween))
            ->count();
    }

    public function countAgendas(
        ?string $status = null,
        ?int $applicantId = null,
        ?int $leaderId = null,
        ?string $date = null,
        ?string $from = null,
    ): int {
        return $this->agendasQuery($applicantId, $leaderId)
            ->when($status, fn (Builder $query) => $query->where('execution_status', $status))
            ->when($date, fn (Builder $query) => $query->whereDate('agenda_date', $date))
            ->when($from, fn (Builder $query) => $query->whereDate('agenda_date', '>=', $from))
            ->count();
    }

    public function upcomingAgendas(?int $applicantId = null, ?int $leaderId = null): Collection
    {
        return $this->agendasQuery($applicantId, $leaderId)
            ->where('execution_status', 'terjadwal')
            ->whereDate('agenda_date', '>=', today())
            ->orderBy('agenda_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();
    }

    public function pendingRequests(): Collection
    {
        return AgendaRequest::with(['applicant', 'leader'])
            ->where('status', 'menunggu_verifikasi_staff')
            ->latest()
            ->limit(5)
            ->get();
    }

    private function requestsQuery(?int $applicantId, ?int $leaderId): Builder
    {
        return AgendaRequest::query()
            ->when($applicantId, fn (Builder $query) => $query->where('user_id', $applicantId))
            ->when($leaderId, fn (Builder $query) => $query->where('leader_id', $leaderId));
    }

    private function agendasQuery(?int $applicantId, ?int $leaderId): Builder
    {
        return Agenda::query()
            ->when($applicantId, fn (Builder $query) => $query->whereHas(
                'request',
                fn (Builder $requestQuery) => $requestQuery->where('user_id', $applicantId)
            ))
            ->when($leaderId, fn (Builder $query) => $query->where('leader_id', $leaderId));
    }
}
