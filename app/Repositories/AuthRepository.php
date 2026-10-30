<?php

namespace App\Repositories;

use App\Models\User;

class AuthRepository
{
    /**
     * Mencari pengguna berdasarkan email.
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * Membuat pengguna baru.
     */
    public function createUser(array $data): User
    {
        return User::create($data);
    }
}
