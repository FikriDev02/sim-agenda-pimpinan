<?php

namespace App\Http\Controllers;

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

        if ($user->hasRole('superadmin')) {
            return $this->superadmin();
        }

        if ($user->hasRole('pemohon')) {
            return redirect()->route('agenda-requests.index');
        }

        return view('dashboard.pending');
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
}
