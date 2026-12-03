@extends('layouts.app')

@section('title', 'Legal Help Request')

@section('content')

@push('styles')
<style>
/* =========================================================
   LEGAL HELP REQUEST — POLISHED, PROFESSIONAL UI
   All styles are scoped to this page to protect other views.
========================================================= */
.legal-help-page {
    --lh-primary: #3376f2;
    --lh-primary-dark: #245ed0;
    --lh-primary-soft: #edf4ff;
    --lh-text: #172033;
    --lh-muted: #6b7890;
    --lh-border: #e4eaf3;
    --lh-surface: #fff;
    --lh-bg: #f6f8fc;
    width: 100%; max-width: 1280px; margin: 0 auto;
    padding: 30px 26px 52px; color: var(--lh-text);
    font-family: inherit; -webkit-text-size-adjust: 100%;
}
.legal-help-page *, .legal-help-page *::before, .legal-help-page *::after { box-sizing: border-box; }
.legal-help-page a { text-decoration: none; }
.legal-help-page button, .legal-help-page input, .legal-help-page textarea, .legal-help-page select { font-family: inherit; }
.legal-help-page img { max-width: 100%; height: auto; }
.legal-help-page p, .legal-help-page h1, .legal-help-page h2, .legal-help-page h3, .legal-help-page h4 { overflow-wrap: anywhere; }

/* Back navigation */
.legal-help-back { display: inline-flex; align-items: center; gap: 9px; padding: 9px 13px 9px 0; color: #66758d; font-size: 13px; font-weight: 600; transition: color .2s ease, transform .2s ease; }
.legal-help-back:hover { color: var(--lh-primary); transform: translateX(-3px); }
.legal-help-back svg { width: 17px; height: 17px; flex: 0 0 auto; }

/* Header */
.legal-help-header {
    position: relative; display: flex; align-items: center; justify-content: space-between; gap: 24px;
    margin-top: 17px; padding: 27px 28px 28px; border: 1px solid #e3ebfa;
    border-radius: 20px; background: linear-gradient(115deg, #fff 0%, #f8fbff 65%, #eef5ff 100%);
    box-shadow: 0 8px 26px rgba(31, 69, 130, .045); overflow: hidden;
}
.legal-help-header::after { content: ""; position: absolute; right: -55px; top: -90px; width: 230px; height: 230px; border: 34px solid rgba(51,118,242,.055); border-radius: 50%; pointer-events: none; }
.legal-help-heading { position: relative; z-index: 1; min-width: 0; }
.legal-help-eyebrow { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 10px; color: var(--lh-primary); font-size: 10px; font-weight: 800; letter-spacing: 1.35px; text-transform: uppercase; }
.legal-help-eyebrow svg { width: 16px; height: 16px; }
.legal-help-title { margin: 0; color: #14213a; font-size: clamp(25px, 2.5vw, 32px); font-weight: 600; letter-spacing: -.8px; line-height: 1.25; }
.legal-help-subtitle { max-width: 640px; margin: 10px 0 0; color: var(--lh-muted); font-size: 13px; line-height: 1.8; }

/* Status badges */
.legal-status { position: relative; z-index: 1; display: inline-flex; align-items: center; justify-content: center; gap: 8px; flex: 0 0 auto; max-width: 100%; padding: 10px 15px; border: 1px solid transparent; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
.legal-status-dot { width: 7px; height: 7px; flex: 0 0 auto; border-radius: 50%; background: currentColor; box-shadow: 0 0 0 3px rgba(255,255,255,.75); }
.legal-status.submitted { color: #245ec9; background: #edf4ff; border-color: #d7e5ff; }
.legal-status.in_progress { color: #99630b; background: #fff7e5; border-color: #f3e1b2; }
.legal-status.resolved { color: #137a43; background: #eafaf1; border-color: #c8efd8; }
.legal-status.closed { color: #59677d; background: #f1f4f8; border-color: #e0e6ee; }

/* Success message */
.legal-help-alert { display: flex; align-items: flex-start; gap: 12px; margin-top: 18px; padding: 15px 17px; border: 1px solid #bcebd0; border-radius: 14px; background: linear-gradient(110deg, #f0fdf5, #f8fffb); color: #166534; font-size: 13px; line-height: 1.7; box-shadow: 0 4px 14px rgba(22,101,52,.035); }
.legal-help-alert-icon { display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; flex: 0 0 auto; border-radius: 9px; background: #d8f8e5; }
.legal-help-alert-icon svg { width: 15px; height: 15px; }
.legal-help-alert-message { min-width: 0; overflow-wrap: anywhere; }

/* Main content cards */
.legal-help-grid { display: grid; grid-template-columns: minmax(280px, .82fr) minmax(0, 1.7fr); gap: 22px; align-items: stretch; margin-top: 23px; }
.legal-help-card { position: relative; min-width: 0; overflow: hidden; border: 1px solid var(--lh-border); border-radius: 18px; background: var(--lh-surface); box-shadow: 0 5px 22px rgba(15,23,42,.035); transition: border-color .2s ease, box-shadow .2s ease, transform .2s ease; }
.legal-help-card::before { content: ""; display: block; height: 3px; background: linear-gradient(90deg, var(--lh-primary), #69b9ff 70%, #b8e7ff); }
.legal-help-card:hover { border-color: #d5e1f2; box-shadow: 0 10px 30px rgba(15,23,42,.06); }
.legal-help-details { min-width: 0; padding: 25px; overflow-wrap: anywhere; }
.legal-help-messages { display: flex; flex-direction: column; min-width: 0; min-height: 540px; }
.legal-help-messages > * { min-width: 0; max-width: 100%; }
.legal-help-details p, .legal-help-details span, .legal-help-details div, .legal-help-details h1, .legal-help-details h2, .legal-help-details h3, .legal-help-details h4, .legal-help-details a,
.legal-help-messages p, .legal-help-messages span, .legal-help-messages div { overflow-wrap: anywhere; }
.legal-help-messages img { max-width: 100%; height: auto; }
.legal-help-messages form, .legal-help-messages .flex, .legal-help-messages .flex-row { min-width: 0; max-width: 100%; }
.legal-help-messages textarea, .legal-help-messages input, .legal-help-messages select { max-width: 100%; border: 1px solid #dce4f0; border-radius: 11px; background-color: #fff; transition: border-color .2s ease, box-shadow .2s ease; }
.legal-help-messages textarea:focus, .legal-help-messages input:focus, .legal-help-messages select:focus { border-color: var(--lh-primary); outline: none; box-shadow: 0 0 0 4px rgba(51,118,242,.11); }
.legal-help-messages button { transition: background .2s ease, box-shadow .2s ease, transform .2s ease; }
.legal-help-messages button:hover { box-shadow: 0 4px 12px rgba(51,118,242,.13); }
.legal-help-messages button:active { transform: scale(.985); }
.modal-body-text { white-space: pre-line; overflow-wrap: anywhere; }
.legal-help-page .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

/* Improve common headings and metadata inside the existing partials */
.legal-help-details h2, .legal-help-details h3, .legal-help-messages h2, .legal-help-messages h3 { color: #1b2940; letter-spacing: -.25px; }
.legal-help-details small, .legal-help-messages small { color: #748198; }
.legal-help-details hr, .legal-help-messages hr { border: 0; border-top: 1px solid #edf0f6; margin: 18px 0; }
.legal-help-details label, .legal-help-messages label { color: #46536a; font-size: 12px; font-weight: 600; }

/* Tablet */
@media (max-width: 1023px) {
    .legal-help-page { padding: 24px 20px 42px; }
    .legal-help-grid { grid-template-columns: minmax(0, 1fr); gap: 18px; }
    .legal-help-details { padding: 23px; }
    .legal-help-messages { min-height: 460px; }
}

/* Mobile */
@media (max-width: 767px) {
    .legal-help-page { width: 100%; max-width: 100%; padding: 15px 14px 30px; overflow-x: clip; }
    .legal-help-back { gap: 7px; padding: 8px 0; font-size: 13px; }
    .legal-help-header { flex-direction: column; align-items: flex-start; gap: 15px; margin-top: 12px; padding: 21px 18px; border-radius: 16px; }
    .legal-help-header::after { right: -95px; top: -100px; }
    .legal-help-eyebrow { margin-bottom: 8px; font-size: 10px; }
    .legal-help-title { font-size: 24px; letter-spacing: -.5px; line-height: 1.35; }
    .legal-help-subtitle { margin-top: 8px; font-size: 13px; line-height: 1.75; }
    .legal-status { align-self: flex-start; padding: 8px 12px; font-size: 11px; }
    .legal-help-alert { margin-top: 15px; padding: 13px; border-radius: 12px; font-size: 13px; }
    .legal-help-grid { grid-template-columns: minmax(0, 1fr); gap: 15px; margin-top: 16px; }
    .legal-help-card { width: 100%; max-width: 100%; min-width: 0; border-radius: 14px; }
    .legal-help-details { padding: 18px; }
    .legal-help-messages { min-height: 400px; height: auto; }
    /* Prevent iOS Safari from zooming into form fields */
    .legal-help-page input, .legal-help-page textarea, .legal-help-page select,
    .legal-help-messages input, .legal-help-messages textarea, .legal-help-messages select { min-width: 0; max-width: 100%; font-size: 16px !important; }
    .legal-help-page input::placeholder, .legal-help-page textarea::placeholder { font-size: 16px; }
    .legal-help-messages textarea, .legal-help-messages input { width: 100%; }
    .legal-help-messages button { min-height: 42px; flex-shrink: 0; }
    .legal-help-messages-wrapper { min-height: 400px !important; height: auto !important; }
    .legal-help-details *, .legal-help-messages * { overflow-wrap: anywhere; }
}

@media (max-width: 380px) {
    .legal-help-page { padding-right: 11px; padding-left: 11px; }
    .legal-help-header { padding: 18px 15px; }
    .legal-help-title { font-size: 22px; }
    .legal-help-subtitle { font-size: 12px; }
    .legal-help-details { padding: 15px; }
    .legal-help-messages, .legal-help-messages-wrapper { min-height: 360px !important; }
}
@media (prefers-reduced-motion: reduce) {
    .legal-help-page *, .legal-help-page *::before, .legal-help-page *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; }
}
</style>
@endpush

<div class="legal-help-page">

    {{-- BACK TO LEGAL HELP --}}
    <a href="{{ route('employee.legal-help.index') }}"
       class="legal-help-back">

        <svg fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor"
             stroke-width="1.8"
             aria-hidden="true">

            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
        </svg>

        <span>Back to Legal Help</span>
    </a>

    {{-- PAGE HEADER --}}
    @php
        $statusStyles = [
            'submitted'   => 'submitted',
            'in_progress' => 'in_progress',
            'resolved'    => 'resolved',
            'closed'      => 'closed',
        ];

        $statusKey = strtolower(
            str_replace(
                ' ',
                '_',
                $legalRequest->status ?? 'submitted'
            )
        );

        $statusClass = $statusStyles[$statusKey] ?? 'closed';

        $statusLabel = ucfirst(
            str_replace(
                '_',
                ' ',
                $legalRequest->status ?? 'Submitted'
            )
        );
    @endphp

    <header class="legal-help-header">

        <div class="legal-help-heading">

            <div class="legal-help-eyebrow">
                <svg fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="1.8"
                     aria-hidden="true">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 3 4.5 6v5.5c0 4.6 3.2 7.7 7.5 9.5 4.3-1.8 7.5-4.9 7.5-9.5V6L12 3Z" />

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="m9 12 2 2 4-4" />
                </svg>

                Employee Support
            </div>

            <h1 class="legal-help-title">
                Legal Help Request
            </h1>

            <p class="legal-help-subtitle">
                Track your request, review important details, and communicate
                directly with the legal support team.
            </p>

        </div>

        <span class="legal-status {{ $statusClass }}">
            <span class="legal-status-dot"></span>
            {{ $statusLabel }}
        </span>

    </header>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="legal-help-alert" role="status">

            <span class="legal-help-alert-icon">
                <svg fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor"
                     stroke-width="2"
                     aria-hidden="true">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="m5 12 4 4L19 6" />
                </svg>
            </span>

            <span class="legal-help-alert-message">
                {{ session('success') }}
            </span>

        </div>
    @endif

    {{-- MAIN CONTENT --}}
    <main class="legal-help-grid">

        {{-- REQUEST DETAILS --}}
        <section class="legal-help-card legal-help-details"
                 aria-label="Request details">

            @include(
                'employees.legal-help.partials.request-details',
                ['legalRequest' => $legalRequest]
            )

        </section>

        {{-- CONVERSATION --}}
        <section class="legal-help-card legal-help-messages legal-help-messages-wrapper"
                 aria-label="Conversation with the legal team">

            @include(
                'employees.legal-help.partials.messages',
                ['legalRequest' => $legalRequest]
            )

        </section>

    </main>

</div>

@endsection
