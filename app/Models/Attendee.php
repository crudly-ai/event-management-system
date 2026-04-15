<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',

        'created_by',
    ];

    protected $casts = [

    ];


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}