<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Pemohon Satu',
                'email' => 'pemohon1@gmail.com',
                'password' => '12341234',
                'role' => 'pemohon',
            ],
            [
                'name' => 'Pemohon Dua',
                'email' => 'pemohon2@gmail.com',
                'password' => '12341234',
                'role' => 'pemohon',
            ],
            [
                'name' => 'Staff Pimpinan',
                'email' => 'staff@gmail.com',
                'password' => '12341234',
                'role' => 'staff_pimpinan',
            ],
            [
                'name' => 'Pimpinan',
                'email' => 'pimpinan@gmail.com',
                'password' => '12341234',
                'role' => 'pimpinan',
            ],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make($data['password']),
                    'is_active' => true,
                ]
            );

            $user->syncRoles([$data['role']]);
        }
    }
}
