<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkshopRegistration extends Model
{
    protected $table = 'workshop_registrations';

    protected $fillable = [
        'workshop_id',
        'member_id',
        'member_type',
        'attendance',
        'certificate_issued_at',
    ];

    protected $casts = [
        'certificate_issued_at' => 'datetime',
    ];

    public function workshop()
    {
        return $this->belongsTo(Workshop::class);
    }

    // the student or employee who registered (your users table)
    public function member()
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    public function submission()
    {
        return $this->hasOne(WorkshopSubmission::class, 'registration_id');
    }
}