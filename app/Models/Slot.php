<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slot extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'start_time',
        'end_time',
        'capacity',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function booking()
    {
        return $this->hasOne(Booking::class);
    }

    public function isAvailable(): bool
    {
        return $this->booking()->doesntExist();
    }
}