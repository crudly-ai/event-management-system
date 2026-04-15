<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'date',
        'time',
        'location',
        'capacity',
        'status',
        'description',

        'created_by',
    ];

    protected $casts = [
        'category_id' => 'integer',
        'date' => 'date',
        'status' => 'string',

    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(EventCategory::class);
    }


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}