<?php

namespace App\Repositories;

use App\Models\Location;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class LocationRepository
{
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return Location::query()
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(fn ($query) => $query
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%"));
            })
            ->when(isset($filters['status']) && $filters['status'] !== '', fn ($query) =>
                $query->where('is_active', $filters['status'] === 'active'))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();
    }

    public function create(array $data): Location
    {
        return Location::create($data);
    }

    public function update(Location $location, array $data): bool
    {
        return $location->update($data);
    }

    public function statistics(): array
    {
        return [
            'total' => Location::count(),
            'active' => Location::where('is_active', true)->count(),
            'inactive' => Location::where('is_active', false)->count(),
        ];
    }

    public function active()
    {
        return Location::where('is_active', true)->orderBy('name')->get();
    }
}
