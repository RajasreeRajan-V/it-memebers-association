{{-- resources/views/mentor/mock-interviews/show.blade.php --}}
@extends('layouts.app')

@section('content')

@php
    $status = $mockInterview->status;

    $statusMeta = match ($status) {
        'pending'   => ['label' => 'Pending',   'class' => 'is-pending',   'icon' => 'fa-regular fa-hourglass-half'],
        'scheduled' => ['label' => 'Scheduled', 'class' => 'is-scheduled', 'icon' => 'fa-regular fa-calendar-check'],
        'completed' => ['label' => 'Completed', 'class' => 'is-completed', 'icon' => 'fa-solid fa-circle-check'],
        'cancelled' => ['label' => 'Cancelled', 'class' => 'is-cancelled', 'icon' => 'fa-solid fa-ban'],
        default     => ['label' => ucfirst($status), 'class' => 'is-pending', 'icon' => 'fa-regular fa-clock'],
    };

    $studentName = $mockInterview->student->name ?? 'Student';
    $initials = collect(preg_split('/\s+/', trim($studentName)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');

    $mainDate = $status === 'pending'
        ? $mockInterview->requested_at
        : ($mockInterview->scheduled_at ?? $mockInterview->requested_at);

    $mainDateLabel = $status === 'pending' ? 'Requested for' : 'Scheduled for';

    // Progress stepper
    if ($status === 'cancelled') {
        $steps = [
            ['label' => 'Requested', 'icon' => 'fa-solid fa-paper-plane', 'state' => 'done'],
            ['label' => 'Cancelled', 'icon' => 'fa-solid fa-xmark',       'state' => 'cancelled'],
        ];
    } else {
        $currentIndex = ['pending' => 0, 'scheduled' => 1, 'completed' => 2][$status] ?? 0;
        $base = [
            ['label' => 'Requested', 'icon' => 'fa-solid fa-paper-plane'],
            ['label' => 'Scheduled', 'icon' => 'fa-regular fa-calendar-check'],
            ['label' => 'Completed', 'icon' => 'fa-solid fa-flag-checkered'],
        ];
        $steps = [];
        foreach ($base as $i => $s) {
            $s['state'] = $i < $currentIndex ? 'done' : ($i === $currentIndex ? 'current' : 'upcoming');
            if ($status === 'completed' && $i === 2) {
                $s['state'] = 'done';
            }
            $steps[] = $s;
        }
    }

    $ratingWords = [1 => 'Needs improvement', 2 => 'Fair', 3 => 'Good', 4 => 'Very good', 5 => 'Excellent'];
@endphp

<style>
    :root {
        --mi-primary: #3376F2;
        --mi-primary-dark: #245FD0;
        --mi-primary-soft: #EEF4FF;
        --mi-purple: #7257E8;
        --mi-success: #1FA971;
        --mi-success-dark: #178A5B;
        --mi-success-soft: #EAF9F2;
        --mi-danger: #E5484D;
        --mi-danger-soft: #FFF0F1;
        --mi-warning: #F5A623;
        --mi-warning-soft: #FFF6E7;
        --mi-text: #17213A;
        --mi-text-2: #4B5568;
        --mi-muted: #7B879A;
        --mi-border: #E6EBF3;
        --mi-bg: #F5F8FD;
        --mi-white: #FFFFFF;
        --mi-radius: 16px;
        --mi-shadow: 0 4px 18px rgba(35, 61, 105, .06);
        --mi-shadow-lg: 0 14px 34px rgba(51, 118, 242, .14);
    }

    [hidden] { display: none !important; }

    .mi-page {
        width: 100%;
        min-height: calc(100vh - 70px);
        background: var(--mi-bg);
        color: var(--mi-text);
        padding: 28px 0 64px;
        overflow-x: hidden;
    }

    .mi-container {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .mi-page *, .mi-page *::before, .mi-page *::after { box-sizing: border-box; }

    /* ---------- Back link ---------- */
    .mi-back {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 8px 14px 8px 12px; margin-bottom: 16px;
        color: var(--mi-text-2); background: #fff;
        border: 1px solid var(--mi-border); border-radius: 999px;
        font-size: 13px; font-weight: 600; text-decoration: none;
        transition: .18s ease;
    }
    .mi-back:hover { color: var(--mi-primary); border-color: #CFDDF8; transform: translateX(-2px); }

    /* ---------- Hero ---------- */
    .mi-hero {
        position: relative; overflow: hidden;
        display: flex; align-items: center; justify-content: space-between; gap: 24px;
        padding: 30px 34px; margin-bottom: 18px;
        background: #fff; border: 1px solid #DCE6F7; border-radius: 22px;
        box-shadow: 0 8px 26px rgba(51, 118, 242, .08);
    }
    .mi-hero::after {
        content: ""; position: absolute; width: 340px; height: 340px;
        right: -110px; top: -150px; border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, rgba(143,180,255,.38), rgba(114,87,232,.12));
        pointer-events: none;
    }
    .mi-hero-left { display: flex; align-items: center; gap: 20px; min-width: 0; position: relative; z-index: 1; }
    .mi-avatar {
        width: 72px; height: 72px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        border-radius: 20px; color: #fff; font-size: 26px; font-weight: 800; letter-spacing: .02em;
        background: linear-gradient(145deg, #5C8DFF, #7A5CF0);
        box-shadow: 0 10px 22px rgba(92, 120, 255, .35);
    }
    .mi-hero-text { min-width: 0; }
    .mi-eyebrow {
        display: inline-flex; align-items: center; gap: 7px;
        padding: 5px 12px; margin-bottom: 8px;
        background: var(--mi-primary-soft); color: var(--mi-primary);
        border-radius: 999px; font-size: 11.5px; font-weight: 700;
        letter-spacing: .05em; text-transform: uppercase;
    }
    .mi-title {
        margin: 0; font-size: 28px; line-height: 1.2; font-weight: 800; letter-spacing: -.02em; color: var(--mi-text);
    }
    .mi-title span {
        background: linear-gradient(90deg, #3376F2, #7257E8);
        -webkit-background-clip: text; background-clip: text;
        -webkit-text-fill-color: transparent; color: transparent;
    }
    .mi-subtitle { margin: 8px 0 0; color: var(--mi-muted); font-size: 14.5px; line-height: 1.6; max-width: 560px; }

    .mi-badge {
        position: relative; z-index: 1; flex-shrink: 0;
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 16px; border-radius: 999px;
        font-size: 13px; font-weight: 700; white-space: nowrap;
        border: 1px solid transparent;
    }
    .mi-badge.is-pending   { color: #9A6700; background: var(--mi-warning-soft); border-color: #FBE3B3; }
    .mi-badge.is-scheduled { color: #1D5FD0; background: var(--mi-primary-soft); border-color: #CFDDF8; }
    .mi-badge.is-completed { color: #146C43; background: var(--mi-success-soft); border-color: #BFEBD7; }
    .mi-badge.is-cancelled { color: #B02A37; background: var(--mi-danger-soft); border-color: #F6C6CA; }

    /* ---------- Stepper ---------- */
    .mi-stepper {
        display: flex; align-items: flex-start; justify-content: center;
        padding: 20px 24px; margin-bottom: 22px;
        background: #fff; border: 1px solid var(--mi-border); border-radius: var(--mi-radius);
        box-shadow: var(--mi-shadow);
    }
    .mi-step { flex: 1 1 0; position: relative; display: flex; flex-direction: column; align-items: center; text-align: center; min-width: 0; }
    .mi-step:not(:last-child)::after {
        content: ""; position: absolute; top: 19px; left: calc(50% + 26px); width: calc(100% - 52px);
        height: 3px; border-radius: 3px; background: #E4EAF4;
    }
    .mi-step.is-done:not(:last-child)::after { background: linear-gradient(90deg, #3376F2, #7257E8); }
    .mi-step.is-done + .mi-step.is-cancelled::before { display: none; }
    .mi-step-dot {
        width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;
        border-radius: 50%; background: #F1F4FA; color: #A3ADBF; font-size: 14px;
        border: 2px solid #E4EAF4; z-index: 1; transition: .2s ease;
    }
    .mi-step.is-done .mi-step-dot    { background: linear-gradient(145deg, #3376F2, #7257E8); border-color: transparent; color: #fff; }
    .mi-step.is-current .mi-step-dot { background: #fff; color: var(--mi-primary); border-color: var(--mi-primary); box-shadow: 0 0 0 5px rgba(51,118,242,.13); }
    .mi-step.is-cancelled .mi-step-dot { background: var(--mi-danger); border-color: transparent; color: #fff; }
    .mi-step-label { margin-top: 9px; font-size: 12.5px; font-weight: 700; color: #9AA5B8; }
    .mi-step.is-done .mi-step-label, .mi-step.is-current .mi-step-label { color: var(--mi-text); }
    .mi-step.is-cancelled .mi-step-label { color: var(--mi-danger); }

    /* ---------- Alerts ---------- */
    .mi-alert {
        display: flex; align-items: flex-start; gap: 12px;
        padding: 14px 18px; margin-bottom: 18px; border-radius: 13px;
        font-size: 14px; line-height: 1.55; border: 1px solid transparent;
    }
    .mi-alert i { margin-top: 3px; }
    .mi-alert.success { color: #146C43; background: var(--mi-success-soft); border-color: #BFEBD7; font-weight: 600; }
    .mi-alert.error   { color: #9F2B33; background: var(--mi-danger-soft); border-color: #F6C6CA; }
    .mi-alert ul { margin: 6px 0 0; padding-left: 18px; }

    /* ---------- Layout ---------- */
    .mi-layout { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 22px; align-items: start; }
    .mi-main, .mi-side { min-width: 0; }
    @media (min-width: 992px) { .mi-side { position: sticky; top: 88px; } }

    /* ---------- Cards ---------- */
    .mi-card {
        background: #fff; border: 1px solid var(--mi-border); border-radius: var(--mi-radius);
        box-shadow: var(--mi-shadow); margin-bottom: 20px; overflow: hidden;
    }
    .mi-card:last-child { margin-bottom: 0; }
    .mi-card-head {
        display: flex; align-items: center; justify-content: space-between; gap: 14px;
        padding: 16px 22px; border-bottom: 1px solid var(--mi-border); background: #FCFDFF;
    }
    .mi-card-head-left { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .mi-card-icon {
        width: 38px; height: 38px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;
        border-radius: 11px; background: var(--mi-primary-soft); color: var(--mi-primary); font-size: 15px;
    }
    .mi-card-icon.green  { background: var(--mi-success-soft); color: var(--mi-success); }
    .mi-card-icon.orange { background: var(--mi-warning-soft); color: var(--mi-warning); }
    .mi-card-icon.purple { background: #F3EFFF; color: var(--mi-purple); }
    .mi-card-title { margin: 0; font-size: 16px; font-weight: 700; color: var(--mi-text); }
    .mi-card-sub { margin: 2px 0 0; font-size: 12.5px; color: var(--mi-muted); }
    .mi-card-body { padding: 22px; }

    /* ---------- Info grid ---------- */
    .mi-info-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .mi-info {
        padding: 15px 16px; border: 1px solid var(--mi-border); border-radius: 13px; background: #FAFBFE; min-width: 0;
    }
    .mi-info-label {
        display: flex; align-items: center; gap: 8px; margin-bottom: 7px;
        font-size: 11.5px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: var(--mi-muted);
    }
    .mi-info-label i { color: var(--mi-primary); font-size: 12px; }
    .mi-info-value { font-size: 15px; font-weight: 650; line-height: 1.5; color: var(--mi-text); overflow-wrap: anywhere; }
    .mi-info-value.normal { font-weight: 500; color: var(--mi-text-2); }

    .mi-notes {
        margin-top: 16px; padding: 16px 18px; border-radius: 13px;
        background: linear-gradient(180deg, #F8FAFF, #F3F7FF); border: 1px solid #DDE8FF;
    }
    .mi-notes-title { display: flex; align-items: center; gap: 8px; margin-bottom: 7px; font-size: 13px; font-weight: 700; color: var(--mi-text); }
    .mi-notes-title i { color: var(--mi-primary); }
    .mi-notes p { margin: 0; font-size: 14px; line-height: 1.7; color: var(--mi-text-2); white-space: pre-line; overflow-wrap: anywhere; }

    /* ---------- Buttons ---------- */
    .mi-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
    .mi-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        min-height: 44px; padding: 11px 20px; border-radius: 11px; border: 1px solid transparent;
        font-size: 14px; font-weight: 700; line-height: 1.3; text-decoration: none; text-align: center;
        cursor: pointer; transition: .18s ease; touch-action: manipulation;
    }
    .mi-btn-primary { color: #fff; background: linear-gradient(135deg, #3376F2, #4A63EA); box-shadow: 0 8px 18px rgba(51,118,242,.28); }
    .mi-btn-primary:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 12px 24px rgba(51,118,242,.34); }
    .mi-btn-success { color: #fff; background: var(--mi-success); box-shadow: 0 8px 18px rgba(31,169,113,.26); }
    .mi-btn-success:hover { color: #fff; background: var(--mi-success-dark); transform: translateY(-1px); }
    .mi-btn-danger { color: var(--mi-danger); background: #fff; border-color: #F3C2C5; }
    .mi-btn-danger:hover { color: #fff; background: var(--mi-danger); border-color: var(--mi-danger); }
    .mi-btn-ghost { color: var(--mi-text-2); background: #fff; border-color: var(--mi-border); }
    .mi-btn-ghost:hover { color: var(--mi-primary); border-color: #CFDDF8; background: #F8FAFF; }
    .mi-btn-block { width: 100%; }
    .mi-actions form { margin: 0; }

    /* ---------- Forms ---------- */
    .mi-form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
    .mi-form-group { margin-bottom: 20px; }
    .mi-form-group:last-of-type { margin-bottom: 0; }
    .mi-label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 700; color: var(--mi-text); }
    .mi-required { color: var(--mi-danger); }
    .mi-input, .mi-textarea {
        width: 100%; padding: 12px 14px; color: var(--mi-text); background: #fff;
        border: 1px solid #D9DFEA; border-radius: 11px; outline: none;
        font-size: 16px; font-family: inherit; transition: border-color .18s, box-shadow .18s;
    }
    .mi-input { min-height: 48px; }
    .mi-textarea { min-height: 130px; resize: vertical; line-height: 1.6; }
    .mi-input:focus, .mi-textarea:focus { border-color: var(--mi-primary); box-shadow: 0 0 0 4px rgba(51,118,242,.12); }
    .mi-input.is-invalid, .mi-textarea.is-invalid { border-color: var(--mi-danger); }
    .mi-help { margin-top: 7px; font-size: 12px; line-height: 1.5; color: var(--mi-muted); }
    .mi-error { margin-top: 6px; font-size: 12.5px; color: var(--mi-danger); font-weight: 600; }
    .mi-counter { margin-top: 6px; text-align: right; font-size: 12px; color: var(--mi-muted); }
    .mi-counter.is-near { color: var(--mi-warning); font-weight: 700; }
    .mi-divider { height: 1px; margin: 22px 0; background: var(--mi-border); }

    .mi-reschedule-details { border-top: 1px solid var(--mi-border); padding-top: 18px; }
    .mi-reschedule-details summary { list-style: none; width: fit-content; cursor: pointer; }
    .mi-reschedule-details summary::-webkit-details-marker { display: none; }
    .mi-reschedule-details[open] summary { background: var(--mi-primary-dark); }
    .mi-reschedule-box { padding: 22px; background: #F8FAFF; border: 1px solid #DCE6F7; border-radius: 14px; }
    .mi-reschedule-box .mi-form-group { min-width: 0; }
    .mi-reschedule-box .mi-input { width: 100%; }
    @media (max-width: 576px) {
        .mi-reschedule-details summary { width: 100%; }
        .mi-reschedule-box { padding: 15px; }
    }

    /* ---------- Star rating input ---------- */
    .mi-stars-wrap { display: flex; align-items: center; flex-wrap: wrap; gap: 14px; }
    .mi-stars { display: inline-flex; flex-direction: row-reverse; justify-content: flex-end; gap: 4px; }
    .mi-stars input { position: absolute; opacity: 0; pointer-events: none; }
    .mi-stars label {
        cursor: pointer; font-size: 34px; line-height: 1; color: #D9DFEA; padding: 2px;
        transition: color .15s ease, transform .15s ease;
    }
    .mi-stars label:hover, .mi-stars label:hover ~ label,
    .mi-stars input:checked ~ label { color: var(--mi-warning); }
    .mi-stars label:hover { transform: scale(1.12); }
    .mi-stars input:focus-visible + label { outline: 2px solid var(--mi-primary); outline-offset: 2px; border-radius: 6px; }
    .mi-rating-hint {
        padding: 6px 13px; border-radius: 999px; background: var(--mi-warning-soft);
        color: #9A6700; font-size: 13px; font-weight: 700;
    }

    /* ---------- Rating display ---------- */
    .mi-rating-display { display: flex; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 14px; }
    .mi-rating-stars { display: inline-flex; gap: 4px; color: var(--mi-warning); font-size: 20px; }
    .mi-rating-stars .off { color: #DDE3EE; }
    .mi-rating-number { font-size: 15px; font-weight: 800; color: var(--mi-text); }
    .mi-rating-word { padding: 4px 11px; border-radius: 999px; background: var(--mi-warning-soft); color: #9A6700; font-size: 12px; font-weight: 700; }
    .mi-quote {
        position: relative; padding: 18px 20px 18px 24px; border-radius: 13px;
        background: #F8FAFC; border: 1px solid var(--mi-border); border-left: 4px solid var(--mi-primary);
    }
    .mi-quote p { margin: 0; font-size: 14.5px; line-height: 1.8; color: var(--mi-text-2); white-space: pre-line; overflow-wrap: anywhere; }

    /* ---------- Sidebar ---------- */
    .mi-summary-top { display: flex; align-items: center; gap: 14px; padding: 20px 22px; border-bottom: 1px solid var(--mi-border); }
    .mi-summary-avatar {
        width: 52px; height: 52px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;
        border-radius: 15px; color: #fff; font-size: 19px; font-weight: 800;
        background: linear-gradient(145deg, #5C8DFF, #7A5CF0);
    }
    .mi-summary-name { margin: 0; font-size: 16px; font-weight: 750; color: var(--mi-text); overflow-wrap: anywhere; }
    .mi-summary-role { margin: 2px 0 0; font-size: 12.5px; color: var(--mi-muted); }
    .mi-summary-list { list-style: none; margin: 0; padding: 8px 22px 6px; }
    .mi-summary-list li { display: flex; align-items: flex-start; gap: 12px; padding: 13px 0; border-bottom: 1px dashed var(--mi-border); }
    .mi-summary-list li:last-child { border-bottom: 0; }
    .mi-summary-ico {
        width: 32px; height: 32px; flex-shrink: 0; display: flex; align-items: center; justify-content: center;
        border-radius: 9px; background: var(--mi-primary-soft); color: var(--mi-primary); font-size: 13px;
    }
    .mi-summary-k { display: block; font-size: 11.5px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--mi-muted); }
    .mi-summary-v { display: block; margin-top: 2px; font-size: 14px; font-weight: 650; color: var(--mi-text); overflow-wrap: anywhere; }
    .mi-summary-foot { padding: 4px 22px 22px; }

    .mi-tips { margin: 0; padding: 0; list-style: none; }
    .mi-tips li { position: relative; padding: 0 0 12px 26px; font-size: 13.5px; line-height: 1.55; color: var(--mi-text-2); }
    .mi-tips li:last-child { padding-bottom: 0; }
    .mi-tips li::before {
        content: "\f00c"; font-family: "Font Awesome 6 Free", "Font Awesome 5 Free", FontAwesome; font-weight: 900;
        position: absolute; left: 0; top: 1px; width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;
        border-radius: 50%; background: var(--mi-success-soft); color: var(--mi-success); font-size: 9px;
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 1100px) {
        .mi-layout { grid-template-columns: minmax(0, 1fr) 300px; gap: 18px; }
    }
    @media (max-width: 991px) {
        .mi-container { max-width: 780px; padding: 0 18px; }
        .mi-layout { grid-template-columns: 1fr; }
        .mi-side { order: -1; }
        .mi-hero { padding: 26px 26px; }
    }
    @media (max-width: 767px) {
        .mi-page { padding: 18px 0 44px; }
        .mi-container { padding: 0 12px; }
        .mi-hero { flex-direction: column; align-items: flex-start; gap: 16px; padding: 22px 18px; border-radius: 18px; }
        .mi-hero-left { gap: 14px; align-items: flex-start; }
        .mi-avatar { width: 56px; height: 56px; border-radius: 16px; font-size: 21px; }
        .mi-title { font-size: 22px; }
        .mi-subtitle { font-size: 13.5px; }
        .mi-stepper { padding: 16px 8px; }
        .mi-step-label { font-size: 11.5px; }
        .mi-step-dot { width: 34px; height: 34px; font-size: 12px; }
        .mi-step:not(:last-child)::after { top: 16px; left: calc(50% + 22px); width: calc(100% - 44px); }
        .mi-card { border-radius: 14px; margin-bottom: 16px; }
        .mi-card-head { padding: 14px 16px; }
        .mi-card-body { padding: 16px; }
        .mi-info-grid, .mi-form-row { grid-template-columns: 1fr; gap: 12px; }
        .mi-form-row { gap: 0; }
        .mi-form-row .mi-form-group { margin-bottom: 18px; }
        .mi-actions { flex-direction: column; align-items: stretch; }
        .mi-actions form, .mi-actions .mi-btn { width: 100%; }
        .mi-stars label { font-size: 38px; }
        .mi-summary-top, .mi-summary-list, .mi-summary-foot { padding-left: 16px; padding-right: 16px; }
    }
    @media (max-width: 380px) {
        .mi-title { font-size: 20px; }
        .mi-stars label { font-size: 33px; }
    }
    @media (prefers-reduced-motion: reduce) {
        .mi-page * { transition: none !important; }
    }
</style>


<div class="mi-page">
    <div class="mi-container">

        {{-- Back --}}
        <a href="{{ url()->previous() }}" class="mi-back">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>

        {{-- ===================== HERO ===================== --}}
        <section class="mi-hero">
            <div class="mi-hero-left">
                <div class="mi-avatar">{{ $initials ?: 'S' }}</div>

                <div class="mi-hero-text">
                    <span class="mi-eyebrow">
                        <i class="fa-solid fa-video"></i> Mock Interview
                    </span>
                    <h1 class="mi-title">Interview with <span>{{ $studentName }}</span></h1>
                    <p class="mi-subtitle">
                        Review the request, confirm the session and share feedback to help the student improve.
                    </p>
                </div>
            </div>

            <span class="mi-badge {{ $statusMeta['class'] }}">
                <i class="{{ $statusMeta['icon'] }}"></i>
                {{ $statusMeta['label'] }}
            </span>
        </section>

        {{-- ===================== STEPPER ===================== --}}
        <div class="mi-stepper" aria-label="Interview progress">
            @foreach ($steps as $step)
                <div class="mi-step is-{{ $step['state'] }}">
                    <div class="mi-step-dot">
                        @if ($step['state'] === 'done' && $step['label'] !== 'Requested')
                            <i class="fa-solid fa-check"></i>
                        @else
                            <i class="{{ $step['icon'] }}"></i>
                        @endif
                    </div>
                    <span class="mi-step-label">{{ $step['label'] }}</span>
                </div>
            @endforeach
        </div>

        {{-- ===================== ALERTS ===================== --}}
        @if (session('success'))
            <div class="mi-alert success" role="status">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mi-alert error" role="alert">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div>
                    <strong>Please fix the following:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif


        <div class="mi-layout">

            {{-- ===================================================
                 MAIN COLUMN
            ==================================================== --}}
            <div class="mi-main">

                {{-- ---------- Interview details ---------- --}}
                <div class="mi-card">
                    <div class="mi-card-head">
                        <div class="mi-card-head-left">
                            <div class="mi-card-icon"><i class="fa-solid fa-clipboard-list"></i></div>
                            <div>
                                <h2 class="mi-card-title">Interview Details</h2>
                                <p class="mi-card-sub">Everything about this session at a glance</p>
                            </div>
                        </div>
                    </div>

                    <div class="mi-card-body">
                        <div class="mi-info-grid">

                            <div class="mi-info">
                                <div class="mi-info-label"><i class="fa-solid fa-user"></i> Student</div>
                                <div class="mi-info-value">{{ $studentName }}</div>
                            </div>

                            <div class="mi-info">
                                <div class="mi-info-label"><i class="fa-solid fa-book-open"></i> Topic</div>
                                <div class="mi-info-value">{{ $mockInterview->topic }}</div>
                            </div>

                            @if ($status === 'pending')
                                <div class="mi-info">
                                    <div class="mi-info-label"><i class="fa-regular fa-clock"></i> Requested Time</div>
                                    <div class="mi-info-value">
                                        {{ $mockInterview->requested_at?->format('d M Y, h:i A') ?? 'Not specified' }}
                                    </div>
                                </div>
                            @elseif (in_array($status, ['scheduled', 'completed']))
                                <div class="mi-info">
                                    <div class="mi-info-label"><i class="fa-regular fa-calendar-check"></i> Scheduled For</div>
                                    <div class="mi-info-value">
                                        {{ $mockInterview->scheduled_at?->format('d M Y, h:i A') ?? 'Not specified' }}
                                    </div>
                                </div>
                            @endif

                            @if (in_array($status, ['scheduled', 'completed']))
                                <div class="mi-info">
                                    <div class="mi-info-label"><i class="fa-solid fa-link"></i> Meeting</div>
                                    @if ($mockInterview->meeting_link)
                                        <a href="{{ $mockInterview->meeting_link }}" target="_blank" rel="noopener noreferrer"
                                           class="mi-info-value" style="color:var(--mi-primary);text-decoration:none;">
                                            <i class="fa-solid fa-video me-1"></i> Join Meeting
                                            <i class="fa-solid fa-arrow-up-right-from-square ms-1" style="font-size:11px;"></i>
                                        </a>
                                    @else
                                        <div class="mi-info-value normal">Meeting link not available</div>
                                    @endif
                                </div>
                            @endif

                        </div>

                        @if ($mockInterview->student_notes)
                            <div class="mi-notes">
                                <div class="mi-notes-title">
                                    <i class="fa-regular fa-note-sticky"></i> Student's Notes
                                </div>
                                <p>{{ $mockInterview->student_notes }}</p>
                            </div>
                        @endif
                    </div>
                </div>


                {{-- ---------- Schedule form (pending) ---------- --}}
                @if ($status === 'pending')
                    <div class="mi-card">
                        <div class="mi-card-head">
                            <div class="mi-card-head-left">
                                <div class="mi-card-icon orange"><i class="fa-solid fa-calendar-plus"></i></div>
                                <div>
                                    <h2 class="mi-card-title">Confirm Slot &amp; Schedule</h2>
                                    <p class="mi-card-sub">Pick a time and share the meeting link</p>
                                </div>
                            </div>
                        </div>

                        <div class="mi-card-body">
                            <form method="POST" action="{{ route('mentor.mock-interviews.schedule', $mockInterview) }}">
                                @csrf
                                @method('PATCH')

                                <div class="mi-form-row">
                                    <div class="mi-form-group">
                                        <label class="mi-label" for="scheduled_at">
                                            Confirmed Date &amp; Time <span class="mi-required">*</span>
                                        </label>
                                        <input
                                            type="datetime-local"
                                            id="scheduled_at"
                                            name="scheduled_at"
                                            class="mi-input @error('scheduled_at') is-invalid @enderror"
                                            value="{{ old('scheduled_at', $mockInterview->requested_at?->format('Y-m-d\TH:i')) }}"
                                            required
                                        >
                                        @error('scheduled_at')
                                            <div class="mi-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mi-form-group">
                                        <label class="mi-label" for="meeting_link">
                                            Meeting Link <span class="mi-required">*</span>
                                        </label>
                                        <input
                                            type="url"
                                            id="meeting_link"
                                            name="meeting_link"
                                            class="mi-input @error('meeting_link') is-invalid @enderror"
                                            placeholder="https://meet.google.com/..."
                                            value="{{ old('meeting_link') }}"
                                            required
                                        >
                                        <div class="mi-help">Google Meet, Zoom, Microsoft Teams or any other link.</div>
                                        @error('meeting_link')
                                            <div class="mi-error">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mi-divider"></div>

                                <div class="mi-actions">
                                    <button type="submit" class="mi-btn mi-btn-primary">
                                        <i class="fa-solid fa-calendar-check"></i> Confirm &amp; Schedule
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Decline --}}
                    <form method="POST" action="{{ route('mentor.mock-interviews.cancel', $mockInterview) }}" class="mb-4">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="mi-btn mi-btn-danger"
                                onclick="return confirm('Decline/cancel this request?')">
                            <i class="fa-solid fa-xmark"></i> Decline Request
                        </button>
                    </form>
                @endif


                {{-- ---------- Scheduled actions + reschedule ---------- --}}
                @if ($status === 'scheduled')
                    <div class="mi-card">
                        <div class="mi-card-head">
                            <div class="mi-card-head-left">
                                <div class="mi-card-icon green"><i class="fa-solid fa-gear"></i></div>
                                <div>
                                    <h2 class="mi-card-title">Interview Actions</h2>
                                    <p class="mi-card-sub">Manage the session, change its time or update its status</p>
                                </div>
                            </div>
                        </div>

                        <div class="mi-card-body">
                            <div class="mi-info-grid mb-4">
                                <div class="mi-info">
                                    <div class="mi-info-label"><i class="fa-regular fa-calendar"></i> Current date &amp; time</div>
                                    <div class="mi-info-value">{{ $mockInterview->scheduled_at?->format('d M Y, h:i A') ?? 'Not specified' }}</div>
                                </div>
                                <div class="mi-info">
                                    <div class="mi-info-label"><i class="fa-solid fa-video"></i> Meeting link</div>
                                    <div class="mi-info-value normal">
                                        @if ($mockInterview->meeting_link)
                                            <a href="{{ $mockInterview->meeting_link }}" target="_blank" rel="noopener noreferrer">Open meeting link</a>
                                        @else
                                            Not added
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="mi-actions mb-4">
                                <form method="POST" action="{{ route('mentor.mock-interviews.complete', $mockInterview) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="mi-btn mi-btn-success"
                                            onclick="return confirm('Mark this interview as completed?')">
                                        <i class="fa-solid fa-circle-check"></i> Mark as Completed
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('mentor.mock-interviews.cancel', $mockInterview) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="mi-btn mi-btn-danger"
                                            onclick="return confirm('Cancel this scheduled interview?')">
                                        <i class="fa-solid fa-calendar-xmark"></i> Cancel Interview
                                    </button>
                                </form>
                            </div>

                            <div class="mi-divider"></div>

                            <details class="mi-reschedule-details" {{ $errors->has('scheduled_at') || $errors->has('meeting_link') ? 'open' : '' }}>
                                <summary class="mi-btn mi-btn-primary">
                                    <i class="fa-solid fa-calendar-pen"></i> Reschedule Interview
                                </summary>

                                <div class="mi-reschedule-box mt-3">
                                    <p class="mi-card-sub mb-3">Choose a new future date and time. You can also update the meeting link.</p>

                                    <form method="POST" action="{{ route('mentor.mock-interviews.reschedule', $mockInterview) }}">
                                        @csrf
                                        @method('PATCH')

                                        <div class="mi-form-row">
                                            <div class="mi-form-group">
                                                <label class="mi-label" for="reschedule_scheduled_at">New Date &amp; Time <span class="mi-required">*</span></label>
                                                <input type="datetime-local"
                                                       id="reschedule_scheduled_at"
                                                       name="scheduled_at"
                                                       class="mi-input @error('scheduled_at') is-invalid @enderror"
                                                       value="{{ old('scheduled_at', $mockInterview->scheduled_at?->format('Y-m-d\TH:i')) }}"
                                                       min="{{ now()->format('Y-m-d\TH:i') }}"
                                                       required>
                                                @error('scheduled_at') <div class="mi-error">{{ $message }}</div> @enderror
                                            </div>

                                            <div class="mi-form-group">
                                                <label class="mi-label" for="reschedule_meeting_link">Meeting Link <span class="mi-required">*</span></label>
                                                <input type="url"
                                                       id="reschedule_meeting_link"
                                                       name="meeting_link"
                                                       class="mi-input @error('meeting_link') is-invalid @enderror"
                                                       placeholder="https://meet.google.com/..."
                                                       value="{{ old('meeting_link', $mockInterview->meeting_link) }}"
                                                       required>
                                                @error('meeting_link') <div class="mi-error">{{ $message }}</div> @enderror
                                            </div>
                                        </div>

                                        <div class="mi-actions mt-3">
                                            <button type="submit" class="mi-btn mi-btn-primary">
                                                <i class="fa-solid fa-calendar-check"></i> Save New Schedule
                                            </button>
                                            <button type="button" class="mi-btn mi-btn-ghost" onclick="this.closest('details').open = false;">Close</button>
                                        </div>
                                    </form>
                                </div>
                            </details>
                        </div>
                    </div>
                @endif


                {{-- ---------- Student feedback ---------- --}}
                @if ($mockInterview->student_feedback)
                    <div class="mi-card">
                        <div class="mi-card-head">
                            <div class="mi-card-head-left">
                                <div class="mi-card-icon purple"><i class="fa-solid fa-comment-dots"></i></div>
                                <div>
                                    <h2 class="mi-card-title">Student's Feedback</h2>
                                    <p class="mi-card-sub">What the student shared about the session</p>
                                </div>
                            </div>
                        </div>

                        <div class="mi-card-body">
                            @if ($mockInterview->student_rating)
                                <div class="mi-rating-display">
                                    <div class="mi-rating-stars">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fa-solid fa-star {{ $i <= $mockInterview->student_rating ? '' : 'off' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="mi-rating-number">{{ $mockInterview->student_rating }}/5</span>
                                    <span class="mi-rating-word">{{ $ratingWords[$mockInterview->student_rating] ?? '' }}</span>
                                </div>
                            @endif

                            <div class="mi-quote">
                                <p>{{ $mockInterview->student_feedback }}</p>
                            </div>
                        </div>
                    </div>
                @endif


                {{-- ---------- Mentor feedback (submit + edit) ---------- --}}
                @if ($status === 'completed')
                    <div class="mi-card">
                        <div class="mi-card-head">
                            <div class="mi-card-head-left">
                                <div class="mi-card-icon"><i class="fa-solid fa-pen-to-square"></i></div>
                                <div>
                                    <h2 class="mi-card-title">Your Feedback for the Student</h2>
                                    <p class="mi-card-sub">Rate the performance and give constructive notes</p>
                                </div>
                            </div>
                        </div>

                        <div class="mi-card-body">

                            @if ($mockInterview->mentor_feedback)

                                @php
                                    $editingFeedback = $errors->has('mentor_feedback') || $errors->has('mentor_rating');
                                @endphp

                                {{-- View mode --}}
                                <div id="mentorFeedbackView" {{ $editingFeedback ? 'hidden' : '' }}>
                                    <div class="mi-rating-display">
                                        <div class="mi-rating-stars">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="fa-solid fa-star {{ $i <= $mockInterview->mentor_rating ? '' : 'off' }}"></i>
                                            @endfor
                                        </div>
                                        <span class="mi-rating-number">{{ $mockInterview->mentor_rating }}/5</span>
                                        <span class="mi-rating-word">{{ $ratingWords[$mockInterview->mentor_rating] ?? '' }}</span>
                                    </div>

                                    <div class="mi-quote">
                                        <p>{{ $mockInterview->mentor_feedback }}</p>
                                    </div>

                                    <div class="mi-divider"></div>

                                    <div class="mi-actions">
                                        <button type="button" class="mi-btn mi-btn-ghost" id="editFeedbackBtn">
                                            <i class="fa-solid fa-pen"></i> Edit Rating &amp; Feedback
                                        </button>
                                    </div>
                                </div>

                                {{-- Edit mode --}}
                                <form
                                    id="mentorFeedbackEdit"
                                    method="POST"
                                    action="{{ route('mentor.mock-interviews.feedback.update', $mockInterview) }}"
                                    {{ $editingFeedback ? '' : 'hidden' }}
                                >
                                    @csrf
                                    @method('PATCH')

                                    <div class="mi-form-group">
                                        <label class="mi-label">Rate the Student <span class="mi-required">*</span></label>

                                        @php $currentRating = (int) old('mentor_rating', $mockInterview->mentor_rating); @endphp
                                        <div class="mi-stars-wrap">
                                            <div class="mi-stars" role="radiogroup" aria-label="Rating">
                                                @for ($i = 5; $i >= 1; $i--)
                                                    <input type="radio" class="mi-star-input" id="edit_rating{{ $i }}"
                                                           name="mentor_rating" value="{{ $i }}"
                                                           {{ $currentRating === $i ? 'checked' : '' }} required>
                                                    <label for="edit_rating{{ $i }}" title="{{ $i }} star{{ $i > 1 ? 's' : '' }}">
                                                        <i class="fa-solid fa-star"></i>
                                                    </label>
                                                @endfor
                                            </div>
                                            <span class="mi-rating-hint" data-rating-hint>{{ $ratingWords[$currentRating] ?? 'Select a rating' }}</span>
                                        </div>

                                        @error('mentor_rating')
                                            <div class="mi-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mi-form-group">
                                        <label class="mi-label" for="edit_feedback">Feedback <span class="mi-required">*</span></label>
                                        <textarea
                                            id="edit_feedback"
                                            name="mentor_feedback"
                                            class="mi-textarea @error('mentor_feedback') is-invalid @enderror"
                                            rows="6"
                                            maxlength="2000"
                                            data-counter
                                            placeholder="Share constructive feedback about the student's interview performance..."
                                            required
                                        >{{ old('mentor_feedback', $mockInterview->mentor_feedback) }}</textarea>
                                        <div class="mi-counter"><span data-count>0</span> / 2000</div>
                                        @error('mentor_feedback')
                                            <div class="mi-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mi-divider"></div>

                                    <div class="mi-actions">
                                        <button type="submit" class="mi-btn mi-btn-primary">
                                            <i class="fa-solid fa-floppy-disk"></i> Save Changes
                                        </button>
                                        <button type="button" class="mi-btn mi-btn-ghost" id="cancelEditFeedbackBtn">
                                            Cancel
                                        </button>
                                    </div>
                                </form>

                            @else

                                {{-- First-time submit --}}
                                <form method="POST" action="{{ route('mentor.mock-interviews.feedback', $mockInterview) }}">
                                    @csrf

                                    <div class="mi-form-group">
                                        <label class="mi-label">Rate the Student <span class="mi-required">*</span></label>

                                        @php $newRating = (int) old('mentor_rating', 5); @endphp
                                        <div class="mi-stars-wrap">
                                            <div class="mi-stars" role="radiogroup" aria-label="Rating">
                                                @for ($i = 5; $i >= 1; $i--)
                                                    <input type="radio" class="mi-star-input" id="rating{{ $i }}"
                                                           name="mentor_rating" value="{{ $i }}"
                                                           {{ $newRating === $i ? 'checked' : '' }} required>
                                                    <label for="rating{{ $i }}" title="{{ $i }} star{{ $i > 1 ? 's' : '' }}">
                                                        <i class="fa-solid fa-star"></i>
                                                    </label>
                                                @endfor
                                            </div>
                                            <span class="mi-rating-hint" data-rating-hint>{{ $ratingWords[$newRating] ?? 'Select a rating' }}</span>
                                        </div>

                                        @error('mentor_rating')
                                            <div class="mi-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mi-form-group">
                                        <label class="mi-label" for="new_feedback">Feedback <span class="mi-required">*</span></label>
                                        <textarea
                                            id="new_feedback"
                                            name="mentor_feedback"
                                            class="mi-textarea @error('mentor_feedback') is-invalid @enderror"
                                            rows="6"
                                            maxlength="2000"
                                            data-counter
                                            placeholder="Share constructive feedback about the student's interview performance..."
                                            required
                                        >{{ old('mentor_feedback') }}</textarea>
                                        <div class="mi-counter"><span data-count>0</span> / 2000</div>
                                        @error('mentor_feedback')
                                            <div class="mi-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mi-divider"></div>

                                    <div class="mi-actions">
                                        <button type="submit" class="mi-btn mi-btn-primary">
                                            <i class="fa-solid fa-paper-plane"></i> Submit Feedback
                                        </button>
                                    </div>
                                </form>

                            @endif

                        </div>
                    </div>
                @endif

            </div>


            {{-- ===================================================
                 SIDEBAR
            ==================================================== --}}
            <aside class="mi-side">

                {{-- Summary --}}
                <div class="mi-card">
                    <div class="mi-summary-top">
                        <div class="mi-summary-avatar">{{ $initials ?: 'S' }}</div>
                        <div style="min-width:0;">
                            <p class="mi-summary-name">{{ $studentName }}</p>
                            <p class="mi-summary-role">Student</p>
                        </div>
                    </div>

                    <ul class="mi-summary-list">
                        <li>
                            <span class="mi-summary-ico"><i class="fa-solid fa-book-open"></i></span>
                            <div>
                                <span class="mi-summary-k">Topic</span>
                                <span class="mi-summary-v">{{ $mockInterview->topic }}</span>
                            </div>
                        </li>

                        @if ($mainDate && $status !== 'cancelled')
                            <li>
                                <span class="mi-summary-ico"><i class="fa-regular fa-calendar"></i></span>
                                <div>
                                    <span class="mi-summary-k">{{ $mainDateLabel }}</span>
                                    <span class="mi-summary-v">{{ $mainDate->format('d M Y') }}</span>
                                </div>
                            </li>
                            <li>
                                <span class="mi-summary-ico"><i class="fa-regular fa-clock"></i></span>
                                <div>
                                    <span class="mi-summary-k">Time</span>
                                    <span class="mi-summary-v">{{ $mainDate->format('h:i A') }}</span>
                                </div>
                            </li>
                        @endif

                        <li>
                            <span class="mi-summary-ico"><i class="{{ $statusMeta['icon'] }}"></i></span>
                            <div>
                                <span class="mi-summary-k">Status</span>
                                <span class="mi-summary-v">{{ $statusMeta['label'] }}</span>
                            </div>
                        </li>
                    </ul>

                    @if ($status === 'scheduled' && $mockInterview->meeting_link)
                        <div class="mi-summary-foot">
                            <a href="{{ $mockInterview->meeting_link }}" target="_blank" rel="noopener noreferrer"
                               class="mi-btn mi-btn-primary mi-btn-block">
                                <i class="fa-solid fa-video"></i> Join Meeting
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Contextual tips --}}
                <div class="mi-card">
                    <div class="mi-card-head">
                        <div class="mi-card-head-left">
                            <div class="mi-card-icon orange"><i class="fa-regular fa-lightbulb"></i></div>
                            <h2 class="mi-card-title">
                                @if ($status === 'pending') Before you schedule
                                @elseif ($status === 'scheduled') Before the session
                                @elseif ($status === 'completed') Writing good feedback
                                @else About this request
                                @endif
                            </h2>
                        </div>
                    </div>
                    <div class="mi-card-body">
                        <ul class="mi-tips">
                            @if ($status === 'pending')
                                <li>Check the student's preferred time and notes.</li>
                                <li>Use a meeting link that works without sign-in.</li>
                                <li>Respond promptly so the student can plan ahead.</li>
                            @elseif ($status === 'scheduled')
                                <li>Test your meeting link and audio beforehand.</li>
                                <li>Review the topic and any notes from the student.</li>
                                <li>Mark the session completed once it ends.</li>
                            @elseif ($status === 'completed')
                                <li>Highlight strengths before suggesting improvements.</li>
                                <li>Be specific and give actionable next steps.</li>
                                <li>You can edit your rating and feedback anytime.</li>
                            @else
                                <li>This request was cancelled and can no longer be changed.</li>
                                <li>The student has been notified of the cancellation.</li>
                            @endif
                        </ul>
                    </div>
                </div>

            </aside>
        </div>

    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ---------- Rating hint text ---------- */
    const ratingWords = {
        1: 'Needs improvement',
        2: 'Fair',
        3: 'Good',
        4: 'Very good',
        5: 'Excellent'
    };

    document.querySelectorAll('.mi-stars').forEach(function (group) {
        const hint = group.parentElement.querySelector('[data-rating-hint]');
        group.querySelectorAll('.mi-star-input').forEach(function (input) {
            input.addEventListener('change', function () {
                if (hint) hint.textContent = ratingWords[this.value] || 'Select a rating';
            });
        });
    });

    /* ---------- Character counters ---------- */
    document.querySelectorAll('textarea[data-counter]').forEach(function (area) {
        const wrap = area.parentElement.querySelector('.mi-counter');
        const count = wrap ? wrap.querySelector('[data-count]') : null;
        if (!count) return;

        const update = function () {
            const len = area.value.length;
            count.textContent = len;
            wrap.classList.toggle('is-near', len >= 1800);
        };

        area.addEventListener('input', update);
        update();
    });

    /* ---------- Edit rating & feedback toggle ---------- */
    const feedbackView      = document.getElementById('mentorFeedbackView');
    const feedbackEdit      = document.getElementById('mentorFeedbackEdit');
    const editFeedbackBtn   = document.getElementById('editFeedbackBtn');
    const cancelFeedbackBtn = document.getElementById('cancelEditFeedbackBtn');

    if (feedbackView && feedbackEdit && editFeedbackBtn && cancelFeedbackBtn) {
        editFeedbackBtn.addEventListener('click', function () {
            feedbackView.hidden = true;
            feedbackEdit.hidden = false;

            const textarea = feedbackEdit.querySelector('textarea');
            if (textarea) {
                textarea.focus();
                textarea.setSelectionRange(textarea.value.length, textarea.value.length);
            }
        });

        cancelFeedbackBtn.addEventListener('click', function () {
            feedbackEdit.reset();

            // Refresh counter + rating hint after reset.
            feedbackEdit.querySelectorAll('textarea[data-counter]').forEach(function (a) {
                a.dispatchEvent(new Event('input'));
            });
            const checked = feedbackEdit.querySelector('.mi-star-input:checked');
            const hint = feedbackEdit.querySelector('[data-rating-hint]');
            if (hint && checked) hint.textContent = ratingWords[checked.value] || 'Select a rating';

            feedbackEdit.hidden = true;
            feedbackView.hidden = false;
        });
    }

    /* ---------- Prevent double submits ---------- */
    document.querySelectorAll('form').forEach(function (form) {
        form.addEventListener('submit', function () {
            form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (button) {
                button.disabled = true;
                button.style.pointerEvents = 'none';
                button.style.opacity = '0.75';
            });
        });
    });
});
</script>

@endsection