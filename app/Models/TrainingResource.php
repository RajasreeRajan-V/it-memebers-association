<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingResource extends Model
{
    protected $fillable = [
        'training_id',
        'title',
        'file_path',
        'external_url',
        'type',        // pdf | document | link | source_code
        'visibility',  // all | enrolled
    ];

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class);
    }
}