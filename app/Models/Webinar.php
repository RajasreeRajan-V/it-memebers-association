<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Webinar extends Model
{
    use HasFactory;

    /** status: lifecycle of the webinar (kept separate from registration_status). */
    public const STATUSES = [
        'draft', 'pending_approval', 'approved', 'rejected', 'published', 'completed', 'cancelled',
    ];

    /** Who a webinar can be shown to. */
    public const AUDIENCES = ['Employee', 'Student'];

    /** Join link opens this many minutes before the start. */
    public const JOIN_MINUTES_BEFORE = 5;

    /** End moment in SQL; falls back to start + 1 hour when end_time is empty. */
    private const END_SQL = "TIMESTAMP(DATE(scheduled_date), COALESCE(end_time, ADDTIME(scheduled_time, '01:00:00')))";

    protected $fillable = [
        'mentor_id', 'title', 'type', 'category', 'language', 'description',
        'learning_outcomes', 'target_audience', 'prerequisites', 'materials_required', 'banner',
        'speaker_name', 'speaker_designation', 'speaker_company', 'speaker_photo', 'speaker_bio', 'speaker_is_mentor',
        'scheduled_date', 'scheduled_time', 'end_time', 'duration', 'timezone', 'platform',
        'meeting_link', 'registration_deadline', 'capacity',
        'qa_enabled', 'recording_enabled', 'certificate_enabled', 'additional_instructions',
        'status', 'registration_status', 'admin_remarks',
        // legacy workshop column – no longer used by the form
        'hands_on_activities',
    ];

    protected $casts = [
        'scheduled_date'        => 'date',
        'registration_deadline' => 'date',
        'learning_outcomes'     => 'array',
        'target_audience'       => 'array',
        'qa_enabled'            => 'boolean',
        'recording_enabled'     => 'boolean',
        'certificate_enabled'   => 'boolean',
        'speaker_is_mentor'     => 'boolean',
    ];

    /** The meeting link is private: never serialise it by accident. */
    protected $hidden = ['meeting_link'];

    /* ------------------------------------------------------------------ */
    /* Relations                                                          */
    /* ------------------------------------------------------------------ */

    public function mentor()
    {
        return $this->belongsTo(User::class, 'mentor_id');
    }

    public function registrations()
    {
        return $this->hasMany(WebinarRegistration::class);
    }

    public function registrants()
    {
        return $this->belongsToMany(User::class, 'webinar_registrations', 'webinar_id', 'student_id')
            ->withPivot(['status', 'registered_at'])
            ->withTimestamps();
    }

    public function resources()
    {
        return $this->hasMany(WebinarResource::class);
    }

    public function feedback()
    {
        return $this->hasMany(WebinarFeedback::class);
    }

    public function questions()
    {
        return $this->hasMany(WebinarQuestion::class);
    }

    /* ------------------------------------------------------------------ */
    /* Seats / registration                                               */
    /* ------------------------------------------------------------------ */

    public function confirmedRegistrationsCount(): int
    {
        return $this->registrations()->where('status', 'approved')->count();
    }

    public function hasAvailableSeats(): bool
    {
        if (! $this->capacity) {
            return true;
        }

        return $this->confirmedRegistrationsCount() < $this->capacity;
    }

    /** open | closed | full — computed, so it can never go stale. */
    public function registrationState(): string
    {
        if (! in_array($this->status, ['approved', 'published'], true) || $this->registration_status === 'closed') {
            return 'closed';
        }

        if ($this->registration_deadline && $this->registration_deadline->copy()->endOfDay()->lt(now())) {
            return 'closed';
        }

        $start = $this->scheduledAt();
        if ($start && $start->lt(now())) {
            return 'closed';
        }

        return $this->hasAvailableSeats() ? 'open' : 'full';
    }

    /* ------------------------------------------------------------------ */
    /* Time helpers (single source of truth)                              */
    /* ------------------------------------------------------------------ */

    public function scheduledAt(): ?Carbon
    {
        if (! $this->scheduled_date) {
            return null;
        }

        try {
            return Carbon::parse(
                $this->scheduled_date->format('Y-m-d') . ' ' .
                ($this->scheduled_time ? Carbon::parse($this->scheduled_time)->format('H:i:s') : '00:00:00')
            );
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function endsAt(): ?Carbon
    {
        $start = $this->scheduledAt();

        if (! $start) {
            return null;
        }

        // No end time saved (old rows): assume 1 hour.
        if (! $this->end_time) {
            return $start->copy()->addHour();
        }

        try {
            $end = Carbon::parse(
                $this->scheduled_date->format('Y-m-d') . ' ' .
                Carbon::parse($this->end_time)->format('H:i:s')
            );
        } catch (\Throwable $e) {
            return $start->copy()->addHour();
        }

        return $end->lt($start) ? $end->addDay() : $end;
    }

    /** Join link opens 5 minutes before the start. */
    public function joinOpensAt(): ?Carbon
    {
        return $this->scheduledAt()?->copy()->subMinutes(self::JOIN_MINUTES_BEFORE);
    }

    public function hasEnded(): bool
    {
        if ($this->status === 'completed') {
            return true;
        }

        $end = $this->endsAt();

        return $end ? now()->gte($end) : false;
    }

    /** True from 5 min before start until the end time. */
    public function canJoin(): bool
    {
        if (! filled($this->meeting_link)) {
            return false;
        }

        $opens = $this->joinOpensAt();
        $ends  = $this->endsAt();

        if (! $opens || ! $ends) {
            return false;
        }

        return now()->gte($opens) && now()->lt($ends);
    }

    /* Accessors: $webinar->starts_at, ->ends_at, ->join_opens_at, ->has_ended, ->can_join */

    public function getStartsAtAttribute(): ?Carbon
    {
        return $this->scheduledAt();
    }

    public function getEndsAtAttribute(): ?Carbon
    {
        return $this->endsAt();
    }

    public function getJoinOpensAtAttribute(): ?Carbon
    {
        return $this->joinOpensAt();
    }

    public function getHasEndedAttribute(): bool
    {
        return $this->hasEnded();
    }

    public function getCanJoinAttribute(): bool
    {
        return $this->canJoin();
    }

    /** "1 hr 30 min" from start & end time. */
    public static function formatDuration(string $start, string $end): string
    {
        $s = Carbon::createFromFormat('H:i', substr($start, 0, 5));
        $e = Carbon::createFromFormat('H:i', substr($end, 0, 5));
        if ($e->lte($s)) {
            $e->addDay();
        }

        $minutes = $s->diffInMinutes($e);
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;

        return trim(($h ? $h . ' hr ' : '') . ($m ? $m . ' min' : ''));
    }

    /* ------------------------------------------------------------------ */
    /* Banner / images                                                    */
    /* ------------------------------------------------------------------ */

    /** Works for "webinars/banners/x.jpg", "public/...", "storage/..." or a full URL. */
    public function getBannerUrlAttribute(): ?string
    {
        return $this->publicStorageUrl($this->banner);
    }

    /**
     * Public URL for a file stored on the "public" disk.
     * Uses asset() so the URL keeps the app's sub-folder (e.g. /it-memebers-association/public).
     */
    private function publicStorageUrl(?string $path): ?string
    {
        return tln_media_url($path);
    }

    public function getSpeakerPhotoUrlAttribute(): ?string
    {
        return $this->publicStorageUrl($this->speaker_photo);
    }

    /* ------------------------------------------------------------------ */
    /* Scopes                                                             */
    /* ------------------------------------------------------------------ */

    /** Not finished yet (drafts without a date are kept). */
    public function scopeNotEnded($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('scheduled_date')
              ->orWhereRaw(self::END_SQL . ' > ?', [now()->format('Y-m-d H:i:s')]);
        });
    }

    /** Already finished. */
    public function scopeEnded($query)
    {
        return $query->whereNotNull('scheduled_date')
                     ->whereRaw(self::END_SQL . ' <= ?', [now()->format('Y-m-d H:i:s')]);
    }

    /**
     * Only webinars meant for the given audience ('Employee' or 'Student').
     * target_audience is stored as a JSON array, e.g. ["Student"].
     */
    public function scopeForAudience($query, string $audience)
    {
        return $query->where('target_audience', 'like', '%"' . $audience . '"%');
    }

    /**
     * Shared visibility filter for portal dashboards and webinar listings:
     * published, not yet ended, and targeted at the given portal audience.
     */
    public function scopeAvailableForPortal($query, string $audience)
    {
        return $query->where('status', 'published')
            ->notEnded()
            ->forAudience($audience);
    }

    /** Is this webinar meant for the given audience? */
    public function isForAudience(string $audience): bool
    {
        return in_array($audience, (array) $this->target_audience, true);
    }

    /* ------------------------------------------------------------------ */
    /* Private meeting link                                               */
    /* ------------------------------------------------------------------ */

    /** Link is revealed only to the owner mentor or an approved registrant. */
    public function meetingLinkFor(?int $userId): ?string
    {
        if (! $userId || ! $this->meeting_link) {
            return null;
        }

        if ($userId === $this->mentor_id) {
            return $this->meeting_link;
        }

        $approved = $this->registrations()
            ->where('student_id', $userId)
            ->where('status', 'approved')
            ->exists();

        return $approved ? $this->meeting_link : null;
    }

    /* ------------------------------------------------------------------ */
    /* Q&A                                                                */
    /* ------------------------------------------------------------------ */

    /** Participant sees own questions + answered, non-hidden questions from others. */
    public function questionsVisibleTo(?int $userId)
    {
        return $this->questions()
            ->with('user')
            ->where('is_hidden', false)
            ->where(function ($q) use ($userId) {
                $q->whereNotNull('answered_at')->orWhere('user_id', $userId);
            })
            ->latest()
            ->get();
    }

    /* ------------------------------------------------------------------ */
    /* Misc                                                               */
    /* ------------------------------------------------------------------ */

    public function recording()
    {
        return $this->resources()->where('type', 'recording')->first();
    }

    public function averageRating(): ?float
    {
        return $this->feedback()->avg('rating');
    }

    /** Name shown on cards: the speaker, or the mentor if no speaker is set. */
    public function getSpeakerDisplayNameAttribute(): ?string
    {
        return $this->speaker_name ?: optional($this->mentor)->name;
    }

    /** Data for the details popup. The meeting link is included only for approved registrants. */
    public function modalPayload(?string $regStatus = null, ?string $registerUrl = null): array
    {
        $hasTime = (bool) $this->scheduled_time;
        $start   = $this->scheduledAt();
        $end     = $this->endsAt();
        $join    = $this->joinOpensAt();

        return [
            'id'            => $this->id,
            'title'         => $this->title,
            'description'   => $this->description,
            'category'      => $this->category,
            'type'          => ucfirst((string) $this->type),
            'language'      => $this->language,
            'date'          => $start ? $start->format('d M Y') : null,
            'start'         => $hasTime && $start ? $start->format('h:i A') : null,
            'end'           => $hasTime && $end ? $end->format('h:i A') : null,
            'duration'      => $this->duration,
            'platform'      => $this->platform,
            'mentor'        => optional($this->mentor)->name,
            'speaker'       => [
                'name'        => $this->speaker_display_name,
                'designation' => $this->speaker_designation,
                'company'     => $this->speaker_company,
                'bio'         => $this->speaker_bio,
                'photo'       => $this->speaker_photo_url,
            ],
            'outcomes'      => array_values((array) $this->learning_outcomes),
            'audience'      => array_values((array) $this->target_audience),
            'prerequisites' => $this->prerequisites,
            'materials'     => $this->materials_required,
            'instructions'  => $this->additional_instructions,
            'capacity'      => $this->capacity,
            'registered'    => $this->registrations_count ?? null,
            'banner'        => $this->banner_url,
            'qa'            => (bool) $this->qa_enabled,
            'recording'     => (bool) $this->recording_enabled,
            'certificate'   => (bool) $this->certificate_enabled,
            'reg'           => $regStatus,
            'registerUrl'   => $registerUrl,
            'joinMinutes'   => self::JOIN_MINUTES_BEFORE,
            'joinAt'        => $join ? $join->toIso8601String() : null,
            'joinLabel'     => $join ? $join->format('h:i A') : null,
            'endsAt'        => $end ? $end->toIso8601String() : null,
            'link'          => $regStatus === 'approved' ? $this->meeting_link : null,
            // Q&A (only for approved registrants, and only if the mentor enabled it)
            'questionUrl'   => ($this->qa_enabled && $regStatus === 'approved') ? $this->questionStoreUrl() : null,
            'questions'     => ($this->qa_enabled && $regStatus === 'approved') ? $this->questionsForModal() : [],
        ];
    }

    /** POST url for submitting a question: student.* or employee.* depending on the current page. */
    public function questionStoreUrl(): ?string
    {
        $current = optional(request()->route())->getName() ?? '';
        $prefix  = str_starts_with($current, 'employee.') ? 'employee' : 'student';
        $name    = $prefix . '.webinars.questions.store';

        return \Illuminate\Support\Facades\Route::has($name) ? route($name, $this) : null;
    }

    /** Questions the current user may see, shaped for the popup. */
    public function questionsForModal(): array
    {
        $uid = \Illuminate\Support\Facades\Auth::id();

        return $this->questionsVisibleTo($uid)->map(function ($q) use ($uid) {
            return [
                'who'      => optional($q->user)->name,
                'question' => $q->question,
                'answer'   => $q->answered_at ? $q->answer : null,
                'mine'     => $q->user_id === $uid,
            ];
        })->values()->all();
    }
}