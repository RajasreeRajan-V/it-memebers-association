<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'employer_id',
        'title',
        'description',
        'project_type',
        'budget',
        'duration',
        'skills',
        'deadline',
        'status',
        'rejection_reason',
        'work_mode',
        'visibility',
        'maximum_bids',
        'country',
        'state',
        'district',
        'city',
    ];

    protected $casts = [
        'skills'     => 'array',
        'deadline'   => 'date',
        'visibility' => 'array', // ["freelancer","employee","student"]
    ];

    public function employer()
    {
        return $this->belongsTo(User::class, 'employer_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'approved');
    }

    /** Projects visible to a given audience: freelancer | employee | student */
    public function scopeVisibleTo($query, string $audience)
    {
        return $query->whereJsonContains('visibility', $audience);
    }

    public function applications()
    {
        return $this->hasMany(FreelancerBid::class, 'project_id');
    }

    public function savedJobs()
    {
        return $this->hasMany(SavedJob::class);
    }

    public function freelancerBids()
    {
        return $this->hasMany(FreelancerBid::class, 'project_id');
    }
    public function studentSavedJobs()
{
    return $this->hasMany(StudentSavedJob::class, 'project_id');
}
public function requiredPeople(): int
{
    return max(1, (int) ($this->people_required ?? 1));
}
public function isTeamFull(): bool
{
    return !$this->hasOpenPositions();
}
public function hasOpenPositions(): bool
{
    return $this->studentApplications()->where('status', 'accepted')->count() < $this->requiredPeople();
}
public function studentApplications()
{
    return $this->hasMany(StudentProjectApplication::class, 'project_id');
}
}