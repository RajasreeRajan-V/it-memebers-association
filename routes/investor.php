<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Investor\InvestorDashboardController;
use App\Http\Controllers\Investment\InvestorExploreController;
use App\Http\Controllers\Investment\InvestorHubController;
use App\Http\Controllers\Investment\InvestmentDocumentController;
use App\Http\Middleware\EnsureInvestmentRole;
use App\Http\Controllers\Investor\ArticleController as InvestorArticleController;
use App\Http\Controllers\Investment\InvestorNotificationController;
use App\Http\Controllers\Investment\AdminInvestmentReviewController;
use App\Http\Controllers\Investment\OwnerInvestmentController;
use App\Http\Controllers\Investment\OwnerInvestorController;
use App\Http\Controllers\Investment\InvestorPitchController;
use App\Http\Controllers\PortalEventController;


Route::middleware(['member.auth:investor'])
    // prefix('investor') removed (already applied in bootstrap/app.php)
    ->name('investor.')
    ->group(function () {

        Route::get('/', fn () => redirect()->route('investor.dashboard'));

        Route::get('/dashboard', [InvestorDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/events', [PortalEventController::class, 'index'])
            ->defaults('audience', 'investor')->name('events.index');


        /*
        |--------------------------------------------------------------------------
        | Explore Investment Opportunities
        |--------------------------------------------------------------------------
        */

        Route::middleware(EnsureInvestmentRole::class . ':investor')->group(function () {

            // Discover, save, express interest, request documents / meetings
            Route::get('/explore', [InvestorExploreController::class, 'index'])
                ->name('explore.index');

            Route::get('/explore/{opportunity}', [InvestorExploreController::class, 'show'])
                ->whereNumber('opportunity')->name('explore.show');

            Route::post('/explore/{opportunity}/save', [InvestorExploreController::class, 'toggleSave'])
                ->whereNumber('opportunity')->name('explore.save');

            Route::post('/explore/{opportunity}/interest', [InvestorExploreController::class, 'expressInterest'])
                ->whereNumber('opportunity')->name('explore.interest');

            Route::post('/explore/{opportunity}/request', [InvestorExploreController::class, 'requestDocument'])
                ->whereNumber('opportunity')->name('explore.request');

            Route::post('/explore/{opportunity}/meeting', [InvestorExploreController::class, 'requestMeeting'])
                ->whereNumber('opportunity')->name('explore.meeting');

            // Protected pitch deck / confidential document download (needs owner approval)
            Route::get('/documents/{opportunity}/{kind}', [InvestmentDocumentController::class, 'download'])
                ->whereNumber('opportunity')->name('documents.download');


            // Investor sections
            Route::get('/saved', [InvestorHubController::class, 'saved'])->name('saved');
            Route::get('/interests', [InvestorHubController::class, 'interests'])->name('interests');
            Route::get('/requests', [InvestorHubController::class, 'requests'])->name('requests');
            Route::get('/connections', [InvestorHubController::class, 'connections'])->name('connections');
            Route::get('/meetings', [InvestorHubController::class, 'meetings'])->name('meetings');

            // Requests that project owners sent to this investor
            Route::get('/pitches', [InvestorPitchController::class, 'index'])->name('pitches.index');
            Route::post('/pitches/{pitch}/respond', [InvestorPitchController::class, 'respond'])
                ->whereNumber('pitch')->name('pitches.respond');

            // Investment preferences (used for matching)
            Route::get('/preferences', [InvestorHubController::class, 'profile'])->name('profile');
            Route::post('/preferences', [InvestorHubController::class, 'updateProfile'])->name('profile.update');
            
            
            Route::get('/articles', [InvestorArticleController::class, 'index'])->name('articles.index');
            Route::get('/articles/create', [InvestorArticleController::class, 'create'])->name('articles.create');
            Route::post('/articles', [InvestorArticleController::class, 'store'])->name('articles.store');
            Route::get('/articles/{article}', [InvestorArticleController::class, 'show'])->whereNumber('article')->name('articles.show');
            Route::post('/articles/{article}/like', [InvestorArticleController::class, 'toggleLike'])->whereNumber('article')->name('articles.like');
            Route::post('/articles/{article}/comments', [InvestorArticleController::class, 'storeComment'])->whereNumber('article')->name('articles.comments.store');
            Route::delete('/articles/comments/{comment}', [InvestorArticleController::class, 'destroyComment'])->whereNumber('comment')->name('articles.comments.destroy');
        });
        
        
        Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/',                     [InvestorNotificationController::class, 'index'])->name('index');
    Route::get('/count',                [InvestorNotificationController::class, 'count'])->name('count');
    Route::post('/read-all',            [InvestorNotificationController::class, 'markAllRead'])->name('readAll');
    Route::get('/{notification}/open',  [InvestorNotificationController::class, 'open'])->name('open');
    Route::post('/{notification}/read', [InvestorNotificationController::class, 'markRead'])->name('read');
});

    });


foreach (array_keys(config('investment.owner_roles')) as $role) {
 
    Route::middleware(['member.auth', EnsureInvestmentRole::class . ':' . $role])
        ->prefix($role . '/investments')
        ->name($role . '.investments.')
        ->group(function () {
 
            // My projects + create / edit
            Route::get('/', [OwnerInvestmentController::class, 'index'])->name('index');
            Route::get('/create', [OwnerInvestmentController::class, 'create'])->name('create');
            Route::post('/', [OwnerInvestmentController::class, 'store'])->name('store');
 
            Route::get('/{opportunity}', [OwnerInvestmentController::class, 'show'])
                ->whereNumber('opportunity')->name('show');
            Route::get('/{opportunity}/edit', [OwnerInvestmentController::class, 'edit'])
                ->whereNumber('opportunity')->name('edit');
            Route::put('/{opportunity}', [OwnerInvestmentController::class, 'update'])
                ->whereNumber('opportunity')->name('update');
 
            // Send for review (admin approves, then investors can see it) / close / delete
            Route::post('/{opportunity}/submit', [OwnerInvestmentController::class, 'submit'])
                ->whereNumber('opportunity')->name('submit');
            Route::post('/{opportunity}/close', [OwnerInvestmentController::class, 'close'])
                ->whereNumber('opportunity')->name('close');
            Route::delete('/{opportunity}', [OwnerInvestmentController::class, 'destroy'])
                ->whereNumber('opportunity')->name('destroy');
 
            // Owner answers investor interest / document requests / meeting requests
            Route::post('/{opportunity}/interests/{interest}/respond', [OwnerInvestmentController::class, 'respondInterest'])
                ->whereNumber(['opportunity', 'interest'])->name('interests.respond');
            Route::post('/{opportunity}/documents/{documentRequest}/respond', [OwnerInvestmentController::class, 'respondDocument'])
                ->whereNumber(['opportunity', 'documentRequest'])->name('documents.respond');
            Route::post('/{opportunity}/meetings/{meeting}/respond', [OwnerInvestmentController::class, 'respondMeeting'])
                ->whereNumber(['opportunity', 'meeting'])->name('meetings.respond');
 
            // Owner downloads their own pitch deck / confidential document
            Route::get('/{opportunity}/download/{kind}', [InvestmentDocumentController::class, 'download'])
                ->whereNumber('opportunity')->name('documents.download');

            // Find investors and send them a project
            Route::get('/investors', [OwnerInvestorController::class, 'index'])->name('investors.index');
            Route::post('/investors/{investorProfile}/request', [OwnerInvestorController::class, 'send'])
                ->whereNumber('investorProfile')->name('investors.request');
        });
}
 
/*
|--------------------------------------------------------------------------
| Admin review (the owner views and investor.explore depend on these)
| Remove this block if you already define admin.investments.* elsewhere.
|--------------------------------------------------------------------------
*/
Route::middleware(['member.auth', EnsureInvestmentRole::class . ':admin,super_admin'])
    ->prefix('admin/investments')
    ->name('admin.investments.')
    ->group(function () {
        Route::get('/', [AdminInvestmentReviewController::class, 'index'])->name('index');
        Route::post('/{opportunity}/approve', [AdminInvestmentReviewController::class, 'approve'])
            ->whereNumber('opportunity')->name('approve');
        Route::post('/{opportunity}/reject', [AdminInvestmentReviewController::class, 'reject'])
            ->whereNumber('opportunity')->name('reject');
        Route::get('/documents/{opportunity}/{kind}', [InvestmentDocumentController::class, 'download'])
            ->whereNumber('opportunity')->name('documents.download');
    });
    


Route::get('/investor/{any?}', function ($any = '') {
    $target = '/investor/' . ltrim($any, '/');
    $qs = request()->getQueryString();
    return redirect($qs ? "{$target}?{$qs}" : $target, 301);
})->where('any', '.*');
