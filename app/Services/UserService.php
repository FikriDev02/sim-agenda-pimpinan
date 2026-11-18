<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserService
{
    public function __construct(
        protected UserRepository $userRepository
    ) {}

    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return $this->userRepository->getAll($filters);
    }

    public function getRoles(): Collection
    {
        return $this->userRepository->getRoles();
    }

    public function getStatistics(): array
    {
        return $this->userRepository->getStatistics();
    }

    /**
     * Membuat pengguna baru beserta role-nya.
     */
    public function createUser(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = $this->userRepository->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            $user->assignRole($data['role']);

            return $user;
        });
    }

    /**
     * Memperbarui data pengguna beserta role-nya.
     */
    public function updateUser(User $user, array $data): void
    {
        // Melindungi Superadmin terakhir.
        if (
            $this->userRepository->isSuperadmin($user) &&
            $data['role'] !== 'superadmin' &&
            $this->userRepository->countSuperadmins() <= 1
        ) {
            throw ValidationException::withMessages([
                'role' => 'Role Superadmin terakhir tidak dapat diubah.',
            ]);
        }

        DB::transaction(function () use ($user, $data) {
            $userData = [
                'name' => $data['name'],
                'email' => $data['email'],
            ];

            // Password hanya diperbarui jika diisi.
            if (!empty($data['password'])) {
                $userData['password'] = Hash::make($data['password']);
            }

            $this->userRepository->update($user, $userData);

            // Mengganti role pengguna.
            $user->syncRoles([$data['role']]);
        });
    }

    /**
     * Menghapus pengguna.
     */
    public function deleteUser(User $user, User $currentUser): void
    {
        // Mencegah penghapusan akun sendiri.
        if ($currentUser->is($user)) {
            throw ValidationException::withMessages([
                'user' => 'Anda tidak dapat menghapus akun sendiri.',
            ]);
        }

        if ($this->userRepository->hasAgendaRequests($user)) {
            throw ValidationException::withMessages([
                'user' => 'Pengguna tidak dapat dihapus karena masih terkait dengan permohonan agenda.',
            ]);
        }

        // Melindungi Superadmin terakhir.
        if (
            $this->userRepository->isSuperadmin($user) &&
            $this->userRepository->countSuperadmins() <= 1
        ) {
            throw ValidationException::withMessages([
                'user' => 'Superadmin terakhir tidak dapat dihapus.',
            ]);
        }

        $this->userRepository->delete($user);
    }

    /** Mengaktifkan atau menonaktifkan akun pengguna. */
    public function toggleStatus(User $user, User $currentUser): void
    {
        if ($currentUser->is($user)) {
            throw ValidationException::withMessages([
                'user' => 'Anda tidak dapat menonaktifkan akun sendiri.',
            ]);
        }

        if (
            $user->is_active &&
            $this->userRepository->isSuperadmin($user) &&
            $this->userRepository->countActiveSuperadmins() <= 1
        ) {
            throw ValidationException::withMessages([
                'user' => 'Superadmin aktif terakhir tidak dapat dinonaktifkan.',
            ]);
        }

        $this->userRepository->update($user, [
            'is_active' => !$user->is_active,
        ]);
    }
}
