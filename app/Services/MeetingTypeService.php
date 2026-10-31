<?php

namespace App\Services;

use App\Models\MeetingType;
use App\Repositories\MeetingTypeRepository;
use Illuminate\Validation\ValidationException;

class MeetingTypeService
{
    public function __construct(
        protected MeetingTypeRepository $meetingTypeRepository
    ) {}

    /**
     * Membuat jenis pertemuan.
     */
    public function create(array $data): MeetingType
    {
        return $this->meetingTypeRepository->create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'is_active' => true,
        ]);
    }

    /**
     * Memperbarui jenis pertemuan.
     */
    public function update(
        MeetingType $meetingType,
        array $data
    ): void {
        $this->meetingTypeRepository->update($meetingType, [
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);
    }

    /**
     * Mengubah status jenis pertemuan.
     */
    public function toggleStatus(MeetingType $meetingType): void
    {
        if ($meetingType->is_active) {
            if ($meetingType->agendaRequests()->exists()) {
                throw ValidationException::withMessages([
                    'meeting_type' => 'Jenis pertemuan sudah digunakan pada permohonan agenda dan tidak dapat dinonaktifkan.',
                ]);
            }
        }

        $meetingType->update([
            'is_active' => !$meetingType->is_active,
        ]);
    }
}
