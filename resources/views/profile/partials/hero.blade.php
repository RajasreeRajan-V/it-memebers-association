{{-- resources/views/profile/partials/hero.blade.php --}}
<style>
    .profile-hero {
        --ph-primary: #6366f1;
        --ph-primary-2: #8b5cf6;
        position: relative;
        margin-bottom: 24px;
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
    }

    /* Cover */
    .profile-cover {
        position: relative;
        height: 240px;
        overflow: hidden;
    }

    .profile-cover::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg, rgba(79, 70, 229, .35), rgba(236, 72, 153, .15) 60%, transparent);
        pointer-events: none;
    }

    /* Bottom row: identity left, actions right */
    .profile-hero-inner {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        margin-top: -64px;
        padding-bottom: 22px;
    }

    .profile-identity {
        display: flex;
        align-items: flex-end;
        gap: 20px;
        min-width: 0;
    }

    /* Avatar */
    .profile-avatar-wrapper {
        position: relative;
        flex-shrink: 0;
        width: 136px;
        height: 136px;
    }

    .profile-avatar {
        width: 136px;
        height: 136px;
        object-fit: cover;
        border-radius: 50%;
        border: 5px solid #fff;
        background: #fff;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .18);
        display: block;
    }

    .profile-avatar-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 52px;
        color: #fff;
        background: linear-gradient(135deg, var(--ph-primary), var(--ph-primary-2));
    }

    .avatar-upload-btn {
        position: absolute;
        right: 6px;
        bottom: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        margin: 0;
        font-size: 14px;
        color: #fff;
        background: linear-gradient(135deg, var(--ph-primary), var(--ph-primary-2));
        border: 3px solid #fff;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(79, 70, 229, .4);
        cursor: pointer;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .avatar-upload-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 14px rgba(79, 70, 229, .5);
    }

    .profile-avatar-wrapper .field-error {
        position: absolute;
        top: 100%;
        left: 0;
        margin-top: 6px;
        width: max-content;
        max-width: 240px;
        font-size: 12px;
        color: #dc2626;
    }

    .profile-avatar-wrapper .field-error:empty {
        display: none;
    }

    /* Name */
    .profile-name {
        margin: 0 0 14px;
        font-size: 30px;
        line-height: 1.2;
        font-weight: 700;
        letter-spacing: -.02em;
        color: #0f172a;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Actions */
    .profile-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 14px;
    }

    .profile-hero-actions .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        font-size: 14px;
        font-weight: 600;
        border-radius: 999px;
        transition: transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }

    .profile-hero-actions .btn:hover {
        transform: translateY(-1px);
    }

    /* Edit Profile: outlined, readable on a white background */
    .profile-hero-actions .btn-outline-light {
        color: #4f46e5;
        background: #fff;
        border: 1.5px solid #c7d2fe;
    }

    .profile-hero-actions .btn-outline-light:hover {
        color: #fff;
        background: #4f46e5;
        border-color: #4f46e5;
        box-shadow: 0 6px 16px rgba(79, 70, 229, .3);
    }

    /* Change Password: gradient */
    .profile-hero-actions .btn-primary {
        color: #fff;
        background: linear-gradient(135deg, var(--ph-primary), var(--ph-primary-2));
        border: 1.5px solid transparent;
        box-shadow: 0 4px 12px rgba(99, 102, 241, .35);
    }

    .profile-hero-actions .btn-primary:hover {
        box-shadow: 0 8px 20px rgba(99, 102, 241, .45);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .profile-cover {
            height: 180px;
        }

        .profile-hero-inner {
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-top: -68px;
        }

        .profile-identity {
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .profile-name {
            margin-bottom: 0;
            font-size: 24px;
            white-space: normal;
        }

        .profile-hero-actions {
            justify-content: center;
            margin-bottom: 0;
        }

        .profile-avatar-wrapper .field-error {
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
        }
    }
</style>

<section class="profile-hero">
    <div class="profile-cover"
        style="background-image: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.35)), url('{{ $coverImage ? tln_media_url($coverImage) : asset('img/cover-img/coverimg.webp') }}');
               background-size: cover;
               background-position: center;
               background-repeat: no-repeat;">
    </div>

    <div class="container profile-hero-inner">
        <div class="profile-identity">
            <div class="profile-avatar-wrapper">
                @if ($avatarImage)
                    <img src="{{ tln_media_url($avatarImage) }}" alt="{{ $user->name ?? 'Profile' }}"
                        class="profile-avatar">
                @else
                    <div class="profile-avatar profile-avatar-placeholder">
                        <i class="fa-solid fa-user"></i>
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.picture.upload') }}" enctype="multipart/form-data"
                    id="avatarForm" novalidate>
                    @csrf
                    <label for="avatarUpload" class="avatar-upload-btn" title="Change photo">
                        <i class="fa-solid fa-camera"></i>
                    </label>
                    <input type="file" id="avatarUpload" name="profile_photo"
                        accept="image/png,image/jpeg,image/webp,image/gif" hidden>
                </form>
                <span class="field-error" id="avatarError"></span>
            </div>

            <h1 class="profile-name">{{ $user->name ?? 'Your Name' }}</h1>
        </div>

        <div class="profile-hero-actions">
            <button type="button" id="editProfileBtn" class="btn btn-outline-light">
                <i class="fa-solid fa-user-shield"></i> Edit Profile
            </button>
            <button type="button" id="changePasswordBtn" class="btn btn-primary">
                <i class="fa-solid fa-key"></i> Change Password
            </button>
        </div>
    </div>
</section>