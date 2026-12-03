<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class InvestmentOpportunity extends Model
{
    public const STAGES = [
        'idea'            => 'Idea',
        'prototype'       => 'Prototype',
        'working_product' => 'Working Product',
        'early_revenue'   => 'Early Revenue',
        'growth'          => 'Growth',
    ];

    public const STATUS_LABELS = [
        'draft'    => 'Draft',
        'pending'  => 'Pending Review',
        'approved' => 'Approved & Published',
        'rejected' => 'Rejected',
        'closed'   => 'Closed',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'funding_amount'      => 'decimal:2',
        'ownership_confirmed' => 'boolean',
        'submitted_at'        => 'datetime',
        'reviewed_at'         => 'datetime',
        'published_at'        => 'datetime',
    ];

    public function scopeApproved(Builder $q): Builder
    {
        return $q->where('status', 'approved');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function startupProfile()
    {
        return $this->belongsTo(StartupProfile::class, 'startup_profile_id');
    }

    public function projectable()
    {
        return $this->morphTo();
    }

    public function interests()
    {
        return $this->hasMany(InvestmentInterest::class, 'opportunity_id');
    }

    public function documentRequests()
    {
        return $this->hasMany(InvestmentDocumentRequest::class, 'opportunity_id');
    }

    public function meetings()
    {
        return $this->hasMany(InvestmentMeeting::class, 'opportunity_id');
    }

    public function saves()
    {
        return $this->hasMany(InvestmentSave::class, 'opportunity_id');
    }

    public function getStageLabelAttribute(): string
    {
        return self::STAGES[$this->stage] ?? ucfirst(str_replace('_', ' ', (string) $this->stage));
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function getOwnerTypeLabelAttribute(): string
    {
        return match ($this->owner_role) {
            'student'    => 'Student project',
            'employee'   => 'Employee project',
            'employer'   => 'Employer startup',
            'freelancer' => 'Freelancer project',
            default      => 'Project',
        };
    }

    /** Display name of the opportunity owner on investor-facing pages. */
    public function getOwnerDisplayAttribute(): string
    {
        if ($this->owner_role === 'employer' && $this->startupProfile) {
            return $this->startupProfile->startup_name;
        }

        return $this->owner?->name ?? 'Project owner';
    }

    /** ₹ formatted in Indian style: 50,000 / 2 lakh / 25 lakh / 1.5 crore */
    public function getFormattedAmountAttribute(): string
    {
        return self::formatInr((float) $this->funding_amount);
    }

    public static function formatInr(float $amount): string
    {
        if ($amount >= 10000000) {
            return '₹' . rtrim(rtrim(number_format($amount / 10000000, 2), '0'), '.') . ' crore';
        }
        if ($amount >= 100000) {
            return '₹' . rtrim(rtrim(number_format($amount / 100000, 2), '0'), '.') . ' lakh';
        }

        return '₹' . number_format($amount);
    }
}
