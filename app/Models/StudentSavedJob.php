<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentSavedJob extends Model
{
    protected $table = 'student_saved_jobs';

    protected $fillable = [
        'user_id',
        'project_id',
    ];

    /**
     * Student who saved the project.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Saved freelance project.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}