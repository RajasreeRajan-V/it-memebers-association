<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkshopFeedback extends Model
{
    protected $table = 'workshop_feedback';

    protected $fillable = [
        'workshop_id',
        'member_id',
        'rating',
        'comments',
    ];

    public function workshop()
    {
        return $this->belongsTo(Workshop::class);
    }

    public function member()
    {
        return $this->belongsTo(User::class, 'member_id');
    }
}