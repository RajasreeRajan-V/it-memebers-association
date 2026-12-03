<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeFreelanceJob extends Model
{
    use HasFactory;

    // Days the employee has to return the signed contract. Change if needed.
    public const CONTRACT_VALIDITY_DAYS = 7;

    protected $table = 'employee_freelance_job';

    protected $fillable = [
        'project_id',
        'employee_id',
        'cover_letter',
        'resume_path',
        'portfolio_path',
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

    public function employee()
    {
        return $this->belongsTo(\App\Models\EmployeeRegistration::class, 'employee_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    /**
     * Contracts that were sent, never signed, never cancelled,
     * and are older than the validity period.
     */
    public function scopeContractOverdue($query)
    {
        return $query->whereNotNull('contract_sent_at')
            ->whereNull('contract_signed_at')
            ->whereNull('contract_cancelled_at')
            ->where('contract_sent_at', '<=', now()->subDays(self::CONTRACT_VALIDITY_DAYS));
    }

    public function isContractOverdue(): bool
    {
        return $this->contract_sent_at !== null
            && $this->contract_signed_at === null
            && $this->contract_cancelled_at === null
            && $this->contract_sent_at->lte(now()->subDays(self::CONTRACT_VALIDITY_DAYS));
    }

    public function cancelContract(string $reason): void
    {
        $this->forceFill([
            'contract_cancelled_at'  => now(),
            'contract_cancel_reason' => $reason,
            // 'status' => 'cancelled', // uncomment if your app uses a status value for this
        ])->save();
    }
}