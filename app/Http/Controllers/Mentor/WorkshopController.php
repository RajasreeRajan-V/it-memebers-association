<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Concerns\ResolvesMember;
use App\Http\Controllers\Controller;
use App\Models\Workshop;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WorkshopController extends Controller
{
    use ResolvesMember;

    public function index(Request $request)
    {
        $workshops = Workshop::where('mentor_id', $this->member()->id)
            ->withCount(['registrations', 'submissions'])
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->q . '%'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderByDesc('workshop_date')
            ->paginate(10)
            ->withQueryString();

        return view('mentor.workshops.index', compact('workshops'));
    }

    public function create()
    {
        return view('mentor.workshops.create', [
            'workshop'   => new Workshop(),
            'categories' => Workshop::CATEGORIES,
            'activities' => [],
        ]);
    }

    public function store(Request $request)
    {
        $data       = $this->validated($request);
        $activities = $data['activities'];
        unset($data['activities']);

        DB::transaction(function () use ($request, $data, $activities) {
            $data['mentor_id']        = $this->member()->id;
            $data['slug']             = Str::slug($data['title']) . '-' . Str::lower(Str::random(6));
            $data['status']           = 'published'; // no admin approval
            $data['duration_minutes'] = $this->minutes($data['start_time'], $data['end_time']);

            if ($request->hasFile('banner_image')) {
                $data['banner_image'] = \App\Services\ImageOptimizer::storeOptimized($request->file('banner_image'), 'workshops/banners', 'public');
            }

            $workshop = Workshop::create($data);
            $this->syncActivities($workshop, $activities);
        });

        return redirect()->route('mentor.workshops.index')
            ->with('success', 'Workshop published successfully.');
    }

    public function show(Workshop $workshop)
    {
        $this->authorizeOwner($workshop);

        $workshop->load(['activities', 'resources'])->loadCount(['registrations', 'submissions']);

        return view('mentor.workshops.show', compact('workshop'));
    }

    public function edit(Workshop $workshop)
    {
        $this->authorizeOwner($workshop);

        return view('mentor.workshops.create', [
            'workshop'   => $workshop,
            'categories' => Workshop::CATEGORIES,
            'activities' => $workshop->activities->toArray(),
        ]);
    }

    public function update(Request $request, Workshop $workshop)
    {
        $this->authorizeOwner($workshop);

        $data       = $this->validated($request);
        $activities = $data['activities'];
        unset($data['activities']);

        DB::transaction(function () use ($request, $workshop, $data, $activities) {
            $data['duration_minutes'] = $this->minutes($data['start_time'], $data['end_time']);

            if ($request->hasFile('banner_image')) {
                if ($workshop->banner_image) {
                    \App\Services\ImageOptimizer::deletePublicFile($workshop->banner_image);
                }
                $data['banner_image'] = \App\Services\ImageOptimizer::storeOptimized($request->file('banner_image'), 'workshops/banners', 'public');
            }

            $workshop->update($data);
            $this->syncActivities($workshop, $activities);
        });

        return redirect()->route('mentor.workshops.show', $workshop)
            ->with('success', 'Workshop updated.');
    }

    public function destroy(Workshop $workshop)
{
    $this->authorizeOwner($workshop);

    $workshop->load('resources');

    DB::transaction(function () use ($workshop) {
        // Remove uploaded resource files from storage
        foreach ($workshop->resources as $r) {
            if ($r->type === 'file' && $r->file_path) {
                Storage::disk('public')->delete($r->file_path);
            }
        }

        // Remove the banner image
        if ($workshop->banner_image) {
            \App\Services\ImageOptimizer::deletePublicFile($workshop->banner_image);
        }

        // Remove child rows first so foreign keys can't block the delete
        $workshop->resources()->delete();
        $workshop->activities()->delete();
        $workshop->registrations()->delete();
        $workshop->submissions()->delete();

        $workshop->delete();
    });

    return redirect()->route('mentor.workshops.index')
        ->with('success', 'Workshop deleted.');
}

    public function updateMeetingLink(Request $request, Workshop $workshop)
    {
        $this->authorizeOwner($workshop);

        $workshop->update($request->validate([
            'platform'     => 'nullable|string|max:100',
            'meeting_link' => 'required|url|max:500',
        ]));

        return back()->with('success', 'Meeting link saved.');
    }

    public function markCompleted(Workshop $workshop)
    {
        $this->authorizeOwner($workshop);
        $workshop->update(['status' => 'completed']);

        return back()->with('success', 'Workshop marked as completed.');
    }

    // ---------------------------------------------------------------

    private function authorizeOwner(Workshop $workshop): void
    {
        abort_unless((int) $workshop->mentor_id === (int) $this->member()->id, 403);
    }

    private function minutes(string $start, string $end): int
    {
        return max(0, Carbon::parse($start)->diffInMinutes(Carbon::parse($end), false));
    }

    private function syncActivities(Workshop $workshop, array $activities): void
    {
        $workshop->activities()->delete();

        foreach (array_values($activities) as $i => $a) {
            $workshop->activities()->create([
                'sort_order'          => $i + 1,
                'title'               => $a['title'],
                'description'         => $a['description'],
                'instructions'        => $a['instructions'],
                'required_tools'      => $a['required_tools'] ?? null,
                'expected_output'     => $a['expected_output'] ?? null,
                'duration_minutes'    => $a['duration_minutes'] ?? null,
                'reference_materials' => $a['reference_materials'] ?? null,
            ]);
        }
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            // 01 Basic information
            'title'             => 'required|string|max:200',
            'category'          => 'required|string|in:' . implode(',', Workshop::CATEGORIES),
            'short_description' => 'required|string|max:300',
            'description'       => 'required|string',
            'banner_image'      => 'nullable|image|max:4096',
            'learning_outcomes' => 'required|string',
            'target_audience'   => 'required|in:students,employees,both',
            'language'          => 'nullable|string|max:60',

            // 02 Activities (at least one)
            'activities'                       => 'required|array|min:1',
            'activities.*.title'               => 'required|string|max:200',
            'activities.*.description'         => 'required|string',
            'activities.*.instructions'        => 'required|string',
            'activities.*.required_tools'      => 'nullable|string|max:255',
            'activities.*.expected_output'     => 'nullable|string',
            'activities.*.duration_minutes'    => 'nullable|integer|min:1|max:1440',
            'activities.*.reference_materials' => 'nullable|string',

            // 03 Schedule & location
            'workshop_date'         => 'required|date|after_or_equal:today',
            'start_time'            => 'required|date_format:H:i',
            'end_time'              => 'required|date_format:H:i|after:start_time',
            'mode'                  => 'required|in:online,offline,hybrid',
            'platform'              => 'nullable|required_if:mode,online,hybrid|string|max:100',
            'meeting_link'          => 'nullable|url|max:500',
            'venue'                 => 'nullable|required_if:mode,offline,hybrid|string|max:500',
            'registration_deadline' => 'nullable|date|before_or_equal:workshop_date',
            'max_participants'      => 'required|integer|min:1|max:10000',

            // 04 Participant requirements
            'prerequisites'            => 'nullable|string',
            'required_skills'          => 'nullable|string',
            'required_software'        => 'nullable|string',
            'equipment'                => 'nullable|string',
            'preparation_instructions' => 'nullable|string',

            // 05 Submission & evaluation
            'submission_required' => 'required|boolean',
            'submission_type'     => 'nullable|required_if:submission_required,1|in:file,zip,pdf,github_url',
            'submission_deadline' => 'nullable|required_if:submission_required,1|date',
            'mentor_evaluation'   => 'nullable|boolean',

            // 06 Additional settings
            'certificate_available'   => 'required|boolean',
            'recording_available'     => 'required|boolean',
            'additional_instructions' => 'nullable|string',
            'allow_qa'                => 'nullable|boolean',
        ]);

        // Fields that only apply to some modes / settings are cleared
        if ($data['mode'] === 'online')  { $data['venue'] = null; }
        if ($data['mode'] === 'offline') { $data['platform'] = null; $data['meeting_link'] = null; }

        if (! (bool) $data['submission_required']) {
            $data['submission_type']     = null;
            $data['submission_deadline'] = null;
            $data['mentor_evaluation']   = false;
        }

        $data['mentor_evaluation'] = (bool) ($data['mentor_evaluation'] ?? false);
        $data['allow_qa']          = (bool) ($data['allow_qa'] ?? false);

        return $data;
    }
}