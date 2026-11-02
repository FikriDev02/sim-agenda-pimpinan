<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(protected DashboardService $dashboardService) {}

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
        return view('dashboard.superadmin', $this->dashboardService->superadminData());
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

        return view('dashboard.role', [
            'dashboard' => $dashboard,
            'role' => $role,
            ...$this->dashboardService->roleData($role, $user),
        ]);
    }
}
