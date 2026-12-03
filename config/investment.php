<?php

return [

    // Roles that can post projects seeking investment.
    'owner_roles' => [
        'student' => [
            'label'   => 'Student',
            'section' => 'My Investment Projects',
        ],
        'employee' => [
            'label'   => 'Employee',
            'section' => 'My Investment Projects',
        ],
        'employer' => [
            'label'   => 'Employer / Startup',
            'section' => 'Investor & Funding',
        ],
        'freelancer' => [
            'label'   => 'Freelancer',
            'section' => 'Funding Opportunities',
        ],
    ],

    // Values of users.role that map to a portal role (lower-cased before lookup).
    // Adjust to whatever your users.role column really contains.
    'role_aliases' => [
        'startup'  => 'employer',
        'company'  => 'employer',
        'founder'  => 'employer',
    ],

    'investor_role' => 'investor',
    'admin_roles'   => ['admin', 'super_admin'],

    // Header partial used by each portal. Set these to YOUR existing header view
    // names (the files you pasted). If null / missing, a simple fallback header is used.
    'headers' => [
        'student'    => null, // e.g. 'student.partials.header'
        'employee'   => null, // e.g. 'employee.partials.header'
        'employer'   => null, // e.g. 'employer.partials.header'
        'freelancer' => 'components.navbar',
        'investor'   => 'investment.partials.investor-header',
        'admin'      => null,
    ],

    'industries' => [
        'Technology', 'Software / SaaS', 'Artificial Intelligence', 'EdTech', 'FinTech',
        'HealthTech', 'GreenTech / Energy', 'AgriTech', 'E-commerce', 'Design / Creative',
        'Media / Entertainment', 'Manufacturing', 'Logistics', 'Other',
    ],

    'business_models' => [
        'SaaS / Subscription', 'Marketplace', 'Product Sales', 'Services', 'Advertising', 'Freemium', 'Other',
    ],
];
