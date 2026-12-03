@extends('layouts.app')

@section('title', $module->title . ' - Tasks')

@section('content')

<style>
    :root {
        --task-ink: #0f1729;
        --task-ink-soft: #2a3550;
        --task-muted: #6b7690;
        --task-faint: #9aa3b8;

        --task-primary: #2f5fe0;
        --task-primary-dark: #2249ba;
        --task-primary-light: #eef2ff;
        --task-primary-ring: rgba(47, 95, 224, .14);

        --task-border: #e6e9f2;
        --task-border-soft: #eef0f6;

        --task-bg: #f6f7fb;
        --task-card: #ffffff;

        --task-green: #0f9d63;
        --task-green-bg: #e9f9f1;
        --task-green-border: #cbeedd;

        --task-orange: #b9770e;
        --task-orange-bg: #fdf3e2;
        --task-orange-border: #f4e0b8;

        --task-red: #d6483f;
        --task-red-bg: #fdedec;
        --task-red-border: #f6d3d0;

        --task-purple: #6f4fd6;
        --task-purple-bg: #f1edfd;
        --task-purple-border: #e0d7fa;

        --task-radius: 16px;
        --task-radius-sm: 10px;

        --task-shadow-sm: 0 1px 2px rgba(15, 23, 41, .04);
        --task-shadow: 0 1px 2px rgba(15, 23, 41, .04), 0 10px 26px -14px rgba(15, 23, 41, .18);
        --task-shadow-hover: 0 1px 2px rgba(15, 23, 41, .05), 0 20px 40px -18px rgba(15, 23, 41, .24);
    }

    * {
        box-sizing: border-box;
    }

    .task-page {
        min-height: calc(100vh - 70px);
        background:
            radial-gradient(
                circle at 90% 0%,
                rgba(47, 95, 224, 0.06),
                transparent 30%
            ),
            var(--task-bg);
        padding: 36px 0 76px;
    }

    .task-container {
        width: min(1180px, calc(100% - 40px));
        margin: 0 auto;
    }

    /* =====================================================
       TOP HEADER
    ===================================================== */

    .task-header {
        position: relative;
        overflow: hidden;

        background: #ffffff;
        border: 1px solid var(--task-border);
        border-radius: 22px;
        padding: 28px 30px;
        margin-bottom: 26px;
        box-shadow: var(--task-shadow);
    }

    .task-header::before {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(47,95,224,.07), transparent 70%);
        right: -110px;
        top: -140px;
    }

    .breadcrumb {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
        font-size: 13px;
        color: var(--task-muted);
    }

    .breadcrumb a {
        color: var(--task-primary);
        text-decoration: none;
        font-weight: 700;
    }

    .breadcrumb a:hover {
        text-decoration: underline;
    }

    .breadcrumb-separator {
        color: var(--task-faint);
    }

    .breadcrumb-current {
        color: var(--task-ink-soft);
        font-weight: 600;
    }

    .header-main {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 30px;
    }

    .header-content {
        flex: 1;
        min-width: 0;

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

    .module-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 11px;
        border-radius: 999px;
        background: var(--task-primary-light);
        color: var(--task-primary);
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: .02em;
        margin-bottom: 11px;
    }

    .module-label-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--task-primary);
        box-shadow: 0 0 0 4px rgba(47,95,224,.12);
    }

    .task-header h1 {
        margin: 0 0 8px;
        color: var(--task-ink);
        font-size: 26px;
        line-height: 1.25;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .module-description {
        margin: 0;
        max-width: 760px;
        color: var(--task-muted);
        font-size: 13.5px;
        line-height: 1.7;
    }

    .header-stats {
        display: flex;
        gap: 10px;
        flex-shrink: 0;
    }

    .header-stat {
        min-width: 100px;
        padding: 13px 16px;
        border: 1px solid var(--task-border);
        border-radius: 13px;
        background: #fbfcfe;
        text-align: center;
    }

    .header-stat-number {
        display: block;
        color: var(--task-ink);
        font-size: 21px;
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -.3px;
    }

    .header-stat-label {
        display: block;
        margin-top: 4px;
        color: var(--task-muted);
        font-size: 11px;
        font-weight: 600;
    }

    /* =====================================================
       ALERT
    ===================================================== */

    .success-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        background: var(--task-green-bg);
        color: #0b7a4d;
        border: 1px solid var(--task-green-border);
        padding: 14px 16px;
        border-radius: 12px;
        margin-bottom: 22px;
        font-size: 13px;
        font-weight: 600;
    }

    .success-icon {
        width: 27px;
        height: 27px;
        border-radius: 50%;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
        color: var(--task-green);
    }

    /* =====================================================
       TOOLBAR
    ===================================================== */

    .tasks-section {
        margin-top: 4px;
    }

    .section-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 18px;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .section-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: var(--task-primary-light);
        color: var(--task-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .section-heading h2 {
        margin: 0;
        color: var(--task-ink);
        font-size: 19px;
        font-weight: 800;
        letter-spacing: -.2px;

        display: flex;
        align-items: center;
    }

    .section-heading p {
        margin: 3px 0 0;
        color: var(--task-muted);
        font-size: 12px;
    }

    .task-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 24px;
        height: 24px;
        padding: 0 7px;
        border-radius: 7px;
        background: var(--task-primary-light);
        color: var(--task-primary-dark);
        font-size: 11.5px;
        font-weight: 800;
        margin-left: 9px;
    }

    /* =====================================================
       BUTTONS
    ===================================================== */

    .btn {
        border: 1px solid transparent;
        border-radius: 10px;
        padding: 10px 15px;
        font-size: 12.5px;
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
        white-space: nowrap;
    }

    .btn i {
        font-size: 13px;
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
        color: var(--task-ink-soft);
        border-color: var(--task-border);
    }

    .btn-outline:hover {
        background: var(--task-bg);
        border-color: #d9deeb;
    }

    .btn-danger {
        background: #ffffff;
        color: var(--task-red);
        border-color: var(--task-red-border);
    }

    .btn-danger:hover {
        background: var(--task-red-bg);
    }

    /* =====================================================
       TASK LIST
    ===================================================== */

    .tasks {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .task-card {
        position: relative;
        background: var(--task-card);
        border: 1px solid var(--task-border);
        border-radius: var(--task-radius);
        overflow: hidden;
        box-shadow: var(--task-shadow-sm);
        transition:
            transform .18s ease,
            box-shadow .18s ease,
            border-color .18s ease;
    }

    .task-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: var(--task-primary);
    }

    .task-card:hover {
        border-color: #d9deeb;
        box-shadow: var(--task-shadow-hover);
        transform: translateY(-2px);
    }

    .task-card-inner {
        padding: 20px 21px 0 24px;
    }

    .task-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 20px;
    }

    .task-main {
        display: flex;
        gap: 14px;
        flex: 1;
        min-width: 0;
    }

    .task-number {
        width: 40px;
        height: 40px;
        min-width: 40px;
        border-radius: 11px;
        background: linear-gradient(150deg, #4b73e8, #2249ba);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
        box-shadow: 0 6px 14px -6px rgba(34, 73, 186, .5);
    }

    .task-content {
        min-width: 0;
        flex: 1;
    }

    .task-title-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 9px;
        margin-bottom: 6px;
    }

    .task-main h3 {
        margin: 0;
        color: var(--task-ink);
        font-size: 15.5px;
        line-height: 1.4;
        font-weight: 800;
        letter-spacing: -.1px;
    }

    .task-description {
        color: var(--task-muted);
        font-size: 13px;
        line-height: 1.65;
        max-width: 780px;
    }

    /* =====================================================
       TYPE BADGE
    ===================================================== */

    .type-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 999px;
        background: var(--task-bg);
        border: 1px solid var(--task-border);
        color: var(--task-ink-soft);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .3px;
        white-space: nowrap;
    }

    .type-badge i {
        font-size: 11px;
    }

    .type-badge.github {
        background: var(--task-bg);
        color: var(--task-ink-soft);
    }

    .type-badge.file {
        background: var(--task-primary-light);
        color: var(--task-primary-dark);
        border-color: #dbe4fb;
    }

    .type-badge.text {
        background: var(--task-purple-bg);
        color: var(--task-purple);
        border-color: var(--task-purple-border);
    }

    /* =====================================================
       STATS
    ===================================================== */

    .task-stats {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin: 18px 0 17px;
        padding-left: 54px;
    }

    .stat {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border: 1px solid var(--task-border);
        border-radius: 8px;
        background: #fbfcfe;
        color: var(--task-muted);
        font-size: 11.5px;
        font-weight: 600;
    }

    .stat strong {
        color: var(--task-ink);
        font-weight: 800;
    }

    .stat-icon {
        width: 17px;
        height: 17px;
        border-radius: 5px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 9.5px;
    }

    .stat-total .stat-icon {
        background: var(--task-primary-light);
        color: var(--task-primary);
    }

    .stat-completed .stat-icon {
        background: var(--task-green-bg);
        color: var(--task-green);
    }

    .stat-pending .stat-icon {
        background: var(--task-orange-bg);
        color: var(--task-orange);
    }

    /* =====================================================
       ACTION BAR
    ===================================================== */

    .task-actions {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 21px 14px 24px;
        border-top: 1px solid var(--task-border-soft);
        background: #fbfcfe;
    }

    .submission-info {
        color: var(--task-muted);
        font-size: 11.5px;
    }

    .submission-info strong {
        color: var(--task-ink);
    }

    .action-buttons {
        display: flex;
        align-items: center;
        gap: 7px;
        flex-wrap: wrap;
    }

    .action-buttons .btn {
        padding: 8px 12px;
        font-size: 11.5px;
    }

    /* =====================================================
       EMPTY STATE
    ===================================================== */

    .empty {
        background: #ffffff;
        border: 1px dashed #d9deeb;
        border-radius: var(--task-radius);
        padding: 70px 25px;
        text-align: center;
    }

    .empty-icon {
        width: 64px;
        height: 64px;
        margin: 0 auto 17px;
        border-radius: 17px;
        background: var(--task-primary-light);
        color: var(--task-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
    }

    .empty h3 {
        margin: 0 0 7px;
        color: var(--task-ink);
        font-size: 18px;
        font-weight: 800;
    }

    .empty p {
        max-width: 480px;
        margin: 0 auto 20px;
        color: var(--task-muted);
        font-size: 13px;
        line-height: 1.6;
    }

    /* =====================================================
       MODAL
    ===================================================== */

    .modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(13, 18, 33, .6);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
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
        overflow: hidden;
        box-shadow: 0 25px 70px rgba(15, 23, 41, .22);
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

    .modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 22px 24px;
        background: linear-gradient(135deg, #f7f9ff 0%, #eaf0ff 100%);
        border-bottom: 1px solid var(--task-border);
    }

    .modal-title-wrap {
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

    .modal-title-wrap h3 {
        margin: 0 0 3px;
        color: var(--task-ink);
        font-size: 16.5px;
        font-weight: 800;
        letter-spacing: -.2px;
    }

    .modal-title-wrap p {
        margin: 0;
        color: var(--task-muted);
        font-size: 11.5px;
    }

    .close {
        width: 34px;
        height: 34px;
        min-width: 34px;
        border: 0;
        background: rgba(255,255,255,.85);
        color: var(--task-muted);
        border-radius: 10px;
        cursor: pointer;
        font-size: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: .16s ease;
    }

    .close:hover {
        background: #fff;
        color: var(--task-ink);
        transform: scale(1.04);
    }

    .modal-body {
        padding: 23px 24px 8px;
    }

    .form-group {
        margin-bottom: 17px;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    label {
        display: block;
        margin-bottom: 7px;
        color: var(--task-ink-soft);
        font-size: 12px;
        font-weight: 700;
    }

    .required {
        color: var(--task-red);
    }

    .form-control {
        width: 100%;
        border: 1px solid var(--task-border);
        border-radius: var(--task-radius-sm);
        padding: 11px 12px;
        background: var(--task-bg);
        color: var(--task-ink);
        font-family: inherit;
        font-size: 13px;
        outline: none;
        transition: border-color .16s ease, box-shadow .16s ease, background .16s ease;
    }

    .form-control:hover {
        border-color: #d3d9e8;
    }

    .form-control::placeholder {
        color: var(--task-faint);
    }

    .form-control:focus {
        border-color: var(--task-primary);
        background: #fff;
        box-shadow: 0 0 0 3px var(--task-primary-ring);
    }

    textarea.form-control {
        min-height: 105px;
        resize: vertical;
        line-height: 1.55;
    }

    select.form-control {
        cursor: pointer;
        height: 42px;
    }

    .input-help {
        margin-top: 6px;
        color: var(--task-faint);
        font-size: 10.5px;
        line-height: 1.5;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 17px 24px;
        margin-top: 10px;
        border-top: 1px solid var(--task-border-soft);
        background: #fbfcfe;
    }

    /* =====================================================
       VALIDATION
    ===================================================== */

    .field-error {
        margin-top: 5px;
        color: var(--task-red);
        font-size: 11px;
    }

    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media (max-width: 850px) {

        .header-main {
            flex-direction: column;
        }

        .header-stats {
            width: 100%;
        }

        .header-stat {
            flex: 1;
        }
    }

    @media (max-width: 700px) {

        .task-page {
            padding-top: 22px;
        }

        .task-container {
            width: min(100% - 24px, 1180px);
        }

        .task-header {
            padding: 21px;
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

        .task-header h1 {
            font-size: 21px;
        }

        .section-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .section-toolbar .btn {
            width: 100%;
        }

        .task-top {
            flex-direction: column;
        }

        .type-badge {
            align-self: flex-start;
        }

        .task-stats {
            padding-left: 0;
            margin-top: 16px;
        }

        .task-card-inner {
            padding-left: 21px;
        }

        .task-actions {
            align-items: flex-start;
            flex-direction: column;
            padding-left: 21px;
        }

        .action-buttons {
            width: 100%;
        }

        .action-buttons .btn {
            flex: 1;
        }

        .submission-info {
            display: none;
        }

        .modal {
            padding: 12px;
        }

        .modal-box {
            border-radius: 16px;
        }

        .modal-head,
        .modal-body,
        .modal-footer {
            padding-left: 18px;
            padding-right: 18px;
        }
    }

    @media (max-width: 480px) {

        .header-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
        }

        .task-main {
            gap: 10px;
        }

        .task-number {
            width: 35px;
            height: 35px;
            min-width: 35px;
        }

        .task-card-inner {
            padding: 17px 17px 0 19px;
        }

        .task-actions {
            padding: 13px 17px 13px 19px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .action-buttons .btn {
            width: 100%;
            flex: none;
        }
    }
</style>


<div class="task-page">

    <div class="task-container">

        {{-- =====================================================
             HEADER
        ====================================================== --}}
        <div class="task-header">

            <div class="breadcrumb">

                <a href="{{ route('employer.internships.modules.index', $internship) }}">
                    Internship Modules
                </a>

                <span class="breadcrumb-separator">/</span>

                <span class="breadcrumb-current">
                    {{ $module->title }}
                </span>

            </div>


            <div class="header-main">

                <div class="header-content">

                    <div class="header-icon">
                        <i class="bi bi-check2-square"></i>
                    </div>

                    <div>

                        <div class="module-label">
                            <span class="module-label-dot"></span>
                            Learning Module
                        </div>

                        <h1>
                            {{ $module->title }}
                        </h1>

                        <p class="module-description">
                            {{ $module->description ?: 'Create and manage the practical tasks students need to complete as part of this learning module.' }}
                        </p>

                    </div>

                </div>


                <div class="header-stats">

                    <div class="header-stat">
                        <span class="header-stat-number">
                            {{ $tasks->count() }}
                        </span>

                        <span class="header-stat-label">
                            Total Tasks
                        </span>
                    </div>

                    <div class="header-stat">
                        <span class="header-stat-number">
                            {{ $tasks->sum('submissions_count') }}
                        </span>

                        <span class="header-stat-label">
                            Submissions
                        </span>
                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
             SUCCESS MESSAGE
        ====================================================== --}}
        @if(session('success'))

            <div class="success-alert">

                <div class="success-icon">
                    <i class="bi bi-check-lg"></i>
                </div>

                <div>
                    {{ session('success') }}
                </div>

            </div>

        @endif


        {{-- =====================================================
             TASK SECTION
        ====================================================== --}}
        <div class="tasks-section">

            <div class="section-toolbar">

                <div class="section-heading">

                    <div class="section-icon">
                        <i class="bi bi-list-check"></i>
                    </div>

                    <div>

                        <h2>
                            Module Tasks

                            <span class="task-count">
                                {{ $tasks->count() }}
                            </span>
                        </h2>

                        <p>
                            Define practical activities and track student submissions
                        </p>

                    </div>

                </div>


                <button
                    type="button"
                    class="btn btn-primary"
                    onclick="openModal('createTaskModal')"
                >
                    <i class="bi bi-plus-lg"></i>
                    Add New Task
                </button>

            </div>


            {{-- =================================================
                 TASKS
            ================================================== --}}
            @if($tasks->count())

                <div class="tasks">

                    @foreach($tasks as $index => $task)

                        @php

                            $submissionType = strtolower($task->submission_type ?? 'text');

                            $typeClass = match($submissionType) {
                                'github_link' => 'github',
                                'file_upload' => 'file',
                                default => 'text',
                            };

                            $typeLabel = match($submissionType) {
                                'github_link' => 'GitHub Link',
                                'file_upload' => 'File Upload',
                                default => 'Text Answer',
                            };

                            $typeIcon = match($submissionType) {
                                'github_link' => 'bi-github',
                                'file_upload' => 'bi-upload',
                                default => 'bi-fonts',
                            };

                        @endphp


                        <div class="task-card">

                            <div class="task-card-inner">

                                <div class="task-top">

                                    <div class="task-main">

                                        <div class="task-number">
                                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                        </div>


                                        <div class="task-content">

                                            <div class="task-title-row">

                                                <h3>
                                                    {{ $task->title }}
                                                </h3>

                                                <span class="type-badge {{ $typeClass }}">

                                                    <i class="bi {{ $typeIcon }}"></i>

                                                    {{ $typeLabel }}

                                                </span>

                                            </div>


                                            <div class="task-description">

                                                {{ $task->description ?: 'No description has been added for this task.' }}

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                {{-- =================================================
                                     STATISTICS
                                ================================================== --}}
                                <div class="task-stats">

                                    <span class="stat stat-total">

                                        <span class="stat-icon">
                                            <i class="bi bi-people-fill"></i>
                                        </span>

                                        Submissions:

                                        <strong>
                                            {{ $task->submissions_count }}
                                        </strong>

                                    </span>


                                    <span class="stat stat-completed">

                                        <span class="stat-icon">
                                            <i class="bi bi-check-lg"></i>
                                        </span>

                                        Completed:

                                        <strong>
                                            {{ $task->completed_submissions_count }}
                                        </strong>

                                    </span>


                                    <span class="stat stat-pending">

                                        <span class="stat-icon">
                                            <i class="bi bi-hourglass-split"></i>
                                        </span>

                                        Pending:

                                        <strong>
                                            {{ $task->pending_submissions_count }}
                                        </strong>

                                    </span>

                                </div>

                            </div>


                            {{-- =================================================
                                 ACTION BAR
                            ================================================== --}}
                            <div class="task-actions">

                                <div class="submission-info">

                                    @if($task->submissions_count > 0)

                                        <strong>
                                            {{ $task->submissions_count }}
                                        </strong>

                                        student
                                        {{ $task->submissions_count == 1 ? 'submission' : 'submissions' }}
                                        received

                                    @else

                                        No student submissions yet.

                                    @endif

                                </div>


                                <div class="action-buttons">

                                    <a
                                        href="{{ route('employer.internships.tasks.submissions.index', [$internship, $task]) }}"
                                        class="btn btn-primary"
                                    >
                                        <i class="bi bi-collection"></i>
                                        View Submissions
                                    </a>


                                    <button
                                        type="button"
                                        class="btn btn-outline"
                                        onclick="openEditTask({{ $task->id }})"
                                    >
                                        <i class="bi bi-pencil"></i>
                                        Edit
                                    </button>


                                    <form
                                        method="POST"
                                        action="{{ route('employer.internships.modules.tasks.destroy', [$internship, $module, $task]) }}"
                                        onsubmit="return confirm('Delete this task and all submissions?');"
                                        style="margin:0;"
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

                        </div>

                    @endforeach

                </div>

            @else

                {{-- =================================================
                     EMPTY STATE
                ================================================== --}}
                <div class="empty">

                    <div class="empty-icon">
                        <i class="bi bi-list-check"></i>
                    </div>

                    <h3>
                        No tasks created yet
                    </h3>

                    <p>
                        Add practical tasks to this module so students know exactly
                        what they need to learn, build and submit during the internship.
                    </p>

                    <button
                        type="button"
                        class="btn btn-primary"
                        onclick="openModal('createTaskModal')"
                    >
                        <i class="bi bi-plus-lg"></i>
                        Create First Task
                    </button>

                </div>

            @endif

        </div>

    </div>

</div>



{{-- =============================================================
     CREATE TASK MODAL
============================================================== --}}

<div class="modal" id="createTaskModal">

    <div class="modal-box">

        <div class="modal-head">

            <div class="modal-title-wrap">

                <div class="modal-icon">
                    <i class="bi bi-plus-lg"></i>
                </div>

                <div>

                    <h3>
                        Create New Task
                    </h3>

                    <p>
                        Add a practical activity for students to complete.
                    </p>

                </div>

            </div>


            <button
                type="button"
                class="close"
                onclick="closeModal('createTaskModal')"
            >
                <i class="bi bi-x-lg"></i>
            </button>

        </div>


        <form
            method="POST"
            action="{{ route('employer.internships.modules.tasks.store', [$internship, $module]) }}"
        >

            @csrf


            <div class="modal-body">

                {{-- Task Title --}}
                <div class="form-group">

                    <label>
                        Task Title
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        placeholder="Example: Create a Laravel REST API"
                        required
                    >

                </div>


                {{-- Description --}}
                <div class="form-group">

                    <label>
                        Description
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        placeholder="Describe what the student needs to accomplish..."
                    ></textarea>

                </div>


                {{-- Instructions --}}
                <div class="form-group">

                    <label>
                        Instructions
                    </label>

                    <textarea
                        name="instructions"
                        class="form-control"
                        placeholder="Give clear step-by-step instructions for the student..."
                    ></textarea>

                    <div class="input-help">
                        Clear instructions help students understand exactly what is expected.
                    </div>

                </div>


                {{-- Submission Type --}}
                <div class="form-group">

                    <label>
                        Submission Type
                        <span class="required">*</span>
                    </label>

                    <select
                        name="submission_type"
                        class="form-control"
                        required
                    >

                        <option value="text">
                            Text Answer
                        </option>

                        <option value="github_link">
                            GitHub Link
                        </option>

                        <option value="file_upload">
                            File Upload
                        </option>

                    </select>

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-outline"
                    onclick="closeModal('createTaskModal')"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Create Task
                </button>

            </div>

        </form>

    </div>

</div>



{{-- =============================================================
     EDIT TASK MODALS
============================================================== --}}

@foreach($tasks as $task)

    <div
        class="modal"
        id="editTask{{ $task->id }}"
    >

        <div class="modal-box">

            <div class="modal-head">

                <div class="modal-title-wrap">

                    <div class="modal-icon">
                        <i class="bi bi-pencil"></i>
                    </div>

                    <div>

                        <h3>
                            Edit Task
                        </h3>

                        <p>
                            Update the task details and submission requirements.
                        </p>

                    </div>

                </div>


                <button
                    type="button"
                    class="close"
                    onclick="closeModal('editTask{{ $task->id }}')"
                >
                    <i class="bi bi-x-lg"></i>
                </button>

            </div>


            <form
                method="POST"
                action="{{ route('employer.internships.modules.tasks.update', [$internship, $module, $task]) }}"
            >

                @csrf

                @method('PUT')


                <div class="modal-body">

                    {{-- Task Title --}}
                    <div class="form-group">

                        <label>
                            Task Title
                            <span class="required">*</span>
                        </label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            value="{{ $task->title }}"
                            required
                        >

                    </div>


                    {{-- Description --}}
                    <div class="form-group">

                        <label>
                            Description
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                        >{{ $task->description }}</textarea>

                    </div>


                    {{-- Instructions --}}
                    <div class="form-group">

                        <label>
                            Instructions
                        </label>

                        <textarea
                            name="instructions"
                            class="form-control"
                        >{{ $task->instructions }}</textarea>

                    </div>


                    {{-- Submission Type --}}
                    <div class="form-group">

                        <label>
                            Submission Type
                            <span class="required">*</span>
                        </label>

                        <select
                            name="submission_type"
                            class="form-control"
                            required
                        >

                            <option
                                value="text"
                                {{ $task->submission_type === 'text' ? 'selected' : '' }}
                            >
                                Text Answer
                            </option>

                            <option
                                value="github_link"
                                {{ $task->submission_type === 'github_link' ? 'selected' : '' }}
                            >
                                GitHub Link
                            </option>

                            <option
                                value="file_upload"
                                {{ $task->submission_type === 'file_upload' ? 'selected' : '' }}
                            >
                                File Upload
                            </option>

                        </select>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-outline"
                        onclick="closeModal('editTask{{ $task->id }}')"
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



<script>

    /* =========================================================
       MODAL FUNCTIONS
    ========================================================== */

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


    function openEditTask(id) {

        openModal('editTask' + id);

    }


    /* =========================================================
       CLOSE WHEN CLICKING OUTSIDE MODAL
    ========================================================== */

    document.addEventListener('click', function(event) {

        if (event.target.classList.contains('modal')) {

            event.target.classList.remove('show');

            document.body.style.overflow = '';

        }

    });


    /* =========================================================
       ESC KEY
    ========================================================== */

    document.addEventListener('keydown', function(event) {

        if (event.key === 'Escape') {

            const openModalElement =
                document.querySelector('.modal.show');

            if (openModalElement) {

                openModalElement.classList.remove('show');

                document.body.style.overflow = '';

            }

        }

    });

</script>

@endsection