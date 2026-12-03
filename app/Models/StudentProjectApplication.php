<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class StudentProjectApplication extends Model
{
    protected $table = 'student_project_applications';

   protected $fillable = [
        'project_id',
        'user_id',
        'cover_letter',
        'resume',
        'github',
        'linkedin',
        'availability',
        'status',
        'contract_path',
        'contract_sent_at',
        'signed_contract_path',
        'contract_signed_at',
        'contract_cancelled_at',
        'contract_cancel_reason',
    ];

    protected $casts = [
        'contract_sent_at'      => 'datetime',
        'contract_signed_at'    => 'datetime',
        'contract_cancelled_at' => 'datetime',
    ];

    /**
     * Application belongs to a project.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Application belongs to a user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    public function scopeAwaitingSignature(Builder $query): Builder
{
    return $query
        ->whereNotNull('contract_path')
        ->where('contract_path', '!=', '')
        ->where(function ($q) {
            $q->whereNull('signed_contract_path')
              ->orWhere('signed_contract_path', '');
        })
        ->whereNull('contract_cancelled_at');
}

public function scopeSigned(Builder $query): Builder
{
    return $query
        ->whereNotNull('signed_contract_path')
        ->where('signed_contract_path', '!=', '')
        ->whereNull('contract_cancelled_at');
}
}