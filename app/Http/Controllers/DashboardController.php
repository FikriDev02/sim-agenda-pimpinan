<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\AgendaRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = auth()->user();

        if ($user->can('users.manage') && $user->can('agendas.history.view')) {
            return $this->superadmin();
        }

        if ($user->can('agenda_requests.inbox.view') && $user->can('master_pimpinan.manage')) {
            return $this->roleDashboard('staff_pimpinan', $user);
        }

        if ($user->can('agenda_requests.approval.view') && ! $user->can('agendas.edit')) {
            return $this->roleDashboard('pimpinan', $user);
        }

        return $this->roleDashboard('pemohon', $user);
    }

    private function superadmin(): View
    {
        $stats = [
            'totalUsers' => User::count(),
            'totalPemohon' => User::role('pemohon')->count(),
            'totalStaff' => User::role('staff_pimpinan')->count(),
            'totalPimpinan' => User::role('pimpinan')->count(),

            'menungguVerifikasi' => 0,
            'agendaHariIni' => 0,
            'agendaDisetujui' => 0,
            'agendaDitolak' => 0,
            'agendaSelesai' => 0,
        ];

        $recentRequests = collect();

        if (Schema::hasTable('agenda_requests')) {
            $requests = DB::table('agenda_requests');

            $stats['menungguVerifikasi'] = (clone $requests)
                ->where('status', 'menunggu_verifikasi_staff')
                ->count();

            $stats['agendaDisetujui'] = (clone $requests)
                ->where('status', 'disetujui')
                ->whereBetween('leader_decided_at', [
                    now()->startOfMonth(),
                    now()->endOfMonth(),
                ])
                ->count();

            $stats['agendaDitolak'] = (clone $requests)
                ->whereIn('status', [
                    'ditolak_staff',
                    'ditolak_pimpinan',
                ])
                ->count();

            $recentRequests = DB::table('agenda_requests')
                ->leftJoin('users as applicants', 'agenda_requests.user_id', '=', 'applicants.id')
                ->leftJoin('users as leaders', 'agenda_requests.leader_id', '=', 'leaders.id')
                ->select(
                    'agenda_requests.id',
                    'agenda_requests.title',
                    'agenda_requests.agenda_date',
                    'agenda_requests.start_time',
                    'agenda_requests.end_time',
                    'agenda_requests.status',
                    'agenda_requests.created_at',
                    'applicants.name as applicant_name',
                    'leaders.name as leader_name'
                )
                ->latest('agenda_requests.created_at')
                ->limit(8)
                ->get();
        }

        if (Schema::hasTable('agendas')) {
            $agendas = DB::table('agendas');

            $stats['agendaHariIni'] = (clone $agendas)
                ->whereDate('agenda_date', today())
                ->where('execution_status', 'terjadwal')
                ->count();

            $stats['agendaSelesai'] = (clone $agendas)
                ->where('execution_status', 'selesai')
                ->count();
        }

        $recentUsers = User::with('roles')
            ->latest()
            ->limit(6)
            ->get();

        return view('dashboard.superadmin', compact(
            'stats',
            'recentRequests',
            'recentUsers'
        ));
    }

    private function roleDashboard(string $role, User $user): View
    {
        $dashboard = match ($role) {
            'staff_pimpinan' => [
                'title' => 'Dashboard Staff Pimpinan',
                'description' => 'Kelola verifikasi permohonan dan pantau jadwal pimpinan.',
                'primaryRoute' => 'agenda-requests.inbox',
                'primaryLabel' => 'Lihat Agenda Masuk',
                'secondaryRoute' => 'agendas.index',
                'secondaryLabel' => 'Lihat Jadwal Pimpinan',
            ],
            'pimpinan' => [
                'title' => 'Dashboard Pimpinan',
                'description' => 'Tinjau permohonan yang membutuhkan keputusan dan jadwal Anda.',
                'primaryRoute' => 'agenda-requests.approvals',
                'primaryLabel' => 'Tinjau Persetujuan',
                'secondaryRoute' => 'agendas.index',
                'secondaryLabel' => 'Lihat Jadwal Saya',
            ],
            default => [
                'title' => 'Dashboard Pemohon',
                'description' => 'Pantau status permohonan dan agenda yang telah disetujui.',
                'primaryRoute' => 'agenda-requests.create',
                'primaryLabel' => 'Ajukan Agenda',
                'secondaryRoute' => 'agenda-requests.index',
                'secondaryLabel' => 'Lihat Permohonan Saya',
            ],
        };

        $requestQuery = AgendaRequest::query();
        $agendaQuery = Agenda::query();

        if ($role === 'pemohon') {
            $requestQuery->where('user_id', $user->id);
            $agendaQuery->whereHas('request', fn ($query) => $query->where('user_id', $user->id));
        }

        if ($role === 'pimpinan') {
            $requestQuery->where('leader_id', $user->id);
            $agendaQuery->where('leader_id', $user->id);
        }

        $stats = match ($role) {
            'staff_pimpinan' => [
                ['label' => 'Menunggu Verifikasi', 'value' => (clone $requestQuery)->where('status', 'menunggu_verifikasi_staff')->count(), 'tone' => 'amber'],
                ['label' => 'Diteruskan ke Pimpinan', 'value' => (clone $requestQuery)->where('status', 'menunggu_persetujuan_pimpinan')->count(), 'tone' => 'sky'],
                ['label' => 'Jadwal Hari Ini', 'value' => (clone $agendaQuery)->whereDate('agenda_date', today())->where('execution_status', 'terjadwal')->count(), 'tone' => 'indigo'],
                ['label' => 'Agenda Selesai', 'value' => (clone $agendaQuery)->where('execution_status', 'selesai')->count(), 'tone' => 'green'],
            ],
            'pimpinan' => [
                ['label' => 'Menunggu Persetujuan', 'value' => (clone $requestQuery)->where('status', 'menunggu_persetujuan_pimpinan')->count(), 'tone' => 'amber'],
                ['label' => 'Jadwal Mendatang', 'value' => (clone $agendaQuery)->where('execution_status', 'terjadwal')->whereDate('agenda_date', '>=', today())->count(), 'tone' => 'sky'],
                ['label' => 'Agenda Selesai', 'value' => (clone $agendaQuery)->where('execution_status', 'selesai')->count(), 'tone' => 'green'],
                ['label' => 'Agenda Dibatalkan', 'value' => (clone $agendaQuery)->where('execution_status', 'dibatalkan')->count(), 'tone' => 'red'],
            ],
            default => [
                ['label' => 'Total Permohonan', 'value' => (clone $requestQuery)->count(), 'tone' => 'sky'],
                ['label' => 'Sedang Diproses', 'value' => (clone $requestQuery)->whereIn('status', ['menunggu_verifikasi_staff', 'menunggu_persetujuan_pimpinan'])->count(), 'tone' => 'amber'],
                ['label' => 'Disetujui', 'value' => (clone $requestQuery)->where('status', 'disetujui')->count(), 'tone' => 'green'],
                ['label' => 'Ditolak', 'value' => (clone $requestQuery)->whereIn('status', ['ditolak_staff', 'ditolak_pimpinan'])->count(), 'tone' => 'red'],
            ],
        };

        $upcoming = (clone $agendaQuery)
            ->where('execution_status', 'terjadwal')
            ->whereDate('agenda_date', '>=', today())
            ->orderBy('agenda_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        $pendingRequests = $role === 'staff_pimpinan'
            ? AgendaRequest::with(['applicant', 'leader'])
                ->where('status', 'menunggu_verifikasi_staff')
                ->latest()
                ->limit(5)
                ->get()
            : collect();

        return view('dashboard.role', compact('dashboard', 'stats', 'upcoming', 'pendingRequests', 'role'));
    }
}
