<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use App\Models\User;
class Workshop extends Model
{
    use SoftDeletes;

    public const CATEGORIES = [
        'Web Development', 'Laravel / PHP', 'Python Programming', 'Data Analytics',
        'Artificial Intelligence', 'UI/UX Design', 'Cloud Computing', 'Cybersecurity',
        'Career Development', 'Entrepreneurship', 'Resume Building', 'Interview Preparation',
    ];

    protected $guarded = [];

    protected $casts = [
        'workshop_date'         => 'date',
        'registration_deadline' => 'date',
        'submission_deadline'   => 'date',
        'submission_required'   => 'boolean',
        'mentor_evaluation'     => 'boolean',
        'certificate_available' => 'boolean',
        'recording_available'   => 'boolean',
        'allow_qa'              => 'boolean',
    ];

  public function mentor()
{
    return $this->belongsTo(User::class, 'mentor_id');
}

    public function activities()
    {
        return $this->hasMany(WorkshopActivity::class)->orderBy('sort_order');
    }

    public function registrations()
    {
        return $this->hasMany(WorkshopRegistration::class);
    }

    public function submissions()
    {
        return $this->hasMany(WorkshopSubmission::class);
    }

    public function resources()
    {
        return $this->hasMany(WorkshopResource::class);
    }

    public function feedback()
    {
        return $this->hasMany(WorkshopFeedback::class);
    }

    /** Workshops visible to a given audience: 'student' or 'employee'. */
    public function scopeForAudience($query, string $audience)
    {
        $target = $audience === 'student' ? 'students' : 'employees';

        return $query->whereIn('target_audience', [$target, 'both']);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'published')
            ->whereDate('workshop_date', '>=', now()->toDateString());
    }

    public function getStartsAtAttribute(): Carbon
    {
        return Carbon::parse($this->workshop_date->format('Y-m-d') . ' ' . $this->start_time);
    }

    public function getEndsAtAttribute(): Carbon
    {
        return Carbon::parse($this->workshop_date->format('Y-m-d') . ' ' . $this->end_time);
    }

    public function getSeatsTakenAttribute(): int
    {
        return $this->registrations_count ?? $this->registrations()->count();
    }

    public function getSeatsLeftAttribute(): int
    {
        return max(0, $this->max_participants - $this->seats_taken);
    }

    public function isFull(): bool
    {
        return $this->seats_left <= 0;
    }

    public function registrationOpen(): bool
    {
        if ($this->status !== 'published' || $this->isFull()) {
            return false;
        }

        $deadline = $this->registration_deadline
            ? $this->registration_deadline->endOfDay()
            : $this->starts_at;

        return now()->lte($deadline);
    }

    public function isFinished(): bool
    {
        return $this->status === 'completed' || now()->gt($this->ends_at);
    }

    public function showsOnlineDetails(): bool
    {
        return in_array($this->mode, ['online', 'hybrid'], true);
    }

    public function showsVenue(): bool
    {
        return in_array($this->mode, ['offline', 'hybrid'], true);
    }
    
    public function questions()
{
    return $this->hasMany(WorkshopQuestion::class);
}
}