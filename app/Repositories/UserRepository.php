<?php

namespace App\Repositories;

use App\Models\AgendaRequest;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Role;

class UserRepository
{
    /**
     * Mengambil daftar pengguna dengan pencarian dan filter.
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return User::with('roles')
            ->when($filters['search'] ?? null, function (Builder $query, $search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($filters['role'] ?? null, function (Builder $query, $role) {
                $query->whereHas('roles', function (Builder $query) use ($role) {
                    $query->where('name', $role);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Mengambil seluruh role yang tersedia.
     */
    public function getRoles(): Collection
    {
        return Role::where('guard_name', 'web')
            ->orderBy('name')
            ->get();
    }

    /**
     * Mengambil statistik pengguna berdasarkan role.
     */
    public function getStatistics(): array
    {
        return [
            'total' => User::count(),
            'pemohon' => User::role('pemohon')->count(),
            'staff' => User::role('staff_pimpinan')->count(),
            'pimpinan' => User::role('pimpinan')->count(),
            'superadmin' => User::role('superadmin')->count(),
        ];
    }

    /**
     * Membuat pengguna baru.
     */
    public function create(array $data): User
    {
        return User::create($data);
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(User $user, array $data): bool
    {
        return $user->update($data);
    }

    /**
     * Menghapus pengguna.
     */
    public function delete(User $user): bool
    {
        return $user->delete();
    }

    public function hasAgendaRequests(User $user): bool
    {
        return AgendaRequest::where('user_id', $user->id)
            ->orWhere('leader_id', $user->id)
            ->exists();
    }

    /**
     * Menghitung jumlah Superadmin.
     */
    public function countSuperadmins(): int
    {
        return User::role('superadmin')->count();
    }

    public function countActiveSuperadmins(): int
    {
        return User::role('superadmin')->where('is_active', true)->count();
    }

    /**
     * Mengecek apakah pengguna merupakan Superadmin.
     */
    public function isSuperadmin(User $user): bool
    {
        return $user->hasRole('superadmin');
    }
}
