<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use HasFactory;

    public const AUDIENCES = [
        'employee'   => 'Employees',
        'employer'   => 'Employers',
        'student'    => 'Students',
        'freelancer' => 'Freelancers',
        'mentor'     => 'Mentors',
        'investor'   => 'Investors',
    ];

    public const CATEGORIES = [
        'conference'       => 'Conference',
        'networking'       => 'Networking Meet',
        'job_fair'          => 'Job Fair',
        'hackathon'         => 'Hackathon',
        'investor_meetup'   => 'Investor Meetup',
        'panel_discussion'  => 'Panel Discussion',
        'seminar'           => 'Seminar',
        'community_meetup'  => 'Community Meetup',
        'other'             => 'Other',
    ];

    public const FORMATS = [
        'online'  => 'Online',
        'offline' => 'Offline',
        'hybrid'  => 'Hybrid',
    ];

    public const STATUSES = [
        'draft'     => 'Draft',
        'published' => 'Published',
        'cancelled' => 'Cancelled',
    ];

    public const ORGANIZER_TYPES = [
        'tln'      => 'Tech Leaders Network',
        'employer' => 'Employer',
        'mentor'   => 'Mentor',
        'external' => 'External Organization',
    ];

    protected $fillable = [
        'banner',
        'name',
        'category',
        'short_description',
        'description',
        'location',
        'venue_address',
        'format',
        'online_platform',
        'meeting_link',
        'start_date',
        'end_date',
        'start_time',
        'end_time',
        'registration_deadline',
        'registration_type',
        'fee',
        'max_participants',
        'visibility',
        'event_visibility',
        'organizer_type',
        'organizer_name',
        'organizer_email',
        'speakers',
        'certificate_available',
        'status',
    ];

    protected $casts = [
        'start_date'            => 'date',
        'end_date'              => 'date',
        'registration_deadline' => 'date',
        'visibility'            => 'array',
        'fee'                   => 'decimal:2',
        'max_participants'      => 'integer',
        'certificate_available' => 'boolean',
    ];

    public function getBannerUrlAttribute(): ?string
    {
        return tln_media_url($this->banner);
    }

    public function scopeVisibleTo($query, string $audience)
    {
        return $query->whereJsonContains('visibility', $audience);
    }

    public function getEventStateAttribute(): string
    {
        if ($this->status === 'cancelled') {
            return 'cancelled';
        }

        if ($this->end_date->toDateString() < now()->toDateString()) {
            return 'completed';
        }

        if ($this->start_date->toDateString() > now()->toDateString()) {
            return 'upcoming';
        }

        return 'ongoing';
    }
}
