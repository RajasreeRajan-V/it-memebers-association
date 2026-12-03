<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Investment\OwnerInvestmentController;
use App\Http\Controllers\Investment\InvestmentDocumentController;
use App\Http\Middleware\EnsureInvestmentRole;
use App\Http\Controllers\PortalEventController;
use App\Http\Controllers\Employer\JobController;
use App\Http\Controllers\Employer\InternshipController;
use App\Http\Controllers\Employer\ProjectController;
use App\Http\Controllers\Employer\StartupProfileController;
use App\Http\Controllers\Employer\ApplicantController;
use App\Http\Controllers\Employer\ArticleController as EmployerArticleController;
use App\Http\Controllers\Employer\EmployerDashboardController;
use App\Http\Controllers\Employer\CandidateInvitationController;
use App\Http\Controllers\Employer\EmployerPortalNotificationController;
use App\Http\Controllers\Admin\JobApprovalController;
use App\Http\Controllers\Employer\InternshipApplicantController;
use App\Http\Controllers\Employer\InternshipModuleController;
use App\Http\Controllers\Employer\InternshipTaskController;
use App\Http\Controllers\Employer\InternshipSubmissionController;
use App\Http\Controllers\Employer\FreelancerBidController;
use App\Http\Controllers\Employer\ContractCronController;
use App\Http\Controllers\Employer\EmployeeProposalController;
use App\Http\Controllers\Employer\FreelancerHandlerController;
use App\Http\Controllers\Employer\FreelancerWorkReportAnalysisController;
use App\Http\Controllers\Employer\FreelancerMarketPlaceController;
/*
|--------------------------------------------------------------------------
| Employer Dashboard
|--------------------------------------------------------------------------
|
| Dashboard route
|
*/

Route::middleware(['member.auth:employer'])->group(function () {

    Route::get('/dashboard', [
        EmployerDashboardController::class,
        'index'
    ])->name('dashboard');

});


/*
|--------------------------------------------------------------------------
| Employer Routes
|--------------------------------------------------------------------------
|
| All employer routes use:
|
| Middleware: member.auth
| URL prefix: /employer
| Route name prefix: employer.
|
*/
Route::middleware(['member.auth:employer'])
    ->name('employer.')
    ->group(function () {

    Route::post( '/projects/{project}/proposals/{application}/contract', [EmployeeProposalController::class, 'sendContract'])->name('projects.proposals.contract');
    Route::post('projects/{project}/proposals/{application}/send-contract',[EmployeeProposalController::class, 'sendContract'])->name('projects.proposals.send-contract');
      Route::get('/freelancer/bids/{bid}/signed-contract', [FreelancerHandlerController::class, 'downloadSignedContract'])->name('freelancer.bids.signed-contract');
 Route::get('/work-reports', [FreelancerWorkReportAnalysisController::class, 'index'])
    ->name('work-reports.index');

Route::get('/work-reports/{bid}', [FreelancerWorkReportAnalysisController::class, 'show'])
    ->whereNumber('bid')
    ->name('work-reports.show');

Route::get('/work-reports/report/{report}/attachment', [FreelancerWorkReportAnalysisController::class, 'attachment'])
    ->name('work-reports.attachment');
  
Route::post('projects/{project}/proposals/{type}/{id}/{action}', [EmployeeProposalController::class, 'decide'])
    ->whereIn('type', ['freelancer', 'student'])
    ->whereIn('action', ['accept', 'reject'])
    ->name('projects.proposals.decide');  

Route::post(
    '/projects/{project}/proposals/students/{application}/send-contract',
    [EmployeeProposalController::class, 'sendStudentContract']
)->name('projects.proposals.send-student-contract');

Route::post(
    '/projects/{project}/proposals/freelancers/{application}/send-contract',
    [EmployeeProposalController::class, 'sendFreelancerContract']
)->name('projects.proposals.send-freelancer-contract');

Route::get(
    '/projects/{project}/proposals/{type}/{id}/view-contract/{fileType?}',
    [EmployeeProposalController::class, 'viewContractDocument']
)->whereIn('type', ['freelancer', 'employee', 'student'])
 ->whereIn('fileType', ['sent', 'signed'])
 ->name('projects.proposals.view-contract');
 
/*
|--------------------------------------------------------------------------
| Freelancer Services Marketplace
|--------------------------------------------------------------------------
*/

Route::prefix('marketplace')
    ->name('marketplace.')
    ->controller(FreelancerMarketPlaceController::class)
    ->group(function () {

        // Browse active freelancer services
        Route::get('/', 'index')
            ->name('index');

        // View service details
        Route::get('/{service}', 'show')
            ->name('show');

        // Send an inquiry to the freelancer
        Route::post('/{service}/inquire', 'inquire')
            ->name('inquire');
    });
    
    
    
    Route::get('events', [PortalEventController::class, 'index'])
    ->defaults('audience', 'employer')->name('events.index');
  /*
    |--------------------------------------------------------------------------
    | Freelancer Bid Approval
    |--------------------------------------------------------------------------
    */  Route::get('projects/{project}/proposals', [EmployeeProposalController::class, 'index'])
            ->name('projects.proposals.index');

        Route::post('/projects/{project}/proposals/{application}/accept',
            [EmployeeProposalController::class, 'accept']
        )->name('projects.proposals.accept');

        Route::post('/projects/{project}/proposals/{application}/reject',
            [EmployeeProposalController::class, 'reject']
        )->name('projects.proposals.reject');

        Route::get(
            'freelancer/bids',
            [FreelancerHandlerController::class, 'index']
        )->name('freelancer.bids.index');

        Route::get(
            'freelancer/bids/{bid}',
            [FreelancerHandlerController::class, 'show']
        )->name('freelancer.bids.show');

        Route::put('/{id}/approve', [FreelancerHandlerController::class, 'approve'])
            ->name('freelancer.bids.approve');

        Route::get(
                'freelancer/bids/project/{projectId}',
                [FreelancerHandlerController::class, 'bids']
            )->name('freelancer.bids.project');
    
        Route::get('/freelancer/bids/{id}/resume', [FreelancerHandlerController::class, 'resume'])
            ->name('freelancer.bids.resume');
    /*
|--------------------------------------------------------------------------
| Job Routes
|--------------------------------------------------------------------------
*/

Route::get('/jobs', [
    JobController::class,
    'index'
])->name('jobs.index');

Route::get('/jobs/create', [
    JobController::class,
    'create'
])->name('jobs.create');

Route::post('/jobs', [
    JobController::class,
    'store'
])->name('jobs.store');

/*
|--------------------------------------------------------------------------
| Duplicate Job
|--------------------------------------------------------------------------
*/

Route::post('/jobs/{job}/duplicate', [
    JobController::class,
    'duplicate'
])->name('jobs.duplicate');

Route::get('/jobs/{job}', [
    JobController::class,
    'show'
])->name('jobs.show');

Route::get('/jobs/{job}/edit', [
    JobController::class,
    'edit'
])->name('jobs.edit');

Route::put('/jobs/{job}', [
    JobController::class,
    'update'
])->name('jobs.update');

Route::delete('/jobs/{job}', [
    JobController::class,
    'destroy'
])->name('jobs.destroy');

Route::patch('/jobs/{job}/toggle-active', [
    JobController::class,
    'toggleActive'
])->name('jobs.toggle-active');

Route::patch('/jobs/{job}/toggle-active', [
    JobController::class,
    'toggleActive'
])->name('jobs.toggle-active');

Route::patch('/jobs/{job}/close', [
    JobController::class,
    'close'
])->name('jobs.close');

Route::patch('/jobs/{job}/reopen', [
    JobController::class,
    'reopen'
])->name('jobs.reopen');
       
       
       
       
       
           /*
        |--------------------------------------------------------------------------
        | Internship Routes
        |--------------------------------------------------------------------------
        */

        Route::get('/internships', [
            InternshipController::class,
            'index'
        ])->name('internships.index');

        Route::get('/internships/create', [
            InternshipController::class,
            'create'
        ])->name('internships.create');

        Route::post('/internships', [
            InternshipController::class,
            'store'
        ])->name('internships.store');

        Route::get('/internships/{internship}', [
            InternshipController::class,
            'show'
        ])->name('internships.show');

        Route::get('/internships/{internship}/edit', [
            InternshipController::class,
            'edit'
        ])->name('internships.edit');

        Route::put('/internships/{internship}', [
            InternshipController::class,
            'update'
        ])->name('internships.update');

        Route::delete('/internships/{internship}', [
            InternshipController::class,
            'destroy'
        ])->name('internships.destroy');

        Route::patch('/internships/{internship}/toggle-status', [
            InternshipController::class,
            'toggleStatus'
        ])->name('internships.toggle-status');


        /*
        |--------------------------------------------------------------------------
        | Internship Modules
        |--------------------------------------------------------------------------
        |
        | Employer creates modules inside a specific internship.
        |
        | GET    /employer/internships/{internship}/modules
        | POST   /employer/internships/{internship}/modules
        | PUT    /employer/internships/{internship}/modules/{module}
        | DELETE /employer/internships/{internship}/modules/{module}
        |
        */

        Route::prefix('/internships/{internship}/modules')
            ->name('internships.modules.')
            ->group(function () {

                Route::get('/', [
                    InternshipModuleController::class,
                    'index'
                ])->name('index');

                Route::post('/', [
                    InternshipModuleController::class,
                    'store'
                ])->name('store');

                Route::put('/{module}', [
                    InternshipModuleController::class,
                    'update'
                ])->name('update');

                Route::delete('/{module}', [
                    InternshipModuleController::class,
                    'destroy'
                ])->name('destroy');


                /*
                |--------------------------------------------------------------------------
                | Internship Tasks
                |--------------------------------------------------------------------------
                |
                | Employer creates tasks inside each module.
                |
                */

                Route::prefix('/{module}/tasks')
                    ->name('tasks.')
                    ->group(function () {

                        Route::get('/', [
                            InternshipTaskController::class,
                            'index'
                        ])->name('index');

                        Route::post('/', [
                            InternshipTaskController::class,
                            'store'
                        ])->name('store');

                        Route::put('/{task}', [
                            InternshipTaskController::class,
                            'update'
                        ])->name('update');

                        Route::delete('/{task}', [
                            InternshipTaskController::class,
                            'destroy'
                        ])->name('destroy');

                    });

            });


        /*
        |--------------------------------------------------------------------------
        | Internship Task Submissions
        |--------------------------------------------------------------------------
        |
        | Employer views student submissions and reviews them.
        |
        */

        Route::get(
            '/internships/{internship}/tasks/{task}/submissions',
            [InternshipSubmissionController::class, 'index']
        )->name('internships.tasks.submissions.index');

        Route::patch(
            '/submissions/{submission}/review',
            [InternshipSubmissionController::class, 'review']
        )->name('submissions.review');


        /*
        |--------------------------------------------------------------------------
        | Internship Applicants
        |--------------------------------------------------------------------------
        */

        Route::get('/internship-applicants', [
            InternshipApplicantController::class,
            'index'
        ])->name('internship-applicants.index');

        Route::patch('/internship-applicants/{application}/select', [
            InternshipApplicantController::class,
            'select'
        ])->name('internship-applicants.select');

        Route::patch('/internship-applicants/{application}/reject', [
            InternshipApplicantController::class,
            'reject'
        ])->name('internship-applicants.reject');

        Route::post('/internship-applicants/{application}/complete', [
            InternshipApplicantController::class,
            'complete'
        ])->name('internship-applicants.complete');



        /*
        |--------------------------------------------------------------------------
        | Project Routes
        |--------------------------------------------------------------------------
        */

        Route::get('/projects', [
            ProjectController::class,
            'index'
        ])->name('projects.index');

        Route::get('/projects/create', [
            ProjectController::class,
            'create'
        ])->name('projects.create');

        Route::post('/projects', [
            ProjectController::class,
            'store'
        ])->name('projects.store');

        Route::get('/projects/{project}', [
            ProjectController::class,
            'show'
        ])->name('projects.show');

        Route::get('/projects/{project}/edit', [
            ProjectController::class,
            'edit'
        ])->name('projects.edit');

        Route::put('/projects/{project}', [
            ProjectController::class,
            'update'
        ])->name('projects.update');

        Route::delete('/projects/{project}', [
            ProjectController::class,
            'destroy'
        ])->name('projects.destroy');

        Route::patch(
            '/projects/{project}/toggle-status',
            [ProjectController::class, 'toggleStatus']
        )->name('projects.toggle-status');


        /*
|--------------------------------------------------------------------------
| Startup Profiles
|--------------------------------------------------------------------------
*/

Route::get('/startup-profile', [
    StartupProfileController::class,
    'index'
])->name('startup-profile.index');

Route::get('/startup-profile/create', [
    StartupProfileController::class,
    'create'
])->name('startup-profile.create');

Route::post('/startup-profile', [
    StartupProfileController::class,
    'store'
])->name('startup-profile.store');

Route::get('/startup-profile/{startupProfile}', [
    StartupProfileController::class,
    'show'
])->name('startup-profile.show');

Route::get('/startup-profile/{startupProfile}/edit', [
    StartupProfileController::class,
    'edit'
])->name('startup-profile.edit');

Route::put('/startup-profile/{startupProfile}', [
    StartupProfileController::class,
    'update'
])->name('startup-profile.update');

Route::delete('/startup-profile/{startupProfile}', [
    StartupProfileController::class,
    'destroy'
])->name('startup-profile.destroy');

Route::post('/startup-profile/{startupProfile}/toggle', [
    StartupProfileController::class,
    'togglePublish'
])->name('startup-profile.toggle');

Route::get('/startup-profile/{startupProfile}/jobs', [
    StartupProfileController::class,
    'jobs'
])->name('startup-profile.jobs');

Route::get('/startup-profile/{startupProfile}/internships', [
    StartupProfileController::class,
    'internships'
])->name('startup-profile.internships');

        /*
        |--------------------------------------------------------------------------
        | Applicant Routes
        |--------------------------------------------------------------------------
        */

      Route::get('/applicants', [
    ApplicantController::class,
    'index'
])->name('applicants.index');

// ADD THESE TWO
Route::get('/applicants/{applicant}/photo', [
    ApplicantController::class,
    'photo'
])->name('applicants.photo');

Route::get('/applicants/{applicant}/details', [
    ApplicantController::class,
    'details'
])->name('applicants.details');

// Candidate / applicant profile page
Route::get('/applicants/{applicant}', [
    ApplicantController::class,
    'show'
])->name('applicants.show');

        Route::post(
            '/applicants/{application}/status',
            [ApplicantController::class, 'updateStatus']
        )->name('applicants.updateStatus');

        Route::post(
            '/applicants/{application}/interview',
            [ApplicantController::class, 'scheduleInterview']
        )->name('applicants.scheduleInterview');

        Route::post(
            '/applicants/{application}/interview/cancel',
            [ApplicantController::class, 'cancelInterview']
        )->name('applicants.cancelInterview');


        /*
        |--------------------------------------------------------------------------
        | Project Proposal
        |--------------------------------------------------------------------------
        */

        Route::patch(
            '/proposals/{proposal}/status',
            [
                \App\Http\Controllers\Employer\ProjectApplicationController::class,
                'updateStatus'
            ]
        )->name('proposals.updateStatus');


        /*
        |--------------------------------------------------------------------------
        | Article Routes
        |--------------------------------------------------------------------------
        */

        Route::get('/articles', [
            EmployerArticleController::class,
            'index'
        ])->name('articles.index');

        Route::get('/articles/{article}', [
            EmployerArticleController::class,
            'show'
        ])->name('articles.show');

        Route::post(
            '/articles/{article}/like',
            [EmployerArticleController::class, 'toggleLike']
        )->name('articles.like');

        Route::post(
            '/articles/{article}/comments',
            [EmployerArticleController::class, 'storeComment']
        )->name('articles.comments.store');

        Route::delete(
            '/articles/comments/{comment}',
            [EmployerArticleController::class, 'destroyComment']
        )->name('articles.comments.destroy');
        
        Route::delete('comments/{comment}', [EmployerArticleController::class, 'destroyComment'])
    ->name('comments.destroy');


        /*
        |--------------------------------------------------------------------------
        | Candidate Invitation
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/candidates/{candidate}/invite',
            [
                CandidateInvitationController::class,
                'send'
            ]
        )->name('candidates.invite');


        /*
        |--------------------------------------------------------------------------
        | Employer Notification Routes
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        | These routes are INSIDE the existing employer group.
        |
        | Therefore:
        |
        | /notifications
        | becomes
        | /employer/notifications
        |
        | and:
        |
        | notifications.index
        | becomes
        | employer.notifications.index
        |
        */

        Route::get('/notifications', [
            EmployerPortalNotificationController::class,
            'index'
        ])->name('notifications.index');

        Route::patch('/notifications/{id}/read', [
            EmployerPortalNotificationController::class,
            'markAsRead'
        ])->name('notifications.read');

        Route::patch('/notifications/{id}/unread', [
            EmployerPortalNotificationController::class,
            'markAsUnread'
        ])->name('notifications.unread');

        Route::patch('/notifications/read-all', [
            EmployerPortalNotificationController::class,
            'markAllAsRead'
        ])->name('notifications.readAll');

        Route::delete('/notifications/{id}', [
            EmployerPortalNotificationController::class,
            'destroy'
        ])->name('notifications.destroy');


        /*
        |--------------------------------------------------------------------------
        | Investment & Funding (Seek Investment)
        |--------------------------------------------------------------------------
        | Route names: employer.investments.*   URLs: /employer/investments/...
        */

        Route::middleware(EnsureInvestmentRole::class . ':employer')
            ->prefix('investments')
            ->name('investments.')
            ->group(function () {
                Route::get('/', [OwnerInvestmentController::class, 'index'])->name('index');
                Route::get('/create', [OwnerInvestmentController::class, 'create'])->name('create');
                Route::post('/', [OwnerInvestmentController::class, 'store'])->name('store');
                Route::get('/{opportunity}', [OwnerInvestmentController::class, 'show'])->whereNumber('opportunity')->name('show');
                Route::get('/{opportunity}/edit', [OwnerInvestmentController::class, 'edit'])->whereNumber('opportunity')->name('edit');
                Route::put('/{opportunity}', [OwnerInvestmentController::class, 'update'])->whereNumber('opportunity')->name('update');
                Route::post('/{opportunity}/submit', [OwnerInvestmentController::class, 'submit'])->whereNumber('opportunity')->name('submit');
                Route::post('/{opportunity}/close', [OwnerInvestmentController::class, 'close'])->whereNumber('opportunity')->name('close');
                Route::delete('/{opportunity}', [OwnerInvestmentController::class, 'destroy'])->whereNumber('opportunity')->name('destroy');

                Route::post('/{opportunity}/interests/{interest}', [OwnerInvestmentController::class, 'respondInterest'])
                    ->whereNumber(['opportunity', 'interest'])->name('interests.respond');
                Route::post('/{opportunity}/document-requests/{documentRequest}', [OwnerInvestmentController::class, 'respondDocument'])
                    ->whereNumber(['opportunity', 'documentRequest'])->name('documents.respond');
                Route::post('/{opportunity}/meetings/{meeting}', [OwnerInvestmentController::class, 'respondMeeting'])
                    ->whereNumber(['opportunity', 'meeting'])->name('meetings.respond');

                Route::get('/{opportunity}/documents/{kind}', [InvestmentDocumentController::class, 'download'])
                    ->whereNumber('opportunity')->name('documents.download');
            });

    });


/*
|--------------------------------------------------------------------------
| Public Candidate Invitation
|--------------------------------------------------------------------------
*/

Route::get(
    '/job-invitations/{token}',
    [
        CandidateInvitationController::class,
        'open'
    ]
)->name('job.invitations.open');

// -----------------CRON JOB FOR THE FREELANCE JOB CONTRACT EXPIRED IN EMPLOYEE-------------------

        Route::get('/cron/contracts/cancel-expired', ContractCronController::class)
            ->middleware('throttle:12,1')
            ->name('cron.contracts.cancel-expired');

/*
|--------------------------------------------------------------------------
| Admin Job Approval Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get(
            'jobs',
            [JobApprovalController::class, 'index']
        )->name('jobs.index');

        Route::post(
            'jobs/{job}/approve',
            [JobApprovalController::class, 'approve']
        )->name('jobs.approve');

        Route::post(
            'jobs/{job}/reject',
            [JobApprovalController::class, 'reject']
        )->name('jobs.reject');

    });


Route::get('/employer/{any?}', function ($any = '') {
    $target = '/employer/' . ltrim($any, '/');
    $qs = request()->getQueryString();
    return redirect($qs ? "{$target}?{$qs}" : $target, 301);
})->where('any', '.*');
