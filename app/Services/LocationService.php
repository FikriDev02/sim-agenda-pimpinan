<?php

namespace App\Services;

use App\Models\Location;
use App\Repositories\LocationRepository;
use Illuminate\Validation\ValidationException;

class LocationService
{
    public function __construct(protected LocationRepository $repository) {}

    public function create(array $data): Location
    {
        return $this->repository->create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'is_active' => true,
        ]);
    }

    public function update(Location $location, array $data): void
    {
        $this->repository->update($location, [
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);
    }

    public function toggleStatus(Location $location): void
    {
        if ($location->is_active && $location->agendaRequests()->exists()) {
            throw ValidationException::withMessages([
                'location' => 'Lokasi sudah digunakan pada permohonan agenda dan tidak dapat dinonaktifkan.',
            ]);
        }

        $this->repository->update($location, [
            'is_active' => ! $location->is_active,
        ]);
    }
}
