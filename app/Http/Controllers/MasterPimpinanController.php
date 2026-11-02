<?php

namespace App\Http\Controllers;

use App\Services\MasterPimpinanService;
use Illuminate\Http\Request;

class MasterPimpinanController extends Controller
{
    public function __construct(
        protected MasterPimpinanService $pimpinanService
    ) {}

    /**
     * Menampilkan daftar Pimpinan.
     */
    public function index(Request $request)
    {
        $pimpinans = $this->pimpinanService->getAll(
            $request->only(['search', 'status'])
        );

        $stats = $this->pimpinanService->getStatistics();

        return view('staff.pimpinan.index', compact('pimpinans', 'stats'));
    }

    /**
     * Menampilkan halaman tambah Pimpinan.
     */
    public function create()
    {
        $availableUsers = $this->pimpinanService->getAvailableUsers();

        return view('staff.pimpinan.create', compact('availableUsers'));
    }

    /**
     * Menyimpan data Pimpinan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'position' => ['required', 'string', 'max:255'],
        ]);

        $this->pimpinanService->create($validated);

        return redirect()
            ->route('master-pimpinan.index')
            ->with('success', 'Pimpinan berhasil ditambahkan.');
    }

    /**
     * Menampilkan halaman edit Pimpinan.
     */
    public function edit(int $id)
    {
        $pimpinan = $this->pimpinanService->findById($id);

        abort_if(!$pimpinan, 404);

        $availableUsers = $this->pimpinanService->getAvailableUsers($pimpinan->id);

        return view('staff.pimpinan.edit', compact(
            'pimpinan',
            'availableUsers'
        ));
    }

    /**
     * Memperbarui data Pimpinan.
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'position' => ['required', 'string', 'max:255'],
        ]);

        $pimpinan = $this->pimpinanService->findById($id);

        abort_if(!$pimpinan, 404);

        $this->pimpinanService->update($pimpinan, $validated);

        return redirect()
            ->route('master-pimpinan.index')
            ->with('success', 'Data Pimpinan berhasil diperbarui.');
    }

    /**
     * Menghapus data Pimpinan.
     */
    public function destroy(int $id)
    {
        $pimpinan = $this->pimpinanService->findById($id);

        abort_if(!$pimpinan, 404);

        $this->pimpinanService->delete($pimpinan);

        return redirect()
            ->route('master-pimpinan.index')
            ->with('success', 'Data Pimpinan berhasil dihapus.');
    }
}
