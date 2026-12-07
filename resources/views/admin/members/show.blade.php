@extends('admin.layout.app')

@section('title', 'Member Details')

@section('content')
@php
    $roleIcons = [
        'employer' => 'fa-building',
        'employee' => 'fa-briefcase',
        'student' => 'fa-graduation-cap',
        'freelancer' => 'fa-laptop-code',
        'mentor' => 'fa-user-tie',
        'investor' => 'fa-chart-line',
    ];

    $accountFields = [
        'Email' => $member->email,
        'Phone' => $member->phone,
        'Role' => $roleLabel,
        'Account Status' => $member->status,
        'Verification Status' => $member->verification_status,
        'Payment Status' => $member->payment_status,
        'Membership Fee' => $member->membership_fee,
        'Registered On' => $member->created_at?->format('d M Y, h:i A'),
    ];

    $excludedFields = ['id', 'user_id', 'password', 'remember_token', 'created_at', 'updated_at'];
    $humanize = fn ($key) => \Illuminate\Support\Str::headline($key);
@endphp

<div class="amd-page">
    <div class="amd-heading">
        <div>
            <div class="amd-breadcrumb">
                <a href="{{ route('admin.admin-dashboard') }}">Dashboard</a>
                <i class="fa-solid fa-chevron-right"></i>
                <a href="{{ route('admin.members.index') }}">Members</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>Member details</span>
            </div>
            <h1>Member Details</h1>
            <p>Account and registration information.</p>
        </div>
        <a href="{{ route('admin.members.role', ['role' => $member->role]) }}" class="amd-back">
            <i class="fa-solid fa-arrow-left"></i> Back to {{ $roleLabel }}
        </a>
    </div>

    <section class="amd-profile">
        <div class="amd-avatar">{{ strtoupper(substr($member->name ?: 'U', 0, 1)) }}</div>
        <div class="amd-profile-info">
            <h2>{{ $member->name ?: 'Unnamed member' }}</h2>
            <p>{{ $member->email ?: 'No email provided' }}</p>
            <span class="amd-role"><i class="fa-solid {{ $roleIcons[$member->role] ?? 'fa-user' }}"></i> {{ $roleLabel }}</span>
        </div>
        <div class="amd-profile-id"><span>Member ID</span><strong>#{{ $member->id }}</strong></div>
    </section>

    <section class="amd-section">
        <h3 class="amd-section-title">Account Information</h3>
        <div class="amd-fields">
            @foreach($accountFields as $label => $value)
                <div class="amd-field">
                    <span>{{ $label }}</span>
                    <strong>
                        @if($label === 'Membership Fee' && $value !== null && $value !== '')
                            ₹{{ number_format((float) $value, 2) }}
                        @else
                            {{ filled($value) ? $value : 'Not provided' }}
                        @endif
                    </strong>
                </div>
            @endforeach
        </div>
    </section>

    <section class="amd-section amd-registration-section">
        <h3 class="amd-section-title">{{ $roleLabel }} Registration Details</h3>
        @if($profile)
            <div class="amd-fields">
                @foreach($profile->getAttributes() as $key => $value)
                    @continue(in_array($key, $excludedFields, true))
                    <div class="amd-field">
                        <span>{{ $humanize($key) }}</span>
                        <strong class="amd-field-value">
                            @if($value === null || $value === '')
                                Not provided
                            @elseif(\Illuminate\Support\Str::contains(strtolower($key), ['resume', 'photo', 'logo', 'document', 'proof', 'certificate', 'attachment', 'image']))
                                <a href="{{ tln_media_url($value) }}" target="_blank" rel="noopener noreferrer" class="amd-document-link">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> View {{ $humanize($key) }}
                                </a>
                            @elseif(is_array($value))
                                {{ implode(', ', $value) }}
                            @else
                                {{ $value }}
                            @endif
                        </strong>
                    </div>
                @endforeach
            </div>
        @else
            <p class="amd-no-profile">No related {{ strtolower($roleLabel) }} registration profile was found for this account.</p>
        @endif
    </section>
</div>

<style>
    /* Minimal, standard member details layout */
    .amd-page {
        --amd-blue: #3376f2;
        --amd-border: #e5e9f0;
        --amd-muted: #778397;
        box-sizing: border-box;
        width: 100%;
        min-width: 0;
        padding: 18px 20px;
        background: #fff;
        color: #263244;
        font-family: Inter, "Segoe UI", Arial, sans-serif;
        font-size: 14px;
        line-height: 1.5;
    }
    .amd-page *, .amd-page *::before, .amd-page *::after { box-sizing: border-box; }
    .amd-heading { display: flex; align-items: center; justify-content: space-between; gap: 14px; margin: 0 0 20px; }
    .amd-breadcrumb { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 7px; color: #929baa; font-size: 11px; }
    .amd-breadcrumb a { color: #5478bd; text-decoration: none; }
    .amd-breadcrumb a:hover { text-decoration: underline; }
    .amd-heading h1 { margin: 0 0 4px; color: #172033; font-size: 22px; font-weight: 600; letter-spacing: -.2px; }
    .amd-heading p { margin: 0; color: var(--amd-muted); font-size: 13px; }
    .amd-back { display: inline-flex; align-items: center; gap: 7px; flex-shrink: 0; padding: 8px 11px; border: 1px solid var(--amd-border); border-radius: 6px; color: #475569; background: #fff; text-decoration: none; font-size: 12px; }
    .amd-back:hover { color: var(--amd-blue); border-color: #cbd8ef; }
    .amd-profile { display: flex; align-items: center; gap: 14px; padding: 16px 18px; margin: 0 0 22px; border: 1px solid #dbeafe; border-radius: 12px; background: #f8fbff; }
    .amd-avatar { display: flex; align-items: center; justify-content: center; flex: 0 0 46px; width: 46px; height: 46px; border-radius: 50%; background: #edf3ff; color: #3268cf; font-size: 19px; font-weight: 600; }
    .amd-profile-info { flex: 1; min-width: 0; }
    .amd-profile-info h2 { margin: 0 0 3px; color: #1b2638; font-size: 17px; font-weight: 600; overflow-wrap: anywhere; }
    .amd-profile-info p { margin: 0 0 5px; color: var(--amd-muted); font-size: 12px; overflow-wrap: anywhere; }
    .amd-role { display: inline-flex; align-items: center; gap: 6px; color: #4269b4; font-size: 12px; }
    .amd-profile-id { display: flex; flex-direction: column; gap: 2px; text-align: right; }
    .amd-profile-id span { color: var(--amd-muted); font-size: 11px; }
    .amd-profile-id strong { color: #303c4f; font-size: 13px; font-weight: 600; }
    .amd-section { margin: 0 0 22px; }
    .amd-section-title { margin: 0 0 8px; padding: 0 0 9px; border-bottom: 2px solid #edf2ff; color: #1e3a8a; font-size: 15px; font-weight: 600; }
    /* Compact label/value rows: no individual cards or large empty gaps */
    .amd-fields { display: block; width: 100%; }
    .amd-field { display: grid; grid-template-columns: minmax(130px, 32%) minmax(0, 1fr); align-items: start; gap: 16px; width: 100%; min-width: 0; padding: 10px 0; border-bottom: 1px solid #f0f2f5; }
    .amd-field > span { margin: 0; color: var(--amd-muted); font-size: 12px; font-weight: 400; }
    .amd-field strong { display: block; max-width: 100%; margin: 0; color: #2b3749; font-size: 13px; font-weight: 500; line-height: 1.5; overflow-wrap: anywhere; white-space: pre-wrap; }
    .amd-document-link { display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px; border-radius: 6px; background: #eff6ff; border: 1px solid #bfdbfe; color: var(--amd-blue); font-size: 12px; font-weight: 600; text-decoration: none; }
    .amd-document-link:hover { background: var(--amd-blue); border-color: var(--amd-blue); color: #fff; text-decoration: none; }
    .amd-no-profile { margin: 10px 0; color: var(--amd-muted); font-size: 13px; line-height: 1.5; }
    /* Guard against styles inherited by the popup container */
    .amd-page .amd-field > strong { text-align: left; }
    @media (max-width: 650px) {
        .amd-page { padding: 12px 10px; }
        .amd-heading { align-items: flex-start; flex-direction: column; gap: 10px; }
        .amd-heading h1 { font-size: 20px; }
        .amd-profile { align-items: flex-start; flex-wrap: wrap; }
        .amd-profile-id { margin-left: 59px; width: calc(100% - 59px); text-align: left; }
        .amd-field { grid-template-columns: minmax(100px, 38%) minmax(0, 1fr); gap: 10px; padding: 9px 0; }
    }
</style>
@endsection
