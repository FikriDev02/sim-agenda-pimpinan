<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SuperadminSeeder extends Seeder
{
    public function run(): void
    {
        $name = 'admin';
        $email = 'admin@gmail.com';
        $password = 'admin1234';

        $user = User::firstOrNew([
            'email' => $email,
        ]);

        $user->name = $name;
        $user->password = Hash::make($password);
        $user->save();

        Role::findOrCreate('superadmin', 'web');

        $user->syncRoles(['superadmin']);
    }
}