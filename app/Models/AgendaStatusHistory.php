<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgendaStatusHistory extends Model
{
    protected $fillable = [
        'agenda_request_id',
        'agenda_id',
        'user_id',
        'old_status',
        'new_status',
        'notes',
    ];

    public function agendaRequest(): BelongsTo
    {
        return $this->belongsTo(AgendaRequest::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function agenda(): BelongsTo
    {
        return $this->belongsTo(Agenda::class);
    }
}
