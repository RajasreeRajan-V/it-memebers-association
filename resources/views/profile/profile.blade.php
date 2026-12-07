{{-- Investors use the investment layout (white header + blue nav).
     Everyone else keeps layouts.app. Change 'investment.layout' if your
     investment layout file has a different view name. --}}
@extends(strtolower(Auth::user()->role ?? '') === 'investor' ? 'investment.layout' : 'layouts.app')

@section('title', 'My Profile')

@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $user = Auth::user();

    $role = strtolower($user->role ?? '');

    $registration = match ($role) {
        'student' => $user->studentRegistration ?? null,
        'employee' => $user->employeeRegistration ?? null,
        'employer' => $user->employerRegistration ?? null,
        'investor' => $user->investorRegistration ?? null,
        'freelancer' => $user->freelancerRegistration ?? null,
        'mentor' => $user->mentorRegistration ?? null,
        default => null,
    };

    $resumeRoles = ['student', 'employee', 'freelancer'];

    $val = fn($key, $default = null) =>
        old($key, data_get($registration, $key, $default));

    $strength = max(0, min(100, (int) ($profileStrength ?? 0)));

    $strengthLabel = $strength < 40
        ? 'Getting started'
        : ($strength < 75 ? 'Good progress' : 'Excellent');

    $displayName = $user->name ?? 'Member';

    $initials = collect(explode(' ', trim($displayName)))
        ->filter()
        ->take(2)
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');

    $roleLabel = ucfirst($role ?: 'Member');

    /*
    |--------------------------------------------------------------------------
    | Resolve profile image / logo
    |--------------------------------------------------------------------------
    | 1. Prefer values passed by the controller ($avatarImage / $logoImage).
    | 2. Then check the role registration record (logo, company_logo, photo...).
    | 3. Then check the users table.
    | The URL is built by checking where the file actually exists.
    | If your column has a different name, add it to $candidates below.
    */

    $candidates = [
        $avatarImage ?? null,
        $logoImage ?? null,

        // Registration record (employers / investors usually store logos here)
        data_get($registration, 'profile_image'),
        data_get($registration, 'profile_photo'),
        data_get($registration, 'photo'),
        data_get($registration, 'avatar'),
        data_get($registration, 'logo'),
        data_get($registration, 'company_logo'),
        data_get($registration, 'logo_path'),

        // Users table
        $user->profile_image ?? null,
        $user->avatar ?? null,
        $user->profile_photo ?? null,
        $user->photo ?? null,
    ];

    $profileImage = collect($candidates)
        ->first(fn ($v) => is_string($v) && trim($v) !== '');

    $resolveImage = function (string $path) {
        $path = trim($path);

        if (Str::startsWith($path, ['https://', 'http://', 'data:image/', '/'])) {
            return $path;
        }

        if (Str::startsWith($path, 'public/')) {
            $path = Str::after($path, 'public/');
        }

        if (Str::startsWith($path, 'storage/')) {
            return asset($path);
        }

        // File lives directly inside /public or storage/app/public (preferring optimized .webp)
        return tln_media_url($path);
    };

    $profileImageUrl = $profileImage ? $resolveImage($profileImage) : null;
@endphp

@section('content')

<div class="mp-page">

    {{-- Profile cover --}}
    <section class="mp-cover">
        <div class="mp-cover__background">
            <div class="mp-cover__shape mp-cover__shape--one"></div>
            <div class="mp-cover__shape mp-cover__shape--two"></div>
            <div class="mp-cover__grid"></div>
        </div>

        <div class="mp-container mp-cover__inner">

            <div class="mp-cover__top">
                <div>
                    <span class="mp-overline">
                        <i class="fa-solid fa-user-circle"></i>
                        MEMBER PROFILE
                    </span>

                    <h1>My Profile</h1>

                    <p>
                        Manage your information and keep your professional
                        profile up to date.
                    </p>
                </div>

                <button
                    type="button"
                    class="mp-button mp-button--light"
                    id="mpEditToggle"
                    aria-controls="mpEditSection"
                    aria-expanded="false"
                >
                    <i class="fa-solid fa-pen-to-square"></i>
                    <span>Edit Profile</span>
                </button>
            </div>

            {{-- Profile identity --}}
            <div class="mp-identity">

                <div class="mp-avatar-wrap">
                    <div class="mp-avatar">
                        @if($profileImageUrl)
                            <img
                                src="{{ $profileImageUrl }}"
                                alt="{{ $displayName }}"
                                onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.style.display='flex';"
                            >

                            <span class="mp-avatar__fallback" style="display:none;">
                                {{ $initials ?: 'M' }}
                            </span>
                        @else
                            <span class="mp-avatar__fallback">
                                {{ $initials ?: 'M' }}
                            </span>
                        @endif
                    </div>

                    {{-- Quick photo upload (camera button) --}}
                    <form
                        method="POST"
                        action="{{ route('profile.picture.upload') }}"
                        enctype="multipart/form-data"
                        id="mpAvatarForm"
                        novalidate
                    >
                        @csrf
                        <label
                            for="mpAvatarInput"
                            class="mp-avatar-upload"
                            title="Change profile photo"
                        >
                            <i class="fa-solid fa-camera"></i>
                        </label>
                        <input
                            type="file"
                            id="mpAvatarInput"
                            name="profile_photo"
                            accept="image/png,image/jpeg,image/webp,image/gif"
                            hidden
                        >
                    </form>
                </div>

                <div class="mp-identity__details">
                    <h2>{{ $displayName }}</h2>

                    <div class="mp-identity__meta">
                        <span class="mp-role">
                            <i class="fa-solid fa-briefcase"></i>
                            {{ $roleLabel }}
                        </span>

                        @if(!empty($user->email))
                            <span class="mp-identity__email">
                                <i class="fa-regular fa-envelope"></i>
                                {{ $user->email }}
                            </span>
                        @endif
                    </div>

                    <span class="mp-avatar-error" id="mpAvatarError" role="alert"></span>
                </div>

                <div class="mp-completion">
                    <div class="mp-completion__top">
                        <span>Profile strength</span>
                        <strong>{{ $strength }}%</strong>
                    </div>

                    <div
                        class="mp-progress"
                        role="progressbar"
                        aria-valuenow="{{ $strength }}"
                        aria-valuemin="0"
                        aria-valuemax="100"
                        aria-label="Profile strength"
                    >
                        <span style="width: {{ $strength }}%"></span>
                    </div>

                    <p>{{ $strengthLabel }}</p>
                </div>

            </div>
        </div>
    </section>

    <main class="mp-container mp-main">

        {{-- Account information --}}
        <section class="mp-account-card">

            <div class="mp-section-heading">
                <div class="mp-section-heading__icon">
                    <i class="fa-regular fa-id-card"></i>
                </div>

                <div>
                    <h2>Account information</h2>
                    <p>Your basic account details</p>
                </div>
            </div>

            <div class="mp-account-grid">
                <div class="mp-info-item">
                    <span class="mp-info-item__label">Full name</span>
                    <div class="mp-info-item__value">
                        {{ $displayName }}
                    </div>
                </div>

                <div class="mp-info-item">
                    <span class="mp-info-item__label">Email address</span>
                    <div class="mp-info-item__value">
                        {{ $user->email ?: 'Not provided' }}
                    </div>
                </div>

                <div class="mp-info-item">
                    <span class="mp-info-item__label">Member type</span>
                    <div class="mp-info-item__value">
                        <span class="mp-type-badge">
                            {{ $roleLabel }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Resume --}}
        @if(in_array($role, $resumeRoles))
            <section class="mp-content-section">
                <div class="mp-section-intro">
                    <div>
                        <span class="mp-overline mp-overline--blue">
                            CAREER DOCUMENTS
                        </span>

                        <h2>Resume &amp; documents</h2>

                        <p>
                            Manage your resume and keep your career information ready.
                        </p>
                    </div>
                </div>

                <div class="mp-content-card">
                    @include('profile.partials.resume', [
                        'user' => $user,
                        'registration' => $registration
                    ])
                </div>
            </section>
        @endif

        {{-- Inline edit form --}}
        <section
            id="mpEditSection"
            class="mp-edit-section"
            hidden
        >
            <div class="mp-edit-card">

                <div class="mp-edit-card__header">
                    <div class="mp-section-heading">
                        <div class="mp-section-heading__icon mp-section-heading__icon--blue">
                            <i class="fa-solid fa-user-pen"></i>
                        </div>

                        <div>
                            <span class="mp-overline mp-overline--blue">
                                PROFILE SETTINGS
                            </span>

                            <h2>Edit your {{ $role ?: 'profile' }} details</h2>

                            <p>
                                Update your information to present your best
                                professional profile.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        class="mp-button mp-button--outline"
                        id="mpCloseEdit"
                    >
                        <i class="fa-solid fa-xmark"></i>
                        Cancel
                    </button>
                </div>

                <div class="mp-edit-card__body">

                    @if($errors->any())
                        <div class="mp-alert" role="alert">
                            <i class="fa-solid fa-circle-exclamation"></i>

                            <div>
                                <strong>
                                    Please correct the following errors
                                </strong>

                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    {{-- Profile photo --}}
                    <div class="mp-subsection">
                        <h3 class="mp-subsection__title">
                            <i class="fa-solid fa-image"></i>
                            Profile photo
                        </h3>

                        <form
                            method="POST"
                            action="{{ route('profile.picture.upload') }}"
                            enctype="multipart/form-data"
                            class="mp-photo-form"
                            id="mpPhotoForm"
                            novalidate
                        >
                            @csrf

                            <div class="mp-photo-form__preview">
                                @if($profileImageUrl)
                                    <img
                                        src="{{ $profileImageUrl }}"
                                        alt="{{ $displayName }}"
                                        id="mpPhotoPreview"
                                    >
                                @else
                                    <span id="mpPhotoPlaceholder">{{ $initials ?: 'M' }}</span>
                                    <img src="" alt="" id="mpPhotoPreview" style="display:none;">
                                @endif
                            </div>

                            <div class="mp-photo-form__field">
                                <label for="mpPhotoInput">Choose a new photo</label>
                                <input
                                    type="file"
                                    id="mpPhotoInput"
                                    name="profile_photo"
                                    accept="image/png,image/jpeg,image/webp,image/gif"
                                    required
                                >
                                <small>PNG, JPG, WEBP or GIF.</small>
                                <span class="mp-field-error" id="mpPhotoError"></span>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-upload"></i>
                                Upload Photo
                            </button>
                        </form>
                    </div>

                    {{-- Basic details: name / email / phone --}}
                    <div class="mp-subsection">
                        <h3 class="mp-subsection__title">
                            <i class="fa-regular fa-id-card"></i>
                            Basic details
                        </h3>

                        <form
                            method="POST"
                            action="{{ route('profile.basic.update') }}"
                            class="mp-basic-form"
                            id="mpBasicForm"
                            novalidate
                        >
                            @csrf
                            @method('PUT')

                            <div class="mp-basic-grid">
                                <div class="mp-basic-field">
                                    <label for="mp_name">Full name</label>
                                    <input
                                        type="text"
                                        id="mp_name"
                                        name="name"
                                        required
                                        minlength="2"
                                        maxlength="100"
                                        pattern="^[A-Za-z\s.'-]{2,100}$"
                                        title="Enter a valid full name (letters, spaces, dots, hyphens, 2-100 characters)."
                                        value="{{ old('name', $user->name) }}"
                                        minlength="2"
                                        maxlength="100"
                                        required
                                    >
                                    @error('name')
                                        <span class="mp-field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mp-basic-field">
                                    <label for="mp_email">Email address</label>
                                    <input
                                        type="email"
                                        id="mp_email"
                                        name="email"
                                        value="{{ old('email', $user->email) }}"
                                        required
                                    >
                                    @error('email')
                                        <span class="mp-field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mp-basic-field">
                                    <label for="mp_phone">Phone</label>
                                    <input
                                        type="text"
                                        id="mp_phone"
                                        name="phone"
                                        required
                                        inputmode="tel"
                                        maxlength="14"
                                        pattern="^(?:\+91[\s-]?)?[6-9]\d{9}$"
                                        title="Enter a valid 10-digit mobile number (e.g. 9876543210 or +919876543210)."
                                        value="{{ old('phone', $user->phone) }}"
                                        inputmode="tel"
                                        required
                                    >
                                    @error('phone')
                                        <span class="mp-field-error">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="mp-basic-actions">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    Save Basic Details
                                </button>
                            </div>
                        </form>
                    </div>

                    {{-- Role details --}}
                    <div class="mp-subsection mp-subsection--last">
                        <h3 class="mp-subsection__title">
                            <i class="fa-solid fa-briefcase"></i>
                            {{ $roleLabel }} details
                        </h3>

                        @include('profile.partials.edit-profile', [
                            'role' => $role,
                            'val' => $val,
                            'registration' => $registration,
                        ])
                    </div>

                </div>
            </div>
        </section>

        {{-- Helpful note --}}
        <section class="mp-bottom-note">
            <div class="mp-bottom-note__icon">
                <i class="fa-solid fa-shield-halved"></i>
            </div>

            <div>
                <h3>Keep your profile up to date</h3>

                <p>
                    Accurate information helps other Tech Leaders Network
                    members understand your professional background.
                </p>
            </div>

            <button
                type="button"
                class="mp-text-button"
                id="mpEditBottom"
            >
                Update profile
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </section>

    </main>
</div>

@endsection

@push('styles')
<style>
    /* =========================================
       PROFESSIONAL MEMBER PROFILE
       All styling is scoped to .mp-page
    ========================================= */

    /* The investment layout wraps content in .inv-wrap (max-width + padding).
       Let the profile cover run full width instead. */
    .inv-wrap {
        max-width: none !important;
        padding: 0 !important;
    }

    .mp-page {
        --mp-blue: #2563eb;
        --mp-blue-dark: #1d4ed8;
        --mp-ink: #172033;
        --mp-muted: #64748b;
        --mp-border: #e5eaf1;
        --mp-bg: #f7f9fc;

        min-height: 100vh;
        padding-bottom: 48px;
        background: var(--mp-bg);
        color: var(--mp-ink);
        font-family: inherit;
        font-size: 14px;
        line-height: 1.6;
    }

    .mp-page *,
    .mp-page *::before,
    .mp-page *::after {
        box-sizing: border-box;
    }

    .mp-page [hidden] {
        display: none !important;
    }

    .mp-container {
        width: 100%;
        max-width: 1160px;
        margin: 0 auto;
        padding-right: 24px;
        padding-left: 24px;
    }

    /* Cover */
    .mp-cover {
        position: relative;
        overflow: hidden;
        background: #fff;
        border-bottom: 1px solid var(--mp-border);
    }

    .mp-cover__background {
        position: absolute;
        inset: 0 0 auto;
        height: 185px;
        overflow: hidden;
        background: linear-gradient(
            115deg,
            #102347 0%,
            #17449b 55%,
            #2563eb 100%
        );
    }

    .mp-cover__grid {
        position: absolute;
        inset: 0;
        opacity: .14;
        background-image:
            linear-gradient(rgba(255,255,255,.22) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,.22) 1px, transparent 1px);
        background-size: 35px 35px;
        mask-image: linear-gradient(to right, black, transparent);
    }

    .mp-cover__shape {
        position: absolute;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 50%;
        pointer-events: none;
    }

    .mp-cover__shape--one {
        width: 290px;
        height: 290px;
        right: 9%;
        top: -190px;
    }

    .mp-cover__shape--two {
        width: 390px;
        height: 390px;
        right: -20px;
        top: -260px;
    }

    .mp-cover__inner {
        position: relative;
        z-index: 1;
    }

    .mp-cover__top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        min-height: 155px;
        padding: 27px 0 32px;
        color: #fff;
    }

    .mp-overline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 9px;
        color: rgba(255,255,255,.8);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.6px;
    }

    .mp-cover__top h1 {
        margin: 0;
        color: #fff;
        font-size: 27px;
        font-weight: 750;
        line-height: 1.3;
        letter-spacing: -.6px;
    }

    .mp-cover__top p {
        max-width: 480px;
        margin: 8px 0 0;
        color: rgba(255,255,255,.83);
        font-size: 13px;
    }

    /* Buttons */
    .mp-page .mp-button {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 10px 16px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 650;
        line-height: 1.4;
        cursor: pointer;
        transition: background .2s ease, border-color .2s ease;
    }

    .mp-page .mp-button--light {
        flex-shrink: 0;
        background: #fff;
        border-color: #fff;
        color: #1d4ed8;
    }

    .mp-page .mp-button--light:hover {
        background: #eff6ff;
    }

    .mp-page .mp-button--outline {
        flex-shrink: 0;
        background: #fff;
        border-color: #dbe3ef;
        color: #475569;
    }

    .mp-page .mp-button--outline:hover {
        border-color: #94a3b8;
        background: #f8fafc;
    }

    /* Avatar and identity */
    .mp-identity {
        display: grid;
        grid-template-columns: 82px minmax(0, 1fr) 225px;
        align-items: center;
        gap: 20px;
        min-height: 126px;
        padding: 22px 25px;
        margin-bottom: 24px;
        background: #fff;
        border: 1px solid var(--mp-border);
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(15, 23, 42, .035);
    }

    /* Wrapper lets the camera button sit outside the clipped avatar circle */
    .mp-avatar-wrap {
        position: relative;
        width: 78px;
        height: 78px;
        flex: 0 0 78px;
    }

    .mp-avatar {
        display: flex;
        width: 78px;
        height: 78px;
        flex: 0 0 78px;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 3px solid #fff;
        border-radius: 50%;
        background: #eaf1ff;
        color: #1d4ed8;
        box-shadow: 0 0 0 1px #dbe5f5;
        font-size: 25px;
        font-weight: 750;
    }

    .mp-avatar img {
        display: block;
        width: 100%;
        height: 100%;
        max-width: none;
        object-fit: cover;
        border-radius: 50%;
    }

    .mp-avatar__fallback {
        display: flex;
        width: 100%;
        height: 100%;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #eaf1ff;
        color: #1d4ed8;
    }

    .mp-avatar-upload {
        position: absolute;
        right: -4px;
        bottom: -2px;
        display: flex;
        width: 28px;
        height: 28px;
        margin: 0;
        align-items: center;
        justify-content: center;
        border: 2px solid #fff;
        border-radius: 50%;
        background: var(--mp-blue);
        color: #fff;
        font-size: 11px;
        box-shadow: 0 2px 8px rgba(37, 99, 235, .35);
        cursor: pointer;
        transition: background .2s ease, transform .2s ease;
    }

    .mp-avatar-upload:hover {
        background: var(--mp-blue-dark);
        transform: scale(1.08);
    }

    .mp-avatar-error {
        display: block;
        margin-top: 6px;
        color: #dc2626;
        font-size: 12px;
    }

    .mp-avatar-error:empty {
        display: none;
    }

    .mp-identity__details {
        min-width: 0;
    }

    .mp-identity__details h2 {
        margin: 0 0 10px;
        overflow-wrap: anywhere;
        color: var(--mp-ink);
        font-size: 22px;
        font-weight: 750;
        line-height: 1.35;
        letter-spacing: -.4px;
    }

    .mp-identity__meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px 18px;
        color: var(--mp-muted);
        font-size: 12px;
    }

    .mp-role,
    .mp-identity__email {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .mp-role {
        color: #1d4ed8;
        font-weight: 650;
    }

    .mp-identity__email {
        overflow-wrap: anywhere;
    }

    /* Profile strength */
    .mp-completion {
        padding-left: 22px;
        border-left: 1px solid var(--mp-border);
    }

    .mp-completion__top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        color: #475569;
        font-size: 12px;
    }

    .mp-completion__top strong {
        color: var(--mp-blue);
        font-size: 15px;
        font-weight: 750;
    }

    .mp-progress {
        height: 7px;
        overflow: hidden;
        background: #eaf0f8;
        border-radius: 20px;
    }

    .mp-progress span {
        display: block;
        height: 100%;
        background: linear-gradient(90deg, #2563eb, #06b6d4);
        border-radius: inherit;
        transition: width .3s ease;
    }

    .mp-completion p {
        margin: 8px 0 0;
        color: #94a3b8;
        font-size: 11px;
    }

    /* Main sections */
    .mp-main {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .mp-account-card,
    .mp-content-card,
    .mp-edit-card {
        min-width: 0;
        background: #fff;
        border: 1px solid var(--mp-border);
        border-radius: 12px;
        box-shadow: 0 3px 14px rgba(15, 23, 42, .025);
    }

    .mp-account-card {
        padding: 24px 26px 26px;
    }

    .mp-section-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .mp-section-heading__icon {
        display: flex;
        width: 43px;
        height: 43px;
        flex: 0 0 43px;
        align-items: center;
        justify-content: center;
        border: 1px solid #e6eefa;
        border-radius: 10px;
        background: #f1f5fb;
        color: #475569;
        font-size: 17px;
    }

    .mp-section-heading__icon--blue {
        border-color: #dbeafe;
        background: #eff6ff;
        color: var(--mp-blue);
    }

    .mp-section-heading h2 {
        margin: 0;
        color: var(--mp-ink);
        font-size: 17px;
        font-weight: 750;
        line-height: 1.45;
        letter-spacing: -.25px;
    }

    .mp-section-heading p {
        margin: 3px 0 0;
        color: var(--mp-muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .mp-account-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-top: 23px;
    }

    .mp-info-item {
        min-width: 0;
        padding: 17px;
        border: 1px solid #edf0f5;
        border-radius: 9px;
        background: #fbfcfe;
    }

    .mp-info-item__label {
        display: block;
        margin-bottom: 7px;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 650;
    }

    .mp-info-item__value {
        overflow-wrap: anywhere;
        color: #273449;
        font-size: 13px;
        font-weight: 650;
    }

    .mp-type-badge {
        display: inline-flex;
        padding: 4px 10px;
        align-items: center;
        border: 1px solid #dbeafe;
        border-radius: 6px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 700;
    }

    /* Resume */
    .mp-content-section {
        min-width: 0;
    }

    .mp-section-intro {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 15px;
    }

    .mp-overline--blue {
        margin-bottom: 6px;
        color: var(--mp-blue);
    }

    .mp-section-intro h2 {
        margin: 0;
        color: var(--mp-ink);
        font-size: 20px;
        font-weight: 750;
        letter-spacing: -.35px;
    }

    .mp-section-intro p {
        margin: 5px 0 0;
        color: var(--mp-muted);
        font-size: 13px;
    }

    .mp-content-card {
        padding: 24px;
        overflow-wrap: anywhere;
    }

    /* Edit form */
    .mp-edit-section {
        min-width: 0;
        scroll-margin-top: 24px;
    }

    .mp-edit-card {
        overflow: hidden;
        border-radius: 12px;
    }

    .mp-edit-card__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        padding: 25px 26px;
        border-bottom: 1px solid var(--mp-border);
        background: #fff;
    }

    .mp-edit-card__header .mp-section-heading {
        align-items: flex-start;
    }

    .mp-edit-card__header .mp-section-heading > div:last-child {
        min-width: 0;
    }

    .mp-edit-card__header .mp-section-heading h2 {
        font-size: 20px;
    }

    .mp-edit-card__body {
        padding: 27px 26px 30px;
    }

    .mp-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 24px;
        padding: 15px 17px;
        border: 1px solid #fecaca;
        border-radius: 9px;
        background: #fff7f7;
        color: #991b1b;
    }

    .mp-alert > i {
        margin-top: 3px;
        font-size: 17px;
    }

    .mp-alert strong {
        display: block;
        margin-bottom: 6px;
        font-size: 13px;
    }

    .mp-alert ul {
        margin: 0;
        padding-left: 18px;
    }

    .mp-alert li {
        margin: 3px 0;
        font-size: 12px;
    }

    .mp-edit-card__body label {
        display: inline-block;
        margin-bottom: 7px;
        color: #334155;
        font-size: 12px;
        font-weight: 650;
    }

    .mp-edit-card__body input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
    .mp-edit-card__body select,
    .mp-edit-card__body textarea {
        width: 100%;
        max-width: 100%;
        min-height: 44px;
        padding: 10px 12px;
        border: 1px solid #d7dfeb;
        border-radius: 8px;
        background: #fff;
        color: #1e293b;
        font-family: inherit;
        font-size: 16px;
        line-height: 1.5;
        box-shadow: none;
        transition: border-color .18s ease, box-shadow .18s ease;
    }

    .mp-edit-card__body textarea {
        min-height: 115px;
        resize: vertical;
    }

    .mp-edit-card__body input[type="file"] {
        display: block;
        width: 100%;
        max-width: 100%;
        padding: 10px;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
    }

    .mp-edit-card__body input:focus,
    .mp-edit-card__body select:focus,
    .mp-edit-card__body textarea:focus {
        outline: none;
        border-color: var(--mp-blue);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .mp-edit-card__body input::placeholder,
    .mp-edit-card__body textarea::placeholder {
        color: #94a3b8;
    }

    .mp-edit-card__body .is-invalid {
        border-color: #dc2626;
    }

    .mp-edit-card__body .invalid-feedback {
        display: block;
        margin-top: 5px;
        color: #dc2626;
        font-size: 12px;
    }

    .mp-edit-card__body .btn,
    .mp-edit-card__body button,
    .mp-edit-card__body input[type="submit"] {
        font-family: inherit;
        font-size: 13px;
        font-weight: 650;
    }

    .mp-edit-card__body .btn-primary,
    .mp-edit-card__body button[type="submit"],
    .mp-edit-card__body input[type="submit"] {
        min-height: 42px;
        padding: 10px 17px;
        border: 1px solid var(--mp-blue);
        border-radius: 8px;
        background: var(--mp-blue);
        color: #fff;
        cursor: pointer;
    }

    .mp-edit-card__body .btn-primary:hover,
    .mp-edit-card__body button[type="submit"]:hover,
    .mp-edit-card__body input[type="submit"]:hover {
        border-color: var(--mp-blue-dark);
        background: var(--mp-blue-dark);
    }

    .mp-edit-card__body .btn-secondary,
    .mp-edit-card__body .btn-outline-secondary {
        min-height: 42px;
        padding: 10px 16px;
        border-radius: 8px;
    }

    /* Edit sub-sections (photo / basic details / role details) */
    .mp-subsection {
        margin-bottom: 28px;
        padding-bottom: 28px;
        border-bottom: 1px solid var(--mp-border);
    }

    .mp-subsection--last {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: 0;
    }

    .mp-subsection__title {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 16px;
        color: var(--mp-ink);
        font-size: 15px;
        font-weight: 750;
    }

    .mp-subsection__title i {
        color: var(--mp-blue);
        font-size: 14px;
    }

    .mp-photo-form {
        display: flex;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 18px;
    }

    .mp-photo-form__preview {
        display: flex;
        width: 72px;
        height: 72px;
        flex: 0 0 72px;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-radius: 50%;
        background: #eaf1ff;
        color: #1d4ed8;
        box-shadow: 0 0 0 1px #dbe5f5;
        font-size: 22px;
        font-weight: 750;
    }

    .mp-photo-form__preview img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .mp-photo-form__field {
        flex: 1 1 260px;
        min-width: 0;
    }

    .mp-photo-form__field small {
        display: block;
        margin-top: 5px;
        color: #94a3b8;
        font-size: 11px;
    }

    .mp-basic-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }

    .mp-basic-field {
        min-width: 0;
    }

    .mp-basic-actions {
        margin-top: 18px;
    }

    .mp-field-error {
        display: block;
        margin-top: 5px;
        color: #dc2626;
        font-size: 12px;
    }

    .mp-field-error:empty {
        display: none;
    }

    /* Bottom information */
    .mp-bottom-note {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 21px 24px;
        border: 1px solid #dbeafe;
        border-radius: 11px;
        background: #f0f6ff;
    }

    .mp-bottom-note__icon {
        display: flex;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #fff;
        color: #2563eb;
        font-size: 17px;
    }

    .mp-bottom-note > div:nth-child(2) {
        flex: 1;
        min-width: 0;
    }

    .mp-bottom-note h3 {
        margin: 0 0 3px;
        color: #1e3a8a;
        font-size: 13px;
        font-weight: 750;
    }

    .mp-bottom-note p {
        margin: 0;
        color: #526987;
        font-size: 12px;
        line-height: 1.65;
    }

    .mp-text-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        padding: 8px 0 8px 10px;
        border: 0;
        background: transparent;
        color: #1d4ed8;
        font-family: inherit;
        font-size: 12px;
        font-weight: 750;
        cursor: pointer;
    }

    .mp-text-button:hover {
        color: #1e40af;
    }

    /* Responsive */
    @media (min-width: 1400px) {
        .mp-container {
            max-width: 1200px;
        }
    }

    @media (max-width: 900px) {
        .mp-identity {
            grid-template-columns: 72px minmax(0, 1fr);
            gap: 16px;
        }

        .mp-avatar-wrap {
            width: 68px;
            height: 68px;
            flex-basis: 68px;
        }

        .mp-avatar {
            width: 68px;
            height: 68px;
            flex-basis: 68px;
        }

        .mp-completion {
            grid-column: 1 / -1;
            padding: 16px 0 0;
            border-top: 1px solid var(--mp-border);
            border-left: 0;
        }

        .mp-account-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .mp-basic-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .mp-page {
            padding-bottom: 28px;
        }

        .mp-container {
            padding-right: 15px;
            padding-left: 15px;
        }

        .mp-cover__background {
            height: 175px;
        }

        .mp-cover__top {
            min-height: 160px;
            align-items: flex-start;
            gap: 12px;
            padding-top: 24px;
        }

        .mp-cover__top h1 {
            font-size: 23px;
        }

        .mp-cover__top p {
            max-width: 280px;
            font-size: 12px;
            line-height: 1.6;
        }

        .mp-page .mp-button {
            min-height: 39px;
            gap: 6px;
            padding: 9px 10px;
            font-size: 11px;
        }

        .mp-identity {
            grid-template-columns: 58px minmax(0, 1fr);
            gap: 12px;
            padding: 17px 14px;
            margin-bottom: 18px;
            border-radius: 10px;
        }

        .mp-avatar-wrap {
            width: 56px;
            height: 56px;
            flex-basis: 56px;
        }

        .mp-avatar {
            width: 56px;
            height: 56px;
            flex-basis: 56px;
            font-size: 19px;
        }

        .mp-avatar-upload {
            width: 24px;
            height: 24px;
            font-size: 10px;
        }

        .mp-identity__details h2 {
            margin-bottom: 7px;
            font-size: 17px;
        }

        .mp-identity__meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
            font-size: 11px;
        }

        .mp-completion {
            padding-top: 13px;
        }

        .mp-main {
            gap: 18px;
        }

        .mp-account-card {
            padding: 19px 15px;
        }

        .mp-section-heading {
            gap: 10px;
        }

        .mp-section-heading__icon {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
            font-size: 15px;
        }

        .mp-section-heading h2 {
            font-size: 15px;
        }

        .mp-section-heading p {
            font-size: 11px;
        }

        .mp-account-grid {
            grid-template-columns: 1fr;
            gap: 10px;
            margin-top: 17px;
        }

        .mp-info-item {
            padding: 13px;
        }

        .mp-section-intro h2 {
            font-size: 18px;
        }

        .mp-section-intro p {
            font-size: 12px;
        }

        .mp-content-card {
            padding: 16px 13px;
        }

        .mp-edit-card__header {
            align-items: flex-start;
            padding: 19px 15px;
            gap: 10px;
        }

        .mp-edit-card__header .mp-section-heading {
            gap: 10px;
        }

        .mp-edit-card__header .mp-section-heading h2 {
            font-size: 16px;
        }

        .mp-edit-card__header .mp-section-heading p {
            font-size: 11px;
        }

        .mp-edit-card__body {
            padding: 20px 15px;
        }

        .mp-basic-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .mp-subsection {
            margin-bottom: 22px;
            padding-bottom: 22px;
        }

        .mp-bottom-note {
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 11px;
            padding: 17px 14px;
        }

        .mp-bottom-note__icon {
            width: 36px;
            height: 36px;
            flex-basis: 36px;
            font-size: 15px;
        }

        .mp-bottom-note > div:nth-child(2) {
            flex-basis: calc(100% - 55px);
        }

        .mp-text-button {
            margin-left: 47px;
            padding: 3px 0;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .mp-page *,
        .mp-page *::before,
        .mp-page *::after {
            transition: none !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const editSection = document.getElementById('mpEditSection');
    const toggleButton = document.getElementById('mpEditToggle');
    const closeButton = document.getElementById('mpCloseEdit');
    const bottomButton = document.getElementById('mpEditBottom');

    if (!editSection) return;

    function setEditLabel(isOpen) {
        if (!toggleButton) return;

        toggleButton.setAttribute(
            'aria-expanded',
            isOpen ? 'true' : 'false'
        );

        const label = toggleButton.querySelector('span');

        if (label) {
            label.textContent = isOpen
                ? 'Editing Profile'
                : 'Edit Profile';
        }
    }

    function openEditSection() {
        editSection.hidden = false;
        setEditLabel(true);

        editSection.scrollIntoView({
            behavior: window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches ? 'auto' : 'smooth',
            block: 'start'
        });
    }

    function closeEditSection() {
        editSection.hidden = true;
        setEditLabel(false);

        if (toggleButton) {
            toggleButton.focus({ preventScroll: true });
        }
    }

    if (toggleButton) {
        toggleButton.addEventListener('click', function () {
            if (editSection.hidden) {
                openEditSection();
            } else {
                closeEditSection();
            }
        });
    }

    if (closeButton) {
        closeButton.addEventListener('click', closeEditSection);
    }

    if (bottomButton) {
        bottomButton.addEventListener('click', openEditSection);
    }

    // Keep the edit form visible after validation errors.
    if (editSection.querySelector('.mp-alert')) {
        editSection.hidden = false;
        setEditLabel(true);
    }

    /* ---------- Profile photo ---------- */
    const allowedTypes = [
        'image/png', 'image/jpeg', 'image/webp', 'image/gif'
    ];

    // Camera button on the avatar: validate, then upload automatically.
    const avatarInput = document.getElementById('mpAvatarInput');
    const avatarForm = document.getElementById('mpAvatarForm');
    const avatarError = document.getElementById('mpAvatarError');

    if (avatarInput && avatarForm) {
        avatarInput.addEventListener('change', function () {
            if (avatarError) avatarError.textContent = '';

            const file = this.files && this.files[0];
            if (!file) return;

            if (!allowedTypes.includes(file.type)) {
                if (avatarError) {
                    avatarError.textContent =
                        'Please choose a PNG, JPG, WEBP or GIF image.';
                }
                this.value = '';
                return;
            }

            avatarForm.submit();
        });
    }

    // Photo field inside the edit section: validate + live preview.
    const photoInput = document.getElementById('mpPhotoInput');
    const photoForm = document.getElementById('mpPhotoForm');
    const photoError = document.getElementById('mpPhotoError');
    const photoPreview = document.getElementById('mpPhotoPreview');
    const photoPlaceholder = document.getElementById('mpPhotoPlaceholder');

    if (photoInput) {
        photoInput.addEventListener('change', function () {
            if (photoError) photoError.textContent = '';

            const file = this.files && this.files[0];
            if (!file) return;

            if (!allowedTypes.includes(file.type)) {
                if (photoError) {
                    photoError.textContent =
                        'Please choose a PNG, JPG, WEBP or GIF image.';
                }
                this.value = '';
                return;
            }

            if (photoPreview) {
                photoPreview.src = URL.createObjectURL(file);
                photoPreview.style.display = 'block';
            }

            if (photoPlaceholder) {
                photoPlaceholder.style.display = 'none';
            }
        });
    }

    if (photoForm && photoInput) {
        photoForm.addEventListener('submit', function (event) {
            if (!photoInput.files || photoInput.files.length === 0) {
                event.preventDefault();

                if (photoError) {
                    photoError.textContent = 'Please choose a photo first.';
                }
            }
        });
    }
});
</script>
@endpush