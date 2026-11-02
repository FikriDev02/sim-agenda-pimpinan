<?php

namespace App\Repositories;

use App\Models\MasterPimpinan;
use App\Models\User;

class MasterPimpinanRepository
{
    public function getAll(array $filters = [])
    {
        return MasterPimpinan::with('user')
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('position', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->when($filters['status'] ?? null, function ($query, $status) {
                $query->whereHas('user', function ($userQuery) use ($status) {
                    $userQuery->where('is_active', $status === 'active');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
    }

    public function getStatistics(): array
    {
        return [
            'total' => MasterPimpinan::count(),
            'active' => MasterPimpinan::whereHas('user', fn ($query) => $query->where('is_active', true))->count(),
            'inactive' => MasterPimpinan::whereHas('user', fn ($query) => $query->where('is_active', false))->count(),
        ];
    }

    public function getAvailableUsers(?int $exceptPimpinanId = null)
    {
        return User::role('pimpinan')
            ->where('is_active', true)
            ->whereDoesntHave('pimpinan', function ($query) use ($exceptPimpinanId) {
                if ($exceptPimpinanId) {
                    $query->where('id', '!=', $exceptPimpinanId);
                }
            })
            ->orderBy('name')
            ->get(['id', 'name', 'email']);
    }

    public function findById(int $id): ?MasterPimpinan
    {
        return MasterPimpinan::with('user')->find($id);
    }

    public function findUserById(int $id): ?User
    {
        return User::find($id);
    }

    public function findUserForUpdate(int $id): ?User
    {
        return User::whereKey($id)->lockForUpdate()->first();
    }

    public function findByUserId(int $userId, ?int $exceptId = null): bool
    {
        return MasterPimpinan::where('user_id', $userId)
            ->when($exceptId, fn ($query) => $query->where('id', '!=', $exceptId))
            ->exists();
    }

    public function create(array $data): MasterPimpinan
    {
        return MasterPimpinan::create($data);
    }

    public function update(MasterPimpinan $pimpinan, array $data): bool
    {
        return $pimpinan->update($data);
    }

    public function delete(MasterPimpinan $pimpinan): bool
    {
        return $pimpinan->delete();
    }
}
