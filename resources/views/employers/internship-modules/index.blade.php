@extends('layouts.app')

@section('title', $internship->title . ' - Internship Modules')

@section('content')

<style>
    :root {
        --im-ink: #0f1729;
        --im-ink-soft: #2a3550;
        --im-muted: #6b7690;
        --im-faint: #9aa3b8;

        --im-primary: #2f5fe0;
        --im-primary-dark: #2249ba;
        --im-primary-light: #eef2ff;
        --im-primary-ring: rgba(47, 95, 224, .14);

        --im-border: #e6e9f2;
        --im-border-light: #eef0f6;

        --im-bg: #f6f7fb;
        --im-white: #ffffff;

        --im-green: #0f9d63;
        --im-green-bg: #e9f9f1;
        --im-green-border: #cbeedd;

        --im-red: #d6483f;
        --im-red-bg: #fdedec;
        --im-red-border: #f6d3d0;

        --im-purple: #6f4fd6;
        --im-purple-bg: #f1edfd;
        --im-purple-border: #e0d7fa;

        --im-amber: #b9770e;
        --im-amber-bg: #fdf3e2;

        --im-shadow-sm: 0 1px 2px rgba(15, 23, 41, .04);
        --im-shadow: 0 1px 2px rgba(15, 23, 41, .04), 0 10px 26px -14px rgba(15, 23, 41, .18);
        --im-shadow-hover: 0 1px 2px rgba(15, 23, 41, .05), 0 20px 40px -18px rgba(15, 23, 41, .24);

        --im-radius: 16px;
        --im-radius-sm: 10px;
    }

    * {
        box-sizing: border-box;
    }

    .module-page {
        min-height: calc(100vh - 70px);
        background:
            radial-gradient(
                circle at 90% 0%,
                rgba(47, 95, 224, 0.06),
                transparent 30%
            ),
            var(--im-bg);

        padding: 36px 0 76px;
    }

    .module-container {
        width: min(1180px, calc(100% - 40px));
        margin: 0 auto;
    }

    /* =========================================================
       HEADER
    ========================================================== */

    .page-header {
        position: relative;
        overflow: hidden;

        background: var(--im-white);
        border: 1px solid var(--im-border);
        border-radius: 22px;

        padding: 30px;

        margin-bottom: 26px;

        box-shadow: var(--im-shadow);
    }

    .page-header::before {
        content: "";

        position: absolute;

        width: 280px;
        height: 280px;

        border-radius: 50%;

        background: radial-gradient(circle, rgba(47,95,224,.07), transparent 70%);

        right: -110px;
        top: -140px;
    }

    .page-header::after {
        content: "";

        position: absolute;

        width: 100px;
        height: 100px;

        border-radius: 50%;

        border: 18px solid rgba(47, 95, 224, 0.05);

        right: 190px;
        bottom: -50px;
    }

    .back-link {
        position: relative;
        z-index: 2;

        display: inline-flex;
        align-items: center;
        gap: 8px;

        color: var(--im-primary);

        text-decoration: none;

        font-size: 13px;
        font-weight: 700;

        margin-bottom: 18px;

        transition: .18s ease;
    }

    .back-link i {
        font-size: 12px;
        transition: .18s ease;
    }

    .back-link:hover {
        color: var(--im-primary-dark);
    }

    .back-link:hover i {
        transform: translateX(-2px);
    }

    .header-content {
        position: relative;
        z-index: 2;

        display: flex;
        align-items: flex-start;
        gap: 16px;
    }

    .header-icon {
        width: 50px;
        height: 50px;
        border-radius: 15px;

        background: linear-gradient(150deg, #4b73e8, #2249ba);
        color: #fff;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 20px;
        flex-shrink: 0;

        box-shadow: 0 10px 22px -8px rgba(47, 95, 224, .55);
    }

    .header-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        padding: 5px 11px;

        border-radius: 999px;

        background: var(--im-primary-light);
        color: var(--im-primary);

        font-size: 10.5px;
        font-weight: 800;

        letter-spacing: .02em;

        margin-bottom: 11px;
    }

    .header-label-dot {
        width: 6px;
        height: 6px;

        border-radius: 50%;

        background: var(--im-primary);

        box-shadow: 0 0 0 4px rgba(47,95,224,.12);
    }

    .page-header h1 {
        margin: 0 0 9px;

        color: var(--im-ink);

        font-size: 27px;
        line-height: 1.25;

        font-weight: 800;

        letter-spacing: -0.02em;
    }

    .page-header p {
        max-width: 680px;

        margin: 0;

        color: var(--im-muted);

        font-size: 13.5px;
        line-height: 1.75;
    }

    /* =========================================================
       SUCCESS / ERROR MESSAGES
    ========================================================== */

    .alert-success,
    .alert-warning {
        display: flex;
        align-items: flex-start;
        gap: 11px;

        border-radius: 12px;

        padding: 14px 16px;

        margin-bottom: 22px;

        font-size: 13px;
        font-weight: 600;
    }

    .alert-success {
        background: var(--im-green-bg);
        border: 1px solid var(--im-green-border);
        color: #0b7a4d;
    }

    .alert-warning {
        background: var(--im-amber-bg);
        border: 1px solid #f4e0b8;
        color: #93600b;
    }

    .alert-success-icon,
    .alert-warning-icon {
        width: 26px;
        height: 26px;

        flex-shrink: 0;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 50%;

        background: #ffffff;

        font-size: 13px;
    }

    .alert-warning ul {
        margin: 6px 0 0 18px;
        padding: 0;
        font-weight: 500;
    }

    /* =========================================================
       SECTION HEADER
    ========================================================== */

    .top-actions {
        display: flex;

        justify-content: space-between;
        align-items: center;

        gap: 20px;

        margin-bottom: 20px;
    }

    .section-heading {
        display: flex;
        align-items: center;

        gap: 13px;
    }

    .section-icon {
        width: 44px;
        height: 44px;

        flex-shrink: 0;

        border-radius: 13px;

        background: var(--im-primary-light);

        color: var(--im-primary);

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 18px;
    }

    .section-heading h2 {
        margin: 0;

        color: var(--im-ink);

        font-size: 19px;
        line-height: 1.3;

        font-weight: 800;

        letter-spacing: -.2px;
    }

    .section-heading span {
        display: block;

        margin-top: 3px;

        color: var(--im-muted);

        font-size: 12px;
    }

    /* =========================================================
       BUTTONS
    ========================================================== */

    .btn {
        border: 1px solid transparent;

        border-radius: 10px;

        padding: 10px 15px;

        font-size: 12px;
        font-weight: 700;

        cursor: pointer;

        text-decoration: none;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        gap: 7px;

        font-family: inherit;

        transition:
            background .16s ease,
            border-color .16s ease,
            color .16s ease,
            transform .16s ease,
            box-shadow .16s ease,
            filter .16s ease;
    }

    .btn i {
        font-size: 12.5px;
    }

    .btn-primary {
        background: linear-gradient(150deg, #3a6bea, #2249ba);
        color: #ffffff;

        box-shadow: 0 6px 16px -6px rgba(34, 73, 186, .55);
    }

    .btn-primary:hover {
        filter: brightness(1.06);
        transform: translateY(-1px);
    }

    .btn-outline {
        background: #ffffff;

        color: var(--im-ink-soft);

        border-color: var(--im-border);
    }

    .btn-outline:hover {
        background: var(--im-bg);
        border-color: #d9deeb;
    }

    .btn-danger {
        background: #ffffff;

        color: var(--im-red);

        border-color: var(--im-red-border);
    }

    .btn-danger:hover {
        background: var(--im-red-bg);
    }

    .btn-add {
        padding: 12px 18px;
    }

    /* =========================================================
       MODULE GRID
    ========================================================== */

    .modules-grid {
        display: grid;

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        gap: 18px;
    }

    /* =========================================================
       MODULE CARD
    ========================================================== */

    .module-card {
        position: relative;

        display: flex;
        flex-direction: column;

        background: var(--im-white);

        border: 1px solid var(--im-border);

        border-radius: var(--im-radius);

        overflow: hidden;

        box-shadow: var(--im-shadow-sm);

        transition:
            transform .18s ease,
            box-shadow .18s ease,
            border-color .18s ease;
    }

    .module-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: var(--im-green);
    }

    .module-card.is-inactive::before {
        background: var(--im-faint);
    }

    .module-card:hover {
        transform: translateY(-3px);

        border-color: #d9deeb;

        box-shadow: var(--im-shadow-hover);
    }

    .module-card-top {
        padding: 22px 22px 19px 25px;
    }

    .module-top-row {
        display: flex;

        justify-content: space-between;
        align-items: flex-start;

        gap: 15px;

        margin-bottom: 17px;
    }

    .module-number {
        width: 44px;
        height: 44px;

        flex-shrink: 0;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 12px;

        background: linear-gradient(150deg, #4b73e8, #2249ba);

        color: #fff;

        font-size: 13px;
        font-weight: 800;

        letter-spacing: .02em;

        box-shadow: 0 6px 14px -6px rgba(34, 73, 186, .5);
    }

    .module-status {
        display: inline-flex;
        align-items: center;

        gap: 6px;

        padding: 6px 11px;

        border-radius: 999px;

        background: var(--im-green-bg);
        border: 1px solid var(--im-green-border);

        color: var(--im-green);

        font-size: 10.5px;
        font-weight: 800;

        letter-spacing: .02em;

        flex-shrink: 0;
    }

    .module-status-dot {
        width: 6px;
        height: 6px;

        border-radius: 50%;

        background: var(--im-green);
    }

    .module-status.inactive {
        background: var(--im-bg);
        border-color: var(--im-border);

        color: var(--im-muted);
    }

    .module-status.inactive .module-status-dot {
        background: var(--im-faint);
    }

    .module-card h3 {
        margin: 0 0 9px;

        color: var(--im-ink);

        font-size: 17.5px;

        font-weight: 800;

        line-height: 1.4;

        letter-spacing: -0.01em;
    }

    .module-description {
        color: var(--im-muted);

        font-size: 13px;

        line-height: 1.7;

        min-height: 44px;
    }

    /* =========================================================
       META
    ========================================================== */

    .module-meta {
        display: flex;

        flex-wrap: wrap;

        gap: 8px;

        margin-top: 18px;
    }

    .meta-item {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        background: var(--im-bg);

        border: 1px solid var(--im-border-light);

        border-radius: 8px;

        padding: 7px 10px;

        font-size: 11px;

        color: var(--im-ink-soft);

        font-weight: 600;
    }

    .meta-item i {
        font-size: 11px;
        color: var(--im-faint);
    }

    .meta-item strong {
        color: var(--im-ink);
    }

    .meta-item.blue {
        background: var(--im-primary-light);

        border-color: #dbe4fb;

        color: var(--im-primary-dark);
    }

    .meta-item.blue i {
        color: var(--im-primary);
    }

    .meta-item.purple {
        background: var(--im-purple-bg);

        border-color: var(--im-purple-border);

        color: var(--im-purple);
    }

    .meta-item.purple i {
        color: var(--im-purple);
    }

    /* =========================================================
       CARD ACTIONS
    ========================================================== */

    .module-actions {
        margin-top: auto;

        display: flex;

        align-items: center;

        gap: 8px;

        padding: 15px 22px 15px 25px;

        border-top: 1px solid var(--im-border-light);

        background: #fbfcfe;

        flex-wrap: wrap;
    }

    .module-actions .btn {
        padding: 9px 13px;

        font-size: 11.5px;
    }

    .module-actions .manage-btn {
        flex: 1;
    }

    .module-actions form {
        margin: 0;
    }

    /* =========================================================
       EMPTY STATE
    ========================================================== */

    .empty-state {
        background: var(--im-white);

        border: 1px dashed #d9deeb;

        border-radius: var(--im-radius);

        padding: 70px 25px;

        text-align: center;
    }

    .empty-icon {
        width: 68px;
        height: 68px;

        margin: 0 auto 18px;

        border-radius: 19px;

        background: var(--im-primary-light);

        color: var(--im-primary);

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 25px;
    }

    .empty-state h3 {
        margin: 0 0 8px;

        color: var(--im-ink);

        font-size: 19px;
        font-weight: 800;
    }

    .empty-state p {
        max-width: 510px;

        margin: 0 auto 23px;

        color: var(--im-muted);

        font-size: 13px;

        line-height: 1.7;
    }

    /* =========================================================
       MODAL
    ========================================================== */

    .modal {
        display: none;

        position: fixed;

        inset: 0;

        background: rgba(13, 18, 33, .6);

        backdrop-filter: blur(5px);

        z-index: 9999;

        align-items: center;
        justify-content: center;

        padding: 20px;
    }

    .modal.show {
        display: flex;
    }

    .modal-box {
        width: 100%;

        max-width: 650px;

        background: #ffffff;

        border-radius: 20px;

        box-shadow:
            0 25px 70px rgba(15,23,41,.22);

        max-height: 90vh;

        overflow-y: auto;

        animation: modalIn .18s ease-out;
    }

    @keyframes modalIn {

        from {
            opacity: 0;
            transform: translateY(10px) scale(.98);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

    }

    .modal-header {
        display: flex;

        justify-content: space-between;
        align-items: center;

        padding: 22px 24px;

        background: linear-gradient(135deg, #f7f9ff 0%, #eaf0ff 100%);

        border-bottom: 1px solid var(--im-border);
    }

    .modal-title-wrapper {
        display: flex;

        align-items: center;

        gap: 13px;
    }

    .modal-icon {
        width: 42px;
        height: 42px;

        flex-shrink: 0;

        border-radius: 12px;

        background: linear-gradient(150deg, #4b73e8, #2249ba);

        color: #fff;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 17px;

        box-shadow: 0 8px 18px -6px rgba(34, 73, 186, .5);
    }

    .modal-header h3 {
        margin: 0;

        color: var(--im-ink);

        font-size: 16.5px;

        font-weight: 800;

        letter-spacing: -.2px;
    }

    .modal-header p {
        margin: 3px 0 0;

        color: var(--im-muted);

        font-size: 11.5px;
    }

    .close-modal {
        border: 0;

        background: rgba(255,255,255,.85);

        width: 34px;
        height: 34px;

        border-radius: 10px;

        cursor: pointer;

        color: var(--im-muted);

        font-size: 15px;

        display: flex;
        align-items: center;
        justify-content: center;

        transition: .16s ease;

        flex-shrink: 0;
    }

    .close-modal:hover {
        background: #fff;

        color: var(--im-ink);

        transform: scale(1.04);
    }

    .modal-body {
        padding: 24px;
    }

    .form-group {
        margin-bottom: 17px;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .form-group label {
        display: block;

        margin-bottom: 7px;

        color: var(--im-ink-soft);

        font-size: 12px;

        font-weight: 700;
    }

    .required {
        color: var(--im-red);
    }

    .form-control {
        width: 100%;

        border: 1px solid var(--im-border);

        border-radius: var(--im-radius-sm);

        padding: 11px 12px;

        font-family: inherit;

        font-size: 13px;

        color: var(--im-ink);

        background: var(--im-bg);

        outline: none;

        transition: .16s ease;
    }

    .form-control:hover {
        border-color: #d3d9e8;
    }

    .form-control:focus {
        border-color: var(--im-primary);

        background: #fff;

        box-shadow:
            0 0 0 3px var(--im-primary-ring);
    }

    .form-control::placeholder {
        color: var(--im-faint);
    }

    textarea.form-control {
        min-height: 100px;

        resize: vertical;

        line-height: 1.6;
    }

    .form-hint {
        margin-top: 6px;

        color: var(--im-faint);

        font-size: 11px;

        line-height: 1.5;
    }

    .modal-footer {
        display: flex;

        justify-content: flex-end;

        gap: 9px;

        padding: 17px 24px;

        border-top: 1px solid var(--im-border-light);

        background: #fbfcfe;
    }

    /* =========================================================
       FORM VALIDATION ERROR
    ========================================================== */

    .field-error {
        margin-top: 5px;

        color: var(--im-red);

        font-size: 11px;
    }

    /* =========================================================
       RESPONSIVE
    ========================================================== */

    @media (max-width: 900px) {

        .modules-grid {
            grid-template-columns: 1fr;
        }

    }

    @media (max-width: 650px) {

        .module-container {
            width: min(100% - 24px, 1180px);
        }

        .module-page {
            padding-top: 22px;
        }

        .page-header {
            padding: 22px;

            border-radius: 17px;
        }

        .header-content {
            gap: 12px;
        }

        .header-icon {
            width: 42px;
            height: 42px;

            font-size: 17px;
        }

        .page-header h1 {
            font-size: 22px;
        }

        .top-actions {
            align-items: flex-start;

            flex-direction: column;
        }

        .top-actions > .btn {
            width: 100%;
        }

        .module-card-top {
            padding: 19px 19px 19px 22px;
        }

        .module-actions {
            padding: 13px 19px 13px 22px;
        }

        .module-actions .manage-btn {
            flex: 1 1 100%;
        }

        .modal {
            padding: 12px;
        }

        .modal-box {
            border-radius: 17px;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            padding: 15px 20px;
        }

    }

    @media (max-width: 420px) {

        .module-actions .btn {
            flex: 1;
        }

        .module-actions form {
            flex: 1;
        }

        .module-actions form .btn {
            width: 100%;
        }

        .module-top-row {
            align-items: flex-start;
        }

    }
</style>


<div class="module-page">

    <div class="module-container">

        {{-- =====================================================
             PAGE HEADER
        ====================================================== --}}

        <div class="page-header">

            <a
                href="{{ route('employer.internships.show', $internship) }}"
                class="back-link"
            >
                <i class="bi bi-arrow-left"></i>
                <span>Back to Internship</span>
            </a>

            <div class="header-content">

                <div class="header-icon">
                    <i class="bi bi-diagram-3-fill"></i>
                </div>

                <div>

                    <div class="header-label">
                        <span class="header-label-dot"></span>
                        Internship Learning Program
                    </div>

                    <h1>
                        {{ $internship->title }}
                    </h1>

                    <p>
                        Create structured learning modules and organize
                        this internship into practical learning stages,
                        activities, and tasks for students.
                    </p>

                </div>

            </div>

        </div>


        {{-- =====================================================
             SUCCESS MESSAGE
        ====================================================== --}}

        @if(session('success'))

            <div class="alert-success">

                <div class="alert-success-icon">
                    <i class="bi bi-check-lg"></i>
                </div>

                <span>
                    {{ session('success') }}
                </span>

            </div>

        @endif


        {{-- =====================================================
             VALIDATION ERRORS
        ====================================================== --}}

        @if($errors->any())

            <div class="alert-warning">

                <div class="alert-warning-icon">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>

                <div>

                    <strong>
                        Please check the following:
                    </strong>

                    <ul>

                        @foreach($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        @endif


        {{-- =====================================================
             SECTION HEADER
        ====================================================== --}}

        <div class="top-actions">

            <div class="section-heading">

                <div class="section-icon">
                    <i class="bi bi-list-task"></i>
                </div>

                <div>

                    <h2>
                        Internship Modules
                    </h2>

                    <span>
                        Build the student's learning journey step by step
                    </span>

                </div>

            </div>


            <button
                type="button"
                class="btn btn-primary btn-add"
                onclick="openModal('createModuleModal')"
            >
                <i class="bi bi-plus-lg"></i>
                Add Module
            </button>

        </div>


        {{-- =====================================================
             MODULES
        ====================================================== --}}

        @if($modules->count())

            <div class="modules-grid">

                @foreach($modules as $index => $module)

                    @php

                        $isActive =
                            strtolower($module->status ?? '') === 'active';

                    @endphp


                    <div class="module-card {{ $isActive ? '' : 'is-inactive' }}">


                        {{-- =================================================
                             CARD CONTENT
                        ================================================== --}}

                        <div class="module-card-top">


                            <div class="module-top-row">

                                <div class="module-number">

                                    {{ str_pad(
                                        $index + 1,
                                        2,
                                        '0',
                                        STR_PAD_LEFT
                                    ) }}

                                </div>


                                <div
                                    class="module-status {{ $isActive ? '' : 'inactive' }}"
                                >

                                    <span class="module-status-dot"></span>

                                    {{ ucfirst($module->status ?? 'Draft') }}

                                </div>

                            </div>


                            <h3>
                                {{ $module->title }}
                            </h3>


                            <div class="module-description">

                                {{ $module->description
                                    ?: 'No description has been added for this learning module yet.'
                                }}

                            </div>


                            {{-- =================================================
                                 META
                            ================================================== --}}

                            <div class="module-meta">

                                <span class="meta-item blue">

                                    <i class="bi bi-check2-square"></i>

                                    <strong>
                                        {{ $module->tasks_count }}
                                    </strong>

                                    {{ $module->tasks_count == 1 ? 'Task' : 'Tasks' }}

                                </span>


                                @if($module->duration)

                                    <span class="meta-item">

                                        <i class="bi bi-clock"></i>

                                        {{ $module->duration }}

                                    </span>

                                @endif


                                @if($module->learning_outcomes)

                                    <span class="meta-item purple">

                                        <i class="bi bi-stars"></i>

                                        Learning Outcomes

                                    </span>

                                @endif

                            </div>

                        </div>


                        {{-- =================================================
                             ACTIONS
                        ================================================== --}}

                        <div class="module-actions">


                            <a
                                href="{{ route(
                                    'employer.internships.modules.tasks.index',
                                    [$internship, $module]
                                ) }}"
                                class="btn btn-primary manage-btn"
                            >

                                <span>
                                    Manage Tasks
                                </span>

                                <i class="bi bi-arrow-right"></i>

                            </a>


                            <button
                                type="button"
                                class="btn btn-outline"
                                onclick="openEditModule({{ $module->id }})"
                            >
                                <i class="bi bi-pencil"></i>
                                Edit
                            </button>


                            <form
                                method="POST"
                                action="{{ route(
                                    'employer.internships.modules.destroy',
                                    [$internship, $module]
                                ) }}"
                                onsubmit="return confirm(
                                    'Delete this module and all its tasks?'
                                );"
                            >

                                @csrf

                                @method('DELETE')


                                <button
                                    type="submit"
                                    class="btn btn-danger"
                                >
                                    <i class="bi bi-trash3"></i>
                                    Delete
                                </button>

                            </form>

                        </div>

                    </div>

                @endforeach

            </div>


        @else


            {{-- =================================================
                 EMPTY STATE
            ================================================== --}}

            <div class="empty-state">

                <div class="empty-icon">
                    <i class="bi bi-list-task"></i>
                </div>

                <h3>
                    No modules created yet
                </h3>

                <p>
                    Start building your internship learning journey
                    by creating the first module. You can then add
                    practical tasks and activities inside it.
                </p>

                <button
                    type="button"
                    class="btn btn-primary"
                    onclick="openModal('createModuleModal')"
                >
                    <i class="bi bi-plus-lg"></i>
                    Create First Module
                </button>

            </div>

        @endif

    </div>

</div>


{{-- ============================================================
     CREATE MODULE MODAL
============================================================= --}}

<div
    class="modal"
    id="createModuleModal"
>

    <div class="modal-box">


        <div class="modal-header">

            <div class="modal-title-wrapper">

                <div class="modal-icon">
                    <i class="bi bi-plus-lg"></i>
                </div>

                <div>

                    <h3>
                        Create Learning Module
                    </h3>

                    <p>
                        Add a new stage to the internship
                    </p>

                </div>

            </div>


            <button
                type="button"
                class="close-modal"
                onclick="closeModal('createModuleModal')"
                aria-label="Close"
            >
                <i class="bi bi-x-lg"></i>
            </button>

        </div>


        <form
            method="POST"
            action="{{ route(
                'employer.internships.modules.store',
                $internship
            ) }}"
        >

            @csrf


            <div class="modal-body">


                {{-- TITLE --}}

                <div class="form-group">

                    <label>
                        Module Title
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="{{ old('title') }}"
                        placeholder="Example: Introduction to Laravel"
                        required
                    >

                </div>


                {{-- DESCRIPTION --}}

                <div class="form-group">

                    <label>
                        Description
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        placeholder="Explain what students will learn in this module..."
                    >{{ old('description') }}</textarea>

                    <div class="form-hint">
                        Give students a short overview of this learning stage.
                    </div>

                </div>


                {{-- LEARNING OUTCOMES --}}

                <div class="form-group">

                    <label>
                        Learning Outcomes
                    </label>

                    <textarea
                        name="learning_outcomes"
                        class="form-control"
                        placeholder="Understand Laravel routing&#10;Create REST APIs&#10;Work with MySQL"
                    >{{ old('learning_outcomes') }}</textarea>

                    <div class="form-hint">
                        Add the skills or knowledge students should gain.
                    </div>

                </div>


                {{-- DURATION --}}

                <div class="form-group">

                    <label>
                        Duration
                    </label>

                    <input
                        type="text"
                        name="duration"
                        class="form-control"
                        value="{{ old('duration') }}"
                        placeholder="Example: 2 Weeks"
                    >

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-outline"
                    onclick="closeModal('createModuleModal')"
                >
                    Cancel
                </button>


                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Create Module
                </button>

            </div>

        </form>

    </div>

</div>


{{-- ============================================================
     EDIT MODULE MODALS
============================================================= --}}

@foreach($modules as $module)

    <div
        class="modal"
        id="editModule{{ $module->id }}"
    >

        <div class="modal-box">


            <div class="modal-header">

                <div class="modal-title-wrapper">

                    <div class="modal-icon">
                        <i class="bi bi-pencil"></i>
                    </div>

                    <div>

                        <h3>
                            Edit Learning Module
                        </h3>

                        <p>
                            Update this module's information
                        </p>

                    </div>

                </div>


                <button
                    type="button"
                    class="close-modal"
                    onclick="closeModal('editModule{{ $module->id }}')"
                    aria-label="Close"
                >
                    <i class="bi bi-x-lg"></i>
                </button>

            </div>


            <form
                method="POST"
                action="{{ route(
                    'employer.internships.modules.update',
                    [$internship, $module]
                ) }}"
            >

                @csrf

                @method('PUT')


                <div class="modal-body">


                    {{-- TITLE --}}

                    <div class="form-group">

                        <label>

                            Module Title

                            <span class="required">
                                *
                            </span>

                        </label>


                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            value="{{ $module->title }}"
                            required
                        >

                    </div>


                    {{-- DESCRIPTION --}}

                    <div class="form-group">

                        <label>
                            Description
                        </label>


                        <textarea
                            name="description"
                            class="form-control"
                            placeholder="Explain what students will learn..."
                        >{{ $module->description }}</textarea>

                    </div>


                    {{-- LEARNING OUTCOMES --}}

                    <div class="form-group">

                        <label>
                            Learning Outcomes
                        </label>


                        <textarea
                            name="learning_outcomes"
                            class="form-control"
                            placeholder="Add the skills or knowledge students should gain..."
                        >{{ $module->learning_outcomes }}</textarea>

                    </div>


                    {{-- DURATION --}}

                    <div class="form-group">

                        <label>
                            Duration
                        </label>


                        <input
                            type="text"
                            name="duration"
                            class="form-control"
                            value="{{ $module->duration }}"
                            placeholder="Example: 2 Weeks"
                        >

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-outline"
                        onclick="closeModal('editModule{{ $module->id }}')"
                    >
                        Cancel
                    </button>


                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Save Changes
                    </button>

                </div>

            </form>

        </div>

    </div>

@endforeach


{{-- ============================================================
     JAVASCRIPT
============================================================= --}}

<script>

    function openModal(id) {

        const modal = document.getElementById(id);

        if (!modal) {
            return;
        }

        modal.classList.add('show');

        document.body.style.overflow = 'hidden';
    }


    function closeModal(id) {

        const modal = document.getElementById(id);

        if (!modal) {
            return;
        }

        modal.classList.remove('show');

        document.body.style.overflow = '';
    }


    function openEditModule(id) {

        openModal('editModule' + id);

    }


    /*
    |--------------------------------------------------------------------------
    | CLOSE WHEN CLICKING OUTSIDE
    |--------------------------------------------------------------------------
    */

    document.querySelectorAll('.modal').forEach(function(modal) {

        modal.addEventListener('click', function(event) {

            if (event.target === modal) {

                modal.classList.remove('show');

                document.body.style.overflow = '';

            }

        });

    });


    /*
    |--------------------------------------------------------------------------
    | ESCAPE KEY
    |--------------------------------------------------------------------------
    */

    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            document.querySelectorAll('.modal.show').forEach(function(modal) {

                modal.classList.remove('show');

            });

            document.body.style.overflow = '';

        }

    });

</script>

@endsection