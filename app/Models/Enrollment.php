<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * I have not seen your original Enrollment model. This is rebuilt from how the
 * controllers use it. COMPARE with yours and keep anything extra you already have
 * (extra constants, relations, casts). The new parts are marked "NEW".
 */
class Enrollment extends Model
{
    const STATUS_ENROLLED    = 'enrolled';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED   = 'completed';

    protected $fillable = [
        'training_id',
        'student_id',          // holds the learner id for BOTH students and employees
        'status',
        'progress',
        'enrolled_at',
        'completed_at',
        'mentor_verified_at',  // NEW
        'last_accessed_at',    // NEW
    ];

    protected $casts = [
        'enrolled_at'        => 'datetime',
        'completed_at'       => 'datetime',
        'mentor_verified_at' => 'datetime', // NEW
        'last_accessed_at'   => 'datetime', // NEW
    ];

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }

    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }

    // NEW: used by the mentor Manage page (learner name / email / role)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // NEW
    public function sessionProgress(): HasMany
    {
        return $this->hasMany(TrainingSessionProgress::class);
    }

    // NEW
    public function review(): HasOne
    {
        return $this->hasOne(TrainingReview::class);
    }
}