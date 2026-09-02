<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'service_id',
        'school_level_id',
        'subject_id',
        'slot_id',
        'parent_name',
        'parent_email',
        'parent_phone',
        'student_name',
        'student_year',
        'price',
        'booking_status',
        'payment_status',
        'email_status',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function schoolLevel()
    {
        return $this->belongsTo(SchoolLevel::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    public function slot()
    {
        return $this->belongsTo(Slot::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}