<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Investment\OwnerInvestmentController;
use App\Http\Controllers\Investment\InvestmentDocumentController;
use App\Http\Middleware\EnsureInvestmentRole;
use App\Http\Controllers\Freelancer\FreelancerDashboardController;
use App\Http\Controllers\Freelancer\BidController;
use App\Http\Controllers\Freelancer\FreelancerWorkController;
use App\Http\Controllers\Employer\FreelancerBidController;
use App\Http\Controllers\Freelancer\FreelancersJobController;
use App\Http\Controllers\Freelancer\FreelancerWorkReportController;
use App\Http\Controllers\Freelancer\FreelancerServiceController;
use App\Http\Controllers\Freelancer\FreelancerServiceInquiryController;
use App\Http\Controllers\Freelancer\ArticleController as FreelancerArticleController;
use App\Http\Controllers\Freelancer\FreelancerNotificationController;
use App\Http\Controllers\PortalEventController;

Route::middleware(['member.auth:freelancer'])
    ->name('freelancer.')
    ->group(function () {

        Route::get('/dashboard', [FreelancerDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/about', [FreelancerDashboardController::class, 'about'])
            ->name('about');

        // Jobs listing page (this was missing — caused the 404)
        Route::get('/job', [FreelancerDashboardController::class, 'job'])
            ->name('job');

        // Job alerts subscription (Get Job Alerts form)
        Route::post('/job-alerts', [FreelancerDashboardController::class, 'subscribeAlert'])
            ->middleware('throttle:5,1')
            ->name('job-alerts.subscribe');

        Route::get('/bid/{project}/edit', [BidController::class, 'edit'])
            ->name('bid.edit');

        Route::post('/bid/submit', [BidController::class, 'store'])
            ->name('bid.submit');

        Route::post('/resume/upload', [FreelancerDashboardController::class, 'uploadResume'])
            ->name('resume.upload');

        Route::get('/saved-jobs', [FreelancerWorkController::class, 'savedJobs'])
            ->name('saved-jobs');

        Route::post('/saved-jobs/{project}', [FreelancerWorkController::class, 'saveJob'])
            ->name('save-job');

        Route::delete('/saved-jobs/{project}', [FreelancerWorkController::class, 'unsaveJob'])
            ->name('unsave-job');

        Route::get('/applied-jobs', [FreelancerWorkController::class, 'appliedJobs'])
            ->name('applied');

        Route::get('/my-proposals', [FreelancerWorkController::class, 'proposals'])
            ->name('proposals');

        Route::get('/interviews', [FreelancerWorkController::class, 'interviews'])
            ->name('interviews');

        Route::get('/in-progress', [FreelancerWorkController::class, 'inProgress'])
            ->name('in-progress');

        Route::get('/hired', [FreelancerWorkController::class, 'hired'])
            ->name('hired');

        Route::get('/archived', [FreelancersJobController::class, 'archived'])
            ->name('archived');

        Route::get('/employer/bids/{bid}', [FreelancerBidController::class, 'show'])
            ->name('employer.bids.show');

        Route::post('/employer/bids/{bid}/proceed', [FreelancerBidController::class, 'proceed'])
            ->name('employer.bids.proceed');

        Route::post('/employer/bids/{bid}/reject', [FreelancerBidController::class, 'reject'])
            ->name('employer.bids.reject');

        Route::post('/jobs/{project}/archive', [FreelancersJobController::class, 'archiveJob'])
            ->name('archive-job');

        Route::delete('/jobs/{project}/archive', [FreelancersJobController::class, 'unarchiveJob'])
            ->name('unarchive-job');

        Route::get('/bids/{bid}/contract/{type?}', [FreelancerWorkController::class, 'downloadContract'])
            ->where('type', 'contract|signed')
            ->name('contract.download');

        Route::post('/bids/{bid}/signed-contract', [FreelancerWorkController::class, 'uploadSignedContract'])
            ->name('contract.upload-signed');

        Route::get('/work-reports', [FreelancerWorkReportController::class, 'index'])
            ->name('work-reports.index');

        Route::post('/work-reports', [FreelancerWorkReportController::class, 'store'])
            ->name('work-reports.store');

        Route::get('/work-reports/{report}/attachment', [FreelancerWorkReportController::class, 'attachment'])
            ->name('work-reports.attachment');

        Route::get('/signed-jobs', [FreelancerWorkReportController::class, 'signedJobs'])
            ->name('signed-jobs');

        Route::resource('services', FreelancerServiceController::class)->except('show');

        Route::get('/inquiries', [FreelancerServiceInquiryController::class, 'index'])
            ->name('inquiries.index');

        // ---------------- Articles ----------------
        Route::get('/articles', [FreelancerArticleController::class, 'index'])
            ->name('articles.index');

        Route::get('/articles/create', [FreelancerArticleController::class, 'create'])
            ->name('articles.create');

        Route::post('/articles', [FreelancerArticleController::class, 'store'])
            ->name('articles.store');

        Route::get('/articles/{article}', [FreelancerArticleController::class, 'show'])
            ->name('articles.show');

        Route::post('/articles/{article}/like', [FreelancerArticleController::class, 'toggleLike'])
            ->name('articles.like');

        Route::post('/articles/{article}/comments', [FreelancerArticleController::class, 'storeComment'])
            ->name('articles.comments.store');

        Route::delete('/articles/comments/{comment}', [FreelancerArticleController::class, 'destroyComment'])
            ->name('articles.comments.destroy');

        // ---------------- Notifications ----------------
        Route::get('/notifications', [FreelancerNotificationController::class, 'index'])
            ->name('notifications.index');

        Route::post('/notifications/read-all', [FreelancerNotificationController::class, 'readAll'])
            ->name('notifications.read-all');

        Route::get('/notifications/{notification}/read', [FreelancerNotificationController::class, 'read'])
            ->name('notifications.read');

        Route::post('/notifications/{notification}/mark-read', [FreelancerNotificationController::class, 'markRead'])
            ->name('notifications.mark-read');

        Route::delete('/notifications/{notification}', [FreelancerNotificationController::class, 'destroy'])
            ->name('notifications.destroy');

        // ---------------- Events ----------------
        Route::get('events', [PortalEventController::class, 'index'])
            ->defaults('audience', 'freelancer')
            ->name('events.index');

        // ---------------- Funding Opportunities (Seek Investment) ----------------
        // Route names: freelancer.investments.*   URLs: /freelancer/investments/...
        Route::middleware(EnsureInvestmentRole::class . ':freelancer')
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


Route::get('/freelancer/{any?}', function ($any = '') {
    $target = '/freelancer/' . ltrim($any, '/');
    $qs = request()->getQueryString();
    return redirect($qs ? "{$target}?{$qs}" : $target, 301);
})->where('any', '.*');
