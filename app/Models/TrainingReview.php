<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingReview extends Model
{
    protected $fillable = [
        'training_id',
        'enrollment_id',
        'rating',
        'content_rating',
        'mentor_rating',
        'usefulness_rating',
        'comment',
    ];

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}