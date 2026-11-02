<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {        
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',
            'users.manage',

            'agenda_requests.own.view',
            'agenda_requests.inbox.view',
            'agenda_requests.approval.view',
            'agenda_requests.own.create',
            'agenda_requests.own.edit',
            'agenda_requests.own.delete',
            'agenda_requests.forward',
            'agenda_requests.reject',
            'agenda_requests.approve',

            'agendas.view',
            'agendas.edit',
            'agendas.status',
            'agendas.history.view',
            'agendas.history.print',

            'master_pimpinan.manage',
            'meeting_types.manage',
            'locations.manage',
        ];

        $permissionModels = [];

        foreach ($permissions as $permissionName) {
            $permissionModels[$permissionName] = Permission::updateOrCreate(
                [
                    'name' => $permissionName,
                    'guard_name' => 'web',
                ]
            );
        }

        $rolePermissions = [
            'pemohon' => [
                'dashboard.view',
                'agenda_requests.own.view',
                'agenda_requests.own.create',
                'agenda_requests.own.edit',
                'agenda_requests.own.delete',
                'agendas.history.view',
            ],

            'staff_pimpinan' => [
                'dashboard.view',
                'agenda_requests.inbox.view',
                'agenda_requests.forward',
                'agenda_requests.reject',
                'agendas.view',
                'agendas.edit',
                'agendas.status',
                'master_pimpinan.manage',
                'meeting_types.manage',
                'locations.manage',
                'agendas.history.view',
                'agendas.history.print',
            ],

            'pimpinan' => [
                'dashboard.view',
                'agenda_requests.approval.view',
                'agenda_requests.approve',
                'agenda_requests.reject',
                'agendas.view',
                'agendas.history.view',
            ],

            'superadmin' => $permissions,
        ];
        
        foreach ($rolePermissions as $roleName => $permissionNames) {
            $role = Role::updateOrCreate(
                [
                    'name' => $roleName,
                    'guard_name' => 'web',
                ]
            );

            $role->syncPermissions(
                collect($permissionNames)
                    ->map(fn ($permissionName) => $permissionModels[$permissionName])
                    ->all()
            );
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
