<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\Employer\JobController;
use App\Http\Controllers\Employer\InternshipController;
use App\Http\Controllers\Employer\ProjectController;
use App\Http\Controllers\Employer\StartupProfileController;
use App\Http\Controllers\Employer\ApplicantController;
use App\Http\Controllers\Employer\ArticleController as EmployerArticleController;
use App\Http\Controllers\Employer\EmployerDashboardController;
use App\Http\Controllers\Employer\CandidateInvitationController;
use App\Http\Controllers\Employer\EmployerPortalNotificationController;
use App\Http\Controllers\Employer\ProjectApplicationController;
use App\Http\Controllers\Admin\JobApprovalController;
use App\Http\Controllers\Employee\EmployeeDashboardController;
use App\Http\Controllers\Mentor\MentorDashboardController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PortalEventController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ChangePasswordController;
/*
|--------------------------------------------------------------------------
| MAIN WEBSITE ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home.index');
})->name('home');

Route::get('/about', function () {
    return view('home.about');
})->name('about');

Route::get('/members', function () {
    return view('home.member_guide');
})->name('members');


Route::get('/FAQs', function () {
    return view('home.FAQs');
})->name('FAQs');

Route::get('/register', function () {
    return redirect()->route('registration');
})->name('register');

Route::view('/privacy-policy', 'policies.privacy-policy')
    ->name('privacy.policy');

Route::view('/cookie-policy', 'policies.cookie-policy')
    ->name('cookie.policy');

Route::view('/terms-and-conditions', 'policies.terms-and-conditions')
    ->name('terms.conditions');


/*
|--------------------------------------------------------------------------
| CONTACT PAGE + FORM SUBMISSION
|--------------------------------------------------------------------------
| Public routes: no authentication middleware required.
| The submission route is limited to 5 requests per minute.
*/

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');


/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';


/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| COMMON DASHBOARD
|--------------------------------------------------------------------------
*/

Route::middleware(['member.auth'])->group(function () {

    Route::get('/dashboard', function () {

        $user = auth()->user();

        if (!$user) {
            return redirect()->route('membership');
        }

        switch ($user->role) {
            case 'employer':
                return app(\App\Http\Controllers\Employer\EmployerDashboardController::class)->index();

            case 'employee':
                return app(\App\Http\Controllers\Employee\EmployeeDashboardController::class)->index();

            case 'mentor':
                return app(\App\Http\Controllers\Mentor\MentorDashboardController::class)->index();

            case 'student':
                return app(\App\Http\Controllers\Student\DashboardController::class)->index();

            case 'freelancer':
                return app(\App\Http\Controllers\Freelancer\FreelancerDashboardController::class)->index();

            case 'investor':
                return app(\App\Http\Controllers\Investor\InvestorDashboardController::class)->index();

            default:
                abort(403, 'Unauthorized role: ' . $user->role);
        }

    })->name('dashboard');

});



/*
|--------------------------------------------------------------------------
| EMPLOYER ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['member.auth'])
    ->prefix('employer')
    ->name('employer.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Jobs
        |--------------------------------------------------------------------------
        */

        Route::get('/jobs', [
            JobController::class,
            'index',
        ])->name('jobs.index');

        Route::get('/jobs/create', [
            JobController::class,
            'create',
        ])->name('jobs.create');

        Route::post('/jobs', [
            JobController::class,
            'store',
        ])->name('jobs.store');

        Route::get('/jobs/{job}', [
            JobController::class,
            'show',
        ])->name('jobs.show');

        Route::get('/jobs/{job}/edit', [
            JobController::class,
            'edit',
        ])->name('jobs.edit');

        Route::put('/jobs/{job}', [
            JobController::class,
            'update',
        ])->name('jobs.update');

        Route::delete('/jobs/{job}', [
            JobController::class,
            'destroy',
        ])->name('jobs.destroy');

        Route::patch('/jobs/{job}/toggle-active', [
            JobController::class,
            'toggleActive',
        ])->name('jobs.toggle-active');


        /*
        |--------------------------------------------------------------------------
        | Internships
        |--------------------------------------------------------------------------
        */

        Route::get('/internships', [
            InternshipController::class,
            'index',
        ])->name('internships.index');

        Route::get('/internships/create', [
            InternshipController::class,
            'create',
        ])->name('internships.create');

        Route::post('/internships', [
            InternshipController::class,
            'store',
        ])->name('internships.store');

        Route::get('/internships/{internship}', [
            InternshipController::class,
            'show',
        ])->name('internships.show');

        Route::get('/internships/{internship}/edit', [
            InternshipController::class,
            'edit',
        ])->name('internships.edit');

        Route::put('/internships/{internship}', [
            InternshipController::class,
            'update',
        ])->name('internships.update');

        Route::delete('/internships/{internship}', [
            InternshipController::class,
            'destroy',
        ])->name('internships.destroy');

        Route::patch('/internships/{internship}/toggle-status', [
            InternshipController::class,
            'toggleStatus',
        ])->name('internships.toggle-status');


        /*
        |--------------------------------------------------------------------------
        | Projects
        |--------------------------------------------------------------------------
        */

        Route::get('/projects', [
            ProjectController::class,
            'index',
        ])->name('projects.index');

        Route::get('/projects/create', [
            ProjectController::class,
            'create',
        ])->name('projects.create');

        Route::post('/projects', [
            ProjectController::class,
            'store',
        ])->name('projects.store');

        Route::get('/projects/{project}', [
            ProjectController::class,
            'show',
        ])->name('projects.show');

        Route::get('/projects/{project}/edit', [
            ProjectController::class,
            'edit',
        ])->name('projects.edit');

        Route::put('/projects/{project}', [
            ProjectController::class,
            'update',
        ])->name('projects.update');

        Route::delete('/projects/{project}', [
            ProjectController::class,
            'destroy',
        ])->name('projects.destroy');

        Route::patch('/projects/{project}/toggle-status', [
            ProjectController::class,
            'toggleStatus',
        ])->name('projects.toggle-status');


        /*
        |--------------------------------------------------------------------------
        | Applicants
        |--------------------------------------------------------------------------
        */

        Route::get('/applicants', [
            ApplicantController::class,
            'index',
        ])->name('applicants.index');

        Route::get('/applicants/{applicant}', [
            ApplicantController::class,
            'show',
        ])->name('applicants.show');

        Route::post('/applicants/{application}/status', [
            ApplicantController::class,
            'updateStatus',
        ])->name('applicants.updateStatus');

        Route::post('/applicants/{application}/interview', [
            ApplicantController::class,
            'scheduleInterview',
        ])->name('applicants.scheduleInterview');

        Route::post('/applicants/{application}/interview/cancel', [
            ApplicantController::class,
            'cancelInterview',
        ])->name('applicants.cancelInterview');


        /*
        |--------------------------------------------------------------------------
        | Project Proposals
        |--------------------------------------------------------------------------
        */

        Route::patch('/proposals/{proposal}/status', [
            ProjectApplicationController::class,
            'updateStatus',
        ])->name('proposals.updateStatus');


        /*
        |--------------------------------------------------------------------------
        | Articles
        |--------------------------------------------------------------------------
        */

        Route::get('/articles', [
            EmployerArticleController::class,
            'index',
        ])->name('articles.index');

        Route::get('/articles/{article}', [
            EmployerArticleController::class,
            'show',
        ])->name('articles.show');

        Route::post('/articles/{article}/like', [
            EmployerArticleController::class,
            'toggleLike',
        ])->name('articles.like');

        Route::post('/articles/{article}/comments', [
            EmployerArticleController::class,
            'storeComment',
        ])->name('articles.comments.store');

        Route::delete('/articles/comments/{comment}', [
            EmployerArticleController::class,
            'destroyComment',
        ])->name('articles.comments.destroy');


        /*
        |--------------------------------------------------------------------------
        | Candidate Invitations
        |--------------------------------------------------------------------------
        */

        Route::post('/candidates/{candidate}/invite', [
            CandidateInvitationController::class,
            'send',
        ])->name('candidates.invite');


        /*
        |--------------------------------------------------------------------------
        | Employer Notifications
        |--------------------------------------------------------------------------
        */

        Route::get('/notifications', [
            EmployerPortalNotificationController::class,
            'index',
        ])->name('notifications.index');

        Route::patch('/notifications/{id}/read', [
            EmployerPortalNotificationController::class,
            'markAsRead',
        ])->name('notifications.read');

        Route::patch('/notifications/{id}/unread', [
            EmployerPortalNotificationController::class,
            'markAsUnread',
        ])->name('notifications.unread');

        Route::patch('/notifications/read-all', [
            EmployerPortalNotificationController::class,
            'markAllAsRead',
        ])->name('notifications.readAll');

        Route::delete('/notifications/{id}', [
            EmployerPortalNotificationController::class,
            'destroy',
        ])->name('notifications.destroy');

    });


/*
|--------------------------------------------------------------------------
| WEBSITE FORGOT PASSWORD & RESET PASSWORD
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Show Forgot Password Page
    Route::get('/web-forgot', [
        PasswordResetLinkController::class,
        'create',
    ])->name('password.request');

    // Send Password Reset Link
    Route::post('/web-forgot', [
        PasswordResetLinkController::class,
        'store',
    ])->middleware('throttle:6,1')
      ->name('password.email');

    // Show Reset Password Page
    Route::get('/web-reset/{token}', [
        NewPasswordController::class,
        'create',
    ])->name('password.reset');

    // Update Password
    Route::post('/web-reset', [
        NewPasswordController::class,
        'store',
    ])->middleware('throttle:6,1')
      ->name('password.update');

});

Route::middleware('member.auth')->group(function () {
    Route::get('/change-password', [ChangePasswordController::class, 'edit'])->name('password.change');
    Route::put('/change-password', [ChangePasswordController::class, 'update'])->name('password.change.update');
});
/*
|--------------------------------------------------------------------------
| PUBLIC CANDIDATE INVITATION
|--------------------------------------------------------------------------
*/

Route::get('/job-invitations/{token}', [
    CandidateInvitationController::class,
    'open',
])->name('job.invitations.open');


/*
|--------------------------------------------------------------------------
| ADMIN JOB APPROVAL
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Job Approval
        |--------------------------------------------------------------------------
        */

        Route::get('/jobs', [
            JobApprovalController::class,
            'index',
        ])->name('jobs.index');

        Route::post('/jobs/{job}/approve', [
            JobApprovalController::class,
            'approve',
        ])->name('jobs.approve');

        Route::post('/jobs/{job}/reject', [
            JobApprovalController::class,
            'reject',
        ])->name('jobs.reject');

    });
    
    Route::get('/events', [PortalEventController::class, 'index'])
    ->defaults('audience', 'website')
    ->name('events.portal');
    
    Route::get('/payment/{user}', [RegistrationController::class, 'showPayment'])->name('payment.show');
Route::post('/payment/{user}/order', [PaymentController::class, 'createOrder'])->name('payment.order');
Route::post('/payment/{user}/verify', [PaymentController::class, 'verify'])->name('payment.verify');


/*
|--------------------------------------------------------------------------
| Storage Fallback Route (Serving public files when symlinks are broken)
|--------------------------------------------------------------------------
*/
Route::get('/storage/{path}', function ($path) {
    $clean = ltrim($path, '/');
    $clean = preg_replace('#^(?:it-memebers-association/public/|public/|storage/)#', '', $clean);

    $candidates = [
        storage_path('app/public/' . $clean),
        storage_path('app/' . $clean),
        storage_path('app/private/' . $clean),
        public_path('storage/' . $clean),
        public_path($clean),
    ];

    foreach ($candidates as $candidate) {
        if (file_exists($candidate) && is_file($candidate)) {
            $mime = @mime_content_type($candidate) ?: 'application/octet-stream';
            return response()->file($candidate, [
                'Content-Type'        => $mime,
                'Content-Disposition' => 'inline; filename="' . basename($candidate) . '"',
            ]);
        }
    }

    abort(404, 'File not found on server.');
})->where('path', '.*')->name('storage.fallback');