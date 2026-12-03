<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Workshop;
use App\Models\WorkshopFeedback;
use App\Models\WorkshopRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

trait HandlesWorkshopParticipation
{
    use ResolvesMember;

    /** 'student' or 'employee' */
    abstract protected function audience(): string;

    /** e.g. 'student.workshops' - used to build route names in views */
    abstract protected function routePrefix(): string;

    /** Blade view for the audience-specific index page */
    abstract protected function indexView(): string;

    public function index(Request $request)
    {
        $workshops = Workshop::forAudience($this->audience())
            ->upcoming()
            ->with('mentor')
            ->withCount('registrations')
            ->when($request->filled('q'), fn ($q) => $q->where(function ($w) use ($request) {
                $w->where('title', 'like', '%' . $request->q . '%')
                  ->orWhere('short_description', 'like', '%' . $request->q . '%');
            }))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->when($request->filled('mode'), fn ($q) => $q->where('mode', $request->mode))
            ->orderBy('workshop_date')
            ->orderBy('start_time')
            ->paginate(9)
            ->withQueryString();

        $registeredIds = WorkshopRegistration::where('member_id', $this->member()->id)
            ->pluck('workshop_id')
            ->all();

        return view($this->indexView(), [
            'workshops'     => $workshops,
            'registeredIds' => $registeredIds,
            'categories'    => Workshop::CATEGORIES,
            'routePrefix'   => $this->routePrefix(),
        ]);
    }

    public function my()
    {
        $registrations = WorkshopRegistration::where('member_id', $this->member()->id)
            ->with(['workshop.mentor', 'submission'])
            ->latest()
            ->get();

        return view('shared.workshops.my', [
            'registrations' => $registrations,
            'routePrefix'   => $this->routePrefix(),
        ]);
    }

    public function show(Workshop $workshop)
    {
        $this->ensureVisible($workshop);

        $workshop->load(['activities', 'mentor'])->loadCount('registrations');

        $registration = $this->registrationFor($workshop);

        return view('shared.workshops.show', [
            'workshop'     => $workshop,
            'registration' => $registration,
            'submission'   => $registration?->submission,
            'feedback'     => WorkshopFeedback::where('workshop_id', $workshop->id)
                                ->where('member_id', $this->member()->id)->first(),
            // Resources are shown to registered participants only
            'resources'    => $registration ? $workshop->resources : collect(),
            'routePrefix'  => $this->routePrefix(),
        ]);
    }

    public function register(Workshop $workshop)
    {
        $this->ensureVisible($workshop);
        $memberId = $this->member()->id;

        DB::transaction(function () use ($workshop, $memberId) {
            // Lock the row so two people cannot take the last seat
            $locked = Workshop::whereKey($workshop->id)->lockForUpdate()->firstOrFail();

            if (! $locked->registrationOpen()) {
                throw ValidationException::withMessages([
                    'workshop' => 'Registration is closed or the workshop is full.',
                ]);
            }

            WorkshopRegistration::firstOrCreate(
                ['workshop_id' => $locked->id, 'member_id' => $memberId],
                ['member_type' => $this->audience()]
            );
        });

        return back()->with('success', 'You are registered for this workshop.');
    }

    public function cancel(Workshop $workshop)
    {
        $registration = $this->registrationFor($workshop);
        abort_unless($registration, 404);

        if (now()->gte($workshop->starts_at)) {
            return back()->withErrors(['workshop' => 'You cannot cancel after the workshop has started.']);
        }

        $registration->delete();

        return back()->with('success', 'Registration cancelled.');
    }

    public function submit(Request $request, Workshop $workshop)
    {
        $registration = $this->registrationFor($workshop);
        abort_unless($registration, 403);
        abort_unless($workshop->submission_required, 404);

        if ($workshop->submission_deadline && now()->gt($workshop->submission_deadline->endOfDay())) {
            return back()->withErrors(['submission' => 'The submission deadline has passed.']);
        }

        $rules = ['notes' => 'nullable|string|max:2000'];

        switch ($workshop->submission_type) {
            case 'github_url':
                $rules['github_url'] = ['required', 'url', 'regex:#^https?://(www\.)?github\.com/#i'];
                break;
            case 'zip':
                $rules['file'] = 'required|file|mimes:zip|max:20480';
                break;
            case 'pdf':
                $rules['file'] = 'required|file|mimes:pdf|max:10240';
                break;
            default:
                $rules['file'] = 'required|file|max:20480';
        }

        $data = $request->validate($rules);

        $existing = $registration->submission;
        $payload  = [
            'workshop_id'    => $workshop->id,
            'notes'          => $data['notes'] ?? null,
            'status'         => 'submitted',
            'score'          => null,
            'mentor_remarks' => null,
            'reviewed_at'    => null,
        ];

        if ($workshop->submission_type === 'github_url') {
            $payload['github_url'] = $data['github_url'];
        } else {
            if ($existing?->file_path) {
                Storage::disk('public')->delete($existing->file_path);
            }
            $payload['file_path'] = $request->file('file')->store('workshops/submissions', 'public');
        }

        $registration->submission()->updateOrCreate(['registration_id' => $registration->id], $payload);

        return back()->with('success', 'Your work has been submitted.');
    }

    public function feedback(Request $request, Workshop $workshop)
    {
        $registration = $this->registrationFor($workshop);
        abort_unless($registration, 403);

        if (! $workshop->isFinished()) {
            return back()->withErrors(['feedback' => 'Feedback opens after the workshop ends.']);
        }

        $data = $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'comments' => 'nullable|string|max:2000',
        ]);

        WorkshopFeedback::updateOrCreate(
            ['workshop_id' => $workshop->id, 'member_id' => $this->member()->id],
            $data
        );

        return back()->with('success', 'Thanks for your feedback.');
    }

    /**
     * Participant asks the mentor a question (form in shared/workshops/_qa.blade.php).
     * Route: {routePrefix}.questions.store
     */
    public function askQuestion(Request $request, Workshop $workshop)
    {
        $this->ensureVisible($workshop);

        // Only registered participants can ask
        $registration = $this->registrationFor($workshop);
        abort_unless($registration, 403);

        if (! $workshop->allow_qa) {
            return back()->withErrors(['question' => 'Questions are turned off for this workshop.']);
        }

        $data = $request->validate([
            'question' => 'required|string|max:1000',
        ]);

        $workshop->questions()->create([
            'member_id' => $this->member()->id,
            'question'  => $data['question'],
        ]);

        return back()->with('success', 'Your question was sent to the mentor.');
    }

    public function certificate(Workshop $workshop)
    {
        $registration = $this->registrationFor($workshop);

        abort_unless(
            $registration && $workshop->certificate_available && $registration->certificate_issued_at,
            403,
            'Certificate is not available for this workshop.'
        );

        return view('shared.workshops.certificate', [
            'workshop'     => $workshop->load('mentor'),
            'registration' => $registration,
            'member'       => $this->member(),
        ]);
    }

    // ---------------------------------------------------------------

    private function registrationFor(Workshop $workshop): ?WorkshopRegistration
    {
        return WorkshopRegistration::with('submission')
            ->where('workshop_id', $workshop->id)
            ->where('member_id', $this->member()->id)
            ->first();
    }

    private function ensureVisible(Workshop $workshop): void
    {
        $target = $this->audience() === 'student' ? 'students' : 'employees';

        abort_unless(
            in_array($workshop->target_audience, [$target, 'both'], true) && $workshop->status !== 'cancelled',
            404
        );
    }
}