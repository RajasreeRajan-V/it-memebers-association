@extends('layouts.app')

@section('content')

@php
    $roles = [
        'student' => 'Student', 'employee' => 'Employee', 'employer' => 'Employer',
        'freelancer' => 'Freelancer', 'investor' => 'Investor', 'mentor' => 'Mentor',
    ];
    $roleMeta = [
    'student' => [
        'icon' => 'fa-user-graduate',
        'color' => '#2563eb',
        'tint' => '#eff6ff',
        'tag' => 'Internships & Learning'
    ],
    'employee' => [
        'icon' => 'fa-briefcase',
        'color' => '#059669',
        'tint' => '#ecfdf5',
        'tag' => 'Career Growth & Jobs'
    ],
    'freelancer' => [
        'icon' => 'fa-laptop-code',
        'color' => '#7c3aed',
        'tint' => '#f5f3ff',
        'tag' => 'Client Projects & Showcase'
    ],
    'mentor' => [
        'icon' => 'fa-chalkboard-user',
        'color' => '#0284c7',
        'tint' => '#f0f9ff',
        'tag' => 'Trainings & Guidance'
    ],
    'employer' => [
        'icon' => 'fa-building',
        'color' => '#ea580c',
        'tint' => '#fff7ed',
        'tag' => 'Hiring & Talent Screening'
    ],
    'investor' => [
        'icon' => 'fa-chart-line',
        'color' => '#dc2626',
        'tint' => '#fef2f2',
        'tag' => 'Startups & Deal Flow'
    ],
];
$characterLimits = [
    // Common account fields
    'name' => 100,
    'email' => 150,

    'student' => [
        'college_name' => 150,
        'university' => 150,
        'course' => 100,
        'skills' => 500,
        'interested_domain' => 150,
    ],

    'employee' => [
        'company_name' => 150,
        'designation' => 100,
        'linkedin' => 255,
        'skills' => 500,
    ],

    'employer' => [
        'company_name' => 150,
        'industry' => 100,
        'gst_number' => 15,
        'pan_number' => 10,
        'website' => 255,
        'company_address' => 500,
    ],

    'freelancer' => [
        'specialization' => 150,
        'portfolio_link' => 255,
        'github' => 255,
        'linkedin' => 255,
        'skills' => 500,
    ],

    'investor' => [
        'organization' => 150,
        'preferred_sectors' => 200,
        'linkedin' => 255,
        'website' => 255,
        'bio' => 1000,
    ],

    'mentor' => [
        'company' => 150,
        'designation' => 100,
        'expertise' => 150,
        'linkedin' => 255,
        'bio' => 1000,
    ],
];

    $requestedRole = request()->query('role');
    $selectedRole  = old('role', array_key_exists($requestedRole, $roles) ? $requestedRole : 'student');

    // t=type n=name l=label r=required p=placeholder/button text o=options f=full width a=accept x=extra attrs note=helper text
    $fields = [
        'student' => [
            ['t'=>'text','n'=>'college_name','l'=>'College Name','r'=>1,'p'=>'Enter college name'],
            ['t'=>'text','n'=>'university','l'=>'University','r'=>1,'p'=>'Enter university'],
            ['t'=>'text','n'=>'course','l'=>'Course','r'=>1,'p'=>'e.g. B.Tech CSE'],
            ['t'=>'select','n'=>'year','l'=>'Year of Study','r'=>1,'p'=>'Select year','o'=>['1st Year','2nd Year','3rd Year','4th Year','Final Year','Graduated']],
            ['t'=>'textarea','n'=>'skills','l'=>'Skills','p'=>'e.g. Python, React, Machine Learning','f'=>1],
            ['t'=>'text','n'=>'interested_domain','l'=>'Interested Domain','p'=>'e.g. Web Development','f'=>1],
            ['t'=>'file','n'=>'resume','l'=>'Resume','p'=>'Upload Resume','a'=>'.pdf,.doc,.docx'],
            ['t'=>'file','n'=>'college_id_card','l'=>'College ID Card','p'=>'Upload ID Card','a'=>'.jpg,.jpeg,.png'],
        ],
        'employee' => [
            ['t'=>'text','n'=>'company_name','l'=>'Company Name','r'=>1,'p'=>'Current company name'],
            ['t'=>'text','n'=>'designation','l'=>'Designation','r'=>1,'p'=>'Your job title'],
            
            ['t'=>'number','n'=>'experience_years','l'=>'Years of Experience','r'=>1,'p'=>'e.g. 5','x'=>'min="0" max="60" step="1"'],

            ['t'=>'number','n'=>'current_ctc','l'=>'Current CTC (LPA)','p'=>'e.g. 5.5','x'=>'step="0.01" min="0" max="99.99"'],

            ['t'=>'number','n'=>'expected_ctc','l'=>'Expected CTC (LPA)','p'=>'e.g. 8.0','x'=>'step="0.01" min="0" max="99.99"'],
                        
            ['t'=>'url','n'=>'linkedin','l'=>'LinkedIn Profile','p'=>'https://linkedin.com/in/...'],
            ['t'=>'file','n'=>'profile_photo','l'=>'Profile Photo','p'=>'Upload Profile Photo','a'=>'.jpg,.jpeg,.png','note'=>'JPG, JPEG or PNG. Maximum 3 MB.'],
            ['t'=>'textarea','n'=>'skills','l'=>'Skills','p'=>'e.g. Java, Spring Boot, AWS','f'=>1],
            ['t'=>'file','n'=>'resume','l'=>'Resume','p'=>'Upload Resume','a'=>'.pdf,.doc,.docx'],
            ['t'=>'file','n'=>'experience_proof','l'=>'Experience Proof','p'=>'Upload Proof','a'=>'.pdf,.jpg,.jpeg,.png'],
        ],
        'employer' => [
            ['t'=>'text','n'=>'company_name','l'=>'Company Name','r'=>1,'p'=>'Company name'],
            ['t'=>'text','n'=>'industry','l'=>'Industry','p'=>'e.g. Technology, Finance'],
            
            ['t'=>'text','n'=>'gst_number','l'=>'GST Number','p'=>'Enter GSTIN',
                'x'=>'maxlength="15" minlength="15" pattern="[0-9]{2}[A-Za-z]{5}[0-9]{4}[A-Za-z][1-9A-Za-z]Z[0-9A-Za-z]" autocomplete="off"'],
            
            ['t'=>'text','n'=>'pan_number','l'=>'PAN Number','p'=>'Enter PAN Number',
                'x'=>'maxlength="10" minlength="10" pattern="[A-Za-z]{5}[0-9]{4}[A-Za-z]" autocomplete="off"'],
            
            ['t'=>'select','n'=>'company_size','l'=>'Company Size','p'=>'Select range','o'=>['1-10'=>'1–10 employees','11-50'=>'11–50 employees','51-200'=>'51–200 employees','201-500'=>'201–500 employees','500+'=>'500+ employees']],
            
            ['t'=>'url','n'=>'website','l'=>'Website','p'=>'https://...'],
            ['t'=>'textarea','n'=>'company_address','l'=>'Company Address','r'=>1,'p'=>'Full company address','f'=>1],
            
            ['t'=>'file','n'=>'company_logo','l'=>'Company Logo','p'=>'Upload Logo','a'=>'.jpg,.jpeg,.png'],
            
            ['t'=>'file','n'=>'company_documents','l'=>'Company Documents','p'=>'Upload Documents','a'=>'.pdf,.doc,.docx'],
        ],
        'freelancer' => [
            ['t'=>'text','n'=>'specialization','l'=>'Specialization','r'=>1,'p'=>'e.g. UI/UX Design'],
            
            ['t'=>'number','n'=>'experience','l'=>'Years of Experience',
                 'r'=>1,'p'=>'e.g. 3',
                 'x'=>'min="0" max="60" step="1"'],
                
                ['t'=>'number','n'=>'hourly_rate','l'=>'Hourly Rate (₹)',
                 'r'=>1,'p'=>'e.g. 500',
                 'x'=>'min="1" max="999999.99" step="0.01"'],
            
            ['t'=>'select','n'=>'availability','l'=>'Availability','p'=>'Select availability','o'=>['Full-time','Part-time','Weekends','Not available'=>'Not available right now']],
            ['t'=>'url','n'=>'portfolio_link','l'=>'Portfolio Link','p'=>'https://...'],
            ['t'=>'url','n'=>'github','l'=>'GitHub Profile','p'=>'https://github.com/...'],
            ['t'=>'url','n'=>'linkedin','l'=>'LinkedIn Profile','p'=>'https://linkedin.com/in/...'],
            ['t'=>'textarea','n'=>'skills','l'=>'Skills','p'=>'e.g. Figma, React, WordPress','f'=>1],
        ],
        'investor' => [
            ['t'=>'text','n'=>'organization','l'=>'Organization','r'=>1,'p'=>"Fund, firm, or 'Individual'"],
            ['t'=>'select','n'=>'investment_stage','l'=>'Investment Stage','r'=>1,'p'=>'Select stage','o'=>['Idea','Pre-seed','Seed','Series A','Series B+','Growth']],
            ['t'=>'select','n'=>'investment_range','l'=>'Investment Range','r'=>1,'p'=>'Select range','o'=>['Under ₹5L'=>'Under ₹5L','₹5L - ₹25L'=>'₹5L – ₹25L','₹25L - ₹1Cr'=>'₹25L – ₹1Cr','₹1Cr - ₹5Cr'=>'₹1Cr – ₹5Cr','₹5Cr+'=>'₹5Cr+']],
            ['t'=>'text','n'=>'preferred_sectors','l'=>'Preferred Sectors','r'=>1,'p'=>'e.g. Fintech, HealthTech'],
            ['t'=>'url','n'=>'linkedin','l'=>'LinkedIn Profile','p'=>'https://linkedin.com/in/...'],
            ['t'=>'url','n'=>'website','l'=>'Website','p'=>'https://...'],
            ['t'=>'textarea','n'=>'bio','l'=>'Short Bio','p'=>'Tell us about yourself and your investment philosophy...','f'=>1],
            ['t'=>'file','n'=>'verification_document','l'=>'Verification Document','r'=>1,'p'=>'Upload Document','a'=>'.pdf,.jpg,.jpeg,.png','f'=>1],
        ],
        'mentor' => [
            ['t'=>'text','n'=>'company','l'=>'Company','r'=>1,'p'=>'Current or most recent company'],
            ['t'=>'text','n'=>'designation','l'=>'Designation','r'=>1,'p'=>'Your job title'],
            ['t'=>'text','n'=>'expertise','l'=>'Area of Expertise','r'=>1,'p'=>'e.g. Product Management'],
            
            ['t'=>'number','n'=>'years_of_experience','l'=>'Years of Experience','r'=>1,'p'=>'e.g. 10','x'=>'min="0" max="60" step="1"'],
            
            ['t'=>'select','n'=>'availability','l'=>'Availability','p'=>'Select availability','o'=>['Weekdays','Weekends','Flexible']],
            ['t'=>'url','n'=>'linkedin','l'=>'LinkedIn Profile','p'=>'https://linkedin.com/in/...'],
            ['t'=>'textarea','n'=>'bio','l'=>'Short Bio','p'=>'Tell us about your experience and mentoring philosophy...','f'=>1],
            ['t'=>'file','n'=>'resume','l'=>'Resume','p'=>'Upload Resume','a'=>'.pdf,.doc,.docx'],
        ],
    ];
    $showForm = $errors->registration->any()
    || session('error')
    || session('registration_error')
    || session('status')
    || request()->has('role')
    || request()->has('open');
@endphp

<div class="rg-page">

    {{-- ===== 1. EXECUTIVE MEMBERSHIP HERO ===== --}}
    <section class="rg-hero" id="membership">
        <div class="rg-hero-grid-bg" aria-hidden="true"></div>
        <div class="rg-blob rg-blob--blue" aria-hidden="true"></div>
        <div class="rg-blob rg-blob--lavender" aria-hidden="true"></div>
        <div class="rg-blob rg-blob--aqua" aria-hidden="true"></div>

        <div class="rg-wrap rg-hero-grid">
            <div class="rg-hero-left">
                <span class="rg-eyebrow">
                    <span class="rg-eyebrow-dot" aria-hidden="true"></span>
                    Official Tech Leaders Network Membership
                </span>

                <h1>Become a <span>Premium Member</span></h1>

                <p class="rg-sub">
                    Unlock exclusive benefits, connect with verified technology leaders, and accelerate your career or venture inside one unified ecosystem.
                </p>

                <div class="rg-badges">
                    <span class="rg-badge">
                        <span class="rg-badge-ico"><i class="fa-solid fa-certificate" aria-hidden="true"></i></span>
                        <span>Verified Badge</span>
                    </span>
                    <span class="rg-badge">
                        <span class="rg-badge-ico rg-badge-ico--green"><i class="fa-solid fa-headset" aria-hidden="true"></i></span>
                        <span>24/7 Member Support</span>
                    </span>
                    <span class="rg-badge">
                        <span class="rg-badge-ico rg-badge-ico--cyan"><i class="fa-solid fa-network-wired" aria-hidden="true"></i></span>
                        <span>Exclusive Ecosystem</span>
                    </span>
                </div>
            </div>

            <div class="rg-hero-right">
                <div class="rg-mcard">
                    <span class="rg-mglow" aria-hidden="true"></span>

                    <div class="rg-mcard-top">
                        <div class="rg-mbadge">
                            <i class="fa-solid fa-crown" aria-hidden="true"></i>
                        </div>
                        <span class="rg-mpill">6 Dedicated Portals</span>
                    </div>

                    <h3>Ready to Get Started?</h3>
                    <p>Join technology professionals, founders, mentors, and investors building their future in TLN.</p>

                    <ul class="rg-mchecklist">
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Role-tailored onboarding in 3 minutes</li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Verified directory &amp; portal tools</li>
                        <li><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Transparent review &amp; activation</li>
                    </ul>

                    <div class="rg-mactions">
                        <button type="button" class="rg-btn rg-btn-primary" id="joinNowBtn">
                            <span>Join Now</span>
                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                        </button>

                        @guest
                            <a href="#"
                               class="rg-btn rg-btn-ghost"
                               id="membershipLoginBtn"
                               onclick="event.preventDefault(); document.getElementById('loginBtn').click();">
                                <i class="fa-regular fa-user" aria-hidden="true"></i>
                                <span>Login</span>
                            </a>
                        @else
                            <form method="POST" action="{{ route('member-logout') }}" style="margin:0;">
                                @csrf
                                <button type="submit" class="rg-btn rg-btn-ghost" id="membershipLogoutBtn">
                                    <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                                    <span>Sign Out</span>
                                </button>
                            </form>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ===== 2. QUICK ROLE TRACK SELECTOR STRIP ===== --}}
    <section class="rg-tracks" aria-label="Choose a membership portal to start">
        <div class="rg-wrap">
            <div class="rg-tracks-head">
                <div>
                    <span class="rg-tracks-kicker">Start By Portal</span>
                    <h2>Choose Your Membership Track</h2>
                </div>
                <p>Select your role below to jump straight into registration with tailored fields.</p>
            </div>

            <div class="rg-track-grid">
                @foreach ($roles as $value => $label)
                    @php $meta = $roleMeta[$value];
                    $characterLimits = [
                            // Common account fields
                            'name' => 100,
                            'email' => 150,
                        
                            'student' => [
                                'college_name' => 150,
                                'university' => 150,
                                'course' => 100,
                                'skills' => 500,
                                'interested_domain' => 150,
                            ],
                        
                            'employee' => [
                                'company_name' => 150,
                                'designation' => 100,
                                'linkedin' => 255,
                                'skills' => 500,
                            ],
                        
                            'employer' => [
                                'company_name' => 150,
                                'industry' => 100,
                                'gst_number' => 15,
                                'pan_number' => 10,
                                'website' => 255,
                                'company_address' => 500,
                            ],
                        
                            'freelancer' => [
                                'specialization' => 150,
                                'portfolio_link' => 255,
                                'github' => 255,
                                'linkedin' => 255,
                                'skills' => 500,
                            ],
                        
                            'investor' => [
                                'organization' => 150,
                                'preferred_sectors' => 200,
                                'linkedin' => 255,
                                'website' => 255,
                                'bio' => 1000,
                            ],
                        
                            'mentor' => [
                                'company' => 150,
                                'designation' => 100,
                                'expertise' => 150,
                                'linkedin' => 255,
                                'bio' => 1000,
                            ],
                        ];
                    @endphp
                    <button
                        type="button"
                        class="rg-track-card {{ $selectedRole === $value && $showForm ? 'is-selected' : '' }}"
                        data-pick-role="{{ $value }}"
                        style="--track-color: {{ $meta['color'] }}; --track-tint: {{ $meta['tint'] }};"
                    >
                        <div class="rg-track-ico">
                            <i class="fa-solid {{ $meta['icon'] }}" aria-hidden="true"></i>
                        </div>
                        <div class="rg-track-copy">
                            <strong>{{ $label }}</strong>
                            <span>{{ $meta['tag'] }}</span>
                        </div>
                        <i class="fa-solid fa-arrow-right rg-track-arrow" aria-hidden="true"></i>
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== 3. REGISTRATION FORM WORKSPACE ===== --}}
    <section class="rg-reg {{ $showForm ? 'visible' : '' }}" id="registration-section">
        <div class="rg-panel">

            @if (session('status'))
                <div class="rg-alert rg-alert-ok">
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            @if (session('registration_error'))
                <div class="rg-alert rg-alert-error">
                    <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                    <div>{{ session('registration_error') }}</div>
                </div>
            @endif

            <div class="rg-formhead">
                <span class="rg-formhead-kicker">3-Step Application</span>
                <h2>Create Your Account</h2>
                <p>Fill in your details below to get started with your professional TLN portal</p>
            </div>

            <form method="POST" action="{{ route('do_registration') }}" enctype="multipart/form-data" id="registerForm" novalidate>
                @csrf

                {{-- Progress --}}
                <div class="rg-steps">
                    <div class="rg-step active" data-step="1">
                        <div class="rg-circle"><span>1</span></div>
                        <div class="rg-slabel">Account Info</div>
                    </div>
                    <div class="rg-connector" id="connector1"></div>
                    <div class="rg-step" data-step="2">
                        <div class="rg-circle"><span>2</span></div>
                        <div class="rg-slabel">Choose Role</div>
                    </div>
                    <div class="rg-connector" id="connector2"></div>
                    <div class="rg-step" data-step="3">
                        <div class="rg-circle"><span>3</span></div>
                        <div class="rg-slabel">Role Details</div>
                    </div>
                </div>

                {{-- Step 1 --}}
                <div class="rg-box" id="step1-section">
                    <div class="rg-boxhead">
                        <div class="rg-bicon" style="background:linear-gradient(135deg,#2563eb,#1d4ed8)">
                            <i class="fa-regular fa-user" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3>Account Information</h3>
                            <p>Fill in your basic credentials to create your Tech Leaders Network account.</p>
                        </div>
                    </div>

                    <div class="rg-grid">
                        <div class="rg-group full">
                            <label class="rg-label" for="reg_name">
                                <span>Full Name</span><span class="rg-req">*</span>
                            </label>
                        
                            <input
                                type="text"
                                id="reg_name"
                                name="name"
                                value="{{ old('name') }}"
                                maxlength="100"
                                data-maxlength="100"
                                required
                                class="{{ $errors->registration->has('name') ? 'is-invalid' : '' }}"
                                placeholder="Enter your full name"
                            >
                        
                            <small class="rg-note rg-character-count" data-for="reg_name">
                                0 / 100 characters
                            </small>
                            
                            <span class="rg-error" id="nameError" style="display:none;"></span>
                            @error('name', 'registration')
                                <span class="rg-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="rg-group">
                            <label class="rg-label" for="reg_email">
                                <span>Email Address</span><span class="rg-req">*</span>
                            </label>
                        
                            <input
                                type="email"
                                id="reg_email"
                                name="email"
                                value="{{ old('email') }}"
                                maxlength="150"
                                data-maxlength="150"
                                required
                                class="{{ $errors->registration->has('email') ? 'is-invalid' : '' }}"
                                placeholder="your@email.com"
                            >
                        
                            <small class="rg-note rg-character-count" data-for="reg_email">
                                0 / 150 characters
                            </small>
                        
                            @error('email', 'registration')
                                <span class="rg-error">{{ $message }}</span>
                            @enderror
                        </div>

                      <div class="rg-group">
                            <label class="rg-label" for="phoneInput">
                                <span>Phone Number</span><span class="rg-req">*</span>
                            </label>
                        
                            <input
                                type="tel"
                                name="phone"
                                id="phoneInput"
                                value="{{ old('phone') }}"
                                required
                                autocomplete="tel"
                                inputmode="tel"
                                maxlength="14"
                                pattern="^(?:\+91[\s-]?)?[6-9]\d{9}$"
                                title="Enter a valid 10-digit mobile number (e.g. 9876543210 or +919876543210)"
                                class="{{ $errors->registration->has('phone') ? 'is-invalid' : '' }}"
                                placeholder="+919876543210"
                                aria-describedby="phoneError"
                            >
                        
                            <!--<small class="rg-note">10-digit Indian mobile number, optionally with +91.</small>-->
                        
                            {{-- client-side error --}}
                            <span class="rg-error" id="phoneError" data-client="1" style="display:none;"></span>
                        
                            {{-- server-side error --}}
                            @error('phone', 'registration')
                                <span class="rg-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="rg-group" id="passwordFieldGroup">
                            <label class="rg-label" for="passwordInput">
                                <span>Password</span><span class="rg-req">*</span>
                            </label>
                        
                            <div class="rg-pw">
                                <input
                                    type="password"
                                    name="password"
                                    id="passwordInput"
                                    required
                                    minlength="8"
                                    autocomplete="new-password"
                                    class="{{ $errors->registration->has('password') ? 'is-invalid' : '' }}"
                                    placeholder="Minimum 8 characters"
                                >
                        
                                <button
                                    type="button"
                                    class="rg-eye"
                                    data-target="passwordInput"
                                    aria-label="Show password"
                                    aria-pressed="false"
                                >
                                    <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        
                            <small class="rg-note">Password must contain at least 8 characters.</small>
                        
                            @error('password', 'registration')
                                <span class="rg-error">{{ $message }}</span>
                            @enderror
                        </div>
                        
                        <div class="rg-group" id="passwordConfirmFieldGroup">
                            <label class="rg-label" for="passwordConfirmInput">
                                <span>Confirm Password</span><span class="rg-req">*</span>
                            </label>
                        
                            <div class="rg-pw">
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    id="passwordConfirmInput"
                                    required
                                    minlength="8"
                                    autocomplete="new-password"
                                    class="{{ $errors->registration->has('password_confirmation') ? 'is-invalid' : '' }}"
                                    placeholder="Re-enter your password"
                                >
                        
                                <button
                                    type="button"
                                    class="rg-eye"
                                    data-target="passwordConfirmInput"
                                    aria-label="Show password"
                                    aria-pressed="false"
                                >
                                    <i class="fa-regular fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        
                            @error('password_confirmation', 'registration')
                                <span class="rg-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Step 2 --}}
                <div class="rg-box" id="step2-section">
                    <div class="rg-boxhead">
                        <div class="rg-bicon" style="background:linear-gradient(135deg,#0284c7,#2563eb)">
                            <i class="fa-solid fa-users" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3>Are you a?</h3>
                            <p>Select the role that best describes you. This customizes your portal fields and dashboard.</p>
                        </div>
                    </div>

                    <div class="rg-roles">
                        @foreach ($roles as $value => $label)
                            @php $meta = $roleMeta[$value]; @endphp
                            <label class="rg-role" data-role="{{ $value }}" style="--role-color: {{ $meta['color'] }}; --role-tint: {{ $meta['tint'] }};">
                                <input type="radio" name="role" value="{{ $value }}" {{ $selectedRole === $value ? 'checked' : '' }} required>
                                <span class="rg-radio"></span>
                                <span class="rg-role-ico"><i class="fa-solid {{ $meta['icon'] }}" aria-hidden="true"></i></span>
                                <span class="rg-rlabel">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Step 3 --}}
                <div class="rg-box" id="step3-section">
                    <div class="rg-boxhead">
                        <div class="rg-bicon" id="roleDetailIcon" style="background:linear-gradient(135deg,#2563eb,#1d4ed8)">
                            <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3 id="roleDetailTitle">Student Details</h3>
                            <p id="roleDescription">Provide your educational details to get started with internships and learning opportunities.</p>
                        </div>
                    </div>
                    <div class="rg-grid" id="dynamicFields"></div>
                </div>

                {{-- Terms --}}
                <div class="rg-box rg-submit" id="terms-section">
                    <div class="rg-group rg-terms">
                        <label class="rg-check {{ $errors->registration->has('terms') ? 'is-invalid' : '' }}">
                            <input type="checkbox" name="terms" value="1" required {{ old('terms') ? 'checked' : '' }}>
                            <span class="rg-tick"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                            <span class="rg-ctext">
                                I agree to the <a href="{{ route('terms.conditions') }}">Terms of Service</a> and <a href="{{ route('privacy.policy') }}">Privacy Policy</a>.
                                I understand my details will be reviewed as part of membership verification.
                            </span>
                        </label>

                        @error('terms', 'registration')
                            <span class="rg-error rg-terms-error">You must accept the Terms of Service and Privacy Policy to continue.</span>
                        @enderror
                    </div>

                    <button type="submit" class="rg-btn rg-btn-submit">
                        <span>Create Account</span>
                        <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>

                    <p class="rg-signin">Already a member? <a href="{{ route('membership') }}">Sign in to your account</a></p>
                </div>
            </form>
        </div>
    </section>

    {{-- ===== Role field templates with validation errors ===== --}}
    @foreach ($fields as $role => $list)
        <template id="tpl-{{ $role }}">
            @foreach ($list as $f)
               @php
                    $fieldName = $f['n'];
                    $fieldId = $role . '-' . $fieldName;
                    $hasError = $errors->registration->has($fieldName);
                    $maxLength = $characterLimits[$role][$fieldName] ?? null;
                @endphp

                <div class="rg-group {{ !empty($f['f']) ? 'full' : '' }}">
                    <label class="rg-label" for="{{ $fieldId }}">
                        <span>{{ $f['l'] }}</span>
                        @if (!empty($f['r']))
                            <span class="rg-req">*</span>
                        @endif
                    </label>

                    @if ($f['t'] === 'select')
                        <select
                            id="{{ $fieldId }}"
                            name="{{ $fieldName }}"
                            class="{{ $hasError ? 'is-invalid' : '' }}"
                            {{ !empty($f['r']) ? 'required' : '' }}
                        >
                            <option value="">{{ $f['p'] }}</option>

                            @foreach ($f['o'] as $k => $label)
                                @php $val = is_int($k) ? $label : $k; @endphp
                                <option value="{{ $val }}" {{ old($fieldName) == $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>

                   @elseif ($f['t'] === 'textarea')
                        <textarea
                            id="{{ $fieldId }}"
                            name="{{ $fieldName }}"
                            rows="3"
                            class="{{ $hasError ? 'is-invalid' : '' }}"
                            {{ !empty($f['r']) ? 'required' : '' }}
                            placeholder="{{ $f['p'] }}"
                            @if($maxLength)
                                maxlength="{{ $maxLength }}"
                                data-maxlength="{{ $maxLength }}"
                            @endif
                        >{{ old($fieldName) }}</textarea>
                    
                        @if($maxLength)
                            <small class="rg-note rg-character-count" data-for="{{ $fieldId }}">
                                0 / {{ $maxLength }} characters
                            </small>
                        @endif

                     @else
                        <input
                            id="{{ $fieldId }}"
                            type="{{ $f['t'] }}"
                            name="{{ $fieldName }}"
                            value="{{ old($fieldName) }}"
                            class="{{ $hasError ? 'is-invalid' : '' }}"
                            {!! $f['x'] ?? '' !!}
                            @if($maxLength)
                                maxlength="{{ $maxLength }}"
                                data-maxlength="{{ $maxLength }}"
                            @endif
                            {{ !empty($f['r']) ? 'required' : '' }}
                            placeholder="{{ $f['p'] }}"
                        >
                    
                        @if($maxLength)
                            <small class="rg-note rg-character-count" data-for="{{ $fieldId }}">
                                0 / {{ $maxLength }} characters
                            </small>
                        @endif
                    @endif

                    @error($fieldName, 'registration')
                        <span class="rg-error">{{ $message }}</span>
                    @enderror
                </div>
            @endforeach
        </template>
    @endforeach

</div>

<style>
/* =========================================================
   TECH LEADERS NETWORK — MEMBERSHIP & REGISTRATION PAGE
   Scoped under .rg-page
========================================================= */
/* Password show/hide */
.rg-pw {
    position: relative;
}

.rg-pw input {
    padding-right: 48px !important;
}

.rg-eye {
    position: absolute;
    top: 50%;
    right: 8px;
    transform: translateY(-50%);
    width: 34px;
    height: 34px;
    display: grid;
    place-items: center;
    background: none;
    border: 0;
    border-radius: 8px;
    color: #64748b;
    cursor: pointer;
    transition: color 0.2s ease, background 0.2s ease;
}

.rg-eye:hover {
    color: var(--accent);
    background: rgba(37, 99, 235, 0.08);
}

.rg-eye:focus-visible {
    outline: 2px solid var(--accent);
    outline-offset: 1px;
}

/* Character counters */
.rg-character-count {
    font-size: 12px;
    color: #64748b;
    font-variant-numeric: tabular-nums;
}

.rg-character-count.at-limit {
    color: #d97706;
    font-weight: 600;
}
.rg-page {
    --accent: #2563eb;
    --p: #0f172a;
    --s: #2563eb;
    --s-dark: #1d4ed8;
    --m: #64748b;
    --l: #e2e8f0;
    --ff: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;

    position: relative;
    font-family: var(--ff);
    color: #1e293b;
    background: #f8fafc;
    line-height: 1.55;
    -webkit-font-smoothing: antialiased;
    overflow-x: clip;
}

.rg-page *,
.rg-page *::before,
.rg-page *::after {
    box-sizing: border-box;
}

.rg-page a {
    text-decoration: none;
}

.rg-wrap {
    position: relative;
    z-index: 1;
    width: min(100% - 40px, 1180px);
    margin: 0 auto;
}

/* =========================================================
   1. LIGHT ARCHITECTURAL HERO + PASTEL BLOBS
========================================================= */

.rg-hero {
    position: relative;
    overflow: hidden;
    padding: 58px 0;
    background:
        radial-gradient(circle at 12% 18%, rgba(37, 99, 235, 0.08), transparent 44%),
        radial-gradient(circle at 88% 14%, rgba(14, 165, 233, 0.08), transparent 40%),
        linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    border-bottom: 1px solid #e7edf6;
}

.rg-hero-grid-bg {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(to right, rgba(15, 23, 42, 0.028) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(15, 23, 42, 0.028) 1px, transparent 1px);
    background-size: 46px 46px;
    mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.72), transparent 95%);
    -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.72), transparent 95%);
    pointer-events: none;
}

.rg-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(88px);
    pointer-events: none;
    z-index: 0;
}

.rg-blob--blue {
    width: 390px;
    height: 390px;
    top: -115px;
    left: -80px;
    background: rgba(147, 197, 253, 0.36);
}

.rg-blob--lavender {
    width: 350px;
    height: 350px;
    bottom: -115px;
    left: 34%;
    background: rgba(196, 181, 253, 0.25);
}

.rg-blob--aqua {
    width: 380px;
    height: 380px;
    top: -60px;
    right: -70px;
    background: rgba(165, 243, 252, 0.34);
}

.rg-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
    gap: 44px;
    align-items: center;
}

.rg-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 16px;
    padding: 6px 14px;
    border: 1px solid rgba(37, 99, 235, 0.20);
    border-radius: 999px;
    background: #eef4ff;
    color: var(--s-dark);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.rg-eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--s);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.2);
}

.rg-page h1 {
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: clamp(32px, 4vw, 46px);
    font-weight: 800;
    line-height: 1.14;
    letter-spacing: -0.03em;
    color: var(--p);
    margin: 0 0 16px;
}

.rg-page h1 span {
    background: linear-gradient(135deg, #2563eb 0%, #3b82f6 52%, #0284c7 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.rg-sub {
    font-size: 15.5px;
    line-height: 1.72;
    color: #475569;
    max-width: 540px;
    margin: 0 0 24px;
}

.rg-badges {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.rg-badge {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    background: rgba(255, 255, 255, 0.92);
    border: 1px solid #dbe3ef;
    border-radius: 12px;
    padding: 8px 14px;
    font-size: 13px;
    font-weight: 600;
    color: var(--p);
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.035);
    transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
}

.rg-badge:hover {
    transform: translateY(-2px);
    border-color: var(--s);
    box-shadow: 0 10px 20px -10px rgba(37, 99, 235, 0.35);
}

.rg-badge-ico {
    display: grid;
    width: 26px;
    height: 26px;
    place-items: center;
    border-radius: 8px;
    background: #eff6ff;
    color: #2563eb;
    font-size: 12px;
}

.rg-badge-ico--green {
    background: #ecfdf5;
    color: #059669;
}

.rg-badge-ico--cyan {
    background: #f0f9ff;
    color: #0284c7;
}

.rg-hero-right {
    display: flex;
    justify-content: flex-end;
}

.rg-mcard {
    position: relative;
    overflow: hidden;
    width: 100%;
    max-width: 420px;
    border-radius: 22px;
    padding: 30px;
    color: #ffffff;
    background: linear-gradient(145deg, #0f172a 0%, #172554 55%, #1e3a8a 100%);
    box-shadow: 0 28px 56px -20px rgba(15, 23, 42, 0.45);
}

.rg-mglow {
    position: absolute;
    top: -85px;
    right: -65px;
    width: 240px;
    height: 240px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.28), transparent 70%);
    pointer-events: none;
}

.rg-mcard-top {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}

.rg-mbadge {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: grid;
    place-items: center;
    font-size: 18px;
    color: #ffffff;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.16);
}

.rg-mpill {
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.10);
    border: 1px solid rgba(255, 255, 255, 0.16);
    color: #e0f2fe;
    font-size: 11px;
    font-weight: 600;
}

.rg-mcard h3 {
    position: relative;
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: 21px;
    font-weight: 700;
    color: #ffffff;
    margin: 0 0 8px;
}

.rg-mcard p {
    position: relative;
    font-size: 13.5px;
    color: #cbd5e1;
    line-height: 1.6;
    margin: 0 0 18px;
}

.rg-mchecklist {
    position: relative;
    display: grid;
    gap: 8px;
    margin: 0 0 22px;
    padding: 0;
    list-style: none;
}

.rg-mchecklist li {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #f1f5f9;
    font-size: 12.5px;
    font-weight: 500;
}

.rg-mchecklist i {
    color: #34d399;
    font-size: 13px;
}

.rg-mactions {
    position: relative;
    display: grid;
    grid-template-columns: 1.3fr 1fr;
    gap: 10px;
}

.rg-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 18px;
    border-radius: 12px;
    border: 1.5px solid transparent;
    font-family: var(--ff);
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
}

.rg-btn-primary {
    background: #ffffff;
    color: var(--p) !important;
    box-shadow: 0 10px 22px -8px rgba(0, 0, 0, 0.35);
}

.rg-btn-primary:hover {
    background: #f1f5f9;
    transform: translateY(-2px);
}

.rg-btn-ghost {
    background: rgba(255, 255, 255, 0.12);
    color: #ffffff !important;
    border-color: rgba(255, 255, 255, 0.24);
}

.rg-btn-ghost:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-2px);
}

/* =========================================================
   2. QUICK PORTAL TRACK SELECTOR
========================================================= */

.rg-tracks {
    padding: 46px 0;
    background: #ffffff;
    border-bottom: 1px solid #eef2f8;
}

.rg-tracks-head {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 18px;
    margin-bottom: 24px;
}

.rg-tracks-kicker {
    display: inline-block;
    margin-bottom: 6px;
    color: var(--s);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.rg-tracks-head h2 {
    margin: 0;
    color: var(--p);
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: -0.02em;
}

.rg-tracks-head p {
    margin: 0;
    color: var(--m);
    font-size: 14px;
}

.rg-track-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.rg-track-card {
    --track-color: #2563eb;
    --track-tint: #eff6ff;

    display: flex;
    align-items: center;
    gap: 13px;
    width: 100%;
    padding: 15px 16px;
    border: 1px solid var(--l);
    border-radius: 15px;
    background: #fafcff;
    text-align: left;
    cursor: pointer;
    font-family: inherit;
    transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}

.rg-track-card:hover,
.rg-track-card.is-selected {
    border-color: var(--track-color);
    background: #ffffff;
    box-shadow: 0 12px 24px -10px rgba(15, 23, 42, 0.12);
    transform: translateY(-2px);
}

.rg-track-ico {
    display: grid;
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    place-items: center;
    border-radius: 11px;
    background: var(--track-tint);
    color: var(--track-color);
    font-size: 16px;
}

.rg-track-copy {
    flex: 1 1 auto;
    min-width: 0;
}

.rg-track-copy strong {
    display: block;
    color: var(--p);
    font-size: 14.5px;
    font-weight: 700;
    line-height: 1.25;
}

.rg-track-copy span {
    display: block;
    margin-top: 2px;
    color: var(--m);
    font-size: 12px;
}

.rg-track-arrow {
    color: var(--track-color);
    font-size: 13px;
    opacity: 0.78;
    transition: transform 0.2s ease;
}

.rg-track-card:hover .rg-track-arrow {
    transform: translateX(3px);
    opacity: 1;
}

/* =========================================================
   3. REGISTRATION FORM WORKSPACE
========================================================= */

.rg-reg {
    display: none;
    padding: 58px 0 80px;
    background: #f8fafc;
    scroll-margin-top: 84px;
}

.rg-reg.visible {
    display: block;
}

.rg-panel {
    width: min(100% - 40px, 980px);
    margin: 0 auto;
}

.rg-formhead {
    text-align: center;
    margin-bottom: 28px;
}

.rg-formhead-kicker {
    display: inline-flex;
    align-items: center;
    margin-bottom: 10px;
    padding: 5px 14px;
    border-radius: 999px;
    background: #eef4ff;
    border: 1px solid rgba(37, 99, 235, 0.2);
    color: var(--s-dark);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.rg-formhead h2 {
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: clamp(26px, 3vw, 32px);
    font-weight: 800;
    color: var(--p);
    margin: 0 0 6px;
}

.rg-formhead p {
    color: var(--m);
    font-size: 14.5px;
    margin: 0;
}

/* Alerts */
.rg-alert {
    display: flex;
    gap: 12px;
    align-items: center;
    padding: 14px 18px;
    border-radius: 14px;
    margin-bottom: 22px;
    font-size: 13.5px;
    font-weight: 600;
}

.rg-alert-ok {
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.rg-alert-error {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

/* Progress Steps */
.rg-steps {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 30px;
}

.rg-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}

.rg-circle {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: #ffffff;
    border: 2px solid #cbd5e1;
    font-weight: 700;
    font-size: 14px;
    color: #94a3b8;
    transition: all 0.3s ease;
}

.rg-slabel {
    font-size: 12px;
    font-weight: 600;
    color: #94a3b8;
    white-space: nowrap;
}

.rg-step.active .rg-circle {
    background: var(--accent);
    border-color: var(--accent);
    color: #ffffff;
    box-shadow: 0 0 0 5px color-mix(in srgb, var(--accent) 18%, transparent);
}

.rg-step.completed .rg-circle {
    background: #10b981;
    border-color: #10b981;
    color: #ffffff;
}

.rg-step.active .rg-slabel,
.rg-step.completed .rg-slabel {
    color: var(--p);
    font-weight: 700;
}

.rg-connector {
    width: 88px;
    height: 2px;
    margin: 0 12px 24px;
    background: #cbd5e1;
    position: relative;
    overflow: hidden;
}

.rg-connector::after {
    content: "";
    position: absolute;
    inset: 0;
    background: #10b981;
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.35s ease;
}

.rg-connector.completed::after {
    transform: scaleX(1);
}

/* Section Boxes */
.rg-box {
    position: relative;
    background: #ffffff;
    border: 1px solid var(--l);
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 22px;
    box-shadow: 0 10px 28px -14px rgba(15, 23, 42, 0.08);
}

.rg-boxhead {
    display: flex;
    align-items: center;
    gap: 14px;
    padding-bottom: 18px;
    margin-bottom: 22px;
    border-bottom: 1px solid #f1f5f9;
}

.rg-bicon {
    width: 48px;
    height: 48px;
    border-radius: 13px;
    display: grid;
    place-items: center;
    font-size: 18px;
    color: #ffffff;
    flex: none;
    box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.35);
}

.rg-boxhead h3 {
    font-family: 'Poppins', 'Inter', sans-serif;
    font-size: 18px;
    font-weight: 700;
    color: var(--p);
    margin: 0 0 3px;
}

.rg-boxhead p {
    font-size: 13px;
    color: var(--m);
    margin: 0;
}

/* Form Grid & Inputs */
.rg-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.rg-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 0;
}

.rg-group.full {
    grid-column: 1 / -1;
}

.rg-label {
    display: flex;
    gap: 4px;
    font-size: 13px;
    font-weight: 600;
    color: var(--p);
}

.rg-req {
    color: #ef4444;
}

.rg-group input[type=text],
.rg-group input[type=tel],
.rg-group input[type=email],
.rg-group input[type=password],
.rg-group input[type=number],
.rg-group input[type=url],
.rg-group select,
.rg-group textarea {
    width: 100%;
    padding: 11px 14px;
    border: 1.5px solid var(--l);
    border-radius: 11px;
    background: #f8fafc;
    font-family: var(--ff);
    font-size: 14px;
    font-weight: 500;
    color: #1e293b;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
}

.rg-group textarea {
    min-height: 96px;
    resize: vertical;
}

.rg-group input:focus,
.rg-group select:focus,
.rg-group textarea:focus {
    background: #ffffff;
    border-color: var(--accent);
    box-shadow: 0 0 0 4px color-mix(in srgb, var(--accent) 14%, transparent);
}

.rg-note {
    font-size: 12px;
    color: var(--m);
}

.rg-file {
    position: relative;
}

.rg-file input {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

.rg-flabel {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 11px 14px;
    border: 1.5px dashed #cbd5e1;
    border-radius: 11px;
    background: #f8fafc;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--m);
    transition: border-color 0.2s ease, color 0.2s ease, background-color 0.2s ease;
}

.rg-flabel span {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.rg-flabel:hover {
    border-color: var(--accent);
    color: var(--accent);
    background: #ffffff;
}

.rg-flabel.done {
    border-color: #10b981;
    color: #047857;
    background: #ecfdf5;
}

/* Role Selector Cards */
.rg-roles {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
}

.rg-role {
    --role-color: var(--accent);
    --role-tint: #eff6ff;

    position: relative;
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 14px 16px;
    border: 1.5px solid var(--l);
    border-radius: 13px;
    background: #ffffff;
    cursor: pointer;
    transition: transform 0.2s ease, border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
}

.rg-role:hover {
    transform: translateY(-2px);
    border-color: #cbd5e1;
    background: #f8fafc;
}

.rg-role input {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

.rg-radio {
    width: 19px;
    height: 19px;
    border-radius: 50%;
    border: 2px solid #cbd5e1;
    display: grid;
    place-items: center;
    flex: none;
    transition: border-color 0.2s ease;
}

.rg-radio::after {
    content: "";
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: var(--role-color);
    transform: scale(0);
    transition: transform 0.2s ease;
}

.rg-role-ico {
    display: grid;
    width: 30px;
    height: 30px;
    flex: 0 0 30px;
    place-items: center;
    border-radius: 8px;
    background: var(--role-tint);
    color: var(--role-color);
    font-size: 13px;
}

.rg-rlabel {
    font-size: 14.5px;
    font-weight: 600;
    color: var(--p);
}

.rg-role:has(input:checked) {
    border-color: var(--role-color);
    background: var(--role-tint);
    box-shadow: 0 10px 20px -14px var(--role-color);
}

.rg-role input:checked ~ .rg-radio {
    border-color: var(--role-color);
}

.rg-role input:checked ~ .rg-radio::after {
    transform: scale(1);
}

.rg-role input:checked ~ .rg-rlabel {
    color: var(--role-color);
    font-weight: 700;
}

/* Terms & Submit */
.rg-submit {
    text-align: center;
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
}

.rg-check {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    text-align: left;
    cursor: pointer;
    margin-bottom: 22px;
}

.rg-check input {
    display: none;
}

.rg-tick {
    width: 21px;
    height: 21px;
    border: 2px solid #cbd5e1;
    border-radius: 6px;
    display: grid;
    place-items: center;
    flex: none;
    margin-top: 2px;
    font-size: 11px;
    color: transparent;
    transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
}

.rg-check input:checked + .rg-tick {
    background: var(--accent);
    border-color: var(--accent);
    color: #ffffff;
}

.rg-ctext {
    font-size: 13.5px;
    color: var(--m);
    line-height: 1.6;
}

.rg-ctext a,
.rg-signin a {
    color: var(--accent);
    font-weight: 700;
}

.rg-ctext a:hover,
.rg-signin a:hover {
    text-decoration: underline;
}

.rg-btn-submit {
    width: 100%;
    max-width: 390px;
    padding: 14px 24px;
    border: 0;
    font-size: 15px;
    font-weight: 700;
    color: #ffffff;
    background: #2563eb;
    box-shadow: 0 12px 24px -8px rgba(37, 99, 235, 0.45);
}

.rg-btn-submit:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 16px 28px -8px rgba(37, 99, 235, 0.55);
}

.rg-signin {
    margin: 18px 0 0;
    font-size: 13.5px;
    color: var(--m);
}

/* Validation errors */
.rg-group input.is-invalid,
.rg-group select.is-invalid,
.rg-group textarea.is-invalid {
    border-color: #dc2626 !important;
    background-color: #fef2f2 !important;
}

.rg-flabel.is-invalid {
    border-color: #dc2626 !important;
    color: #dc2626 !important;
    background-color: #fef2f2 !important;
}

.rg-error {
    display: block;
    margin-top: 2px;
    color: #dc2626;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.4;
}
.rg-error,
.rg-client-error {
    display: block;
    margin-top: 2px;
    color: #dc2626;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.4;
}
/* =========================================================
   RESPONSIVE
========================================================= */

@media (max-width: 1023.98px) {
    .rg-hero-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .rg-hero-right {
        justify-content: flex-start;
    }

    .rg-mcard {
        max-width: 100%;
    }

    .rg-track-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .rg-tracks-head {
        flex-direction: column;
        align-items: flex-start;
    }

    .rg-roles {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 640px) {
    .rg-wrap,
    .rg-panel {
        width: calc(100% - 28px);
    }

    .rg-hero {
        padding: 40px 0;
    }

    .rg-page h1 {
        font-size: 29px;
    }

    .rg-mactions {
        grid-template-columns: 1fr;
    }

    .rg-track-grid,
    .rg-grid,
    .rg-roles {
        grid-template-columns: 1fr;
    }

    .rg-box {
        padding: 20px 18px;
        border-radius: 16px;
    }

    .rg-boxhead {
        flex-direction: column;
        align-items: flex-start;
    }

    .rg-connector {
        width: 40px;
        margin: 0 6px 24px;
    }

    .rg-slabel {
        font-size: 11px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .rg-page * {
        transition: none !important;
        scroll-behavior: auto !important;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const page = document.querySelector('.rg-page');
    const joinNowBtn = document.getElementById('joinNowBtn');
    const regSection = document.getElementById('registration-section');
    const dynamicFields = document.getElementById('dynamicFields');
    const roleDescription = document.getElementById('roleDescription');
    const roleDetailTitle = document.getElementById('roleDetailTitle');
    const roleDetailIcon = document.getElementById('roleDetailIcon');
    const steps = document.querySelectorAll('.rg-step');
    const connectors = document.querySelectorAll('.rg-connector');

const form = document.getElementById('registerForm');

if (!form) return;

    // Password fields are shown for all roles (including investors)
    const pwGroup = document.getElementById('passwordFieldGroup');
    const pwConfirmGroup = document.getElementById('passwordConfirmFieldGroup');
    const pwInput = document.getElementById('passwordInput');
    const pwConfirmInput = document.getElementById('passwordConfirmInput');

    const roleConfig = {
        student:    { title: 'Student Details',    description: 'Provide your educational details to get started with internships and learning opportunities.', gradient: 'linear-gradient(135deg,#2563eb,#1d4ed8)', accent: '#2563eb', icon: 'fa-user-graduate' },
        employee:   { title: 'Employee Details',   description: 'Share your professional experience to access job switches and career growth tools.',          gradient: 'linear-gradient(135deg,#059669,#047857)', accent: '#059669', icon: 'fa-briefcase' },
        freelancer: { title: 'Freelancer Details', description: 'Showcase your skills and services to connect with potential clients.',                        gradient: 'linear-gradient(135deg,#7c3aed,#6d28d9)', accent: '#7c3aed', icon: 'fa-laptop-code' },
        mentor:     { title: 'Mentor Details',     description: 'Tell us about your expertise to start guiding the next generation of professionals.',        gradient: 'linear-gradient(135deg,#0284c7,#0369a1)', accent: '#0284c7', icon: 'fa-chalkboard-user' },
        employer:   { title: 'Employer Details',   description: 'Tell us about your company to post jobs and find the right talent.',                          gradient: 'linear-gradient(135deg,#ea580c,#c2410c)', accent: '#ea580c', icon: 'fa-building' },
        investor:   { title: 'Investor Details',   description: 'Share your investment preferences to discover promising startups.',                           gradient: 'linear-gradient(135deg,#dc2626,#b91c1c)', accent: '#dc2626', icon: 'fa-chart-line' }
    };
// Character limit and live counter
function updateCharacterCount(field) {
    const maxLength = parseInt(field.dataset.maxlength, 10);

    if (!maxLength) return;

    // Enforce the limit when text is pasted
    if (field.value.length > maxLength) {
        field.value = field.value.substring(0, maxLength);
    }

    const counter = document.querySelector(
        '.rg-character-count[data-for="' + field.id + '"]'
    );

    if (counter) {
        counter.textContent =
            field.value.length + ' / ' + maxLength + ' characters';

        counter.classList.toggle(
            'at-limit',
            field.value.length >= maxLength
        );
    }
}

function initializeCharacterCounters() {
    form.querySelectorAll('[data-maxlength]').forEach(function (field) {
        updateCharacterCount(field);
    });
}

form.addEventListener('input', function (e) {
    if (e.target.matches('[data-maxlength]')) {
        updateCharacterCount(e.target);
    }
});
    
function showForm() {
        regSection.classList.add('visible');
        setTimeout(function () {
            regSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 80);
    }

    if (joinNowBtn) {
        joinNowBtn.addEventListener('click', function (e) {
            e.preventDefault();
            showForm();
        });
    }

    // Track selector cards in Step-0 banner: pick role, open form & scroll
    const trackCards = document.querySelectorAll('.rg-track-card[data-pick-role]');
    function syncTrackCards(role) {
        trackCards.forEach(function (card) {
            card.classList.toggle('is-selected', card.getAttribute('data-pick-role') === role);
        });
    }

    trackCards.forEach(function (card) {
        card.addEventListener('click', function () {
            const role = card.getAttribute('data-pick-role');
            const radio = document.querySelector('.rg-role input[value="' + role + '"]');
            if (radio) {
                radio.checked = true;
                renderRoleFields(role);
                togglePasswordFields(role);
            }
            syncTrackCards(role);
            showForm();
        });
    });

    function renderRoleFields(role) {
        const tpl = document.getElementById('tpl-' + role);
        if (!tpl) return;

        dynamicFields.innerHTML = '';
        dynamicFields.appendChild(tpl.content.cloneNode(true));
        
        initializeCharacterCounters();
        
        validateEmployeeFields();

        const c = roleConfig[role];
        if (c) {
            roleDetailTitle.textContent = c.title;
            roleDescription.textContent = c.description;
            roleDetailIcon.style.background = c.gradient;
            roleDetailIcon.innerHTML = '<i class="fa-solid ' + c.icon + '" aria-hidden="true"></i>';
            page.style.setProperty('--accent', c.accent);
        }
        syncTrackCards(role);
    }

    function togglePasswordFields(role) {
        pwGroup.style.display = '';
        pwConfirmGroup.style.display = '';

        pwInput.required = true;
        pwConfirmInput.required = true;

        validatePasswords();
    }
// Visible inline error (separate class so server-error cleanup doesn't remove it)
function setClientError(input, message) {
    const group = input.closest('.rg-group');
    if (!group) return;

    let el = group.querySelector('.rg-client-error');

    if (message) {
        if (!el) {
            el = document.createElement('span');
            el.className = 'rg-client-error';
            el.setAttribute('role', 'alert');
            group.appendChild(el);
        }
        el.textContent = message;
        input.classList.add('is-invalid');
    } else {
        if (el) el.remove();
        input.classList.remove('is-invalid');
    }
}
// Password show/hide toggle
document.querySelectorAll('.rg-eye').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const input = document.getElementById(this.dataset.target);

        if (!input) return;

        const show = input.type === 'password';

        input.type = show ? 'text' : 'password';

        this.setAttribute('aria-pressed', show ? 'true' : 'false');
        this.setAttribute(
            'aria-label',
            show ? 'Hide password' : 'Show password'
        );

        this.innerHTML = show
            ? '<i class="fa-regular fa-eye-slash" aria-hidden="true"></i>'
            : '<i class="fa-regular fa-eye" aria-hidden="true"></i>';
    });
});

// Password length and confirmation validation
function validatePasswords() {
    if (!pwInput.required) {
        pwInput.setCustomValidity('');
        pwConfirmInput.setCustomValidity('');
        return;
    }

    pwInput.setCustomValidity(
        pwInput.value !== '' && pwInput.value.length < 8
            ? 'Password must be at least 8 characters.'
            : ''
    );

    pwConfirmInput.setCustomValidity(
        pwConfirmInput.value !== '' &&
        pwConfirmInput.value !== pwInput.value
            ? 'Passwords do not match.'
            : ''
    );
}

pwInput.addEventListener('input', validatePasswords);
pwConfirmInput.addEventListener('input', validatePasswords);

const phoneInput = document.getElementById('phoneInput');
if (phoneInput) {
    const phoneRegex = /^(?:\+91[\s-]?)?[6-9]\d{9}$/;
    phoneInput.addEventListener('input', function () {
        const cleaned = phoneInput.value.replace(/[^0-9+\-\s]/g, '');
        if (cleaned !== phoneInput.value) {
            phoneInput.value = cleaned;
        }
        if (phoneInput.value && !phoneRegex.test(phoneInput.value.trim())) {
            phoneInput.setCustomValidity('Please enter a valid 10-digit mobile number (e.g. 9876543210 or +919876543210).');
        } else {
            phoneInput.setCustomValidity('');
            setClientError(phoneInput, '');
        }
    });
}

    function updateProgress(step) {
        steps.forEach(function (s, i) {
            s.classList.remove('active', 'completed');
            if (i + 1 < step) s.classList.add('completed');
            if (i + 1 === step) s.classList.add('active');
        });
        connectors.forEach(function (c, i) {
            c.classList.toggle('completed', i < step - 1);
        });
    }

  function validateEmployeeFields() {
    const fields = [
        { id: 'employee-experience_years', max: 60,    message: 'Years of Experience cannot exceed 60 years.' },
        { id: 'employee-current_ctc',      max: 99.99, message: 'Current CTC cannot exceed 99.99 LPA.' },
        { id: 'employee-expected_ctc',     max: 99.99, message: 'Expected CTC cannot exceed 99.99 LPA.' },
        { id: 'freelancer-experience',     max: 60,    message: 'Years of Experience cannot exceed 60 years.' },
        {
            id: 'employer-gst_number',
            regex: /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/,
            message: 'Please enter a valid 15-character GST Number (e.g. 22ABCDE1234F1Z5).'
        },
        {
            id: 'employer-pan_number',
            regex: /^[A-Z]{5}[0-9]{4}[A-Z]$/,
            message: 'Please enter a valid 10-character PAN Number (e.g. ABCDE1234F).'
        }
    ];

    fields.forEach(function (item) {
        const input = document.getElementById(item.id);
        if (!input) return;

        function check(showMessage) {
            let value = input.value;
            let invalid;

            if (item.regex) {
                value = value.toUpperCase().replace(/\s/g, '');
                input.value = value;
                invalid = value !== '' && !item.regex.test(value);
            } else {
                invalid = value !== '' && Number(value) > item.max;
            }

            input.setCustomValidity(invalid ? item.message : '');

            if (!invalid) {
                setClientError(input, '');
            } else if (showMessage || input.classList.contains('is-invalid')) {
                setClientError(input, item.message);
            }
        }

        input.addEventListener('input',  function () { check(false); }); // updates an already-shown error
        input.addEventListener('change', function () { check(true);  }); // shows error on blur
    });
}

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            const n = { 'step1-section': 1, 'step2-section': 2, 'step3-section': 3 }[entry.target.id];
            if (n) updateProgress(n);
        });
    }, { threshold: 0.3 });

    ['step1-section', 'step2-section', 'step3-section'].forEach(function (id) {
        const el = document.getElementById(id);
        if (el) observer.observe(el);
    });

    const initial = document.querySelector('.rg-role input:checked');
    if (initial) {
        renderRoleFields(initial.value);
        togglePasswordFields(initial.value);
    }

    if (new URLSearchParams(window.location.search).has('role')) {
        window.addEventListener('load', function () {
            setTimeout(function () {
                regSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 200);
        });
    }

    document.querySelectorAll('.rg-role input').forEach(function (radio) {
        radio.addEventListener('change', function () {
            renderRoleFields(this.value);
            togglePasswordFields(this.value);
            setTimeout(function () {
                document.getElementById('step3-section').scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 200);
        });
    });

    // Show chosen file name inside the upload box
    document.addEventListener('change', function (e) {
        if (e.target.type !== 'file') return;
        const label = e.target.nextElementSibling;
        if (label && e.target.files.length) {
            label.querySelector('span').textContent = e.target.files[0].name;
            label.classList.add('done');
        }
    });

    // Error navigation
    // const form = document.getElementById('registerForm');

    function errorGroups() {
        return Array.from(form.querySelectorAll('.rg-group:has(.rg-error)'))
            .filter(function (g) { return g.offsetParent !== null; });
    }

    function goToNextError() {
        const group = errorGroups()[0];
        if (!group) return false;

        group.scrollIntoView({ behavior: 'smooth', block: 'center' });
        const field = group.querySelector('input:not([type=file]), select, textarea');
        if (field) setTimeout(function () { field.focus({ preventScroll: true }); }, 400);

        const section = group.closest('.rg-box');
        const map = { 'step1-section': 1, 'step2-section': 2, 'step3-section': 3 };
        if (section && map[section.id]) updateProgress(map[section.id]);

        return true;
    }

    setTimeout(function () {
        if (goToNextError()) return;
        const alertBox = document.querySelector('.rg-alert-error');
        if (alertBox) {
            alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            updateProgress(1);
        }
    }, 300);

    form.addEventListener('submit', function (e) {
        const role = document.querySelector('.rg-role input:checked')?.value;

        if (role === 'employer') {
            const validations = [
                {
                    id: 'employer-gst_number',
                    regex: /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/,
                    message: 'Please enter a valid GST Number.'
                },
                {
                    id: 'employer-pan_number',
                    regex: /^[A-Z]{5}[0-9]{4}[A-Z]$/,
                    message: 'Please enter a valid PAN Number.'
                }
            ];

            validations.forEach(function (item) {
                const input = document.getElementById(item.id);
                if (!input) return;
                input.value = input.value.toUpperCase().replace(/\s/g, '');
                const invalid = input.value !== '' && !item.regex.test(input.value);
                input.setCustomValidity(invalid ? item.message : '');
            });
        }

        const firstInvalid = Array.from(form.querySelectorAll('input, select, textarea')).find(function (el) {
            return !el.disabled && !el.checkValidity();
        });

        if (firstInvalid) {
            e.preventDefault();
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstInvalid.reportValidity();
            firstInvalid.focus({ preventScroll: true });
            return;
        }

        if (form.dataset.submitting === '1') {
            e.preventDefault();
            return;
        }
        form.dataset.submitting = '1';
        const submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';
        }
    });

    form.addEventListener('input', function (e) {
        const group = e.target.closest('.rg-group');
        if (!group || !group.querySelector('.rg-error')) return;

        group.querySelectorAll('.rg-error').forEach(function (el) { el.remove(); });
        group.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
        group.dataset.fixed = '1';
    });

    form.addEventListener('change', function (e) {
        const group = e.target.closest('.rg-group');
        if (!group || !group.dataset.fixed) return;

        delete group.dataset.fixed;
        if (e.target.value && e.target.value.trim() !== '') goToNextError();
    });
});
</script>

@endsection
