{{-- resources/views/profile/partials/info-bar.blade.php --}}

<style>
    .profile-info-bar {
        margin-bottom: 20px;
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    .profile-info-inner {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
    }

    .profile-info-bar .info-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
        flex: 1;
        min-width: 0;
    }

    .profile-info-bar .info-item {
        min-width: 0;
    }

    .profile-info-bar .info-label {
        display: block;
        margin-bottom: 5px;
        color: #6b7280;
        font-size: 12px;
        font-weight: 500;
    }

    .profile-info-bar .info-value {
        display: block;
        color: #1f2937;
        font-size: 14px;
        font-weight: 500;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .profile-info-bar .info-value-truncate {
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .profile-info-bar .info-password-value {
        letter-spacing: 2px;
        color: #6b7280;
    }

    .profile-info-bar .info-edit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        color: #3376f2;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        text-decoration: none;
        transition: background .2s, border-color .2s;
    }

    .profile-info-bar .info-edit-btn:hover {
        background: #f3f7ff;
        border-color: #3376f2;
    }

    .profile-info-bar .info-edit-btn:focus-visible {
        outline: 2px solid #3376f2;
        outline-offset: 2px;
    }

    @media (max-width: 768px) {
        .profile-info-bar .info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }
    }

    @media (max-width: 480px) {
        .profile-info-bar .profile-info-inner {
            align-items: flex-start;
            padding: 14px;
            gap: 10px;
        }

        .profile-info-bar .info-grid {
            gap: 14px 12px;
        }

        .profile-info-bar .info-label {
            font-size: 11px;
        }

        .profile-info-bar .info-value {
            font-size: 13px;
        }

        .profile-info-bar .info-edit-btn {
            width: 32px;
            height: 32px;
        }
    }
</style>

<section class="profile-info-bar">
    <div class="container profile-info-inner">

        <div class="info-grid">

            <div class="info-item">
                <span class="info-label">Name</span>
                <span class="info-value">
                    {{ $user->name ?? '—' }}
                </span>
            </div>

            <div class="info-item">
                <span class="info-label">Email</span>
                <span
                    class="info-value info-value-truncate"
                    title="{{ $user->email ?? '' }}"
                >
                    {{ $user->email ?? '—' }}
                </span>
            </div>

            <div class="info-item">
                <span class="info-label">Phone</span>
                <span class="info-value">
                    {{ $user->phone ?? '—' }}
                </span>
            </div>

            <div class="info-item">
                <span class="info-label">Password</span>
                <span class="info-value info-password-value">
                    {{ !empty($user->password) ? '••••••••••' : '—' }}
                </span>
            </div>

        </div>

        <a
            href="#"
            class="info-edit-btn"
            id="editBasicInfoBtn"
            title="Edit basic information"
            aria-label="Edit basic information"
        >
            <i class="fa-solid fa-pen"></i>
        </a>

    </div>
</section>
