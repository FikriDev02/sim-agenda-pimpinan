<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Repositories\LocationRepository;
use App\Services\LocationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function __construct(
        protected LocationRepository $locationRepository,
        protected LocationService $locationService,
    ) {}

    public function index(Request $request): View
    {
        return view('staff.location.index', [
            'locations' => $this->locationRepository->getAll($request->only(['search', 'status'])),
            'stats' => $this->locationRepository->statistics(),
        ]);
    }

    public function create(): View
    {
        return view('staff.location.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->locationService->create($this->validated($request));

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function edit(Location $location): View
    {
        return view('staff.location.edit', compact('location'));
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $this->locationService->update($location, $this->validated($request, $location));

        return redirect()->route('locations.index')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function toggleStatus(Location $location): RedirectResponse
    {
        $this->locationService->toggleStatus($location);

        return redirect()->route('locations.index')->with('success', 'Status lokasi berhasil diperbarui.');
    }

    private function validated(Request $request, ?Location $location = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('locations', 'name')->ignore($location?->id)],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'name.required' => 'Nama lokasi wajib diisi.',
            'name.unique' => 'Lokasi tersebut sudah tersedia.',
        ]);
    }
}
