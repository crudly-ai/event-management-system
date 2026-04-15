<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'attendee_id',
        'ticket_id',
        'status',

        'created_by',
    ];

    protected $casts = [
        'event_id' => 'integer',
        'attendee_id' => 'integer',
        'ticket_id' => 'integer',
        'status' => 'string',

    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function attendee(): BelongsTo
    {
        return $this->belongsTo(Attendee::class);
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}