<?php

namespace App\Http\Controllers;

use App\Models\MeetingType;
use App\Repositories\MeetingTypeRepository;
use App\Services\MeetingTypeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MeetingTypeController extends Controller
{
    public function __construct(
        protected MeetingTypeRepository $meetingTypeRepository,
        protected MeetingTypeService $meetingTypeService
    ) {}

    /**
     * Daftar jenis pertemuan.
     */
    public function index(Request $request): View
    {
        $meetingTypes = $this->meetingTypeRepository->getAll(
            $request->only(['search', 'status'])
        );

        $stats = $this->meetingTypeRepository->getStatistics();

        return view('staff.meeting-type.index', compact(
            'meetingTypes',
            'stats'
        ));
    }

    /**
     * Form tambah jenis pertemuan.
     */
    public function create(): View
    {
        return view('staff.meeting-type.create');
    }

    /**
     * Simpan jenis pertemuan.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:meeting_types,name',
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'name.required' => 'Nama jenis pertemuan wajib diisi.',
            'name.unique' => 'Jenis pertemuan tersebut sudah tersedia.',
        ]);

        $this->meetingTypeService->create($validated);

        return redirect()
            ->route('meeting-types.index')
            ->with('success', 'Jenis pertemuan berhasil ditambahkan.');
    }

    /**
     * Form edit jenis pertemuan.
     */
    public function edit(MeetingType $meetingType): View
    {
        return view('staff.meeting-type.edit', compact('meetingType'));
    }

    /**
     * Perbarui jenis pertemuan.
     */
    public function update(
        Request $request,
        MeetingType $meetingType
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('meeting_types', 'name')
                    ->ignore($meetingType->id),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'name.required' => 'Nama jenis pertemuan wajib diisi.',
            'name.unique' => 'Jenis pertemuan tersebut sudah tersedia.',
        ]);

        $this->meetingTypeService->update($meetingType, $validated);

        return redirect()
            ->route('meeting-types.index')
            ->with('success', 'Jenis pertemuan berhasil diperbarui.');
    }

    /**
     * Mengaktifkan atau menonaktifkan jenis pertemuan.
     */
    public function toggleStatus(
        MeetingType $meetingType
    ): RedirectResponse {
        $this->meetingTypeService->toggleStatus($meetingType);

        return redirect()
            ->route('meeting-types.index')
            ->with('success', 'Status jenis pertemuan berhasil diperbarui.');
    }
}
