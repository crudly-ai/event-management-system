<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'amount',
        'payment_method',
        'status',

        'created_by',
    ];

    protected $casts = [
        'registration_id' => 'integer',
        'amount' => 'decimal:2',
        'status' => 'string',

    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}