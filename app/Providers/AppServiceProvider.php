<?php

namespace App\Providers;

use App\Models\AdminConfirmation;
use App\Models\Article;
use App\Models\EmployeeNotification;
use App\Models\Internship;
use App\Models\InternshipApplication;
use App\Models\InternshipCertificate;
use App\Models\Interview;
use App\Models\JobApplication;
use App\Models\JobPost;
use App\Models\LegalRequest;
use App\Models\LegalRequestMessage;
use App\Models\MentorshipRequest;
use App\Models\MentorshipSession;
use App\Models\MockInterview;
use App\Models\ResumeReview;
use App\Models\StartupProfile;
use App\Models\Training;
use App\Models\User;
use App\Models\Webinar;
use App\Observers\AdminConfirmationObserver;
use App\Observers\ArticleObserver;
use App\Observers\InternshipApplicationObserver;
use App\Observers\InternshipCertificateObserver;
use App\Observers\InternshipObserver;
use App\Observers\InterviewObserver;
use App\Observers\JobApplicationObserver;
use App\Observers\JobPostObserver;
use App\Observers\LegalRequestMessageObserver;
use App\Observers\LegalRequestObserver;
use App\Observers\MentorshipRequestObserver;
use App\Observers\MentorshipSessionObserver;
use App\Observers\MockInterviewObserver;
use App\Observers\ResumeReviewObserver;
use App\Observers\TrainingEnrollmentObserver;
use App\Observers\TrainingObserver;
use App\Observers\WebinarObserver;
use App\Observers\WebinarRegistrationObserver;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\FreelancerBid;
use App\Models\FreelancerService;
use App\Models\FreelancerWorkReport;
use App\Observers\FreelancerBidObserver;
use App\Observers\FreelancerWorkReportObserver;
use App\Models\InvestmentDocumentRequest;
use App\Models\InvestmentInterest;
use App\Models\InvestmentMeeting;
use App\Models\InvestmentOpportunity;
use App\Observers\InvestmentDocumentRequestObserver;
use App\Observers\InvestmentInterestObserver;
use App\Observers\InvestmentMeetingObserver;
use App\Observers\InvestmentOpportunityObserver;
use App\Models\Workshop;
use App\Models\WorkshopQuestion;
use App\Models\WorkshopRegistration;
use App\Models\WorkshopResource;
use App\Models\WorkshopSubmission;
use App\Observers\WorkshopObserver;
use App\Observers\WorkshopQuestionObserver;
use App\Observers\WorkshopRegistrationObserver;
use App\Observers\WorkshopResourceObserver;
use App\Observers\WorkshopSubmissionObserver;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if (! function_exists('tln_media_url')) {
            require_once app_path('Helpers/media.php');
        }
    }

    public function boot(): void
    {
        // ---- Employee + student ----
        JobPost::observe(JobPostObserver::class);
        JobApplication::observe(JobApplicationObserver::class);
        Interview::observe(InterviewObserver::class);
        Article::observe(ArticleObserver::class);
        Training::observe(TrainingObserver::class);
        Webinar::observe(WebinarObserver::class);
        MentorshipRequest::observe(MentorshipRequestObserver::class);
        MentorshipSession::observe(MentorshipSessionObserver::class);
        ResumeReview::observe(ResumeReviewObserver::class);
        LegalRequest::observe(LegalRequestObserver::class);
        LegalRequestMessage::observe(LegalRequestMessageObserver::class);

        // ---- Mentor: admin decisions on resume reviews ----
        AdminConfirmation::observe(AdminConfirmationObserver::class);

        // ---- Student ----
        Internship::observe(InternshipObserver::class);
        InternshipApplication::observe(InternshipApplicationObserver::class);
        InternshipCertificate::observe(InternshipCertificateObserver::class);
        MockInterview::observe(MockInterviewObserver::class);

        // ---- Investment ----
        InvestmentOpportunity::observe(InvestmentOpportunityObserver::class);
        InvestmentInterest::observe(InvestmentInterestObserver::class);
        InvestmentDocumentRequest::observe(InvestmentDocumentRequestObserver::class);
        InvestmentMeeting::observe(InvestmentMeetingObserver::class);

        // ---- Workshops (mentor -> students + employees) ----
        Workshop::observe(WorkshopObserver::class);
        WorkshopRegistration::observe(WorkshopRegistrationObserver::class);
        WorkshopSubmission::observe(WorkshopSubmissionObserver::class);
        WorkshopQuestion::observe(WorkshopQuestionObserver::class);
        WorkshopResource::observe(WorkshopResourceObserver::class);

        // ---- Employer: freelancer project activity ----
        FreelancerBid::observe(FreelancerBidObserver::class);
        FreelancerWorkReport::observe(FreelancerWorkReportObserver::class);

        // ---- Mentor: registrations / enrollments (skipped safely if the model name differs) ----
        if (class_exists(\App\Models\WebinarRegistration::class)) {
            \App\Models\WebinarRegistration::observe(WebinarRegistrationObserver::class);
        }
        if (class_exists(\App\Models\TrainingEnrollment::class)) {
            \App\Models\TrainingEnrollment::observe(TrainingEnrollmentObserver::class);
        }

        // ---- Unread count for the bell (employee + student + mentor + investor views) ----
        View::composer(['employees.*', 'students.*', 'mentor.*', 'investment.*', 'investor.*', 'partials.*', 'layouts.*'], function ($view) {
            $count = auth()->check()
                ? EmployeeNotification::where('user_id', auth()->id())->whereNull('read_at')->count()
                : 0;
            $view->with('unreadNotificationCount', $count);
        });

        // ---- Admin sidebar: pending / new item counts ----
        View::composer('admin.layout.navigation', function ($view) {
            if (! auth('admin')->check()) {
                return;
            }

            $counts = [
                // New registrations waiting for approval
                'pendingApprovals' => User::where('verification_status', 'pending')
                    ->where('role', '!=', 'admin')
                    ->count(),

                // Articles waiting for approval
                'pendingArticleApprovals' => Article::where('status', 'pending')->count(),

                // New legal help requests
                'pendingLegalRequests' => LegalRequest::where('status', 'submitted')->count(),

                // Startup profiles waiting for approval
                'pendingStartupApprovals' => StartupProfile::where('status', 'pending')->count(),

                // Mentorship dropdown items
                'pendingMentorshipVerificationCount' => MentorshipRequest::where('status', 'admin_verification')->count(),
                'pendingResumeReviews' => ResumeReview::where('status', 'pending')->count(),
                'pendingWebinars'      => Webinar::where('status', 'pending')->count(),
                'pendingTrainings'     => Training::where('status', Training::STATUS_PENDING_APPROVAL)->count(),

                // Freelance dropdown items: services waiting for review
                'pendingServices' => FreelancerService::pending()->count(),

                // Investment projects waiting for admin review
                'pendingInvestments' => InvestmentOpportunity::where('status', 'pending')->count(),
            ];

            // Total shown on the collapsed "Mentorship" dropdown button
            $counts['pendingMentorTotal'] =
                $counts['pendingMentorshipVerificationCount']
                + $counts['pendingResumeReviews']
                + $counts['pendingWebinars']
                + $counts['pendingTrainings'];

            // Total shown on the collapsed "Freelance Management" dropdown button
            // (add more freelance counts here later, e.g. + $counts['pendingBids'])
            $counts['pendingFreelanceTotal'] = $counts['pendingServices'];

            $view->with($counts);
        });
    }
}