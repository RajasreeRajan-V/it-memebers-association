<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\EmployeeFreelanceJob;
use App\Mail\EmployeeApplicationAcceptedMail;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmployeeApplicationRejectedMail;
use App\Mail\EmployeeContractMail;
use Illuminate\Support\Facades\Storage;
use App\Models\FreelancerBid;
use App\Models\StudentProjectApplication;
use App\Mail\StudentContractMail;
use App\Mail\FreelancerContractMail;

class EmployeeProposalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   private const TYPES = ['freelancer', 'employee', 'student'];

public function index(Request $request, Project $project)
{
    abort_unless(
        (int) $project->employer_id === (int) auth()->id(),
        403,
        'You are not authorized to view these applications.'
    );

    // Tabs only for the audiences this project was posted to
    $audiences = array_values(array_intersect(self::TYPES, (array) $project->visibility));
    if (empty($audiences)) {
        $audiences = self::TYPES;
    }

    $type = in_array($request->type, $audiences, true) ? $request->type : $audiences[0];

    $config = [
        'freelancer' => [FreelancerBid::class,             ['freelancer.user']],
        'employee'   => [EmployeeFreelanceJob::class,      ['employee.user']],
        'student'    => [StudentProjectApplication::class, ['user']],
    ];

    [$model, $with] = $config[$type];

    $query = $model::query()->with($with)->where('project_id', $project->id);

    // Search
    if ($request->filled('search')) {
        $search = trim($request->search);

        if ($type === 'freelancer') {
            $query->whereHas('freelancer', fn ($q) =>
                $q->whereHas('user', fn ($u) =>
                    $u->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                )
            );
        } elseif ($type === 'employee') {
            $query->whereHas('employee', function ($e) use ($search) {
                $e->where('designation', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) =>
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%"));
            });
        } else {
            $query->whereHas('user', fn ($u) =>
                $u->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%"));
        }
    }

    // Status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Sort
    switch ($request->input('sort')) {
        case 'oldest':
            $query->oldest();
            break;
        case 'bid_low':
            $type === 'freelancer' ? $query->orderBy('bid_amount') : $query->latest();
            break;
        case 'bid_high':
            $type === 'freelancer' ? $query->orderByDesc('bid_amount') : $query->latest();
            break;
        default:
            $query->latest();
    }

    $applications = $query->paginate(10)->withQueryString();

    // Stat cards for the active tab
    $byStatus = $model::where('project_id', $project->id)
        ->selectRaw('status, COUNT(*) as c')
        ->groupBy('status')
        ->pluck('c', 'status');

    $counts = [
        'all'         => $byStatus->sum(),
        'pending'     => $byStatus['pending'] ?? 0,
        'shortlisted' => $byStatus['shortlisted'] ?? 0,
        'accepted'    => $byStatus['accepted'] ?? 0,
        'rejected'    => $byStatus['rejected'] ?? 0,
        'withdrawn'   => $byStatus['withdrawn'] ?? 0,
    ];

    // Tab counts
    $tabCounts = [
        'freelancer' => FreelancerBid::where('project_id', $project->id)->count(),
        'employee'   => EmployeeFreelanceJob::where('project_id', $project->id)->count(),
        'student'    => StudentProjectApplication::where('project_id', $project->id)->count(),
    ];

    return view(
        'employers.projects.proposals.index',
        compact('project', 'applications', 'counts', 'type', 'audiences', 'tabCounts')
    );
}

public function decide(Request $request, Project $project, string $type, int $id, string $action)
{
    abort_unless((int) $project->employer_id === (int) auth()->id(), 403);
    abort_unless(in_array($action, ['accept', 'reject'], true), 404);

    $model = match ($type) {
        'freelancer' => FreelancerBid::class,
        'student'    => StudentProjectApplication::class,
        default      => abort(404),
    };

    $application = $model::where('project_id', $project->id)->findOrFail($id);

    if ($application->status !== 'pending') {
        return back()->with('error', 'This application has already been processed.');
    }

    if ($type === 'student' && $action === 'accept' && $project->isTeamFull()) {
        return back()->with('error', 'All positions for this project are already filled.');
    }

    $application->update(['status' => $action === 'accept' ? 'accepted' : 'rejected']);

    return back()->with('success', 'Application ' . ($action === 'accept' ? 'accepted' : 'rejected') . ' successfully.');
}

 public function accept(Request $request, Project $project, EmployeeFreelanceJob $application)
{
    // Make sure the logged-in employer owns this project
    abort_unless(
        (int) $project->employer_id === (int) auth()->id(),
        403,
        'You are not authorized to manage this application.'
    );

    // Make sure application belongs to this project
    abort_unless(
        (int) $application->project_id === (int) $project->id,
        404,
        'Application not found for this project.'
    );

    // Only pending applications can be accepted
    if ($application->status !== 'pending') {
        return back()->with(
            'error',
            'This application has already been processed.'
        );
    }

    // Load employee and user
    $application->load('employee.user');

    $employee = $application->employee;

    if (!$employee) {
        return back()->with(
            'error',
            'Employee information could not be found.'
        );
    }

    // Employee email is stored in users table
    $email = $employee->user?->email;

    if (empty($email)) {
        return back()->with(
            'error',
            'Employee email address could not be found.'
        );
    }

    // Change application status
    $application->update([
        'status' => 'accepted',
    ]);

    // Send acceptance email
    try {
        Mail::to($email)->send(
            new EmployeeApplicationAcceptedMail(
                $employee,
                $project,
                $application
            )
        );
    } catch (\Throwable $e) {
        \Log::error('Employee acceptance email failed', [
            'application_id' => $application->id,
            'employee_id' => $employee->id,
            'email' => $email,
            'error' => $e->getMessage(),
        ]);

        return back()->with(
            'error',
            'Application was accepted, but the notification email could not be sent.'
        );
    }

    return back()->with(
        'success',
        'Application accepted successfully. The employee has been notified by email.'
    );
}
    /**
     * Show the form for creating a new resource.
     */
    public function reject(
        Request $request,
        Project $project,
        EmployeeFreelanceJob $application
    ) {
        // Make sure employer owns the project
        abort_unless(
            (int) $project->employer_id === (int) auth()->id(),
            403,
            'You are not authorized to manage this application.'
        );

        // Make sure application belongs to this project
        abort_unless(
            (int) $application->project_id === (int) $project->id,
            404,
            'Application not found for this project.'
        );

        // Only pending applications can be rejected
        if ($application->status !== 'pending') {
            return back()->with(
                'error',
                'This application has already been processed.'
            );
        }

        $application->load('employee.user');

        $employee = $application->employee;

        if (!$employee) {
            return back()->with(
                'error',
                'Employee information could not be found.'
            );
        }

        // Change status
        $application->update([
            'status' => 'rejected',
        ]);

        // Send rejection email
        $email = $employee->user?->email;
        if (!empty($email)) {
            Mail::to($email)->send(
                new EmployeeApplicationRejectedMail(
                    $employee,
                    $project,
                    $application
                )
            );
        }

        return back()->with(
            'success',
            'Application rejected successfully. The employee has been notified by email.'
        );
    }

    public function sendContract(Request $request, Project $project, EmployeeFreelanceJob $application)
{
    abort_unless(
        (int) $project->employer_id === (int) auth()->id(),
        403,
        'You are not authorized to manage this application.'
    );

    abort_unless(
        (int) $application->project_id === (int) $project->id,
        404,
        'Application not found for this project.'
    );

    if ($application->status !== 'accepted') {
        return back()->with('error', 'Contract can only be sent to accepted applications.');
    }

    $validated = $request->validate([
        'contract' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'], // 5 MB
        'note'     => ['nullable', 'string', 'max:1000'],
        'comment'  => ['nullable', 'string', 'max:1000'],
    ], [
        'contract.required' => 'Please upload the contract file.',
        'contract.mimes'    => 'The contract must be a PDF, DOC, or DOCX file.',
        'contract.max'      => 'The contract may not be larger than 5 MB.',
    ]);

    $note = $validated['comment'] ?? $validated['note'] ?? null;

    $application->load('employee.user');
    $employee = $application->employee;
    $email    = $employee?->user?->email;

    if (!$employee || empty($email)) {
        return back()->with('error', 'Employee email address could not be found.');
    }

    // Remove the old contract if one is being replaced
    if ($application->contract_path) {
        Storage::disk('public')->delete($application->contract_path);
    }

    $path = $request->file('contract')->store('contracts', 'public');

    $application->update([
        'contract_path' => $path,
    ]);

    try {
        Mail::to($email)->send(
            new EmployeeContractMail($employee, $project, $application, $note)
        );

        $application->update(['contract_sent_at' => now()]);
    } catch (\Throwable $e) {
        \Log::error('Contract email failed', [
            'application_id' => $application->id,
            'email'          => $email,
            'error'          => $e->getMessage(),
        ]);

        return back()->with('error', 'Contract was uploaded, but the email could not be sent. Please try again.');
    }

    return back()->with('success', 'Contract sent successfully to ' . ($employee->user->name ?? 'the employee') . '.');
}

 public function sendStudentContract(Request $request, Project $project, StudentProjectApplication $application)
{
    abort_unless(
        (int) $project->employer_id === (int) auth()->id(),
        403,
        'You are not authorized to manage this application.'
    );

    abort_unless(
        (int) $application->project_id === (int) $project->id,
        404,
        'Application not found for this project.'
    );

    if ($application->status !== 'accepted') {
        return back()->with('error', 'Contract can only be sent to accepted applications.');
    }

    $validated = $request->validate([
        'contract' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        'note'     => ['nullable', 'string', 'max:1000'],
        'comment'  => ['nullable', 'string', 'max:1000'],
    ], [
        'contract.required' => 'Please upload the contract file.',
        'contract.mimes'    => 'The contract must be a PDF, DOC, or DOCX file.',
        'contract.max'      => 'The contract may not be larger than 5 MB.',
    ]);

    $note = $validated['comment'] ?? $validated['note'] ?? null;

    $application->load('user');
    $student = $application->user;
    $email   = $student?->email;

    if (!$student || empty($email)) {
        return back()->with('error', 'Student email address could not be found.');
    }

    // Replace the old contract if one exists
    if ($application->contract_path) {
        Storage::disk('public')->delete($application->contract_path);
    }

    $path = $request->file('contract')->store('contracts/students', 'public');

    // Fresh contract: clear any previous cancellation
    $application->update([
        'contract_path'          => $path,
        'contract_cancelled_at'  => null,
        'contract_cancel_reason' => null,
    ]);

    try {
        Mail::to($email)->send(
            new StudentContractMail($student, $project, $application, $note)
        );

        $application->update(['contract_sent_at' => now()]);
    } catch (\Throwable $e) {
        \Log::error('Student contract email failed', [
            'application_id' => $application->id,
            'email'          => $email,
            'error'          => $e->getMessage(),
        ]);

        return back()->with('error', 'Contract was uploaded, but the email could not be sent. Please try again.');
    }

    return back()->with('success', 'Contract sent successfully to ' . ($student->name ?? 'the student') . '.');
}

public function sendFreelancerContract(Request $request, Project $project, FreelancerBid $application)
{
    abort_unless(
        (int) $project->employer_id === (int) auth()->id(),
        403,
        'You are not authorized to manage this application.'
    );

    abort_unless(
        (int) $application->project_id === (int) $project->id,
        404,
        'Application not found for this project.'
    );

    if ($application->status !== 'accepted') {
        return back()->with('error', 'Contract can only be sent to accepted applications.');
    }

    $validated = $request->validate([
        'contract' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'], // 5 MB
        'message'  => ['nullable', 'string', 'max:2000'],
        'comment'  => ['nullable', 'string', 'max:2000'],
        'comments' => ['nullable', 'string', 'max:2000'],
        'note'     => ['nullable', 'string', 'max:2000'],
    ], [
        'contract.required' => 'Please upload the contract file.',
        'contract.mimes'    => 'The contract must be a PDF, DOC, or DOCX file.',
        'contract.max'      => 'The contract may not be larger than 5 MB.',
    ]);

    $message = $validated['message'] ?? $validated['comment'] ?? $validated['comments'] ?? $validated['note'] ?? null;

    $application->load('freelancer.user');
    $freelancer = $application->freelancer;
    $email      = $freelancer?->user?->email ?? $freelancer?->email;

    if (!$freelancer || empty($email)) {
        return back()->with('error', 'Freelancer email address could not be found.');
    }

    // Remove old contract if one is being replaced
    if ($application->contract_document) {
        Storage::disk('public')->delete($application->contract_document);
        Storage::disk('local')->delete($application->contract_document);
    }

    $path = $request->file('contract')->store('contracts/freelancers', 'public');

    $application->update([
        'contract_document' => $path,
        'comments'          => $message,
        'contract_sent_at'  => now(),
    ]);

    try {
        Mail::to($email)->send(
            new FreelancerContractMail($freelancer, $project, $application, $message)
        );

        if ($freelancer->user_id && class_exists(\App\Models\FreelancerNotification::class)) {
            try {
                \App\Models\FreelancerNotification::send(
                    (int) $freelancer->user_id,
                    'contract_sent',
                    'Contract Received',
                    "A contract has been sent for project '{$project->title}'.",
                    route('freelancer.notifications.index')
                );
            } catch (\Throwable $notifEx) {
                // Non-blocking notification exception
            }
        }
    } catch (\Throwable $e) {
        \Log::error('Freelancer contract email failed', [
            'application_id' => $application->id,
            'email'          => $email,
            'error'          => $e->getMessage(),
        ]);

        return back()->with('error', 'Contract was uploaded, but the email could not be sent. Please try again.');
    }

    $freelancerName = $freelancer->user?->name ?? ($freelancer->name ?? 'the freelancer');
    return back()->with('success', 'Contract sent successfully to ' . $freelancerName . '.');
}

public function viewContractDocument(Project $project, string $type, int $id, string $fileType = 'sent')
{
    abort_unless(
        (int) $project->employer_id === (int) auth()->id(),
        403,
        'You are not authorized to view this document.'
    );
    abort_unless(in_array($type, self::TYPES, true), 404);

    $model = match ($type) {
        'freelancer' => FreelancerBid::class,
        'employee'   => EmployeeFreelanceJob::class,
        'student'    => StudentProjectApplication::class,
        default      => abort(404),
    };

    $application = $model::where('project_id', $project->id)->findOrFail($id);

    if ($type === 'freelancer') {
        $path = $fileType === 'signed'
            ? $application->signed_contract_document
            : $application->contract_document;
    } else {
        $path = $fileType === 'signed'
            ? $application->signed_contract_path
            : $application->contract_path;
    }

    abort_unless($path, 404, 'No contract file associated with this proposal.');

    // Look for the file across storage disks and local filesystem paths
    foreach (['public', 'local'] as $disk) {
        if (Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->response($path, basename($path), [
                'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
            ]);
        }
    }

    $candidatePaths = [
        storage_path('app/public/' . $path),
        storage_path('app/' . $path),
        storage_path('app/private/' . $path),
        public_path('storage/' . $path),
        public_path($path),
    ];

    foreach ($candidatePaths as $candidate) {
        if (file_exists($candidate) && is_file($candidate)) {
            return response()->file($candidate, [
                'Content-Disposition' => 'inline; filename="' . basename($candidate) . '"',
            ]);
        }
    }

    abort(404, 'Contract document file not found on the server.');
}

public function viewResume(Project $project, string $type, int $id)
{
    abort_unless(
        (int) $project->employer_id === (int) auth()->id(),
        403,
        'You are not authorized to view this document.'
    );
    abort_unless(in_array($type, self::TYPES, true), 404);

    $model = match ($type) {
        'freelancer' => FreelancerBid::class,
        'employee'   => EmployeeFreelanceJob::class,
        'student'    => StudentProjectApplication::class,
        default      => abort(404),
    };

    $with = match ($type) {
        'freelancer' => ['freelancer'],
        'employee'   => ['employee'],
        default      => [],
    };

    $application = $model::with($with)->where('project_id', $project->id)->findOrFail($id);

    $resume = match ($type) {
        'employee'   => $application->resume_path ?: ($application->employee?->resume ?? null),
        'freelancer' => $application->freelancer?->resume,
        'student'    => $application->resume,
        default      => null,
    };

    abort_unless($resume, 404, 'No resume uploaded for this applicant.');

    // If database contains an external URL
    if (filter_var($resume, FILTER_VALIDATE_URL)) {
        return redirect()->away($resume);
    }

    $cleanPath = ltrim($resume, '/');
    $cleanPath = preg_replace('#^(?:it-memebers-association/public/|public/|storage/)#', '', $cleanPath);

    foreach (['public', 'local'] as $disk) {
        if (Storage::disk($disk)->exists($cleanPath)) {
            $mime = Storage::disk($disk)->mimeType($cleanPath) ?: 'application/pdf';
            return Storage::disk($disk)->response($cleanPath, basename($cleanPath), [
                'Content-Type'        => $mime,
                'Content-Disposition' => 'inline; filename="' . basename($cleanPath) . '"',
            ]);
        }
    }

    $candidates = [
        storage_path('app/public/' . $cleanPath),
        storage_path('app/' . $cleanPath),
        storage_path('app/private/' . $cleanPath),
        public_path('storage/' . $cleanPath),
        public_path($cleanPath),
        storage_path('app/public/' . $resume),
        storage_path('app/' . $resume),
        public_path('storage/' . $resume),
        public_path($resume),
    ];

    foreach ($candidates as $candidate) {
        if (file_exists($candidate) && is_file($candidate)) {
            $mime = @mime_content_type($candidate) ?: 'application/pdf';
            return response()->file($candidate, [
                'Content-Type'        => $mime,
                'Content-Disposition' => 'inline; filename="' . basename($candidate) . '"',
            ]);
        }
    }

    abort(404, 'Resume file not found on the server.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
