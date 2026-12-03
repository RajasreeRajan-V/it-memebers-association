<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Investment\OwnerInvestmentController;
use App\Http\Controllers\Investment\InvestmentDocumentController;
use App\Http\Middleware\EnsureInvestmentRole;
use App\Http\Controllers\Employee\EmployeeDashboardController;
use App\Http\Controllers\Employee\JobController;
use App\Http\Controllers\Employee\ArticleController;
use App\Http\Controllers\Employee\LegalHelpController;
use App\Http\Controllers\Employee\WebinarController;
use App\Http\Controllers\Employee\WebinarFeedbackController;
use App\Http\Controllers\Employee\CertificateController;
use App\Http\Controllers\Employee\TrainingController as EmployeeTrainingController;
use App\Http\Controllers\Shared\WorkshopQuestionController;
use App\Http\Controllers\Employee\MentorController;
use App\Http\Controllers\Employee\RequestController;
use App\Http\Controllers\Employee\SessionController;
use App\Http\Controllers\Mentor\SessionSchedulingController;
use App\Http\Controllers\Employee\ResumeReviewController as EmployeeResumeReviewController;
use App\Http\Controllers\Employee\NotificationController;
use App\Http\Controllers\Employee\ProjectApplicationController;
use App\Http\Controllers\Employee\FreelanceJobController;
use App\Http\Controllers\Employee\FreelanceJobApplicationController;
use App\Http\Controllers\PortalEventController;
use App\Http\Controllers\Shared\ParticipantQuestionController;
use App\Http\Controllers\Employee\WorkshopController as EmployeeWorkshopController;


Route::middleware(['member.auth:employee'])
    ->name('employee.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])
            ->name('dashboard');

        // Jobs — fixed-segment routes must come BEFORE /jobs/{job}
        Route::get('/jobs', [JobController::class, 'index'])
            ->name('jobs.index');

        Route::get('/jobs/saved', [JobController::class, 'savedJobs'])
            ->name('jobs.saved');

        Route::get('/jobs/applied', [JobController::class, 'appliedJobs'])
            ->name('jobs.applied');

        Route::get('/jobs/interviews', [JobController::class, 'interviewJobs'])
            ->name('jobs.interviews');

        Route::get('/jobs/in-progress', [JobController::class, 'inProgressJobs'])
            ->name('jobs.inProgress');

        Route::get('/jobs/hired', [JobController::class, 'hiredJobs'])
            ->name('jobs.hired');

        Route::get('/jobs/archived', [JobController::class, 'archivedJobs'])
            ->name('jobs.archived');

        // wildcard route must be last among the /jobs/* GET routes
        Route::get('/jobs/{job}', [JobController::class, 'show'])
            ->name('jobs.show');

        Route::post('/jobs/{job}/save', [JobController::class, 'toggleSave'])
            ->name('jobs.save');

        Route::post('/jobs/{job}/apply', [JobController::class, 'apply'])
            ->name('jobs.apply');

        Route::post('/jobs/subscribe', [JobController::class, 'subscribe'])
            ->name('jobs.subscribe');

        Route::post('/projects/{project}/apply', [\App\Http\Controllers\Employee\ProjectApplicationController::class, 'store'])
            ->name('projects.apply');

        Route::get('/projects/proposals', [\App\Http\Controllers\Employee\ProjectApplicationController::class, 'index'])
            ->name('projects.proposals');

        // Articles — fixed segments BEFORE /articles/{article}
        Route::get('/articles', [ArticleController::class, 'index'])
            ->name('articles.index');

        Route::get('/articles/my', [ArticleController::class, 'myArticles'])
            ->name('articles.my');

        Route::get('/articles/create', [ArticleController::class, 'create'])
            ->name('articles.create');

        Route::post('/articles', [ArticleController::class, 'store'])
            ->name('articles.store');

        Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])
            ->name('articles.edit');

        Route::put('/articles/{article}', [ArticleController::class, 'update'])
            ->name('articles.update');

        Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])
            ->name('articles.destroy');

        Route::get('/articles/{article}', [ArticleController::class, 'show'])
            ->name('articles.show');

        Route::post('/articles/{article}/like', [ArticleController::class, 'toggleLike'])
            ->name('articles.like');

        Route::post('/articles/{article}/comments', [ArticleController::class, 'storeComment'])
            ->name('articles.comments.store');

        Route::delete('/articles/comments/{comment}', [ArticleController::class, 'destroyComment'])
            ->name('articles.comments.destroy');
            
        Route::post('/freelance-job/resume', [FreelanceJobController::class, 'uploadResume'])
    ->name('freelance-job.resume.upload');
    
        // ---------------- PROJECT(EMPLOYEE--EMPLOYEER(FREELANCE PROJECTS)  ----------------
        
           Route::get('/freelance-jobs', [FreelanceJobController::class, 'index'])
            ->name('freelance-jobs.index');

        Route::get('/projects/proposals', [ProjectApplicationController::class, 'index'])
            ->name('projects.proposals');

        Route::post('/save-job/{project}', [FreelanceJobController::class, 'saveJob'])
            ->name('save-job');

        Route::post('/projects/{project}/bid', [FreelanceJobApplicationController::class, 'store'])
        ->name('jobs.bid.store');

        Route::get('/application/{project}/bid', [FreelanceJobApplicationController::class, 'index'])
        ->name('jobs.application');


        Route::get('/freelance-jobs', [FreelanceJobController::class, 'index'])
            ->name('freelance-jobs.index');

        Route::get('/freelance-jobs/saved', [FreelanceJobController::class, 'saved'])
            ->name('freelance-jobs.saved');

        Route::get('/freelance-jobs/archived', [FreelanceJobController::class, 'archived'])
            ->name('freelance-jobs.archived');

        Route::post('/freelance-jobs/{project}/archive', [FreelanceJobController::class, 'archive'])
            ->name('freelance-jobs.archive');

        Route::delete('/freelance-jobs/{project}/archive', [FreelanceJobController::class, 'unarchive'])
            ->name('freelance-jobs.unarchive');

        Route::post('/freelance-saved-job/{project}', [FreelanceJobController::class, 'toggleSaved'])
            ->name('freelance-saved-job');
            
        Route::get('/freelance-job/applied-jobs', [FreelanceJobController::class, 'applied'])->name('freelance-job.applied');

        Route::get('/freelance-job/in-progress',[FreelanceJobController::class, 'inProgress'])->name('freelance-job.in-progress');

        Route::get('/freelance-job/my-proposals',[FreelanceJobController::class, 'proposals'])->name('freelance-job.proposals');

        Route::get('/freelance-job/hired', [FreelanceJobController::class, 'hired']) ->name('freelance-job.hired');

        Route::get('/freelance-job/my-jobs', [FreelanceJobController::class, 'myJobs']) ->name('freelance-job.my-jobs');
        
        Route::get('/freelance-job/applications/{application}/view-contract/{fileType?}', [FreelanceJobController::class, 'viewContract'])
            ->whereIn('fileType', ['sent', 'signed'])
            ->name('freelance-job.view-contract');
        
        Route::post('/freelance-job/applications/{application}/signed-contract',[FreelanceJobController::class, 'uploadSignedContract'])->name('freelance-job.signed-contract');
        
        Route::get('events', [PortalEventController::class, 'index'])
    ->defaults('audience', 'employee')->name('events.index');

        
        // ---------------- Mentors (find / profile / request) ----------------
        Route::prefix('mentors')->name('mentors.')->group(function () {
            Route::get('/', [MentorController::class, 'index'])->name('index');
            Route::get('/{mentor}', [MentorController::class, 'show'])->name('show');
            Route::get('/{mentor}/request', [MentorController::class, 'requestForm'])->name('request');
            Route::post('/{mentor}/request', [MentorController::class, 'storeRequest'])->name('request.store');
        });

        // ---------------- My Mentorship ----------------
        Route::prefix('mentorship')->name('mentorship.')->group(function () {
            Route::get('/', [RequestController::class, 'index'])->name('index');
            Route::get('/pending', [RequestController::class, 'pending'])->name('pending');
            Route::post('/requests/{mentorshipRequest}/accept-suggestion', [RequestController::class, 'acceptSuggestion'])->name('accept-suggestion');
            Route::delete('/requests/{mentorshipRequest}', [RequestController::class, 'cancel'])->name('cancel');
        });

        // ---------------- Mentorship Requests ----------------
        Route::prefix('requests')->name('requests.')->group(function () {
            Route::get('/', [RequestController::class, 'index'])->name('index');
            Route::get('/pending', [RequestController::class, 'pending'])->name('pending');
            Route::get('/accepted', [RequestController::class, 'accepted'])->name('accepted');
            Route::delete('/{request}', [RequestController::class, 'cancel'])->name('cancel');
        });

        // ---------------- Mentorship Sessions ----------------
        Route::prefix('sessions')->name('sessions.')->group(function () {
            Route::get('/upcoming', [SessionController::class, 'upcoming'])->name('upcoming');
            Route::get('/completed', [SessionController::class, 'completed'])->name('completed');
            Route::get('/{session}', [SessionController::class, 'show'])->name('show');
            Route::post('/{session}/confirm', [SessionController::class, 'confirm'])->name('confirm');
            Route::post('/{session}/feedback', [SessionController::class, 'storeFeedback'])->name('feedback');
            Route::post('/{session}/cancel', [SessionSchedulingController::class, 'cancel'])->name('cancel');
        });
        // ---------------- Trainings ----------------
        Route::get ('/trainings',                        [EmployeeTrainingController::class, 'index'])->name('trainings.index');
        Route::get ('/my-trainings',                     [EmployeeTrainingController::class, 'myTrainings'])->name('trainings.my-trainings');
        Route::get ('/trainings/{training}',             [EmployeeTrainingController::class, 'show'])->name('trainings.show');
        Route::post('/trainings/{training}/enroll',      [EmployeeTrainingController::class, 'enroll'])->name('trainings.enroll');
        Route::get ('/trainings/{training}/learn',       [EmployeeTrainingController::class, 'learn'])->name('trainings.learn');
        Route::post('/trainings/{training}/progress',    [EmployeeTrainingController::class, 'updateProgress'])->name('trainings.progress');
        Route::post('/trainings/{training}/complete',    [EmployeeTrainingController::class, 'complete'])->name('trainings.complete');
        Route::get ('/trainings/{training}/certificate', [EmployeeTrainingController::class, 'certificate'])->name('trainings.certificate');

        Route::post('/trainings/{training}/sessions/{session}/toggle', [EmployeeTrainingController::class, 'toggleSession'])->name('trainings.session.toggle');
        Route::post('/trainings/{training}/review',                    [EmployeeTrainingController::class, 'review'])->name('trainings.review');

        // ---------------- Webinars ----------------
        Route::get('/webinars', [WebinarController::class, 'index'])
            ->name('webinars');

        Route::get('/my-webinars', [WebinarController::class, 'myWebinars'])
            ->name('webinars.my');

        Route::post('/webinars/{webinar}/register', [WebinarController::class, 'register'])
            ->name('webinars.register');

        Route::get('/webinars/{webinar}', [WebinarController::class, 'show'])
            ->name('webinars.show');

        Route::post('/webinars/{webinar}/feedback', [WebinarFeedbackController::class, 'store'])
            ->name('webinars.feedback');

        Route::get('/webinars/{webinar}/certificate', [CertificateController::class, 'download'])
            ->name('webinars.certificate');
            
            Route::post('webinars/{webinar}/questions', [ParticipantQuestionController::class, 'store'])
    ->name('webinars.questions.store');
    
    
    
    
    
    
    
    
    Route::prefix('workshops')->name('workshops.')->group(function () {
    Route::get('/',                         [EmployeeWorkshopController::class, 'index'])->name('index');
    Route::get('/my',                       [EmployeeWorkshopController::class, 'my'])->name('my');
    Route::get('/{workshop}',               [EmployeeWorkshopController::class, 'show'])->name('show');
    Route::post('/{workshop}/register',     [EmployeeWorkshopController::class, 'register'])->name('register');
    Route::delete('/{workshop}/register',   [EmployeeWorkshopController::class, 'cancel'])->name('cancel');
    Route::post('/{workshop}/submission',   [EmployeeWorkshopController::class, 'submit'])->name('submit');
    Route::post('/{workshop}/feedback',     [EmployeeWorkshopController::class, 'feedback'])->name('feedback');
    Route::get('/{workshop}/certificate',   [EmployeeWorkshopController::class, 'certificate'])->name('certificate');
    Route::post('{workshop}/questions', [WorkshopQuestionController::class, 'store'])->name('questions.store');
});

        // ---------------- Legal Help ----------------
        // fixed segments (create) BEFORE /{legalRequest} wildcard
        Route::prefix('legal-help')->name('legal-help.')->group(function () {
            Route::get('/', [LegalHelpController::class, 'index'])->name('index');
            Route::get('/create', [LegalHelpController::class, 'create'])->name('create');
            Route::post('/', [LegalHelpController::class, 'store'])->name('store');
            Route::get('/{legalRequest}', [LegalHelpController::class, 'show'])->name('show');
            Route::post('/{legalRequest}/messages', [LegalHelpController::class, 'sendMessage'])->name('messages.store');
            Route::post('/{legalRequest}/documents', [LegalHelpController::class, 'uploadDocument'])->name('documents.store');
        });

    // ---------------- Resume Reviews ----------------
Route::prefix('resume-reviews')->name('resume-reviews.')->group(function () {
    Route::get('/', [EmployeeResumeReviewController::class, 'index'])->name('index');
    Route::get('/create', [EmployeeResumeReviewController::class, 'create'])->name('create'); // BEFORE /{review}
    Route::post('/', [EmployeeResumeReviewController::class, 'store'])->name('store');
    Route::get('/{review}', [EmployeeResumeReviewController::class, 'show'])->name('show');
});



Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/count', [NotificationController::class, 'count'])->name('count');
    Route::post('/read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
    Route::get('/{notification}/open', [NotificationController::class, 'open'])->name('open');
    Route::post('/{notification}/read', [NotificationController::class, 'markRead'])->name('read');
});


// ---------------- Investment (Seek Investment) ----------------
// Route names: employee.investments.*   URLs: /employee/investments/...
Route::middleware(EnsureInvestmentRole::class . ':employee')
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


Route::get('/employee/{any?}', function ($any = '') {
    $target = '/employee/' . ltrim($any, '/');
    $qs = request()->getQueryString();
    return redirect($qs ? "{$target}?{$qs}" : $target, 301);
})->where('any', '.*');
