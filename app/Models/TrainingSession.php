<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingSession extends Model
{
    protected $fillable = [
        'training_module_id',
        'title',
        'description',
        'duration_minutes',
        'is_preview',
        'scheduled_at',
        'meeting_link',
        'video_path',
        'pdf_path',
        'order',
    ];

    protected $casts = [
        'is_preview'   => 'boolean',
        'scheduled_at' => 'datetime',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(TrainingModule::class, 'training_module_id');
    }
}