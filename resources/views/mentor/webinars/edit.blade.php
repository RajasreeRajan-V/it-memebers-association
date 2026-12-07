{{-- NOTE: change the layout name below if your mentor layout is called something else. --}}
@extends('layouts.app')

@section('title', 'Edit Webinar')

@section('content')

@php
    $statusKey = strtolower((string) $webinar->status);

    $statusClass = match (true) {
        $statusKey === 'draft'                          => 'draft',
        str_contains($statusKey, 'pending')             => 'pending',
        in_array($statusKey, ['approved', 'published', 'live'], true) => 'approved',
        str_contains($statusKey, 'reject')              => 'rejected',
        default                                         => 'other',
    };
@endphp

<div class="wz-page">

    {{-- TOP BAR --}}
    <div class="wz-topbar">
        <a href="{{ route('mentor.webinars.index') }}" class="wz-btn wz-btn-primary">
            <i class="bi bi-arrow-left"></i>
            Back to webinars
        </a>
    </div>

    {{-- PAGE HEADER --}}
    <header class="wz-head">
        <div class="wz-head-content">
            <div class="wz-head-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <div>
                <span class="wz-eyebrow">Mentor portal</span>
                <h1>Edit Webinar</h1>
                <p>Update the details of your webinar and save your changes.</p>
            </div>
        </div>

        <span class="wz-status wz-status--{{ $statusClass }}">
            {{ ucwords(str_replace('_', ' ', $webinar->status)) }}
        </span>
    </header>

    @if ($webinar->status !== 'draft')
        <div class="wz-notice">
            <i class="bi bi-info-circle"></i>
            <span>Saving changes sends the webinar back for admin approval.</span>
        </div>
    @endif

    {{-- WEBINAR FORM --}}
    <div class="wz-content">
        @include('mentor.webinars._form')
    </div>

</div>

@push('styles')
<style>
/* =========================================================
   WEBINAR FORM PAGES — SHARED STYLES
   ========================================================= */

.wz-page {
    --wz-primary:#2f6fed;
    --wz-primary-dark:#1f5bd6;
    --wz-primary-soft:#eff4ff;
    --wz-primary-ring:rgba(47,111,237,.18);
    --wz-text:#111827;
    --wz-text-2:#374151;
    --wz-muted:#6b7280;
    --wz-border:#e5e7eb;
    --wz-border-input:#d3dbe8;
    --wz-surface:#fff;
    --wz-subtle:#f9fafb;
    --wz-radius:14px;
    --wz-radius-sm:10px;
    --wz-shadow:0 1px 2px rgba(17,24,39,.05);

    width:100%;
    max-width:1080px;
    margin:0 auto;
    padding:28px 24px 64px;
    color:var(--wz-text);
}

.wz-page *, .wz-page *::before, .wz-page *::after { box-sizing:border-box; min-width:0; }
.wz-page a { text-decoration:none; }
.wz-page [hidden] { display:none !important; }

/* ---------- Top bar ---------- */
.wz-page .wz-topbar {
    display:flex; align-items:center; justify-content:space-between;
    gap:12px; flex-wrap:wrap; margin-bottom:20px;
}

/* ---------- Hero ---------- */
.wz-page .wz-head {
    display:flex; align-items:center; justify-content:space-between; gap:20px; flex-wrap:wrap;
    position:relative; overflow:hidden;
    padding:28px 32px; margin-bottom:20px;
    background:var(--wz-surface); border:1px solid var(--wz-border);
    border-radius:var(--wz-radius); box-shadow:var(--wz-shadow);
}
.wz-page .wz-head::before {
    content:""; position:absolute; left:0; top:0; bottom:0; width:5px; background:var(--wz-primary);
}
.wz-page .wz-head-content { display:flex; align-items:center; gap:18px; flex:1 1 360px; }
.wz-page .wz-head-icon {
    width:56px; height:56px; flex-shrink:0; display:flex; align-items:center; justify-content:center;
    background:var(--wz-primary-soft); color:var(--wz-primary); border-radius:14px; font-size:26px;
}
.wz-page .wz-eyebrow {
    display:block; margin-bottom:6px; color:var(--wz-primary);
    font-size:.72rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase;
}
.wz-page .wz-head h1 {
    margin:0; font-size:1.6rem; font-weight:800; letter-spacing:-.02em; line-height:1.25; color:var(--wz-text);
}
.wz-page .wz-head p {
    margin:6px 0 0; font-size:.92rem; line-height:1.55; color:var(--wz-muted);
}

/* Status pill (edit page) */
.wz-page .wz-status {
    display:inline-flex; align-items:center; gap:8px; padding:6px 14px; border-radius:99px;
    font-size:.8rem; font-weight:600; white-space:nowrap;
}
.wz-page .wz-status::before { content:""; width:7px; height:7px; border-radius:50%; background:currentColor; }
.wz-page .wz-status--draft    { background:#f3f4f6; color:#4b5563; }
.wz-page .wz-status--pending  { background:#fffbeb; color:#b45309; }
.wz-page .wz-status--approved { background:#ecfdf5; color:#047857; }
.wz-page .wz-status--rejected { background:#fef2f2; color:#b91c1c; }
.wz-page .wz-status--other    { background:var(--wz-primary-soft); color:var(--wz-primary); }

/* ---------- Notices ---------- */
.wz-page .wz-notice {
    display:flex; align-items:flex-start; gap:12px; padding:14px 18px; margin-bottom:20px;
    border:1px solid #c7dafc; border-radius:12px; background:#eff4ff; color:#1f5bd6;
    font-size:.88rem; font-weight:500; line-height:1.5;
}
.wz-page .wz-notice i { margin-top:3px; }

.wz-page .wz-alert {
    padding:14px 18px; margin-bottom:22px; background:#fef2f2; border:1px solid #fecaca;
    border-left:4px solid #dc2626; border-radius:10px; color:#991b1b; font-size:.88rem; line-height:1.5;
}
.wz-page .wz-alert strong { font-weight:700; }
.wz-page .wz-alert ul { margin:8px 0 0; padding-left:20px; }

/* ---------- Buttons ---------- */
.wz-page .wz-btn {
    display:inline-flex; align-items:center; justify-content:center; gap:8px;
    min-height:42px; padding:0 20px; border-radius:var(--wz-radius-sm);
    border:1px solid #c9dbff; background:var(--wz-primary-soft); color:var(--wz-primary);
    font-family:inherit; font-size:.85rem; font-weight:600; line-height:1; white-space:nowrap; cursor:pointer;
    transition:background .15s, border-color .15s, color .15s, box-shadow .15s;
}
.wz-page .wz-btn:hover { background:#dce8ff; border-color:#a9c3f7; color:var(--wz-primary-dark); }
.wz-page .wz-btn:focus-visible { outline:2px solid var(--wz-primary); outline-offset:2px; }
.wz-page .wz-btn:disabled { opacity:.55; cursor:not-allowed; }

.wz-page .wz-btn-primary {
    background:var(--wz-primary); border-color:var(--wz-primary); color:#fff;
    box-shadow:0 1px 2px rgba(47,111,237,.3);
}
.wz-page .wz-btn-primary:hover { background:var(--wz-primary-dark); border-color:var(--wz-primary-dark); color:#fff; }

.wz-page .wz-btn-ghost { background:#fff; border-color:#c9dbff; color:var(--wz-primary); }
.wz-page .wz-btn-ghost:hover { background:var(--wz-primary-soft); }

/* ---------- Form container ---------- */
.wz-page .wz-content {
    background:var(--wz-surface); border:1px solid var(--wz-border);
    border-radius:var(--wz-radius); padding:32px; box-shadow:var(--wz-shadow);
}

/* ---------- Stepper ---------- */
.wz-page .wz-stepper {
    display:grid; grid-template-columns:repeat(5, minmax(0,1fr)); gap:10px;
    list-style:none; padding:0; margin:0 0 36px; position:relative;
}
.wz-page .wz-stepper li {
    position:relative; display:flex; flex-direction:column; align-items:center; gap:10px;
    text-align:center; cursor:pointer;
}
.wz-page .wz-stepper li:not(:last-child)::after {
    content:""; position:absolute; top:19px; left:calc(50% + 26px); width:calc(100% + 10px - 52px);
    height:2px; background:#e5e7eb; border-radius:2px; transition:background .2s;
}
.wz-page .wz-stepper li.done:not(:last-child)::after { background:var(--wz-primary); }

.wz-page .wz-num {
    position:relative; z-index:1; width:40px; height:40px; display:flex; align-items:center; justify-content:center;
    border:2px solid #e2e8f0; border-radius:50%; background:#fff; color:#94a3b8;
    font-size:.88rem; font-weight:700; transition:all .2s ease;
}
.wz-page .wz-label { font-size:.8rem; font-weight:600; color:#94a3b8; line-height:1.4; transition:color .2s; }
.wz-page .wz-stepper li:hover .wz-num { border-color:#a9c3f7; color:var(--wz-primary); }

.wz-page .wz-stepper li.active .wz-num,
.wz-page .wz-stepper li.done .wz-num {
    background:var(--wz-primary); border-color:var(--wz-primary); color:#fff;
}
.wz-page .wz-stepper li.active .wz-num { box-shadow:0 0 0 5px var(--wz-primary-ring); }
.wz-page .wz-stepper li.active .wz-label,
.wz-page .wz-stepper li.done .wz-label { color:var(--wz-primary); }

/* ---------- Steps ---------- */
.wz-page .wz-step { display:none; animation:wzFade .25s ease; }
.wz-page .wz-step.active { display:block; }

@keyframes wzFade {
    from { opacity:0; transform:translateY(8px); }
    to   { opacity:1; transform:translateY(0); }
}

.wz-page .wz-step h3 {
    display:flex; align-items:center; gap:12px;
    margin:0 0 26px; padding-bottom:16px; border-bottom:1px solid #f1f3f5;
    font-size:1.15rem; font-weight:700; color:var(--wz-text);
}
.wz-page .wz-step h3::before {
    content:""; width:4px; height:20px; border-radius:4px; background:var(--wz-primary);
}

/* ---------- Rows & fields ---------- */
.wz-page .wz-row { display:grid; grid-template-columns:repeat(2, minmax(0,1fr)); gap:22px; }
.wz-page .wz-row-3 { grid-template-columns:repeat(3, minmax(0,1fr)); }

.wz-page .wz-field { display:flex; flex-direction:column; margin-bottom:22px; }
.wz-page .wz-field > label {
    margin-bottom:8px; font-size:.85rem; font-weight:600; color:var(--wz-text-2); transition:color .15s;
}
.wz-page .wz-field > label small,
.wz-page .wz-field label small { font-size:.75rem; font-weight:400; color:#9ca3af; }

/* highlight the label of the field being edited */
.wz-page .wz-field:focus-within > label { color:var(--wz-primary); }

/* ----- Text boxes: clearly visible + highlighted on hover / focus ----- */
.wz-page .wz-field input:not([type="checkbox"]):not([type="radio"]):not([type="file"]),
.wz-page .wz-field select,
.wz-page .wz-field textarea {
    width:100%; min-height:46px; padding:11px 14px;
    background:var(--wz-subtle); color:var(--wz-text);
    border:1.5px solid var(--wz-border-input); border-radius:var(--wz-radius-sm);
    font-family:inherit; font-size:.9rem; line-height:1.4; outline:none;
    transition:border-color .15s, box-shadow .15s, background .15s;
}
.wz-page .wz-field textarea { min-height:112px; resize:vertical; line-height:1.6; }

.wz-page .wz-field input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):hover,
.wz-page .wz-field select:hover,
.wz-page .wz-field textarea:hover {
    border-color:#a9bfe9; background:#fff;
}

.wz-page .wz-field input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):focus,
.wz-page .wz-field select:focus,
.wz-page .wz-field textarea:focus {
    background:#fff; border-color:var(--wz-primary);
    box-shadow:0 0 0 4px var(--wz-primary-ring);
}

.wz-page .wz-field input::placeholder,
.wz-page .wz-field textarea::placeholder { color:#9ca3af; }

.wz-page .wz-field input:disabled,
.wz-page .wz-field select:disabled,
.wz-page .wz-field textarea:disabled { background:#f3f4f6; color:#9ca3af; cursor:not-allowed; }

.wz-page .wz-field select {
    appearance:none; -webkit-appearance:none; padding-right:40px; cursor:pointer;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 14px center;
}

/* File inputs */
.wz-page .wz-field input[type="file"] {
    width:100%; padding:10px; background:var(--wz-subtle); color:var(--wz-muted);
    border:1.5px dashed #c3cedf; border-radius:var(--wz-radius-sm); font-family:inherit; font-size:.82rem;
    cursor:pointer; transition:border-color .15s, background .15s, box-shadow .15s;
}
.wz-page .wz-field input[type="file"]:hover { border-color:var(--wz-primary); background:var(--wz-primary-soft); }
.wz-page .wz-field input[type="file"]:focus-visible { outline:none; border-color:var(--wz-primary); box-shadow:0 0 0 4px var(--wz-primary-ring); }
.wz-page .wz-field input[type="file"]::file-selector-button {
    margin-right:12px; padding:8px 14px; border:0; border-radius:8px; background:var(--wz-primary); color:#fff;
    font-family:inherit; font-size:.8rem; font-weight:600; cursor:pointer; transition:background .15s;
}
.wz-page .wz-field input[type="file"]::file-selector-button:hover { background:var(--wz-primary-dark); }

/* Thumbnails */
.wz-page .wz-thumb {
    width:180px; max-height:120px; object-fit:cover; margin-bottom:12px;
    border-radius:10px; border:1px solid var(--wz-border);
}
.wz-page .wz-thumb-round { width:88px; height:88px; border-radius:50%; }

/* Inline error text (if the form prints any) */
.wz-page .wz-error,
.wz-page .invalid-feedback,
.wz-page .text-danger { margin-top:6px; color:#b91c1c; font-size:.78rem; font-weight:500; }

/* Invalid fields */
.wz-page .wz-invalid { border-color:#dc2626 !important; background:#fffafa !important; box-shadow:0 0 0 4px rgba(220,38,38,.1) !important; }
.wz-page .wz-chips.wz-invalid { padding:10px; border:1.5px solid #dc2626; border-radius:var(--wz-radius-sm); box-shadow:none !important; }

/* ---------- Speaker checkbox ---------- */
.wz-page .wz-check {
    display:flex; align-items:center; gap:12px; padding:14px 18px; margin-bottom:24px;
    background:var(--wz-primary-soft); border:1.5px solid #c9dbff; border-radius:var(--wz-radius-sm);
    font-size:.88rem; font-weight:600; color:var(--wz-primary-dark); cursor:pointer;
    transition:border-color .15s, box-shadow .15s;
}
.wz-page .wz-check:hover { border-color:var(--wz-primary); }
.wz-page .wz-check:focus-within { border-color:var(--wz-primary); box-shadow:0 0 0 4px var(--wz-primary-ring); }

.wz-page input[type="checkbox"],
.wz-page input[type="radio"] { width:17px; height:17px; accent-color:var(--wz-primary); cursor:pointer; }

/* ---------- Duration hint ---------- */
.wz-page .wz-hint {
    display:inline-flex; align-items:center; gap:6px; padding:9px 14px; margin:-6px 0 24px;
    background:var(--wz-primary-soft); color:#475569; border-radius:8px; font-size:.82rem;
}
.wz-page .wz-hint strong { color:var(--wz-primary); }

/* ---------- Audience chips ---------- */
.wz-page .wz-chips { display:flex; flex-wrap:wrap; gap:10px; }
.wz-page .wz-chip { position:relative; display:inline-flex; align-items:center; cursor:pointer; }
.wz-page .wz-chip input { position:absolute; opacity:0; pointer-events:none; }
.wz-page .wz-chip span {
    display:inline-flex; align-items:center; padding:10px 18px; background:var(--wz-subtle);
    border:1.5px solid var(--wz-border-input); border-radius:99px; color:#4b5563;
    font-size:.84rem; font-weight:600; transition:all .15s;
}
.wz-page .wz-chip:hover span { border-color:#a9bfe9; background:#fff; }
.wz-page .wz-chip input:focus-visible + span { box-shadow:0 0 0 4px var(--wz-primary-ring); border-color:var(--wz-primary); }
.wz-page .wz-chip input:checked + span { background:var(--wz-primary-soft); border-color:var(--wz-primary); color:var(--wz-primary); }
.wz-page .wz-chip input:checked + span::before { content:"✓"; margin-right:7px; font-weight:800; }

/* ---------- Toggle settings ---------- */
.wz-page .wz-toggle-row {
    display:flex; align-items:center; justify-content:space-between; gap:16px;
    padding:18px 20px; margin-bottom:14px; background:var(--wz-subtle);
    border:1px solid var(--wz-border); border-radius:12px; transition:border-color .15s, background .15s;
}
.wz-page .wz-toggle-row:hover { border-color:#c9dbff; background:#fff; }
.wz-page .wz-toggle-row > div:first-child { display:flex; flex-direction:column; gap:5px; }
.wz-page .wz-toggle-row strong { font-size:.9rem; color:var(--wz-text); }
.wz-page .wz-toggle-row small { font-size:.78rem; color:var(--wz-muted); line-height:1.5; }

.wz-page .wz-yesno { display:flex; align-items:center; gap:10px; flex-shrink:0; }
.wz-page .wz-yesno label {
    display:inline-flex; align-items:center; gap:8px; padding:8px 14px; background:#fff;
    border:1.5px solid var(--wz-border-input); border-radius:99px;
    font-size:.82rem; font-weight:600; color:#475569; cursor:pointer; transition:all .15s;
}
.wz-page .wz-yesno label:hover { border-color:#a9bfe9; }
.wz-page .wz-yesno label:has(input:checked) { background:var(--wz-primary-soft); border-color:var(--wz-primary); color:var(--wz-primary); }

/* ---------- Action buttons ---------- */
.wz-page .wz-actions {
    display:flex; align-items:center; gap:12px; margin-top:24px; padding-top:24px; border-top:1px solid #f1f3f5;
}
.wz-page .wz-spacer { flex:1; }

/* ---------- Responsive ---------- */
html { -webkit-text-size-adjust:100%; text-size-adjust:100%; }

@media (max-width: 991px) {
    .wz-page { padding:22px 16px 48px; }
    .wz-page .wz-content { padding:26px 22px; }
    .wz-page .wz-row-3 { grid-template-columns:repeat(2, minmax(0,1fr)); }
}

@media (max-width: 768px) {
    .wz-page .wz-head { padding:22px 20px 22px 24px; }
    .wz-page .wz-head h1 { font-size:1.35rem; }
    .wz-page .wz-head-icon { width:48px; height:48px; font-size:22px; }
    .wz-page .wz-topbar .wz-btn { flex:1 1 auto; min-height:44px; }

    .wz-page .wz-content { padding:22px 16px; }
    .wz-page .wz-row, .wz-page .wz-row-3 { grid-template-columns:1fr; gap:0; }

    .wz-page .wz-stepper { gap:4px; margin-bottom:28px; }
    .wz-page .wz-stepper li:not(:last-child)::after { top:15px; left:calc(50% + 20px); width:calc(100% + 4px - 40px); }
    .wz-page .wz-num { width:32px; height:32px; font-size:.78rem; }
    .wz-page .wz-label { font-size:.66rem; }

    .wz-page .wz-toggle-row { flex-direction:column; align-items:flex-start; }

    .wz-page .wz-actions { flex-wrap:wrap; }
    .wz-page .wz-actions .wz-spacer { display:none; }
    .wz-page .wz-actions .wz-btn { flex:1 1 calc(50% - 6px); min-height:46px; }
}

@media (max-width: 575px) {
    .wz-page { padding:14px 10px 40px; }
    .wz-page .wz-head-content { align-items:flex-start; }
    .wz-page .wz-label { font-size:.6rem; word-break:break-word; }
    .wz-page .wz-chip span { padding:9px 14px; font-size:.8rem; }
    .wz-page .wz-actions .wz-btn { flex:1 1 100%; }

    /* iPhone Safari: prevent zoom on focus */
    .wz-page input:not([type="checkbox"]):not([type="radio"]),
    .wz-page select,
    .wz-page textarea,
    .wz-page button { font-size:16px !important; }
}

@media (prefers-reduced-motion: reduce) {
    .wz-page *, .wz-page *::before, .wz-page *::after {
        transition:none !important; animation:none !important; scroll-behavior:auto !important;
    }
}
</style>
@endpush

@endsection