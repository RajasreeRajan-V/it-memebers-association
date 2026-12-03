<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebinarQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'webinar_id', 'user_id', 'question', 'answer', 'answered_at', 'is_hidden',
    ];

    protected $casts = [
        'answered_at' => 'datetime',
        'is_hidden'   => 'boolean',
    ];

    public function webinar()
    {
        return $this->belongsTo(Webinar::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
