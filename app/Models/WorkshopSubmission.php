<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkshopSubmission extends Model
{
    protected $guarded = [];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function workshop()
    {
        return $this->belongsTo(Workshop::class);
    }

    public function registration()
    {
        return $this->belongsTo(WorkshopRegistration::class, 'registration_id');
    }
}