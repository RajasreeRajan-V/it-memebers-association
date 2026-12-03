<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkshopQuestion extends Model
{
    protected $table = 'workshop_questions';

    protected $fillable = [
        'workshop_id', 'member_id', 'question', 'answer', 'answered_at', 'is_hidden',
    ];

    protected $casts = [
        'answered_at' => 'datetime',
        'is_hidden'   => 'boolean',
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
