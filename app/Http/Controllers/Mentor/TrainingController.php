<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Training;
use App\Models\TrainingModule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class TrainingController extends Controller
{
    /**
     * List all trainings created by the logged-in mentor.
     */
    public function index(Request $request)
    {
        $mentor = auth()->user();

        $activeStatus = $request->get('status');
        $search       = $request->get('q');

        $trainings = $mentor->trainings()
            ->withCount('sessions')
            ->when($activeStatus, fn ($q) => $q->where('status', $activeStatus))
            ->when($search, fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(3)
            ->withQueryString();

        // One grouped query instead of several COUNT queries
        $counts = $mentor->trainings()
            ->selectRaw('status, count(*) as c')
            ->groupBy('status')
            ->pluck('c', 'status');

        $stats = [
            'total'     => (int) $counts->sum(),
            'draft'     => (int) ($counts[Training::STATUS_DRAFT] ?? 0),
            'published' => (int) ($counts[Training::STATUS_PUBLISHED] ?? 0),
            // Approval flow removed: kept at 0 so older view code does not break.
            'pending'   => 0,
            'approved'  => 0,
            'rejected'  => 0,
        ];

        $recent = $mentor->trainings()->latest()->take(4)->get();

        return view('mentor.trainings.index', compact(
            'trainings', 'stats', 'activeStatus', 'search', 'recent'
        ));
    }

    public function create()
    {
        $training = new Training();
        return view('mentor.trainings.create', compact('training'));
    }

    /**
     * AJAX: upload a single session video or PDF as soon as it is chosen.
     * Returns the stored path, which the form keeps in a hidden input.
     */
    public function uploadFile(Request $request)
    {
        $request->validate(['type' => 'required|in:video,pdf']);

        if ($request->input('type') === 'video') {
            $request->validate([
                'file' => 'required|file|mimetypes:video/mp4,video/webm,video/quicktime|max:512000',
            ]);
            $dir = 'trainings/videos';
        } else {
            $request->validate([
                'file' => 'required|file|mimes:pdf|max:10240',
            ]);
            $dir = 'trainings/session-pdfs';
        }

        $file = $request->file('file');
        $path = $file->store($dir, 'public');

        return response()->json([
            'path' => $path,
            'name' => $file->getClientOriginalName(),
        ]);
    }

    /**
     * Store a new training.
     * $request->input('action') = 'draft' | 'submit'  (submit = publish immediately)
     */
    public function store(Request $request)
    {
        $data = $this->validateTraining($request);

        $isSubmit = $request->input('action') === 'submit';

        $data['mentor_id'] = Auth::id();
        $data['status']    = $isSubmit ? Training::STATUS_PUBLISHED : Training::STATUS_DRAFT;

        if ($isSubmit) {
            $data['submitted_at'] = now();
            $data['published_at'] = now();
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = \App\Services\ImageOptimizer::storeOptimized($request->file('thumbnail'), 'trainings/thumbnails', 'public');
        }

        DB::transaction(function () use ($data, $request) {
            $training = Training::create($data);
            $this->syncAll($training, $request);
        });

        $message = $isSubmit
            ? 'Training published successfully.'
            : 'Training saved as draft.';

        return redirect()->route('mentor.trainings.index')->with('success', $message);
    }

    public function show(Training $training)
    {
        $this->authorizeOwner($training);
        $training->load(['outcomes', 'requirements', 'modules.sessions', 'resources']);

        return view('mentor.trainings.show', compact('training'));
    }

    /**
     * Manage page: learner progress, performance KPIs, session completion, resources.
     */
    public function manage(Request $request, Training $training)
    {
        $this->authorizeOwner($training);

        $training->load(['modules.sessions', 'resources']);

        $role = $request->get('role');

        // --- Learners (paginated, optional role filter) ---
        $learners = $training->enrollments()
            ->with(['user', 'certificate'])
            ->when($role, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('role', $role)))
            ->latest()
            ->paginate(4)
            ->withQueryString();

        // --- Performance KPIs ---
        $total     = $training->enrollments()->count();
        $completed = $training->enrollments()->where('status', 'completed')->count();

        $performance = [
            'learners'        => $total,
            'completion_rate' => $total ? (int) round($completed / $total * 100) : 0,
            'avg_progress'    => (int) round((float) $training->enrollments()->avg('progress')),
            'avg_rating'      => round((float) $training->reviews()->avg('rating'), 1),
            'reviews'         => $training->reviews()->count(),
            'certificates'    => $training->enrollments()->whereHas('certificate')->count(),
        ];

        // --- Session stats ---
        $sessionIds    = $training->modules->flatMap->sessions->pluck('id');
        $totalSessions = $sessionIds->count();

        // The session_progress table does not exist yet, so fall back to empty
        // results (shows 0) until the learner-side tracking is built.
        $hasProgress = Schema::hasTable('session_progress');

        // sessions done per enrollment (only for learners on this page)
        $doneCounts = $hasProgress
            ? DB::table('session_progress')
                ->whereIn('enrollment_id', $learners->pluck('id'))
                ->whereIn('session_id', $sessionIds)
                ->where('completed', true)
                ->select('enrollment_id', DB::raw('count(*) as c'))
                ->groupBy('enrollment_id')
                ->pluck('c', 'enrollment_id')
            : collect();

        // learners who completed each session (all learners)
        $sessionCompletion = $hasProgress
            ? DB::table('session_progress')
                ->whereIn('session_id', $sessionIds)
                ->where('completed', true)
                ->select('session_id', DB::raw('count(*) as c'))
                ->groupBy('session_id')
                ->pluck('c', 'session_id')
            : collect();

        return view('mentor.trainings.manage', compact(
            'training', 'performance', 'role', 'learners',
            'doneCounts', 'totalSessions', 'sessionCompletion'
        ));
    }

    /**
     * Add a resource (file or link) from the manage page.
     */
    public function storeResource(Request $request, Training $training)
    {
        $this->authorizeOwner($training);

        $request->validate([
            'title'        => 'required|string|max:255',
            'type'         => 'required|in:pdf,document,source_code,link',
            'visibility'   => 'nullable|in:enrolled,all',
            'file'         => 'required_unless:type,link|nullable|file|mimes:pdf,doc,docx,zip|max:20480',
            'external_url' => 'required_if:type,link|nullable|url|max:500',
        ]);

        $type = $request->input('type');
        $row  = [
            'title' => $request->input('title'),
            'type'  => $type,
        ];

        if ($type === 'link') {
            // Keep the URL in external_url if that column exists, otherwise in file_path
            $column       = Schema::hasColumn('training_resources', 'external_url') ? 'external_url' : 'file_path';
            $row[$column] = $request->input('external_url');
        } else {
            $row['file_path'] = $request->file('file')->store('trainings/resources', 'public');
        }

        if (Schema::hasColumn('training_resources', 'visibility')) {
            $row['visibility'] = $request->input('visibility', 'enrolled');
        }

        $resource = $training->resources()->make();
        $resource->forceFill($row)->save();

        return back()->with('success', 'Resource added.');
    }

    /**
     * Remove a single resource from the manage page.
     */
    public function destroyResource(Training $training, $resourceId)
    {
        $this->authorizeOwner($training);

        $resource = $training->resources()->findOrFail($resourceId);

        if ($resource->file_path && $resource->type !== 'link') {
            Storage::disk('public')->delete($resource->file_path);
        }

        $resource->delete();

        return back()->with('success', 'Resource removed.');
    }

    public function edit(Training $training)
    {
        $this->authorizeOwner($training);

        $training->load(['outcomes', 'requirements', 'modules.sessions', 'resources']);

        return view('mentor.trainings.edit', compact('training'));
    }

    public function update(Request $request, Training $training)
    {
        $this->authorizeOwner($training);

        $data = $this->validateTraining($request);

        $isSubmit = $request->input('action') === 'submit';

        if ($isSubmit) {
            // Submit = publish. Keep the original published_at on re-submits.
            $data['status']           = Training::STATUS_PUBLISHED;
            $data['submitted_at']     = now();
            $data['rejection_reason'] = null;

            if (blank($training->published_at)) {
                $data['published_at'] = now();
            }
        } elseif ($training->status === Training::STATUS_DRAFT) {
            $data['status'] = Training::STATUS_DRAFT;
        }
        // Already published: "Save as draft" does not unpublish it; status is kept.

        if ($request->hasFile('thumbnail')) {
            if ($training->thumbnail) {
                \App\Services\ImageOptimizer::deletePublicFile($training->thumbnail);
            }
            $data['thumbnail'] = \App\Services\ImageOptimizer::storeOptimized($request->file('thumbnail'), 'trainings/thumbnails', 'public');
        }

        DB::transaction(function () use ($training, $data, $request) {
            $training->update($data);
            $this->syncAll($training, $request);
        });

        $message = $isSubmit
            ? 'Training updated and published.'
            : 'Training updated.';

        return redirect()->route('mentor.trainings.index')->with('success', $message);
    }

    /**
     * Publish a draft straight from the list menu.
     */
    public function submit(Training $training)
    {
        $this->authorizeOwner($training);

        if ($training->status === Training::STATUS_PUBLISHED) {
            return back()->with('error', 'This training is already published.');
        }

        $training->update([
            'status'           => Training::STATUS_PUBLISHED,
            'submitted_at'     => now(),
            'published_at'     => $training->published_at ?? now(),
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'Training published successfully.');
    }

    public function destroy(Training $training)
    {
        $this->authorizeOwner($training);

        $training->load(['modules.sessions', 'resources']);

        // Clean up files on disk
        $paths = [$training->thumbnail];
        foreach ($training->modules as $module) {
            foreach ($module->sessions as $session) {
                $paths[] = $session->video_path;
                $paths[] = $session->pdf_path;
            }
        }
        foreach ($training->resources as $resource) {
            $paths[] = $resource->file_path;
        }

        $training->delete();
        $this->deleteFiles($paths);

        return redirect()->route('mentor.trainings.index')->with('success', 'Training deleted.');
    }

    /* ---------------------------------------------------------------- */
    /*  Helpers                                                          */
    /* ---------------------------------------------------------------- */

    protected function authorizeOwner(Training $training): void
    {
        abort_unless($training->mentor_id === Auth::id(), 403);
    }

    protected function validateTraining(Request $request): array
    {
        return $request->validate([
            // 1. Basic Information
            'title'                  => 'required|string|max:150',
            'short_description'      => 'required|string|max:250',
            'full_description'       => 'required|string|max:5000',
            'category'               => 'required|string|max:100',
            'technology'             => 'required|string|max:150',
            'skill_tags'             => 'nullable|string|max:500',
            'target_audience'        => 'nullable|string|max:150',
            'mode'                   => 'required|string|max:50',
            'level'                  => 'required|in:beginner,intermediate,advanced',
            'training_type'          => 'required|in:recorded,live,hybrid',
            'thumbnail'              => 'nullable|image|max:2048',

            // 2. Training Details
            'duration'               => 'nullable|string|max:100',
            'total_sessions'         => 'nullable|integer|min:1',
            'session_duration'       => 'nullable|string|max:100',
            'start_date'             => 'nullable|date',
            'end_date'               => 'nullable|date|after_or_equal:start_date',
            'registration_deadline'  => 'nullable|date',
            'timezone'               => 'nullable|string|max:100',
            'max_participants'       => 'nullable|integer|min:1',
            'language'               => 'required|string|max:100',

            // Learning outcomes and prerequisites
            'outcomes'               => 'nullable|array',
            'outcomes.*'             => 'nullable|string|max:300',
            'requirements'           => 'nullable|array',
            'requirements.*'         => 'nullable|string|max:300',
            'required_software'      => 'nullable|string|max:150',
            'required_tools'         => 'nullable|string|max:150',
            'prior_knowledge'        => 'nullable|string|max:300',
            'equipment_needed'       => 'nullable|string|max:150',
            'preparation_instructions' => 'nullable|string|max:2000',

            // 7. Live Training Details
            'platform'               => 'nullable|string|max:100',
            'meeting_link'           => 'nullable|url|max:500',
            'schedule'               => 'nullable|string|max:255',

            // 8. Certificate
            'certificate_enabled'    => 'nullable|boolean',
            'certificate_min_progress' => 'nullable|integer|min:1|max:100',

            // Curriculum
            'modules'                                => 'nullable|array',
            'modules.*.title'                        => 'nullable|string|max:150',
            'modules.*.objectives'                   => 'nullable|string|max:1000',
            'modules.*.sessions'                     => 'nullable|array',
            'modules.*.sessions.*.title'             => 'nullable|string|max:150',
            'modules.*.sessions.*.description'       => 'nullable|string|max:1000',
            'modules.*.sessions.*.duration_minutes'  => 'nullable|integer|min:1|max:1440',
            'modules.*.sessions.*.scheduled_at'      => 'nullable|date',
            'modules.*.sessions.*.meeting_link'      => 'nullable|url|max:500',
            'modules.*.sessions.*.existing_video'    => 'nullable|string|max:255',
            'modules.*.sessions.*.existing_pdf'      => 'nullable|string|max:255',

            // Existing and newly-added resources
            'existing_resources'                     => 'nullable|array',
            'existing_resources.*.title'             => 'nullable|string|max:150',
            'new_resources'                          => 'nullable|array',
            'new_resources.*.title'                  => 'nullable|string|max:150',
            'new_resources.*.type'                   => 'nullable|in:pdf,document,source_code,link',
            'new_resources.*.visibility'             => 'nullable|in:enrolled,all',
            'new_resources.*.external_url'           => 'nullable|url|max:500',
            'new_resources.*.file'                   => 'nullable|file|mimes:pdf,doc,docx,zip|max:20480',
            'resources'                              => 'nullable|array',
            'resources.*'                            => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'remove_resources'                       => 'nullable|array',
            'remove_resources.*'                     => 'integer',
        ]);
    }

    protected function syncAll(Training $training, Request $request): void
    {
        $this->syncOutcomes($training, $request->input('outcomes', []));
        $this->syncRequirements($training, $request->input('requirements', []));
        $this->syncCurriculum($training, $request->input('modules', []));
        $this->syncResources($training, $request);
    }

    protected function syncOutcomes(Training $training, array $outcomes): void
    {
        $training->outcomes()->delete();

        $now  = now();
        $rows = collect(array_values(array_filter($outcomes)))
            ->map(fn ($o, $i) => [
                'training_id' => $training->id,
                'outcome'     => $o,
                'order'       => $i,
                'created_at'  => $now,
                'updated_at'  => $now,
            ])->all();

        if ($rows) {
            $training->outcomes()->insert($rows);
        }
    }

    protected function syncRequirements(Training $training, array $requirements): void
    {
        $training->requirements()->delete();

        $now  = now();
        $rows = collect(array_values(array_filter($requirements)))
            ->map(fn ($r, $i) => [
                'training_id' => $training->id,
                'requirement' => $r,
                'order'       => $i,
                'created_at'  => $now,
                'updated_at'  => $now,
            ])->all();

        if ($rows) {
            $training->requirements()->insert($rows);
        }
    }

    /**
     * Videos / PDFs are already uploaded via AJAX; each session just sends
     * the stored path in existing_video / existing_pdf.
     */
    protected function syncCurriculum(Training $training, array $modules): void
    {
        // Remember old files so we can delete the ones no longer used
        $oldPaths = [];
        foreach ($training->modules()->with('sessions')->get() as $m) {
            foreach ($m->sessions as $s) {
                $oldPaths[] = $s->video_path;
                $oldPaths[] = $s->pdf_path;
            }
        }

        // wipe old curriculum (cascade deletes sessions)
        $training->modules()->delete();

        $keptPaths = [];

        foreach ($modules as $mi => $moduleData) {
            if (empty($moduleData['title'])) {
                continue;
            }

            /** @var TrainingModule $module */
            $module = $training->modules()->create([
                'title' => $moduleData['title'],
                'order' => $mi,
            ]);

            foreach (($moduleData['sessions'] ?? []) as $si => $sessionData) {
                if (empty($sessionData['title'])) {
                    continue;
                }

                $videoPath = $this->safePath($sessionData['existing_video'] ?? null, 'trainings/videos/');
                $pdfPath   = $this->safePath($sessionData['existing_pdf'] ?? null, 'trainings/session-pdfs/');

                $keptPaths[] = $videoPath;
                $keptPaths[] = $pdfPath;

                $module->sessions()->create([
                    'title'       => $sessionData['title'],
                    'description' => $sessionData['description'] ?? null,
                    'video_path'  => $videoPath,
                    'pdf_path'    => $pdfPath,
                    'order'       => $si,
                ]);
            }
        }

        // Delete orphaned files (old paths that are not kept anymore)
        $this->deleteFiles(array_diff(array_filter($oldPaths), array_filter($keptPaths)));
    }

    protected function syncResources(Training $training, Request $request): void
    {
        // Remove ticked resources
        $removeIds = $request->input('remove_resources', []);
        if ($removeIds) {
            $toRemove = $training->resources()->whereIn('id', $removeIds)->get();
            $this->deleteFiles($toRemove->pluck('file_path')->all());
            $training->resources()->whereIn('id', $toRemove->pluck('id'))->delete();
        }

        if (!$request->hasFile('resources')) {
            return;
        }

        foreach ($request->file('resources') as $file) {
            $path = $file->store('trainings/resources', 'public');
            $ext  = strtolower($file->getClientOriginalExtension());

            $training->resources()->create([
                'title'     => $file->getClientOriginalName(),
                'file_path' => $path,
                'type'      => $ext === 'pdf' ? 'pdf' : 'document',
            ]);
        }
    }

    /**
     * Only accept paths inside our own upload folders (blocks path tampering).
     */
    protected function safePath(?string $path, string $prefix): ?string
    {
        if (!$path || str_contains($path, '..') || !str_starts_with($path, $prefix)) {
            return null;
        }
        return $path;
    }

    protected function deleteFiles(iterable $paths): void
    {
        $paths = collect($paths)->filter()->unique()->values()->all();
        if ($paths) {
            Storage::disk('public')->delete($paths);
        }
    }
}