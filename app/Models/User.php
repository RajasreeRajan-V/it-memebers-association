<?php

namespace App\Models;

use App\Models\FreelancerRegistration;
use App\Models\MentorRegistration;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\FreelancerService;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'profile_image',
        'password',
        'role',
        'membership_fee',
        'payment_status',
        'verification_status',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'membership_fee' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Registration profiles
    |--------------------------------------------------------------------------
    */

    public function studentRegistration()
    {
        return $this->hasOne(StudentRegistration::class);
    }

    public function employeeRegistration()
    {
        return $this->hasOne(EmployeeRegistration::class);
    }

    public function employerRegistration()
    {
        return $this->hasOne(EmployerRegistration::class);
    }

    /**
     * Relations needed to resolve any role's profile photo without N+1 queries.
     */
    public const AVATAR_RELATIONS = [
        'studentRegistration',
        'employeeRegistration',
        'employerRegistration',
        'freelancerRegistration',
        'investorRegistration',
        'mentorRegistration',
    ];

    /**
     * Resolve this user's own profile photo URL across all 6 roles, or null if none.
     */
    public function profilePhotoUrl(): ?string
    {
        $role = strtolower((string) ($this->role ?? ''));

        $rolePhoto = match ($role) {
            'student'    => $this->studentRegistration?->profile_photo,
            'employee'   => $this->employeeRegistration?->profile_photo,
            'freelancer' => $this->freelancerRegistration?->profile_photo,
            'employer'   => $this->employerRegistration?->company_logo ?? ($this->employerRegistration?->profile_photo ?? null),
            'investor'   => $this->investorRegistration?->profile_photo ?? null,
            'mentor'     => $this->mentorRegistration?->profile_photo ?? null,
            default      => null,
        };

        $raw = !empty($rolePhoto) ? $rolePhoto : ($this->avatar ?? null);

        if (empty($raw)) {
            return null;
        }

        return function_exists('tln_media_url') ? tln_media_url($raw) : asset('storage/' . ltrim($raw, '/'));
    }

    /**
     * Resolve the user's company/organization name without ever exposing an email address.
     */
    public function getCompanyNameAttribute(): ?string
    {
        $company = $this->employerRegistration?->company_name;
        if (is_string($company) && trim($company) !== '' && !filter_var(trim($company), FILTER_VALIDATE_EMAIL)) {
            return trim($company);
        }

        return null;
    }

    /**
     * Display-safe company or organization name for public/portal listings.
     */
    public function displayCompanyName(string $fallback = 'Company'): string
    {
        if ($this->company_name !== null) {
            return $this->company_name;
        }

        $name = $this->attributes['name'] ?? null;
        if (is_string($name) && trim($name) !== '' && !filter_var(trim($name), FILTER_VALIDATE_EMAIL)) {
            return trim($name);
        }

        return $fallback;
    }

    public function freelancerRegistration()
    {
        return $this->hasOne(FreelancerRegistration::class);
    }

    public function freelancerProfile()
    {
        return $this->hasOne(FreelancerRegistration::class);
    }

    public function investorRegistration()
    {
        return $this->hasOne(InvestorRegistration::class);
    }

    public function mentorRegistration()
    {
        return $this->hasOne(MentorRegistration::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Mentorship relationships
    |--------------------------------------------------------------------------
    */

    /** Mentorships where this user is the student. */
    public function mentorshipsAsStudent()
    {
        return $this->hasMany(Mentorship::class, 'student_id');
    }

    /** Mentorships where this user is the mentor. */
    public function mentorshipsAsMentor()
    {
        return $this->hasMany(Mentorship::class, 'mentor_id');
    }

    /** Mentorship requests this user made as a student. */
    public function mentorshipRequests()
    {
        return $this->hasMany(MentorshipRequest::class, 'student_id');
    }

    /** Mentorship requests received by this user as a mentor. */
    public function mentorshipRequestsReceived()
    {
        return $this->hasMany(MentorshipRequest::class, 'mentor_id');
    }

    /** Sessions booked for this user as a student. */
    public function sessions()
    {
        return $this->hasMany(MentorshipSession::class, 'student_id');
    }

    /** Sessions this user runs as a mentor. */
    public function sessionsAsMentor()
    {
        return $this->hasMany(MentorshipSession::class, 'mentor_id');
    }

    public function trainings()
    {
        return $this->hasMany(\App\Models\Training::class, 'mentor_id');
    }

    public function sentJobInvitations()
    {
        return $this->hasMany(JobInvitation::class, 'employer_id');
    }

    public function receivedJobInvitations()
    {
        return $this->hasMany(JobInvitation::class, 'candidate_id');
    }

    public function employerPortalNotifications(): HasMany
    {
        return $this->hasMany(
            EmployerPortalNotification::class,
            'employer_id'
        );
    }

    public function unreadEmployerPortalNotifications(): HasMany
    {
        return $this->hasMany(
            EmployerPortalNotification::class,
            'employer_id'
        )->where('is_read', false);
    }

    public function services()
    {
        return $this->hasMany(FreelancerService::class);
    }

    public function freelancerNotifications()
    {
        return $this->hasMany(\App\Models\FreelancerNotification::class)->latest();
    }
}
