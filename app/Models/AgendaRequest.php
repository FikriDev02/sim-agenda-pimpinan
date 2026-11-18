<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AgendaRequest extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'institution',
        'leader_id',
        'meeting_type_id',
        'location_id',
        'title',
        'description',
        'purpose',
        'location',
        'agenda_date',
        'start_time',
        'end_time',
        'status',
        'rejection_reason',
        'rejected_by',
        'staff_reviewed_at',
        'leader_decided_at',
    ];

    protected function casts(): array
    {
        return [
            'agenda_date' => 'date',
            'staff_reviewed_at' => 'datetime',
            'leader_decided_at' => 'datetime',
        ];
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function leader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    public function meetingType(): BelongsTo
    {
        return $this->belongsTo(MeetingType::class);
    }

    public function locationMaster(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function agenda(): HasOne
    {
        return $this->hasOne(Agenda::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(AgendaStatusHistory::class)->latest();
    }
}
