<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\AuthRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(
        protected AuthRepository $authRepository
    ) {}

    /**
     * Memproses login pengguna.
     */
    public function login(
        array $credentials,
        bool $remember = false
    ): bool {
        return Auth::attempt($credentials, $remember);
    }

    /**
     * Memproses logout pengguna.
     */
    public function logout(): void
    {
        Auth::logout();
    }

    /**
     * Mendaftarkan pengguna baru.
     */
    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = $this->authRepository->createUser([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            // Semua pendaftar publik mendapatkan role pemohon.
            $user->assignRole('pemohon');

            return $user;
        });
    }
}
