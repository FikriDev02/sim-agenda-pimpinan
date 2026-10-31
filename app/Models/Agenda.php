<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agenda extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'agenda_request_id',
        'leader_id',
        'title',
        'location',
        'agenda_date',
        'start_time',
        'end_time',
        'execution_status',
        'completed_at',
        'managed_by',
    ];

    protected function casts(): array
    {
        return [
            'agenda_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(AgendaRequest::class, 'agenda_request_id');
    }

    public function leader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'leader_id');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'managed_by');
    }
}
