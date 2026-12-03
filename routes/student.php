<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Shared\ParticipantQuestionController;
use App\Http\Controllers\PortalEventController;
use App\Http\Controllers\Student\WebinarFeedbackController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\MentorController;
use App\Http\Controllers\Student\ResumeReviewController;
use App\Http\Controllers\Student\WebinarController;
use App\Http\Controllers\Student\RequestController;
use App\Http\Controllers\Student\SessionController;
use App\Http\Controllers\Student\InternshipModuleController as StudentInternshipModuleController;
use App\Http\Controllers\Mentor\SessionSchedulingController;
use App\Http\Controllers\Student\ProfileController;
use App\Http\Controllers\Student\NotificationController;
use App\Http\Controllers\Student\SupportController;
use App\Http\Controllers\Student\SearchController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Controllers\Student\FeedbackController;
use App\Http\Controllers\Student\TrainingController as StudentTraining;
use App\Http\Controllers\Student\MockInterviewController as StudentMockInterviewController;
use App\Http\Controllers\Student\JobController as StudentJobController;
use App\Http\Controllers\Student\InternshipController as StudentInternshipController;
use App\Http\Controllers\Student\ArticleController as StudentArticleController;
use App\Http\Controllers\Student\WorkshopController as StudentWorkshopController;
use App\Http\Controllers\Student\Studentprojectcontroller;

Route::middleware(['member.auth:student'])
    ->name('student.')
    ->group(function () {

        
 /*
        |--------------------------------------------------------------------------
        | Student-freelancer job 
        |--------------------------------------------------------------------------
        */
Route::get('/projects', [Studentprojectcontroller::class, 'index'])->name('projects.index');

Route::post('/projects/apply', [Studentprojectcontroller::class, 'apply'])->name('projects.apply');

Route::post('/projects/{project}/save', [Studentprojectcontroller::class, 'save'])->name('save-project');

Route::delete('/projects/{project}/save', [Studentprojectcontroller::class, 'unsave'])->name('unsave-project');

Route::post('/projects/{project}/archive', [Studentprojectcontroller::class, 'archive'])->name('archive-project');

Route::get('/saved-projects', [Studentprojectcontroller::class, 'savedProjects'])->name('saved-projects');

Route::get('/applied', [Studentprojectcontroller::class, 'applied'])->name('applied');

Route::get('/in-progress', [Studentprojectcontroller::class, 'inProgress'])->name('in-progress');

Route::get('/hired', [Studentprojectcontroller::class, 'hired'])->name('hired');

Route::get('/archived', [Studentprojectcontroller::class, 'archived'])->name('archived');
Route::delete('/projects/{project}/archive', [Studentprojectcontroller::class, 'unarchive'])->name('unarchive-project');

Route::post('/resume', [Studentprojectcontroller::class, 'uploadResume'])->name('resume.upload');

Route::get('/contracts/{application}', [Studentprojectcontroller::class, 'viewContract'])
    ->name('contract.view');
    
    
Route::post('/contracts/{application}/signed', [Studentprojectcontroller::class, 'uploadSignedContract'])
    ->name('contract.upload-signed');
    
Route::get('/contracts/{application}/signed', [Studentprojectcontroller::class, 'viewSignedContract'])
    ->name('contract.view-signed');
    
 Route::get ('/contract/{application}',         [Studentprojectcontroller::class, 'viewContract'])->name('student.contract.view');



        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [StudentDashboardController::class, 'index']
        )->name('dashboard');

        Route::get('/events', [PortalEventController::class, 'index'])
            ->defaults('audience', 'student')->name('events.index');


        /*
        |--------------------------------------------------------------------------
        | Mentors
        |--------------------------------------------------------------------------
        */

        Route::prefix('mentors')
            ->name('mentors.')
            ->group(function () {

                Route::get(
                    '/',
                    [MentorController::class, 'index']
                )->name('index');

                Route::get(
                    '/{mentor}',
                    [MentorController::class, 'show']
                )->name('show');

                Route::get(
                    '/{mentor}/request',
                    [MentorController::class, 'requestForm']
                )->name('request');

                Route::post(
                    '/{mentor}/request',
                    [MentorController::class, 'storeRequest']
                )->name('request.store');
            });


        /*
        |--------------------------------------------------------------------------
        | My Mentorship
        |--------------------------------------------------------------------------
        */

        Route::prefix('mentorship')
            ->name('mentorship.')
            ->group(function () {

                Route::get(
                    '/',
                    [RequestController::class, 'index']
                )->name('index');

                Route::get(
                    '/pending',
                    [RequestController::class, 'pending']
                )->name('pending');

                Route::post(
                    '/requests/{mentorshipRequest}/accept-suggestion',
                    [RequestController::class, 'acceptSuggestion']
                )->name('accept-suggestion');

                Route::delete(
                    '/requests/{mentorshipRequest}',
                    [RequestController::class, 'cancel']
                )->name('cancel');
            });


        /*
        |--------------------------------------------------------------------------
        | Mentorship Requests
        |--------------------------------------------------------------------------
        */

        Route::prefix('requests')
            ->name('requests.')
            ->group(function () {

                Route::get(
                    '/',
                    [RequestController::class, 'index']
                )->name('index');

                Route::get(
                    '/pending',
                    [RequestController::class, 'pending']
                )->name('pending');

                Route::get(
                    '/accepted',
                    [RequestController::class, 'accepted']
                )->name('accepted');

                Route::delete(
                    '/{request}',
                    [RequestController::class, 'cancel']
                )->name('cancel');
            });


        /*
        |--------------------------------------------------------------------------
        | Mentorship Sessions
        |--------------------------------------------------------------------------
        */

        Route::prefix('sessions')
            ->name('sessions.')
            ->group(function () {

                Route::get(
                    '/upcoming',
                    [SessionController::class, 'upcoming']
                )->name('upcoming');

                Route::get(
                    '/completed',
                    [SessionController::class, 'completed']
                )->name('completed');

                Route::get(
                    '/{session}',
                    [SessionController::class, 'show']
                )->name('show');

                Route::post(
                    '/{session}/confirm',
                    [SessionController::class, 'confirm']
                )->name('confirm');

                Route::post(
                    '/{session}/feedback',
                    [SessionController::class, 'storeFeedback']
                )->name('feedback');

                Route::post(
                    '/{session}/cancel',
                    [SessionSchedulingController::class, 'cancel']
                )->name('cancel');
            });


        /*
        |--------------------------------------------------------------------------
        | Mentorship Feedback
        |--------------------------------------------------------------------------
        */

          Route::prefix('mentorship/{mentorship}/feedback')
            ->name('mentorship.feedback.')
            ->group(function () {

                Route::get(
                    '/',
                    [FeedbackController::class, 'create']
                )->name('create');

                Route::post(
                    '/',
                    [FeedbackController::class, 'store']
                )->name('store');
            });


        /*
        |--------------------------------------------------------------------------
        | Jobs
        |--------------------------------------------------------------------------
        */

Route::prefix('jobs')
    ->name('jobs.')
    ->group(function () {
 
        Route::get(
            '/',
            [StudentJobController::class, 'index']
        )->name('index');
 
        Route::post(
            '/{job}/apply',
            [StudentJobController::class, 'apply']
        )->name('apply');
 
        Route::post(
            '/{job}/save',
            [StudentJobController::class, 'toggleSave']
        )->name('save');
 
        Route::get(
            '/saved',
            [StudentJobController::class, 'saved']
        )->name('saved');
 
        Route::get(
            '/applied',
            [StudentJobController::class, 'applied']
        )->name('applied');
 
        Route::get(
            '/interviews',
            [StudentJobController::class, 'interviews']
        )->name('interviews');
 
        Route::get(
            '/in-progress',
            [StudentJobController::class, 'inProgress']
        )->name('in-progress');
 
        Route::get(
            '/hired',
            [StudentJobController::class, 'hired']
        )->name('hired');
 
        Route::get(
            '/archived',
            [StudentJobController::class, 'archived']
        )->name('archived');
 
        // Job details modal is inline on the index page, but a dedicated
        // "show" route is useful for deep-linking from other pages.
        Route::get(
            '/{job}',
            [StudentJobController::class, 'show']
        )->name('show');
    });

        /*
        |--------------------------------------------------------------------------
        | INTERNSHIPS
        |--------------------------------------------------------------------------
        */

        Route::prefix('internships')
            ->name('internships.')
            ->group(function () {


                /*
                |--------------------------------------------------------------------------
                | All Internships
                |--------------------------------------------------------------------------
                */

                Route::get(
                    '/',
                    [StudentInternshipController::class, 'index']
                )->name('index');


                /*
                |--------------------------------------------------------------------------
                | My Applications
                |--------------------------------------------------------------------------
                */

                Route::get(
                    '/applications',
                    [StudentInternshipController::class, 'applications']
                )->name('applications');


                /*
                |--------------------------------------------------------------------------
                | Certificate Download
                |--------------------------------------------------------------------------
                |
                | This must be BEFORE:
                | /certificates/{application}
                |
                */

                Route::get(
                    '/certificates/{application}/download',
                    [StudentInternshipController::class, 'downloadCertificate']
                )->name('certificates.download');


                /*
                |--------------------------------------------------------------------------
                | View Certificate
                |--------------------------------------------------------------------------
                */

                Route::get(
                    '/certificates/{application}',
                    [StudentInternshipController::class, 'certificate']
                )->name('certificates.show');


                /*
                |--------------------------------------------------------------------------
                | My Internships
                |--------------------------------------------------------------------------
                */

                Route::get(
                    '/my',
                    [StudentInternshipController::class, 'myInternships']
                )->name('my');


                /*
                |--------------------------------------------------------------------------
                | Certificate List
                |--------------------------------------------------------------------------
                */

                Route::get(
                    '/certificates',
                    [StudentInternshipController::class, 'certificates']
                )->name('certificates');


                /*
                |--------------------------------------------------------------------------
                | Apply
                |--------------------------------------------------------------------------
                */

                Route::post(
                    '/{internship}/apply',
                    [StudentInternshipController::class, 'apply']
                )->name('apply');


                /*
                |--------------------------------------------------------------------------
                | View Internship
                |--------------------------------------------------------------------------
                */

                Route::get(
                    '/{internship}',
                    [StudentInternshipController::class, 'show']
                )->name('show');


                /*
                |--------------------------------------------------------------------------
                | Learning Modules
                |--------------------------------------------------------------------------
                */

                Route::prefix('{internship}/modules')
                    ->name('modules.')
                    ->group(function () {


                        /*
                        |--------------------------------------------------------------------------
                        | Module List
                        |--------------------------------------------------------------------------
                        */

                        Route::get(
                            '/',
                            [StudentInternshipModuleController::class, 'index']
                        )->name('index');


                        /*
                        |--------------------------------------------------------------------------
                        | Module Details
                        |--------------------------------------------------------------------------
                        */

                        Route::get(
                            '/{module}',
                            [StudentInternshipModuleController::class, 'show']
                        )->name('show');


                        /*
                        |--------------------------------------------------------------------------
                        | Task Details
                        |--------------------------------------------------------------------------
                        */

                        Route::get(
                            '/{module}/tasks/{task}',
                            [StudentInternshipModuleController::class, 'task']
                        )->name('tasks.show');


                        /*
                        |--------------------------------------------------------------------------
                        | Submit Task
                        |--------------------------------------------------------------------------
                        */

                        Route::post(
                            '/{module}/tasks/{task}/submit',
                            [StudentInternshipModuleController::class, 'submit']
                        )->name('tasks.submit');
                    });
            });


        /*
        |--------------------------------------------------------------------------
        | Resume Review
        |--------------------------------------------------------------------------
        */

        Route::prefix('resume-reviews')
            ->name('resume-review.')
            ->group(function () {

                Route::get(
                    '/',
                    [ResumeReviewController::class, 'index']
                )->name('index');

                Route::get(
                    '/create',
                    [ResumeReviewController::class, 'create']
                )->name('create');

                Route::post(
                    '/',
                    [ResumeReviewController::class, 'store']
                )->name('store');

                Route::get(
                    '/{review}',
                    [ResumeReviewController::class, 'show']
                )->name('show');
            });



                /*
        |--------------------------------------------------------------------------
        | Articles
        |--------------------------------------------------------------------------
        */

        Route::prefix('articles')
            ->name('articles.')
            ->group(function () {

                Route::get(
                    '/',
                    [StudentArticleController::class, 'index']
                )->name('index');

                Route::get(
                    '/{article}',
                    [StudentArticleController::class, 'show']
                )->name('show');

                Route::post(
                    '/{article}/like',
                    [StudentArticleController::class, 'toggleLike']
                )->name('like');

                Route::post(
                    '/{article}/comments',
                    [StudentArticleController::class, 'storeComment']
                )->name('comments.store');

Route::delete(
    '/{article}/comments/{comment}',
    [StudentArticleController::class, 'destroyComment']
)->name('comments.destroy');
            });
     
 
 /*
|--------------------------------------------------------------------------
| Trainings
|--------------------------------------------------------------------------
*/

Route::get ('trainings',                        [StudentTraining::class, 'index'])->name('trainings.index');
Route::get ('my-trainings',                     [StudentTraining::class, 'myTrainings'])->name('trainings.my-trainings');
Route::get ('trainings/{training}',             [StudentTraining::class, 'show'])->name('trainings.show');
Route::post('trainings/{training}/enroll',      [StudentTraining::class, 'enroll'])->name('trainings.enroll');
Route::get ('trainings/{training}/learn',       [StudentTraining::class, 'learn'])->name('trainings.learn');
Route::post('trainings/{training}/progress',    [StudentTraining::class, 'updateProgress'])->name('trainings.progress');
Route::post('trainings/{training}/complete',    [StudentTraining::class, 'complete'])->name('trainings.complete');
Route::get ('trainings/{training}/certificate', [StudentTraining::class, 'certificate'])->name('trainings.certificate');

Route::post('trainings/{training}/sessions/{session}/toggle', [StudentTraining::class, 'toggleSession'])->name('trainings.session.toggle');
Route::post('trainings/{training}/review',                    [StudentTraining::class, 'review'])->name('trainings.review');


        /*
        |--------------------------------------------------------------------------
        | Mock Interviews
        |--------------------------------------------------------------------------
        | Inherits 'member.auth' middleware and the 'student.' name prefix from
        | the outer group above (no URL prefix, matching the sibling groups
        | such as 'mentors', 'mentorship', 'resume-review'). Registers as:
        |   student.mock-interviews.index  -> GET  /mock-interviews
        |   student.mock-interviews.show   -> GET  /mock-interviews/{mockInterview}
        |   etc.
        */

        Route::prefix('mock-interviews')->name('mock-interviews.')->group(function () {
            Route::get('/', [StudentMockInterviewController::class, 'index'])->name('index');
            Route::get('/create', [StudentMockInterviewController::class, 'create'])->name('create');
            Route::post('/', [StudentMockInterviewController::class, 'store'])->name('store');
            Route::get('/{mockInterview}', [StudentMockInterviewController::class, 'show'])->name('show');
            Route::patch('/{mockInterview}/cancel', [StudentMockInterviewController::class, 'cancel'])->name('cancel');
            Route::post('/{mockInterview}/feedback', [StudentMockInterviewController::class, 'storeFeedback'])->name('feedback');
        });


        /*
        |--------------------------------------------------------------------------
        | Webinars
        |--------------------------------------------------------------------------
        */

        Route::prefix('webinars')
            ->name('webinars.')
            ->group(function () {

                Route::get(
                    '/',
                    [WebinarController::class, 'index']
                )->name('index');

                Route::post(
                    '/{webinar}/register',
                    [WebinarController::class, 'register']
                )->name('register');

                Route::post(
                    '/{webinar}/feedback',
                    [WebinarFeedbackController::class, 'store']
                )->name('feedback');

                Route::get(
                    '/{webinar}/certificate',
                    [CertificateController::class, 'download']
                )->name('certificate');

                Route::get(
                    '/{webinar}',
                    [WebinarController::class, 'show']
                )->name('show');
            });

        Route::get(
            '/my-webinars',
            [WebinarController::class, 'myWebinars']
        )->name('webinars.my');

Route::post('webinars/{webinar}/questions', [ParticipantQuestionController::class, 'store'])
    ->name('webinars.questions.store');
    
    

    
    
    
    
    /*
        |--------------------------------------------------------------------------
        | Workshops
        |--------------------------------------------------------------------------
        */

    Route::prefix('workshops')->name('workshops.')->group(function () {
        Route::get('/',                         [StudentWorkshopController::class, 'index'])->name('index');
        Route::get('/my',                       [StudentWorkshopController::class, 'my'])->name('my');
        Route::get('/{workshop}',               [StudentWorkshopController::class, 'show'])->name('show');
        Route::post('/{workshop}/register',     [StudentWorkshopController::class, 'register'])->name('register');
        Route::delete('/{workshop}/register',   [StudentWorkshopController::class, 'cancel'])->name('cancel');
        Route::post('/{workshop}/submission',   [StudentWorkshopController::class, 'submit'])->name('submit');
        Route::post('/{workshop}/feedback',     [StudentWorkshopController::class, 'feedback'])->name('feedback');
        Route::get('/{workshop}/certificate',   [StudentWorkshopController::class, 'certificate'])->name('certificate');

        // Participant asks the mentor a question (used by shared/workshops/_qa.blade.php)
        Route::post('/{workshop}/questions',    [StudentWorkshopController::class, 'askQuestion'])->name('questions.store');
    });

        /*
        |--------------------------------------------------------------------------
        | Profile
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/profile',
            [ProfileController::class, 'show']
        )->name('profile');

        Route::put(
            '/profile',
            [ProfileController::class, 'update']
        )->name('profile.update');


        /*
        |--------------------------------------------------------------------------
        | Settings
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/settings',
            [ProfileController::class, 'settings']
        )->name('settings');

        Route::put(
            '/settings',
            [ProfileController::class, 'updateSettings']
        )->name('settings.update');


               /*
        |--------------------------------------------------------------------------
        | Notifications
        |--------------------------------------------------------------------------
        */

        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/',                     [NotificationController::class, 'index'])->name('index');
            Route::get('/count',                [NotificationController::class, 'count'])->name('count');
            Route::post('/read-all',            [NotificationController::class, 'markAllRead'])->name('readAll');
            Route::get('/{notification}/open',  [NotificationController::class, 'open'])->name('open');
            Route::post('/{notification}/read', [NotificationController::class, 'markRead'])->name('read');
        });


        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/search',
            [SearchController::class, 'index']
        )->name('search');


        /*
        |--------------------------------------------------------------------------
        | How It Works
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/how-it-works',
            function () {
                return view('students.how-it-works');
            }
        )->name('how-it-works');


        /*
        |--------------------------------------------------------------------------
        | Support
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/support',
            [SupportController::class, 'index']
        )->name('support');

        Route::post(
            '/support',
            [SupportController::class, 'store']
        )->name('support.store');


        /*
        |--------------------------------------------------------------------------
        | Logout
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/logout',
            [ProfileController::class, 'logout']
        )->name('logout');
    });
/*
|--------------------------------------------------------------------------
| Funding Opportunities (Seek Investment) - Student
| Route names: student.investments.*   URLs: /student/investments/...
|--------------------------------------------------------------------------
*/
Route::middleware(['member.auth', \App\Http\Middleware\EnsureInvestmentRole::class . ':student'])
    ->prefix('investments')
    ->name('student.investments.')
    ->group(function () {
        $owner = \App\Http\Controllers\Investment\OwnerInvestmentController::class;
        $docs  = \App\Http\Controllers\Investment\InvestmentDocumentController::class;

        Route::get('/', [$owner, 'index'])->name('index');
        Route::get('/create', [$owner, 'create'])->name('create');
        Route::post('/', [$owner, 'store'])->name('store');
        Route::get('/{opportunity}', [$owner, 'show'])->whereNumber('opportunity')->name('show');
        Route::get('/{opportunity}/edit', [$owner, 'edit'])->whereNumber('opportunity')->name('edit');
        Route::put('/{opportunity}', [$owner, 'update'])->whereNumber('opportunity')->name('update');
        Route::post('/{opportunity}/submit', [$owner, 'submit'])->whereNumber('opportunity')->name('submit');
        Route::post('/{opportunity}/close', [$owner, 'close'])->whereNumber('opportunity')->name('close');
        Route::delete('/{opportunity}', [$owner, 'destroy'])->whereNumber('opportunity')->name('destroy');

        Route::post('/{opportunity}/interests/{interest}', [$owner, 'respondInterest'])
            ->whereNumber(['opportunity', 'interest'])->name('interests.respond');
        Route::post('/{opportunity}/document-requests/{documentRequest}', [$owner, 'respondDocument'])
            ->whereNumber(['opportunity', 'documentRequest'])->name('documents.respond');
        Route::post('/{opportunity}/meetings/{meeting}', [$owner, 'respondMeeting'])
            ->whereNumber(['opportunity', 'meeting'])->name('meetings.respond');

        Route::get('/{opportunity}/documents/{kind}', [$docs, 'download'])
            ->whereNumber('opportunity')->name('documents.download');
    });


Route::get('/student/{any?}', function ($any = '') {
    $target = '/student/' . ltrim($any, '/');
    $qs = request()->getQueryString();
    return redirect($qs ? "{$target}?{$qs}" : $target, 301);
})->where('any', '.*');
