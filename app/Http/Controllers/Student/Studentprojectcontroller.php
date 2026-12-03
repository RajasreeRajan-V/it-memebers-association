<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\StudentSavedJob;
use App\Models\StudentProjectApplication;
use App\Models\StudentArchivedProject;
use Illuminate\Support\Facades\Storage;
use App\Models\StudentRegistration;

class Studentprojectcontroller extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
 
        $query = Project::query()
            ->with('employer.employerRegistration')
            ->withCount([
                'studentApplications as applications_count',
                'studentApplications as accepted_count' => fn ($q) => $q->where('status', 'accepted'),
            ])
            ->whereJsonContains('visibility', 'student')
            ->whereIn('status', ['active', 'in_progress']);
 
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('skills', 'like', "%{$q}%")
                    ->orWhereHas('employer.employerRegistration', fn ($e) =>
                        $e->where('company_name', 'like', "%{$q}%"));
            });
        }
 
        if ($request->filled('location')) {
            $loc = $request->location;
            $query->where(function ($sub) use ($loc) {
                $sub->where('city', 'like', "%{$loc}%")
                    ->orWhere('state', 'like', "%{$loc}%")
                    ->orWhere('country', 'like', "%{$loc}%");
            });
        }
 
        foreach (['project_type', 'work_mode', 'experience_level'] as $field) {
            if ($request->filled($field)) {
                $query->where($field, $request->input($field));
            }
        }
 
        if ($request->filled('duration')) {
            $query->where('duration', 'like', '%' . str_replace('_', ' ', $request->duration) . '%');
        }
 
        match ($request->query('sort', 'newest')) {
            'oldest'        => $query->oldest(),
            'deadline_soon' => $query->whereNotNull('deadline')->orderBy('deadline'),
            default         => $query->latest(),
        };
 
        $projects = $query->paginate(10)->withQueryString();
 
        // NOTE: adjust column names to match your tables
       $appliedProjectIds = StudentProjectApplication::where('user_id', $userId)
            ->pluck('project_id')->all();
        $savedProjectIds   = StudentSavedJob::where('user_id', $userId)->pluck('project_id')->all();
        $student           = Auth::user();
        
        $archivedProjectIds = StudentArchivedProject::where('user_id', $userId)->pluck('project_id')->all();
        
        $inProgressProjectIds = $this->inProgressProjectIds();
        $contractUrls = $this->contractUrls();
        $contractMeta = $this->contractMeta();
        
       $studentResume = $this->studentResume();
        
        $hiredProjectIds = $this->hiredProjectIds();
        
        return view('students.freelancer.index', compact(
            'projects', 'appliedProjectIds', 'savedProjectIds',
            'archivedProjectIds', 'inProgressProjectIds', 'hiredProjectIds', 'student',
            'contractUrls', 'contractMeta', 'studentResume'
        ));
    }
 
 private function studentResume(): ?string
{
    return StudentRegistration::where('user_id', Auth::id())->value('resume');
}
    /**
     * Student submits an application (proposal) for a project.
     */
    public function apply(Request $request)
    {
        $data = $request->validate([
            'project_id'   => ['required', 'exists:projects,id'],
            'cover_letter' => ['required', 'string', 'min:50', 'max:3000'],
            'resume'       => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'github'       => ['nullable', 'url', 'max:255'],
            'linkedin'     => ['nullable', 'url', 'max:255'],
            'availability' => ['required', 'in:full_time,part_time,flexible'],
            'terms'        => ['accepted'],
        ]);
 
        $project = Project::findOrFail($data['project_id']);
 
        abort_unless(
            in_array('student', (array) $project->visibility, true)
                && in_array($project->status, ['active', 'in_progress'], true),
            403,
            'This project is not open to students.'
        );
 
        if ($project->isTeamFull()) {
            return back()->with('error', 'This project has already filled all its positions.');
        }
 
        if ($project->studentApplications()->where('user_id', Auth::id())->exists()) {
            return back()->with('error', 'You have already applied to this project.');
        }
 
        $resumePath = $request->file('resume')?->store('resumes', 'public')
             ?? $this->studentResume();

        if (!$resumePath) {
            return back()->with('error', 'Please upload a resume to apply.');
        }
 
        $project->studentApplications()->create([
            'user_id'      => Auth::id(),
            'cover_letter' => $data['cover_letter'],
            'resume'       => $resumePath,
            'github'       => $data['github'] ?? null,
            'linkedin'     => $data['linkedin'] ?? null,
            'availability' => $data['availability'],
            'status'       => 'pending',
        ]);
 
        return back()->with('success', 'Application submitted successfully.');
    }
    
private function listing(Request $request, $query, string $title, string $empty, string $mode)
{
    $userId = Auth::id();

    $projects = $query
        ->with('employer.employerRegistration')
        ->withCount([
            'studentApplications as applications_count',
            'studentApplications as accepted_count' => fn ($q) => $q->where('status', 'accepted'),
        ])
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('students.freelancer.index', [
        'projects'             => $projects,
        'title'                => $title,
        'empty'                => $empty,
        'mode'                 => $mode,
        'student'              => Auth::user(),
        'appliedProjectIds'    => StudentProjectApplication::where('user_id', $userId)->pluck('project_id')->all(),
        'savedProjectIds'      => StudentSavedJob::where('user_id', $userId)->pluck('project_id')->all(),
        'archivedProjectIds'   => StudentArchivedProject::where('user_id', $userId)->pluck('project_id')->all(),
        'inProgressProjectIds' => $this->inProgressProjectIds(),
        'contractUrls'         => $this->contractUrls(),
        'contractMeta'         => $this->contractMeta(),
        'studentResume' => $this->studentResume(),
        'hiredProjectIds' => $this->hiredProjectIds(),
    ]);
}

public function savedProjects(Request $request)
{
    $ids = StudentSavedJob::where('user_id', Auth::id())->select('project_id');
    return $this->listing($request, Project::whereIn('id', $ids),
        'Saved Projects', 'You have not saved any projects yet.', 'saved');
}

public function archived(Request $request)
{
    $ids = StudentArchivedProject::where('user_id', Auth::id())->select('project_id');
    return $this->listing($request, Project::whereIn('id', $ids),
        'Archived Projects', 'No archived projects.', 'archived');
}

public function save(Project $project)
{
    StudentSavedJob::firstOrCreate(['user_id' => Auth::id(), 'project_id' => $project->id]);
    return back()->with('success', 'Project saved.');
}

public function unsave(Project $project)
{
    StudentSavedJob::where('user_id', Auth::id())->where('project_id', $project->id)->delete();
    return back()->with('success', 'Project removed from saved.');
}

public function archive(Project $project)
{
    StudentArchivedProject::firstOrCreate(['user_id' => Auth::id(), 'project_id' => $project->id]);
    return back()->with('success', 'Project archived.');
}

public function unarchive(Project $project)
{
    StudentArchivedProject::where('user_id', Auth::id())->where('project_id', $project->id)->delete();
    return back()->with('success', 'Project restored.');
}

public function applied(Request $request)
{
    $ids = StudentProjectApplication::where('user_id', Auth::id())->select('project_id');
    return $this->listing($request, Project::whereIn('id', $ids),
        'Applied Projects', 'You have not applied to any projects yet.', 'applied');
}

// private function hiredProjectIds(): array
// {
//     return StudentProjectApplication::where('user_id', Auth::id())
//         ->whereNotNull('signed_contract_path')
//         ->where('signed_contract_path', '!=', '')
//         ->whereNull('contract_cancelled_at')
//         ->pluck('project_id')
//         ->all();
// }

// public function hired(Request $request)
// {
//     $ids = StudentProjectApplication::where('user_id', Auth::id())
//         ->whereNotNull('signed_contract_path')
//         ->where('signed_contract_path', '!=', '')
//         ->whereNull('contract_cancelled_at')
//         ->select('project_id');

//     return $this->listing(
//         $request,
//         Project::whereIn('id', $ids),
//         'Hired Projects',
//         'You have not been hired for any projects yet.',
//         'hired'
//     );
// }

public function uploadResume(Request $request)
{
    $request->validate([
        'resume' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
    ]);

    $registration = StudentRegistration::firstOrNew(['user_id' => Auth::id()]);

    // Remove the old file when replacing
    if ($registration->resume && Storage::disk('public')->exists($registration->resume)) {
        Storage::disk('public')->delete($registration->resume);
    }

    $registration->resume = $request->file('resume')->store('resumes', 'public');
    $registration->save();

    return back()->with('success', 'Resume uploaded successfully.');
}

private function inProgressProjectIds(): array
{
    return StudentProjectApplication::where('user_id', Auth::id())
        ->awaitingSignature()
        ->pluck('project_id')
        ->all();
}

public function inProgress(Request $request)
{
    $ids = StudentProjectApplication::where('user_id', Auth::id())
        ->awaitingSignature()
        ->select('project_id');

    return $this->listing(
        $request,
        Project::whereIn('id', $ids)->where('status', '!=', 'completed'),
        'In Progress', 'You have no projects in progress.', 'in_progress'
    );
}

private function hiredProjectIds(): array
{
    return StudentProjectApplication::where('user_id', Auth::id())
        ->signed()
        ->pluck('project_id')
        ->all();
}

public function hired(Request $request)
{
    $ids = StudentProjectApplication::where('user_id', Auth::id())
        ->signed()
        ->select('project_id');

    return $this->listing(
        $request,
        Project::whereIn('id', $ids),
        'Hired Projects',
        'You have not been hired for any projects yet.',
        'hired'
    );
}
private function contractUrls(): array
{
    return StudentProjectApplication::where('user_id', Auth::id())
        ->whereNotNull('contract_path')
        ->where('contract_path', '!=', '')
        ->pluck('id', 'project_id')
        ->map(fn ($applicationId) => route('student.contract.view', $applicationId))
        ->all();
}
public function viewContract(StudentProjectApplication $application)
{
    abort_unless($application->user_id === Auth::id(), 403);
    abort_if(empty($application->contract_path), 404, 'No contract found.');

    $disk = Storage::disk('public'); // change if contracts are stored on another disk
    abort_unless($disk->exists($application->contract_path), 404, 'Contract file missing.');

    return response()->file($disk->path($application->contract_path));
}
private function contractMeta(): array
{
    return StudentProjectApplication::where('user_id', Auth::id())
        ->whereNotNull('contract_path')
        ->where('contract_path', '!=', '')
        ->whereNull('contract_cancelled_at')
        ->get()
        ->mapWithKeys(fn ($a) => [
            $a->project_id => [
                'application_id' => $a->id,
                'upload_url'     => route('student.contract.upload-signed', $a->id),
                'signed_url'     => $a->signed_contract_path ? route('student.contract.view-signed', $a->id) : null,
                'signed_at'      => optional($a->contract_signed_at)->format('M d, Y'),
            ],
        ])->all();
}
public function uploadSignedContract(Request $request, StudentProjectApplication $application)
{
    abort_unless($application->user_id === Auth::id(), 403);
    abort_if(
        empty($application->contract_path) || $application->contract_cancelled_at,
        403,
        'No active contract to sign.'
    );

    // Signed contract is final: once uploaded, it cannot be replaced
    if ($application->signed_contract_path) {
        return back()->with('error', 'You have already uploaded your signed contract. It cannot be replaced.');
    }

    $request->validate([
        'signed_contract' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
    ]);

    $application->update([
        'signed_contract_path' => $request->file('signed_contract')->store('signed_contracts', 'public'),
        'contract_signed_at'   => now(),
    ]);

    return back()->with('success', 'Signed contract uploaded successfully.');
}

public function viewSignedContract(StudentProjectApplication $application)
{
    abort_unless($application->user_id === Auth::id(), 403);
    abort_if(empty($application->signed_contract_path), 404);

    $disk = Storage::disk('public');
    abort_unless($disk->exists($application->signed_contract_path), 404);

    return response()->file($disk->path($application->signed_contract_path));
}

}

