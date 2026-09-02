<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Slot extends Model
{
    protected $fillable = [
        'date',
        'start_time',
        'end_time',
        'capacity',
    ];

    public function booking(): HasOne
    {
        return $this->hasOne(Booking::class);
    }

    public function isAvailable(): bool
    {
        return !$this->booking()->exists();
    }
}