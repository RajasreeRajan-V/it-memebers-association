<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Mail\NewWebinarRegistration;
use App\Mail\WebinarRegistrationConfirmed;
use App\Models\Webinar;
use App\Models\WebinarFeedback;
use App\Models\WebinarRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

/**
 * One implementation for BOTH the employee and student portals.
 * Child classes only set the three properties below.
 */
abstract class BrowseWebinarsController extends Controller
{
    protected string $viewPrefix;   // 'employees' | 'students'
    protected string $routePrefix;  // 'employee'  | 'student'
    protected string $indexRoute;   // 'employee.webinars' | 'student.webinars.index'

    /**
     * The audience this portal belongs to: 'Employee' or 'Student'.
     * Derived from $routePrefix, so the child classes need no change.
     */
    protected function audience(): string
    {
        return ucfirst($this->routePrefix);
    }

    /* ================================================================
       BROWSE
    ================================================================ */
    public function index(Request $request)
    {
        $search = $request->query('q');
        $type   = $request->query('type');
        $date   = $request->query('date');
        // "all" = every available event, newest first. "upcoming" = soonest first, from today onwards.
        // (the old value "newest" is treated as "all")
        $sort   = $request->query('sort', 'all');
        if (! in_array($sort, ['all', 'upcoming'], true)) {
            $sort = 'all';
        }

        // Only webinars published for THIS portal's audience.
        // Every query below clones $base, so the list, counts,
        // categories and "upcoming" sidebar are all filtered.
        // notEnded(): finished webinars are left out, so the counts and the
        // pagination match what is actually shown on the page.
        $base = Webinar::with('mentor')
            ->availableForPortal($this->audience());

        $withRegistrationsCount = fn ($q) => $q->withCount(['registrations as registrations_count' => function ($q) {
            $q->where('status', 'approved');
        }]);

        $events = (clone $base)
            ->tap($withRegistrationsCount)
            ->when($search, fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when(in_array($type, ['webinar', 'workshop'], true), fn ($q) => $q->where('type', $type))
            ->when($date, function ($q) use ($date) {
                match ($date) {
                    'today' => $q->whereDate('scheduled_date', now()->toDateString()),
                    'week'  => $q->whereBetween('scheduled_date', [now()->startOfWeek(), now()->endOfWeek()]),
                    'month' => $q->whereMonth('scheduled_date', now()->month)
                                  ->whereYear('scheduled_date', now()->year),
                    default => null,
                };
            })
            ->when($sort === 'upcoming',
                fn ($q) => $q->where('scheduled_date', '>=', now()->toDateString())
                             ->orderBy('scheduled_date')
                             ->orderBy('scheduled_time'),
                fn ($q) => $q->latest()
            )
            ->paginate(3)
            ->withQueryString();

        $upcoming = (clone $base)
            ->tap($withRegistrationsCount)
            ->where('scheduled_date', '>=', now()->toDateString())
            ->orderBy('scheduled_date')
            ->take(4)
            ->get();

        $categories = (clone $base)
            ->selectRaw('category, count(*) as total')
            ->whereNotNull('category')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $counts = [
            'all'      => (clone $base)->count(),
            'webinar'  => (clone $base)->where('type', 'webinar')->count(),
            'workshop' => (clone $base)->where('type', 'workshop')->count(),
        ];

        return view("{$this->viewPrefix}.webinars.index", [
            'events'          => $events,
            'upcoming'        => $upcoming,
            'categories'      => $categories,
            'counts'          => $counts,
            'activeType'      => $type,
            'activeDate'      => $date,
            'activeSort'      => $sort,
            'search'          => $search,
            'myRegistrations' => $this->registrationStates(),
        ]);
    }

    /* ================================================================
       DETAILS  (shared view: resources/views/webinars/show.blade.php)
    ================================================================ */
    public function show(Webinar $webinar)
    {
        abort_unless($webinar->status === 'published', 404);

        $registration = Auth::check()
            ? WebinarRegistration::where('webinar_id', $webinar->id)
                ->where('student_id', Auth::id())
                ->first()
            : null;

        // A webinar meant only for the other audience cannot be opened by direct link,
        // unless the person is already registered for it (so "My Webinars" keeps working).
        abort_unless($registration || $webinar->isForAudience($this->audience()), 404);

        $webinar->load(['mentor', 'resources']);

        $myFeedback = Auth::check()
            ? WebinarFeedback::where('webinar_id', $webinar->id)
                ->where('student_id', Auth::id())
                ->first()
            : null;

        return view('webinars.show', [
            'webinar'      => $webinar,
            'registration' => $registration,
            'myFeedback'   => $myFeedback,
            'state'        => $this->stateFor($webinar, $registration),
            'routePrefix'  => $this->routePrefix,
            'indexRoute'   => $this->indexRoute,
            'pdfAvailable' => class_exists(\Barryvdh\DomPDF\Facade\Pdf::class),
        ]);
    }

    /* ================================================================
       MY WEBINARS
       Completed  = mentor marked the student "attended"
       Upcoming   = not attended yet, session date today or later
       Missed     = session date passed, NOT marked attended
    ================================================================ */
    public function myWebinars(Request $request)
    {
        $registrations = WebinarRegistration::with(['webinar.mentor', 'webinar.resources'])
            ->where('student_id', Auth::id())
            ->whereHas('webinar')
            ->get();

        $today = now()->toDateString();

        $completed = $registrations
            ->filter(fn ($r) => $r->attendance_status === 'attended')
            ->sortByDesc(fn ($r) => $r->webinar->scheduled_date->timestamp)
            ->values();

        $notAttended = $registrations->reject(fn ($r) => $r->attendance_status === 'attended');

        $upcoming = $notAttended
            ->filter(fn ($r) => $r->webinar->scheduled_date->toDateString() >= $today)
            ->sortBy(fn ($r) => $r->webinar->scheduled_date->timestamp)
            ->values();

        $missed = $notAttended
            ->filter(fn ($r) => $r->webinar->scheduled_date->toDateString() < $today)
            ->sortByDesc(fn ($r) => $r->webinar->scheduled_date->timestamp)
            ->values();

        return view("{$this->viewPrefix}.webinars.my", [
            'upcoming'  => $upcoming,
            'completed' => $completed,
            'missed'    => $missed,
        ]);
    }

    /* ================================================================
       REGISTER
    ================================================================ */
    public function register(Request $request, Webinar $webinar)
    {
        abort_unless($webinar->status === 'published', 404);

        // Block registration for a webinar that is not meant for this audience.
        abort_unless($webinar->isForAudience($this->audience()), 404);

        if ($webinar->scheduled_date->lt(Carbon::today())) {
            return back()->with('error', "Registration for \"{$webinar->title}\" has closed.");
        }

        $userId = Auth::id();

        $existing = WebinarRegistration::where('webinar_id', $webinar->id)
            ->where('student_id', $userId)
            ->first();

        if ($existing) {
            return redirect()
                ->route("{$this->routePrefix}.webinars.show", $webinar)
                ->with('success', "You're already registered for \"{$webinar->title}\".");
        }

        // Seats full -> no registration and no waitlist
        if (! $webinar->hasAvailableSeats()) {
            return back()->with('error', "Sorry, \"{$webinar->title}\" is full. No seats are available.");
        }

        $status = 'approved';

        $registration = WebinarRegistration::create([
            'webinar_id'        => $webinar->id,
            'student_id'        => $userId,
            'status'            => $status,
            'registered_at'     => now(),
            'attendance_status' => 'registered',
        ]);

        Mail::to(Auth::user()->email)->send(new WebinarRegistrationConfirmed($registration));

        if ($webinar->mentor?->email) {
            Mail::to($webinar->mentor->email)->send(new NewWebinarRegistration($registration));
        }

        $message = "You're successfully registered for \"{$webinar->title}\".";

        return redirect()
            ->route("{$this->routePrefix}.webinars.show", $webinar)
            ->with('success', $message);
    }

    /* ================================================================
       HELPERS
    ================================================================ */

    /**
     * webinar_id => 'completed' | 'approved' | 'pending'
     * ('completed' only when the mentor marked the person as attended)
     */
    protected function registrationStates(): Collection
    {
        if (! Auth::check()) {
            return collect();
        }

        return WebinarRegistration::where('student_id', Auth::id())
            ->get()
            ->mapWithKeys(fn ($r) => [
                $r->webinar_id => $r->attendance_status === 'attended' ? 'completed' : $r->status,
            ]);
    }

    /** none | full | closed | waitlisted | completed | absent | awaiting | registered */
    protected function stateFor(Webinar $webinar, ?WebinarRegistration $registration): string
    {
        $isPast = $webinar->scheduled_date->lt(Carbon::today());

        if (! $registration) {
            if ($isPast) {
                return 'closed';
            }

            return $webinar->hasAvailableSeats() ? 'none' : 'full';
        }
        if ($registration->attendance_status === 'attended') {
            return 'completed';
        }
        if ($registration->status === 'pending') {
            return 'waitlisted';
        }
        if ($registration->attendance_status === 'absent') {
            return 'absent';
        }
        if ($isPast) {
            return 'awaiting';   // session over, mentor hasn't marked attended
        }

        return 'registered';
    }
}