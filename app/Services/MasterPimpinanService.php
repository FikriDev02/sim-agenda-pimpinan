<?php

namespace App\Services;

use App\Models\MasterPimpinan;
use App\Repositories\MasterPimpinanRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MasterPimpinanService
{
    public function __construct(
        protected MasterPimpinanRepository $pimpinanRepository
    ) {}

    public function getAll(array $filters = [])
    {
        return $this->pimpinanRepository->getAll($filters);
    }

    public function getStatistics(): array
    {
        return $this->pimpinanRepository->getStatistics();
    }

    public function getAvailableUsers(?int $exceptPimpinanId = null)
    {
        return $this->pimpinanRepository->getAvailableUsers($exceptPimpinanId);
    }

    public function findById(int $id): ?MasterPimpinan
    {
        return $this->pimpinanRepository->findById($id);
    }

    public function create(array $data): MasterPimpinan
    {
        return DB::transaction(function () use ($data) {
            $user = $this->pimpinanRepository->findUserForUpdate($data['user_id']);

            $this->validateUser($user, $data['user_id']);

            return $this->pimpinanRepository->create([
                'user_id' => $user->id,
                'position' => $data['position'],
            ]);
        });
    }

    public function update(MasterPimpinan $pimpinan, array $data): bool
    {
        return DB::transaction(function () use ($pimpinan, $data) {
            $user = $this->pimpinanRepository->findUserForUpdate($data['user_id']);

            $this->validateUser(
                $user,
                $data['user_id'],
                $pimpinan->id
            );

            return $this->pimpinanRepository->update($pimpinan, [
                'user_id' => $user->id,
                'position' => $data['position'],
            ]);
        });
    }

    public function delete(MasterPimpinan $pimpinan): bool
    {
        return $this->pimpinanRepository->delete($pimpinan);
    }

    private function validateUser(
        $user,
        int $userId,
        ?int $exceptPimpinanId = null
    ): void {
        if (!$user || !$user->is_active || !$user->hasRole('pimpinan')) {
            throw ValidationException::withMessages([
                'user_id' => 'Akun harus aktif dan memiliki role Pimpinan.',
            ]);
        }

        if ($this->pimpinanRepository->findByUserId($userId, $exceptPimpinanId)) {
            throw ValidationException::withMessages([
                'user_id' => 'Akun ini sudah terdaftar sebagai Pimpinan.',
            ]);
        }
    }
}
