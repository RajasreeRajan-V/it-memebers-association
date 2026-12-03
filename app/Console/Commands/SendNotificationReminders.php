<?php

namespace App\Console\Commands;

use App\Models\InvestmentMeeting;
use App\Models\Interview;
use App\Models\MentorshipSession;
use App\Models\MockInterview;
use App\Models\Webinar;
use App\Models\Workshop;
use App\Models\WorkshopRegistration;
use App\Services\EmployeeNotifier as N;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendNotificationReminders extends Command
{
    protected $signature   = 'notifications:reminders';
    protected $description = 'Send 24h and 1h reminders for webinars, sessions, interviews and mock interviews, workshops and investor meetings';

    public function handle(): int
    {
        $this->webinars();
        $this->sessions();
        $this->interviews();
        $this->mockInterviews();
        $this->investorMeetings();
        $this->workshops();
        return self::SUCCESS;
    }

    /** Returns '24h', '1h' or null depending on how close $start is. */
    private function window(Carbon $start): ?string
    {
        $mins = now()->diffInMinutes($start, false);
        if ($mins <= 0)    return null;     // already started
        if ($mins <= 60)   return '1h';
        if ($mins <= 1440) return '24h';
        return null;
    }

    private function when(Carbon $start): string
    {
        $day = $start->isToday() ? 'today' : ($start->isTomorrow() ? 'tomorrow' : 'on ' . $start->format('d M'));
        return "{$day} at " . $start->format('h:i A');
    }

    private function webinars(): void
    {
        Webinar::whereIn('status', ['approved', 'published'])
            ->whereBetween('scheduled_date', [now()->toDateString(), now()->addDay()->toDateString()])
            ->with('registrations')
            ->get()
            ->each(function ($w) {
                $start = Carbon::parse($w->scheduled_date->format('Y-m-d') . ' ' . $w->scheduled_time);
                $win   = $this->window($start);
                if (!$win) return;

                // Registered students / employees
                foreach ($w->registrations as $reg) {
                    N::send($reg->student_id, 'webinars', "webinar_reminder_{$win}", 'Webinar reminder',
                        "Reminder: Your {$w->title} {$w->type} is " . $this->when($start) . '.',
                        N::link($reg->student_id, 'webinars.show', ['webinar' => $w->id]),
                        "webinar:{$w->id}:reminder:{$win}:" . $start->timestamp); // time in key => reschedule resets
                }

                // The mentor hosting it
                if ($w->mentor_id) {
                    N::send($w->mentor_id, 'webinars', "webinar_host_reminder_{$win}", 'Your webinar is coming up',
                        "Your {$w->type} \"{$w->title}\" starts " . $this->when($start) . '.',
                        N::link($w->mentor_id, 'mentor.webinars.index'),
                        "webinar_host:{$w->id}:reminder:{$win}:" . $start->timestamp);
                }
            });
    }

    private function sessions(): void
    {
        MentorshipSession::whereIn('status', ['scheduled', 'confirmed']) // cancelled => never reminded
            ->whereBetween('starts_at', [now(), now()->addDay()])
            ->with('mentorship.student')
            ->get()
            ->each(function ($s) {
                $win = $this->window($s->starts_at);
                if (!$win) return;

                // Mentee (student / employee)
                N::send($s->student_id, 'sessions', "session_reminder_{$win}", 'Session reminder',
                    "Your mentorship session \"{$s->topic}\" is " . $this->when($s->starts_at) . '.',
                    N::link($s->student_id, 'sessions.upcoming'),
                    "session:{$s->id}:reminder:{$win}:" . $s->starts_at->timestamp);

                // Mentor
                $mentorId = $s->mentorship->mentor_id ?? null;
                if ($mentorId) {
                    $mentee = $s->mentorship->student->name ?? 'your mentee';
                    N::send($mentorId, 'sessions', "session_mentor_reminder_{$win}", 'Upcoming session',
                        "Session with {$mentee} (\"{$s->topic}\") is " . $this->when($s->starts_at) . '.',
                        N::link($mentorId, 'mentor.sessions'),
                        "session_mentor:{$s->id}:reminder:{$win}:" . $s->starts_at->timestamp);
                }
            });
    }

    private function interviews(): void
    {
        Interview::where('status', Interview::STATUS_SCHEDULED) // cancelled => never reminded
            ->whereBetween('scheduled_at', [now(), now()->addDay()])
            ->with('application')
            ->get()
            ->each(function ($i) {
                $start = Carbon::parse($i->scheduled_at);
                $win   = $this->window($start);
                if (!$win || !$i->application) return;

                $userId = $i->application->user_id;

                N::send($userId, 'interviews', "interview_reminder_{$win}", 'Interview reminder',
                    'Reminder: Your interview is ' . $this->when($start) . '.',
                    N::link($userId, 'jobs.interviews'),
                    "interview:{$i->id}:reminder:{$win}:" . $start->timestamp);
            });
    }

    /** Mock interviews: student AND mentor get reminders. */
    private function mockInterviews(): void
    {
        MockInterview::where('status', 'scheduled') // cancelled => never reminded
            ->whereBetween('scheduled_at', [now(), now()->addDay()])
            ->with('student')
            ->get()
            ->each(function ($m) {
                $start = Carbon::parse($m->scheduled_at);
                $win   = $this->window($start);
                if (!$win) return;

                if ($m->student_id) {
                    N::send($m->student_id, 'mock_interviews', "mock_reminder_{$win}", 'Mock interview reminder',
                        'Reminder: Your mock interview is ' . $this->when($start) . '.',
                        N::link($m->student_id, 'mock-interviews.index'),
                        "mock:{$m->id}:reminder:{$win}:" . $start->timestamp);
                }

                if ($m->mentor_id) {
                    $name = $m->student->name ?? 'a student';
                    N::send($m->mentor_id, 'mock_interviews', "mock_mentor_reminder_{$win}", 'Upcoming mock interview',
                        "Mock interview with {$name} is " . $this->when($start) . '.',
                        N::link($m->mentor_id, 'mentor.mock-interview.show', ['mockInterview' => $m->id]),
                        "mock_mentor:{$m->id}:reminder:{$win}:" . $start->timestamp);
                }
            });
    }

    /** Confirmed investor meetings: the investor gets 24h / 1h reminders. */
    private function investorMeetings(): void
    {
        InvestmentMeeting::where('status', 'confirmed') // declined / requested => never reminded
            ->whereBetween('proposed_at', [now(), now()->addDay()])
            ->with('opportunity')
            ->get()
            ->each(function ($m) {
                $start = Carbon::parse($m->proposed_at);
                $win   = $this->window($start);
                if (!$win || !$m->investor_id) return;

                $title = $m->opportunity->title ?? 'the project';

                N::send($m->investor_id, 'meetings', "investor_meeting_reminder_{$win}", 'Meeting reminder',
                    "Your meeting about \"{$title}\" is " . $this->when($start) . '.',
                    N::link($m->investor_id, 'investor.meetings'),
                    "investor_meeting:{$m->id}:reminder:{$win}:" . $start->timestamp);
            });
    }

    /** Workshops: registered students / employees AND the mentor get 24h / 1h reminders. */
    private function workshops(): void
    {
        Workshop::where('status', 'published') // completed / draft => never reminded
            ->whereBetween('workshop_date', [now()->toDateString(), now()->addDay()->toDateString()])
            ->get()
            ->each(function ($w) {
                $start = Carbon::parse(Carbon::parse($w->workshop_date)->format('Y-m-d') . ' ' . $w->start_time);
                $win   = $this->window($start);
                if (!$win) return;

                $ids = WorkshopRegistration::where('workshop_id', $w->id)->pluck('member_id')->filter()->unique();

                foreach ($ids as $uid) {
                    N::send((int) $uid, 'workshops', "workshop_reminder_{$win}", 'Workshop reminder',
                        "Reminder: \"{$w->title}\" is " . $this->when($start) . '.',
                        N::link((int) $uid, 'workshops.show', ['workshop' => $w->id]),
                        "workshop:{$w->id}:reminder:{$win}:" . $start->timestamp . ":{$uid}");
                }

                if ($w->mentor_id) {
                    N::send((int) $w->mentor_id, 'workshops', "workshop_host_reminder_{$win}", 'Your workshop is coming up',
                        "Your workshop \"{$w->title}\" starts " . $this->when($start) . '.',
                        N::link((int) $w->mentor_id, 'mentor.workshop.show', ['workshop' => $w->id]),
                        "workshop_host:{$w->id}:reminder:{$win}:" . $start->timestamp);
                }
            });
    }
}
