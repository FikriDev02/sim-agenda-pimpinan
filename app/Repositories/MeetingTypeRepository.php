<?php

namespace App\Repositories;

use App\Models\MeetingType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MeetingTypeRepository
{
    /**
     * Mengambil daftar jenis pertemuan.
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return MeetingType::query()
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when(
                isset($filters['status']) && $filters['status'] !== '',
                function ($query) use ($filters) {
                    $query->where(
                        'is_active',
                        $filters['status'] === 'active'
                    );
                }
            )
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Mengambil detail jenis pertemuan.
     */
    public function findById(int $id): ?MeetingType
    {
        return MeetingType::find($id);
    }

    /**
     * Membuat jenis pertemuan.
     */
    public function create(array $data): MeetingType
    {
        return MeetingType::create($data);
    }

    /**
     * Memperbarui jenis pertemuan.
     */
    public function update(MeetingType $meetingType, array $data): bool
    {
        return $meetingType->update($data);
    }

    /**
     * Mengambil statistik.
     */
    public function getStatistics(): array
    {
        return [
            'total' => MeetingType::count(),
            'active' => MeetingType::where('is_active', true)->count(),
            'inactive' => MeetingType::where('is_active', false)->count(),
        ];
    }
}
