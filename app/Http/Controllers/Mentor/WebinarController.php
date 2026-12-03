<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Webinar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class WebinarController extends Controller
{
    private const PLATFORMS = [
        'Google Meet',
        'Zoom',
        'Microsoft Teams',
        'Other Online Platform',
    ];

    private const LANGUAGES = [
        'English',
        'Malayalam',
        'Hindi',
        'Tamil',
        'Telugu',
        'Kannada',
        'Other',
    ];

    /** Who a webinar can be shown to. Stored in webinars.target_audience. */
    public const AUDIENCES = ['Employee', 'Student'];

    /** Statuses that can no longer be edited by the mentor. */
    private const LOCKED_STATUSES = ['cancelled'];

    public const CATEGORIES = [
        'Web Development',
        'Python Programming',
        'Artificial Intelligence',
        'Data Analytics',
        'Cloud Computing',
        'Cybersecurity',
        'Career Guidance',
        'Resume & Interview Preparation',
        'Entrepreneurship',
        'Leadership Skills',
        'Startup & Innovation',
    ];

    /* ------------------------------------------------------------------ */
    /* Listing                                                            */
    /* ------------------------------------------------------------------ */

    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('q');
        $view = $request->query('view') === 'completed' ? 'completed' : 'live';

        $query = Webinar::where('mentor_id', Auth::id())
            ->withCount([
                'registrations',
                'registrations as attended_count' => fn ($q) =>
                    $q->where('attendance_status', 'attended'),
            ])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, fn ($q) => $q->where('title', 'like', "%{$search}%"));

        if ($view === 'completed') {
            $query->ended()
                ->orderByDesc('scheduled_date')
                ->orderByDesc('scheduled_time');
        } else {
            $query->notEnded()
                ->orderByRaw('scheduled_date IS NULL')
                ->orderBy('scheduled_date')
                ->orderBy('scheduled_time');
        }

        $webinars = $query->paginate(4)->withQueryString();

        return view('mentor.webinars.index', [
            'webinars' => $webinars,
            'stats' => $this->stats(),
            'upcoming' => $this->upcoming(),
            'activeStatus' => $status,
            'search' => $search,
            'view' => $view,
        ]);
    }

    /* ------------------------------------------------------------------ */
    /* Create                                                             */
    /* ------------------------------------------------------------------ */

    public function create()
    {
        return view('mentor.webinars.create', $this->formData());
    }

    /** Save as Draft OR Publish immediately. */
    public function store(Request $request)
    {
        $isDraft = $request->input('action') === 'draft';

        $data = $request->validate($this->rules($isDraft));

        $webinar = new Webinar([
            'mentor_id' => Auth::id(),
            'type' => 'webinar',
        ]);

        $this->fill($webinar, $request, $data);

        if ($isDraft) {
            $webinar->status = 'draft';
        } else {
            $webinar->status = 'published';
            $webinar->registration_status = 'open';
        }

        $webinar->admin_remarks = null;
        $webinar->save();

        return redirect()->route('mentor.webinars.index')->with(
            'success',
            $isDraft
                ? 'Webinar saved as draft.'
                : 'Webinar published successfully.'
        );
    }

    /* ------------------------------------------------------------------ */
    /* Edit                                                               */
    /* ------------------------------------------------------------------ */

    public function edit(Webinar $webinar)
    {
        $this->authorizeWebinar($webinar);

        if ($message = $this->lockedReason($webinar)) {
            return redirect()->route('mentor.webinars.index')
                ->with('error', $message);
        }

        return view(
            'mentor.webinars.edit',
            $this->formData() + ['webinar' => $webinar]
        );
    }

    public function update(Request $request, Webinar $webinar)
    {
        $this->authorizeWebinar($webinar);

        if ($message = $this->lockedReason($webinar)) {
            return redirect()->route('mentor.webinars.index')
                ->with('error', $message);
        }

        $ended = $this->isEnded($webinar);
        $isDraft = $request->input('action') === 'draft';

        // An already-published webinar cannot go back to draft.
        if ($isDraft && $webinar->status !== 'draft') {
            $isDraft = false;
        }

        $data = $request->validate($this->rules($isDraft, $ended));

        $this->fill($webinar, $request, $data);

        if ($ended) {
            // Ended webinar: keep its status as it is.
            $webinar->save();

            return redirect()
                ->route('mentor.webinars.index', ['view' => 'completed'])
                ->with('success', 'Webinar updated.');
        }

        if ($isDraft) {
            $webinar->status = 'draft';
        } else {
            $wasPublished = $webinar->status === 'published';

            $webinar->status = 'published';

            // Do not reopen registration if the mentor previously closed it.
            if (! $wasPublished || blank($webinar->registration_status)) {
                $webinar->registration_status = 'open';
            }
        }

        $webinar->admin_remarks = null;
        $webinar->save();

        return redirect()->route('mentor.webinars.index')->with(
            'success',
            $isDraft
                ? 'Draft updated.'
                : 'Webinar updated and published.'
        );
    }

    /** Mentor adds or changes the meeting link at any time. */
    public function updateMeetingLink(Request $request, Webinar $webinar)
    {
        $this->authorizeWebinar($webinar);

        $data = $request->validate([
            'meeting_link' => ['required', 'url', 'max:500'],
        ]);

        $webinar->update([
            'meeting_link' => $data['meeting_link'],
        ]);

        return back()->with(
            'success',
            'Meeting link saved. Only registered participants can see it.'
        );
    }

    public function destroy(Webinar $webinar)
    {
        $this->authorizeWebinar($webinar);

        foreach (['banner', 'speaker_photo'] as $file) {
            if ($webinar->{$file}) {
                Storage::disk('public')->delete($webinar->{$file});
            }
        }

        $webinar->delete();

        return back()->with('success', 'Webinar deleted successfully.');
    }

    /* ------------------------------------------------------------------ */
    /* Internals                                                          */
    /* ------------------------------------------------------------------ */

    /**
     * Returns a user-facing reason when the webinar cannot be edited,
     * or null when editing is allowed.
     */
    private function lockedReason(Webinar $webinar): ?string
    {
        if (in_array($webinar->status, self::LOCKED_STATUSES, true)) {
            return 'This webinar is ' . $webinar->status
                . ' and can no longer be edited. '
                . 'You can still update the meeting link.';
        }

        return null;
    }

    /** Ended / completed webinars can still be edited. */
    private function isEnded(Webinar $webinar): bool
    {
        return $webinar->status === 'completed' || $webinar->hasEnded();
    }

    private function rules(bool $draft, bool $ended = false): array
    {
        // Draft: only the title is mandatory. Publish: full specification.
        $req = $draft ? 'nullable' : 'required';

        return [
            // 01 Basic information
            'title' => ['required', 'string', 'max:255'],
            'category' => [$req, 'string', Rule::in(self::CATEGORIES)],
            'language' => ['nullable', 'string', Rule::in(self::LANGUAGES)],
            'description' => [$req, 'string', 'max:2000'],
            'learning_outcomes_raw' => [$req, 'string', 'max:2000'],
            'banner' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // 02 Speaker
            'speaker_is_mentor' => ['nullable', 'boolean'],
            'speaker_name' => ['nullable', 'string', 'max:255'],
            'speaker_designation' => ['nullable', 'string', 'max:255'],
            'speaker_company' => ['nullable', 'string', 'max:255'],
            'speaker_bio' => ['nullable', 'string', 'max:1500'],
            'speaker_photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // 03 Schedule & meeting
            'scheduled_date' => $ended
                ? [$req, 'date']
                : [$req, 'date', 'after_or_equal:today'],

            'scheduled_time' => [$req, 'date_format:H:i'],
            'end_time' => [$req, 'date_format:H:i', 'after:scheduled_time'],
            'timezone' => [$req, 'string', Rule::in(['Asia/Kolkata'])],
            'platform' => [$req, 'string', Rule::in(self::PLATFORMS)],
            'meeting_link' => ['nullable', 'url', 'max:500'],

            'registration_deadline' => $ended
                ? ['nullable', 'date', 'before_or_equal:scheduled_date']
                : [
                    'nullable',
                    'date',
                    'after_or_equal:today',
                    'before_or_equal:scheduled_date',
                ],

            'capacity' => ['nullable', 'integer', 'min:1', 'max:99999'],

            // 04 Audience & learning
            'target_audience' => [$req, 'array', 'min:1'],
            'target_audience.*' => ['string', Rule::in(self::AUDIENCES)],
            'prerequisites' => ['nullable', 'string', 'max:1000'],
            'materials_required' => ['nullable', 'string', 'max:1000'],

            // 05 Additional settings
            'qa_enabled' => ['nullable', 'boolean'],
            'recording_enabled' => ['nullable', 'boolean'],
            'certificate_enabled' => ['nullable', 'boolean'],
            'additional_instructions' => ['nullable', 'string', 'max:1000'],
        ] + ($draft ? [] : [
            // Speaker details are required unless the mentor is the speaker.
            'speaker_name' => [
                'required_without:speaker_is_mentor',
                'nullable',
                'string',
                'max:255',
            ],
            'speaker_designation' => [
                'required_without:speaker_is_mentor',
                'nullable',
                'string',
                'max:255',
            ],
        ]);
    }

    /** Copy validated input and uploads onto the model. */
    private function fill(Webinar $webinar, Request $request, array $data): void
    {
        $user = Auth::user();

        $webinar->title = $data['title'];
        $webinar->type = 'webinar';
        $webinar->category = $data['category'] ?? null;
        $webinar->language = $data['language'] ?? null;
        $webinar->description = $data['description'] ?? null;

        $webinar->learning_outcomes = $this->parseLines(
            $data['learning_outcomes_raw'] ?? null
        );

        $webinar->target_audience = array_values(
            $data['target_audience'] ?? []
        );

        $webinar->prerequisites = $data['prerequisites'] ?? null;
        $webinar->materials_required = $data['materials_required'] ?? null;

        /*
         * Speaker information:
         * If the mentor is the speaker, use the logged-in user's profile.
         * Submitted values are used as fallbacks when a profile field is empty.
         */
        $isMentorSpeaker = $request->boolean('speaker_is_mentor');

        $webinar->speaker_is_mentor = $isMentorSpeaker;

        if ($isMentorSpeaker) {
            $webinar->speaker_name = $user->name
                ?: ($data['speaker_name'] ?? null);

            $webinar->speaker_designation = filled(data_get($user, 'designation'))
                ? data_get($user, 'designation')
                : ($data['speaker_designation'] ?? null);

            $webinar->speaker_company = filled(data_get($user, 'company'))
                ? data_get($user, 'company')
                : ($data['speaker_company'] ?? null);

            $webinar->speaker_bio = filled(data_get($user, 'bio'))
                ? data_get($user, 'bio')
                : ($data['speaker_bio'] ?? null);
        } else {
            $webinar->speaker_name = $data['speaker_name'] ?? null;
            $webinar->speaker_designation = $data['speaker_designation'] ?? null;
            $webinar->speaker_company = $data['speaker_company'] ?? null;
            $webinar->speaker_bio = $data['speaker_bio'] ?? null;
        }

        // Schedule
        $webinar->scheduled_date = $data['scheduled_date'] ?? null;
        $webinar->scheduled_time = $data['scheduled_time'] ?? null;
        $webinar->end_time = $data['end_time'] ?? null;
        $webinar->timezone = $data['timezone'] ?? 'Asia/Kolkata';
        $webinar->platform = $data['platform'] ?? null;
        $webinar->registration_deadline = $data['registration_deadline'] ?? null;
        $webinar->capacity = $data['capacity'] ?? null;

        $webinar->duration = ($webinar->scheduled_time && $webinar->end_time)
            ? Webinar::formatDuration(
                $webinar->scheduled_time,
                $webinar->end_time
            )
            : null;

        // Meeting link: only overwrite when the field is submitted non-empty.
        if (filled($data['meeting_link'] ?? null)) {
            $webinar->meeting_link = $data['meeting_link'];
        }

        // Settings
        $webinar->qa_enabled = $request->boolean('qa_enabled');
        $webinar->recording_enabled = $request->boolean('recording_enabled');
        $webinar->certificate_enabled = $request->boolean('certificate_enabled');
        $webinar->additional_instructions =
            $data['additional_instructions'] ?? null;

        // Uploads
        foreach ([
            'banner' => 'webinars/banners',
            'speaker_photo' => 'webinars/speakers',
        ] as $field => $dir) {
            if ($request->hasFile($field)) {
                if ($webinar->{$field}) {
                    \App\Services\ImageOptimizer::deletePublicFile(
                        $webinar->{$field}
                    );
                }

                $webinar->{$field} =
                    \App\Services\ImageOptimizer::storeOptimized(
                        $request->file($field),
                        $dir,
                        'public'
                    );
            }
        }
    }

    private function formData(): array
    {
        return [
            'categories' => self::CATEGORIES,
            'platforms' => self::PLATFORMS,
            'languages' => self::LANGUAGES,
            'audiences' => self::AUDIENCES,
            'stats' => $this->stats(),
            'upcoming' => $this->upcoming(),
        ];
    }

    private function authorizeWebinar(Webinar $webinar): void
    {
        abort_unless($webinar->mentor_id === Auth::id(), 403);
    }

    /** Textarea (one item per line) -> clean array. */
    private function parseLines(?string $raw): array
    {
        if (! $raw) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n/', $raw))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    private function stats(): array
    {
        $base = Webinar::where('mentor_id', Auth::id());

        return [
            'total' => (clone $base)->count(),
            'draft' => (clone $base)->where('status', 'draft')->count(),
            'published' => (clone $base)->where('status', 'published')->count(),

            // Approval flow removed: keep older view code compatible.
            'approved' => 0,
            'pending' => 0,
            'rejected' => 0,
        ];
    }

    /** Next sessions that have not ended yet (soonest first). */
    private function upcoming()
    {
        return Webinar::where('mentor_id', Auth::id())
            ->whereNotNull('scheduled_date')
            ->notEnded()
            ->orderBy('scheduled_date')
            ->orderBy('scheduled_time')
            ->take(3)
            ->get();
    }
}
