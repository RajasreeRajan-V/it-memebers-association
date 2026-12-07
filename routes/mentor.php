<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Mentor\WorkshopController as MentorWorkshopController;
use App\Http\Controllers\Mentor\WorkshopParticipantController;
use App\Http\Controllers\Mentor\MentorDashboardController;
use App\Http\Controllers\Mentor\MenteeController;
use App\Http\Controllers\Mentor\ResumeReviewController;
use App\Http\Controllers\Mentor\WebinarController;
use App\Http\Controllers\Mentor\WebinarAttendanceController;
use App\Http\Controllers\Mentor\WebinarQuestionController as MentorWebinarQuestionController;
use App\Http\Controllers\Mentor\SessionSchedulingController;
use App\Http\Controllers\Mentor\SessionLifecycleController;
use App\Http\Controllers\Mentor\CompleteMentorshipController;
use App\Http\Controllers\Mentor\TrainingController as MentorTraining;
use App\Http\Controllers\Mentor\MockInterviewController as MentorMockInterviewController;
use App\Http\Controllers\Mentor\ArticleController;
use App\Http\Controllers\Mentor\WebinarRegistrationController;
use App\Http\Controllers\Mentor\WebinarFeedbackController as MentorWebinarFeedbackController;
use App\Http\Controllers\Mentor\NotificationController;
use App\Http\Controllers\PortalEventController;
use App\Http\Controllers\Shared\WorkshopQuestionController;
Route::middleware(['member.auth:mentor'])
    ->name('mentor.')
    ->group(function () {

        Route::get('/', fn () => redirect()->route('mentor.dashboard'));

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [MentorDashboardController::class, 'index']
        )->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | My Mentees / Mentorship Requests
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/mentees',
            [MenteeController::class, 'index']
        )->name('mentees.index');

        Route::get(
            '/mentees/{mentee}',
            [MenteeController::class, 'show']
        )->name('mentees.show');

        Route::post(
            '/mentees/requests/{mentorshipRequest}/accept',
            [MenteeController::class, 'acceptRequest']
        )->name('requests.accept');

        Route::post(
            '/mentees/requests/{mentorshipRequest}/reject',
            [MenteeController::class, 'rejectRequest']
        )->name('requests.reject');

        Route::post(
            '/mentees/requests/{mentorshipRequest}/suggest-time',
            [MenteeController::class, 'suggestTime']
        )->name('requests.suggest-time');
        
Route::post('/mentees/{mentee}/remove', [MenteeController::class, 'remove'])
    ->name('mentees.remove');   // becomes mentor.mentees.remove

        /*
        |--------------------------------------------------------------------------
        | Complete Mentorship
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/mentees/{mentee}/complete',
            [CompleteMentorshipController::class, 'complete']
        )->name('mentees.complete');


        /*
        |--------------------------------------------------------------------------
        | Session Scheduling
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/mentees/{mentee}/sessions/create',
            [SessionSchedulingController::class, 'create']
        )->name('sessions.create');

        Route::post(
            '/mentees/{mentee}/sessions',
            [SessionSchedulingController::class, 'store']
        )->name('sessions.store');

        Route::post(
            '/sessions/{session}/reschedule',
            [SessionSchedulingController::class, 'reschedule']
        )->name('sessions.reschedule');

        Route::post(
            '/sessions/{session}/cancel',
            [SessionSchedulingController::class, 'cancel']
        )->name('sessions.cancel');
        
        Route::get(
    '/sessions/{session}/edit',
    [SessionSchedulingController::class, 'edit']
)->name('sessions.edit');

Route::put(
    '/sessions/{session}',
    [SessionSchedulingController::class, 'update']
)->name('sessions.update');

/*
|--------------------------------------------------------------------------
| Articles
|--------------------------------------------------------------------------
*/

Route::get(
    '/articles',
    [ArticleController::class, 'index']
)->name('articles.index');

Route::get(
    '/articles/{article}',
    [ArticleController::class, 'show']
)->name('articles.show')
 ->missing(fn () => redirect()->route('mentor.articles.index'));

Route::post(
    '/articles/{article}/like',
    [ArticleController::class, 'toggleLike']
)->name('articles.like');

/*
|--------------------------------------------------------------------------
| Article Comments
|--------------------------------------------------------------------------
*/

Route::get(
    '/articles/{article}/comments',
    [ArticleController::class, 'comments']
)->name('articles.comments.index');

Route::post(
    '/articles/{article}/comments',
    [ArticleController::class, 'storeComment']
)->name('articles.comments.store');

Route::delete(
    '/comments/{comment}',
    [ArticleController::class, 'destroyComment']
)->name('articles.comments.destroy');


        /*
        |--------------------------------------------------------------------------
        | Session Lifecycle
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/sessions/{session}/conduct',
            [SessionLifecycleController::class, 'conduct']
        )->name('sessions.conduct');

        Route::post(
            '/sessions/{session}/notes',
            [SessionLifecycleController::class, 'storeNotes']
        )->name('sessions.notes');

        Route::post(
            '/sessions/{session}/complete',
            [SessionLifecycleController::class, 'markCompleted']
        )->name('sessions.complete');


        /*
        |--------------------------------------------------------------------------
        | Resume Reviews
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/resume-reviews',
            [ResumeReviewController::class, 'index']
        )->name('resume-reviews.index');

        Route::get(
            '/resume-reviews/{review}',
            [ResumeReviewController::class, 'show']
        )->name('resume-reviews.show');

        Route::post(
            '/resume-reviews/{review}/submit',
            [ResumeReviewController::class, 'submit']
        )->name('resume-reviews.submit');


        /*
        |--------------------------------------------------------------------------
        | Webinars
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/webinars',
            [WebinarController::class, 'index']
        )->name('webinars.index');

        Route::get(
            '/webinars/create',
            [WebinarController::class, 'create']
        )->name('webinars.create');

        Route::post(
            '/webinars',
            [WebinarController::class, 'store']
        )->name('webinars.store');

        Route::get(
            '/webinars/{webinar}/edit',
            [WebinarController::class, 'edit']
        )->name('webinars.edit');

        Route::put(
            '/webinars/{webinar}',
            [WebinarController::class, 'update']
        )->name('webinars.update');

        Route::delete(
            '/webinars/{webinar}',
            [WebinarController::class, 'destroy']
        )->name('webinars.destroy');

      Route::get(
    '/webinars/{webinar}/registrations',
    [WebinarRegistrationController::class, 'index']
)->name('webinars.registrations.index');

Route::get(
    '/webinars/{webinar}/registrations/export',
    [WebinarRegistrationController::class, 'export']
)->name('webinars.registrations.export');

Route::get(
    '/webinars/{webinar}/feedback',
    [MentorWebinarFeedbackController::class, 'index']
)->name('webinars.feedback');








Route::prefix('workshops')->name('workshops.')->group(function () {
    Route::get('/',                 [MentorWorkshopController::class, 'index'])->name('index');
    Route::get('/create',           [MentorWorkshopController::class, 'create'])->name('create');
    Route::post('/',                [MentorWorkshopController::class, 'store'])->name('store');
    Route::get('/{workshop}',       [MentorWorkshopController::class, 'show'])->name('show');
    Route::get('/{workshop}/edit',  [MentorWorkshopController::class, 'edit'])->name('edit');
    Route::put('/{workshop}',       [MentorWorkshopController::class, 'update'])->name('update');
    Route::delete('/{workshop}',    [MentorWorkshopController::class, 'destroy'])->name('destroy');
    Route::patch('/{workshop}/meeting-link', [MentorWorkshopController::class, 'updateMeetingLink'])->name('meeting-link');
    Route::post('/{workshop}/complete',      [MentorWorkshopController::class, 'markCompleted'])->name('complete');
    
    Route::post('{workshop}/questions/{question}/answer', [WorkshopQuestionController::class, 'answer'])->name('questions.answer');
Route::post('{workshop}/questions/{question}/toggle', [WorkshopQuestionController::class, 'toggle'])->name('questions.toggle');



    // Participants, attendance, submissions
    Route::get('/{workshop}/participants',   [WorkshopParticipantController::class, 'index'])->name('participants');
    Route::put('/{workshop}/attendance',     [WorkshopParticipantController::class, 'updateAttendance'])->name('attendance');
    Route::post('/submissions/{submission}/evaluate', [WorkshopParticipantController::class, 'evaluate'])->name('submissions.evaluate');

    // Recording and resources (added after the workshop)
    Route::post('/{workshop}/resources',     [WorkshopParticipantController::class, 'storeResource'])->name('resources.store');
    Route::delete('/resources/{resource}',   [WorkshopParticipantController::class, 'destroyResource'])->name('resources.destroy');
    Route::patch('/{workshop}/recording',    [WorkshopParticipantController::class, 'updateRecording'])->name('recording');
});
        /*
        |--------------------------------------------------------------------------
        | Trainings
        |--------------------------------------------------------------------------
        */

   /*
|--------------------------------------------------------------------------
| Trainings
|--------------------------------------------------------------------------
*/

Route::post('trainings/upload-file', [MentorTraining::class, 'uploadFile'])->name('trainings.upload-file');

Route::get   ('trainings/{training}/manage',                       [MentorTraining::class, 'manage'])->name('trainings.manage');
Route::post  ('trainings/{training}/learners/{enrollment}/verify', [MentorTraining::class, 'verifyLearner'])->name('trainings.learners.verify');
Route::post  ('trainings/{training}/resources',                    [MentorTraining::class, 'storeResource'])->name('trainings.resources.store');
Route::delete('trainings/{training}/resources/{resource}',         [MentorTraining::class, 'destroyResource'])->name('trainings.resources.destroy');

Route::post('trainings/{training}/submit', [MentorTraining::class, 'submit'])->name('trainings.submit');

Route::resource('trainings', MentorTraining::class);

        /*
        |--------------------------------------------------------------------------
        | Webinar Attendance & Resources
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/webinars/{webinar}/attendance',
            [WebinarAttendanceController::class, 'edit']
        )->name('webinars.attendance');

        Route::put(
            '/webinars/{webinar}/attendance',
            [WebinarAttendanceController::class, 'updateAttendance']
        )->name('webinars.attendance.update');

        Route::post(
            '/webinars/{webinar}/resources',
            [WebinarAttendanceController::class, 'storeResource']
        )->name('webinars.resources.store');

        Route::delete(
            '/webinar-resources/{resource}',
            [WebinarAttendanceController::class, 'destroyResource']
        )->name('webinar-resources.destroy');
Route::get('/webinars/{webinar}/questions', [MentorWebinarQuestionController::class, 'index'])->name('webinars.questions');
Route::post('/webinars/{webinar}/questions/{question}/answer', [MentorWebinarQuestionController::class, 'answer'])->name('webinars.questions.answer');
Route::post('/webinars/{webinar}/questions/{question}/toggle', [MentorWebinarQuestionController::class, 'toggleHidden'])->name('webinars.questions.toggle');
Route::patch('/webinars/{webinar}/meeting-link', [WebinarController::class, 'updateMeetingLink'])->name('webinars.meeting-link');


        /*
        |--------------------------------------------------------------------------
        | Mock Interviews
        |--------------------------------------------------------------------------
        | Inherits the 'mentor' prefix and 'member.auth' middleware from the
        | outer group above, so these register as:
        |   mentor.mock-interviews.index   -> GET  /mentor/mock-interviews
        |   mentor.mock-interviews.show    -> GET  /mentor/mock-interviews/{mockInterview}
        |   etc.
        */
Route::prefix('mock-interviews')->name('mock-interviews.')->group(function () {
    Route::get('/', [MentorMockInterviewController::class, 'index'])->name('index');

    Route::get('/{mockInterview}', [MentorMockInterviewController::class, 'show'])->name('show');

    Route::patch('/{mockInterview}/schedule', [MentorMockInterviewController::class, 'schedule'])->name('schedule');

    Route::patch('/{mockInterview}/reschedule', [MentorMockInterviewController::class, 'reschedule'])->name('reschedule');

    Route::patch('/{mockInterview}/complete', [MentorMockInterviewController::class, 'complete'])->name('complete');

    Route::patch('/{mockInterview}/cancel', [MentorMockInterviewController::class, 'cancel'])->name('cancel');

    Route::post('/{mockInterview}/feedback', [MentorMockInterviewController::class, 'storeFeedback'])->name('feedback');

    Route::patch('/{mockInterview}/feedback', [MentorMockInterviewController::class, 'updateFeedback'])->name('feedback.update');
});
        
        
Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/',                     [NotificationController::class, 'index'])->name('index');
    Route::get('/count',                [NotificationController::class, 'count'])->name('count');
    Route::post('/read-all',            [NotificationController::class, 'markAllRead'])->name('readAll');
    Route::get('/{notification}/open',  [NotificationController::class, 'open'])->name('open');
    Route::post('/{notification}/read', [NotificationController::class, 'markRead'])->name('read');
});


Route::get('events', [PortalEventController::class, 'index'])
    ->defaults('audience', 'mentor')->name('events.index');

    });

Route::get('/mentor/{any?}', function ($any = '') {
    $target = '/mentor/' . ltrim($any, '/');
    $qs = request()->getQueryString();
    return redirect($qs ? "{$target}?{$qs}" : $target, 301);
})->where('any', '.*');