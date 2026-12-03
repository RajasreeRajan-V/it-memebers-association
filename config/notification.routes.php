<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Role-Aware Notification Routes
    |--------------------------------------------------------------------------
    |
    | Maps notification link keys to concrete route names per user role.
    | When a notification is generated or opened, this mapping ensures users
    | are routed to their role's specific portal page rather than the homepage.
    |
    */

    'notifications.index' => [
        'student'    => 'student.notifications.index',
        'employee'   => 'employee.notifications.index',
        'employer'   => 'employer.notifications.index',
        'mentor'     => 'mentor.notifications.index',
        'investor'   => 'investor.notifications.index',
        'freelancer' => 'freelancer.notifications.index',
    ],

    // Jobs
    'jobs.show' => [
        'student'    => 'student.jobs.show',
        'employee'   => 'employee.jobs.show',
    ],
    'jobs' => [
        'student'    => 'student.jobs.index',
        'employee'   => 'employee.jobs.index',
    ],

    // Internships
    'internships.show' => [
        'student'    => 'student.internships.show',
        'employee'   => 'employee.jobs.index',
    ],
    'internships' => [
        'student'    => 'student.internships.index',
        'employee'   => 'employee.jobs.index',
    ],

    // Trainings
    'trainings.show' => [
        'student'    => 'student.trainings.show',
        'employee'   => 'employee.trainings.show',
        'mentor'     => 'mentor.trainings.show',
    ],
    'trainings' => [
        'student'    => 'student.trainings.index',
        'employee'   => 'employee.trainings.index',
        'mentor'     => 'mentor.trainings.index',
    ],

    // Webinars
    'webinars.show' => [
        'student'    => 'student.webinars.show',
        'employee'   => 'employee.webinars.show',
        'mentor'     => 'mentor.webinars.show',
    ],
    'webinars' => [
        'student'    => 'student.webinars.index',
        'employee'   => 'employee.webinars.index',
        'mentor'     => 'mentor.webinars.index',
    ],

    // Workshops
    'workshops.show' => [
        'student'    => 'student.workshops.show',
        'employee'   => 'employee.workshops.show',
        'mentor'     => 'mentor.workshops.show',
    ],
    'workshops' => [
        'student'    => 'student.workshops.index',
        'employee'   => 'employee.workshops.index',
        'mentor'     => 'mentor.workshops.index',
    ],

    // Articles
    'articles.show' => [
        'student'    => 'student.articles.show',
        'employee'   => 'employee.articles.show',
        'mentor'     => 'mentor.articles.show',
    ],
    'articles' => [
        'student'    => 'student.articles.index',
        'employee'   => 'employee.articles.index',
        'mentor'     => 'mentor.articles.index',
    ],

    // Investment Opportunities
    'investments.show' => [
        'student'    => 'student.investments.show',
        'employee'   => 'employee.investments.show',
        'investor'   => 'student.investments.show',
    ],
    'opportunities' => [
        'student'    => 'student.investments.index',
        'employee'   => 'employee.investments.index',
        'investor'   => 'student.investments.index',
    ],

    // Mock Interviews
    'mock_interviews' => [
        'student'    => 'student.mock-interviews.index',
    ],
    'mock_interviews.show' => [
        'student'    => 'student.mock-interviews.show',
    ],

    // Resume Reviews
    'resume' => [
        'student'    => 'student.resume-review.index',
        'employee'   => 'employee.resume-reviews.index',
    ],
    'resume.show' => [
        'student'    => 'student.resume-review.show',
        'employee'   => 'employee.resume-reviews.show',
    ],

    // Mentorship Sessions
    'sessions' => [
        'student'    => 'student.sessions.upcoming',
        'employee'   => 'employee.sessions.upcoming',
    ],

    // Mentorship Requests / Mentors
    'mentorship' => [
        'student'    => 'student.mentorship.index',
        'employee'   => 'employee.mentorship.index',
    ],
    'mentors' => [
        'student'    => 'student.mentors.index',
        'employee'   => 'employee.mentorship.index',
    ],
];

