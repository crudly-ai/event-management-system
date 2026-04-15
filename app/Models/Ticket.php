<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'type',
        'price',

        'created_by',
    ];

    protected $casts = [
        'event_id' => 'integer',
        'price' => 'decimal:2',

    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}