{{-- resources/views/employers/projects/proposals/index.blade.php --}}
@extends('layouts.app')

@section('content')

    <style>
        /* ==========================================================
           DESIGN TOKENS
        ========================================================== */
        :root, .proposals-page {
            --primary: #2563eb;
            --primary-hover: #1d4ed8;
            --primary-soft: #eff6ff;
            --primary-ring: rgba(37, 99, 235, .14);

            --ink: #0f172a;
            --ink-2: #334155;
            --muted: #64748b;
            --subtle: #94a3b8;

            --line: #e2e8f0;
            --line-soft: #f1f5f9;
            --surface: #ffffff;
            --canvas: #f8fafc;

            --success: #059669;
            --success-soft: #ecfdf5;
            --warning: #b45309;
            --warning-soft: #fffbeb;
            --violet: #6d28d9;
            --violet-soft: #f5f3ff;
            --danger: #dc2626;
            --danger-soft: #fef2f2;

            --radius-sm: 8px;
            --radius: 12px;
            --radius-lg: 16px;
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, .05);
            --shadow-md: 0 4px 14px rgba(15, 23, 42, .06);
        }

        .proposals-page {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: var(--ink);
            background: var(--canvas);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .proposals-page *, .proposals-page *::before, .proposals-page *::after { box-sizing: border-box; }
        .proposals-page svg { flex-shrink: 0; }

        .container-x { max-width: 1280px; margin: 0 auto; padding-left: 56px; padding-right: 56px; }
        @media (max-width: 1023px) { .container-x { padding-left: 32px; padding-right: 32px; } }

        /* ==========================================================
           PAGE HEADER
        ========================================================== */
        .page-header { background: var(--surface); border-bottom: 1px solid var(--line); }
        .page-header-inner { padding-top: 24px; padding-bottom: 24px; }

        .breadcrumb { display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 13px; color: var(--muted); margin-bottom: 14px; }
        .breadcrumb a { color: var(--muted); font-weight: 500; transition: color .15s; text-decoration: none; }
        .breadcrumb a:hover { color: var(--primary); }
        .breadcrumb .sep { color: #cbd5e1; }
        .breadcrumb .current { color: var(--ink-2); font-weight: 600; }

        .header-row { display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; gap: 18px; }
        .header-actions { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; }
        .page-title { font-size: 24px; line-height: 1.3; font-weight: 700; letter-spacing: -.02em; color: var(--ink); margin: 0; }
        .page-subtitle { font-size: 13.5px; color: var(--muted); margin-top: 4px; }

        .chip-row { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-top: 14px; }
        .chip { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 600; background: var(--line-soft); color: var(--ink-2); border: 1px solid var(--line); }
        .chip.chip-blue { background: var(--primary-soft); color: var(--primary); border-color: #dbeafe; }
        .chip.chip-green { background: var(--success-soft); color: var(--success); border-color: #d1fae5; }

        /* ==========================================================
           BUTTONS
        ========================================================== */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; height: 36px; padding: 0 14px; border-radius: var(--radius-sm); font-size: 13px; font-weight: 600; line-height: 1; border: 1px solid var(--line); background: var(--surface); color: var(--ink-2); cursor: pointer; text-decoration: none; transition: all .15s ease; white-space: nowrap; box-shadow: var(--shadow-sm); }
        .btn svg { width: 15px; height: 15px; }
        .btn:hover { border-color: #cbd5e1; background: var(--canvas); color: var(--ink); }
        .btn:focus-visible { outline: none; box-shadow: 0 0 0 3px var(--primary-ring); border-color: var(--primary); }
        .btn:disabled { opacity: .6; cursor: not-allowed; }

        .btn-primary { background: var(--primary); border-color: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-hover); border-color: var(--primary-hover); color: #fff; }

        .btn-outline-danger { color: var(--danger); }
        .btn-outline-danger:hover { background: var(--danger-soft); border-color: #fecaca; color: var(--danger); }

        .btn-static { cursor: default; box-shadow: none; }
        .btn-static.is-success { background: var(--success-soft); border-color: #a7f3d0; color: var(--success); }
        .btn-static.is-success:hover { background: var(--success-soft); }
        .btn-static.is-danger { background: var(--danger-soft); border-color: #fecaca; color: var(--danger); }
        .btn-static.is-danger:hover { background: var(--danger-soft); }

        /* ==========================================================
           ALERTS
        ========================================================== */
        .alert { display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: var(--radius); font-size: 13.5px; font-weight: 500; margin-bottom: 16px; border: 1px solid; }
        .alert svg { width: 16px; height: 16px; }
        .alert-success { background: var(--success-soft); border-color: #a7f3d0; color: #047857; }
        .alert-error { background: var(--danger-soft); border-color: #fecaca; color: #b91c1c; }

        /* ==========================================================
           LAYOUT
        ========================================================== */
        .page-body { padding-top: 28px; padding-bottom: 48px; }
        .layout-grid { display: grid; grid-template-columns: minmax(0, 1fr) 300px; gap: 24px; align-items: start; }
        .sidebar { position: sticky; top: 24px; display: flex; flex-direction: column; gap: 16px; }

        /* ==========================================================
           STAT CARDS
        ========================================================== */
        .stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 20px; }
        .stat-card { display: flex; align-items: center; gap: 12px; background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius); padding: 14px 16px; box-shadow: var(--shadow-sm); }
        .stat-icon { width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; }
        .stat-icon svg { width: 18px; height: 18px; }
        .stat-icon.i-blue { background: var(--primary-soft); color: var(--primary); }
        .stat-icon.i-amber { background: var(--warning-soft); color: var(--warning); }
        .stat-icon.i-violet { background: var(--violet-soft); color: var(--violet); }
        .stat-icon.i-green { background: var(--success-soft); color: var(--success); }
        .stat-label { font-size: 12px; font-weight: 500; color: var(--muted); margin: 0; }
        .stat-value { font-size: 22px; font-weight: 700; color: var(--ink); line-height: 1.2; margin: 2px 0 0; letter-spacing: -.02em; }

        /* ==========================================================
           TABS
        ========================================================== */
        .type-tabs { display: flex; justify-content: center; gap: 4px; border-bottom: 1px solid var(--line); margin-bottom: 20px; overflow-x: auto; scrollbar-width: none; }
        .type-tabs::-webkit-scrollbar { display: none; }
        .type-tab { position: relative; display: inline-flex; align-items: center; gap: 8px; padding: 12px 16px; font-size: 13.5px; font-weight: 600; color: var(--muted); white-space: nowrap; text-decoration: none; transition: color .15s; }
        .type-tab::after { content: ""; position: absolute; left: 0; right: 0; bottom: -1px; height: 2px; background: transparent; border-radius: 2px 2px 0 0; transition: background .15s; }
        .type-tab:hover { color: var(--ink); }
        .type-tab .tab-count { min-width: 22px; padding: 1px 7px; border-radius: 999px; background: var(--line-soft); color: var(--muted); font-size: 11px; font-weight: 700; text-align: center; }
        .type-tab.active { color: var(--primary); }
        .type-tab.active::after { background: var(--primary); }
        .type-tab.active .tab-count { background: var(--primary-soft); color: var(--primary); }

        /* ==========================================================
           FILTER BAR
        ========================================================== */
        .filter-bar { display: flex; flex-wrap: wrap; gap: 10px; padding: 12px; margin-bottom: 20px; background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius); box-shadow: var(--shadow-sm); }
        .field { height: 38px; border: 1px solid var(--line); border-radius: var(--radius-sm); padding: 0 12px; font-size: 13px; color: var(--ink); background: var(--surface); transition: border-color .15s, box-shadow .15s; }
        .field:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-ring); }
        .search-wrap { position: relative; flex: 1; min-width: 220px; }
        .search-wrap svg { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); width: 15px; height: 15px; color: var(--subtle); pointer-events: none; }
        .search-wrap .field { width: 100%; padding-left: 36px; }
        .filter-bar .btn { height: 38px; }

        /* ==========================================================
           PROPOSAL CARD
        ========================================================== */
        .proposal-card { position: relative; z-index: 1; background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius-lg); margin-bottom: 14px; box-shadow: var(--shadow-sm); transition: box-shadow .18s ease, border-color .18s ease; }
        .proposal-card::before { content: ""; position: absolute; left: 0; top: 18px; bottom: 18px; width: 3px; border-radius: 0 3px 3px 0; background: transparent; }
        .proposal-card.sc-pending::before { background: #f59e0b; }
        .proposal-card.sc-shortlisted::before { background: #8b5cf6; }
        .proposal-card.sc-accepted::before { background: #10b981; }
        .proposal-card.sc-rejected::before { background: #ef4444; }
        .proposal-card.sc-withdrawn::before { background: #94a3b8; }
        .proposal-card:hover { border-color: #cbd5e1; box-shadow: var(--shadow-md); }
        .proposal-card.menu-active { z-index: 50; }

        .proposal-body { display: flex; align-items: flex-start; gap: 16px; padding: 20px 22px; }

        .proposal-avatar { width: 48px; height: 48px; min-width: 48px; border-radius: 12px; overflow: hidden; background: var(--primary-soft); border: 1px solid #dbeafe; display: flex; align-items: center; justify-content: center; color: var(--primary); font-weight: 700; font-size: 17px; }
        .proposal-avatar img { width: 100%; height: 100%; object-fit: cover; }

        .proposal-main { flex: 1; min-width: 0; }
        .proposal-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .proposal-name-row { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
        .proposal-name { font-size: 16px; font-weight: 700; color: var(--ink); letter-spacing: -.01em; line-height: 1.35; margin: 0; }
        .verified-dot { display: inline-flex; align-items: center; justify-content: center; width: 16px; height: 16px; border-radius: 50%; background: var(--primary); color: #fff; }
        .verified-dot svg { width: 10px; height: 10px; }
        .proposal-role { font-size: 13px; color: var(--muted); line-height: 1.5; margin: 2px 0 0; }
        .proposal-head-right { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

        .type-pill { display: inline-block; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 600; }
        .type-pill.t-freelancer { background: var(--primary-soft); color: var(--primary); }
        .type-pill.t-employee { background: #fff7ed; color: #c2410c; }
        .type-pill.t-student { background: var(--success-soft); color: #047857; }

        /* STATUS */
        .status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; font-size: 12px; line-height: 1.3; font-weight: 600; white-space: nowrap; }
        .status-badge::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
        .st-pending { background: var(--warning-soft); color: var(--warning); }
        .st-shortlisted { background: var(--violet-soft); color: var(--violet); }
        .st-accepted { background: var(--success-soft); color: var(--success); }
        .st-rejected { background: var(--danger-soft); color: var(--danger); }
        .st-withdrawn { background: var(--line-soft); color: var(--muted); }

        /* META */
        .proposal-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 18px; margin-top: 12px; }
        .meta-item { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: var(--muted); line-height: 1.5; }
        .meta-item svg { width: 14px; height: 14px; color: var(--subtle); }
        .meta-bid { padding: 3px 10px; border-radius: 6px; background: var(--success-soft); color: var(--success); font-weight: 700; font-size: 13.5px; }

        /* COVER LETTER */
        .proposal-letter { margin-top: 14px; padding: 12px 14px; background: var(--canvas); border: 1px solid var(--line-soft); border-left: 3px solid #cbd5e1; border-radius: 0 var(--radius-sm) var(--radius-sm) 0; font-size: 13.5px; line-height: 1.7; color: var(--ink-2); max-height: 140px; overflow-y: auto; white-space: pre-line; scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent; }
        .proposal-letter::-webkit-scrollbar { width: 6px; }
        .proposal-letter::-webkit-scrollbar-track { background: transparent; }
        .proposal-letter::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }
        .proposal-letter::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

        /* SKILLS */
        .proposal-skills { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 14px; }
        .skill-pill { display: inline-block; padding: 3px 10px; border-radius: 6px; font-size: 12px; font-weight: 500; background: var(--line-soft); color: var(--ink-2); border: 1px solid var(--line); }

        /* ACTIONS */
        .proposal-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; padding: 14px 22px; border-top: 1px solid var(--line-soft); background: #fcfdfe; border-radius: 0 0 var(--radius-lg) var(--radius-lg); }
        .proposal-actions form { display: inline-flex; margin: 0; }
        .contract-note { font-size: 12px; color: var(--subtle); }
        .contract-cancelled { width: 100%; padding: 10px 14px; border-radius: var(--radius-sm); background: var(--danger-soft); border: 1px solid #fecaca; color: #b91c1c; font-size: 12.5px; line-height: 1.5; }

        /* 3 DOT MENU */
        .proposal-menu { position: relative; z-index: 60; }
        .proposal-menu > summary { width: 32px; height: 32px; list-style: none; border: 1px solid var(--line); border-radius: var(--radius-sm); color: var(--muted); background: var(--surface); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all .15s ease; }
        .proposal-menu > summary::-webkit-details-marker { display: none; }
        .proposal-menu > summary::marker { display: none; }
        .proposal-menu > summary:hover { color: var(--ink); background: var(--canvas); border-color: #cbd5e1; }
        .proposal-menu[open] > summary { color: var(--primary); border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-ring); }
        .proposal-menu-panel { position: absolute; right: 0; top: 100%; z-index: 100; min-width: 180px; margin-top: 6px; padding: 5px; background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius); box-shadow: 0 12px 32px rgba(15, 23, 42, .12); animation: menuIn .14s ease-out; transform-origin: top right; }
        @keyframes menuIn { from { opacity: 0; transform: scale(.97) translateY(-4px); } to { opacity: 1; transform: none; } }
        .proposal-menu-panel a { display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-radius: 6px; font-size: 13px; font-weight: 500; color: var(--ink-2); text-decoration: none; transition: background .14s, color .14s; }
        .proposal-menu-panel a:hover { background: var(--primary-soft); color: var(--primary); }

        /* ==========================================================
           SIDEBAR
        ========================================================== */
        .side-card { background: var(--surface); border: 1px solid var(--line); border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); padding: 18px 20px; }
        .side-card-title { font-size: 14px; font-weight: 700; color: var(--ink); margin: 0 0 8px; }
        .side-row { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; padding: 10px 0; border-bottom: 1px solid var(--line-soft); font-size: 13px; }
        .side-row:last-child { border-bottom: 0; padding-bottom: 0; }
        .side-row-label { color: var(--muted); font-weight: 500; }
        .side-row-value { color: var(--ink); font-weight: 600; text-align: right; word-break: break-word; }
        .side-row-value.is-green { color: var(--success); }

        .tips-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 10px; }
        .tips-list li { display: flex; align-items: flex-start; gap: 10px; font-size: 13px; color: var(--ink-2); line-height: 1.5; }
        .tips-list svg { width: 16px; height: 16px; margin-top: 2px; color: var(--success); }

        .cta-card { background: var(--primary-soft); border: 1px solid #dbeafe; border-radius: var(--radius-lg); padding: 18px 20px; }
        .cta-card h3 { font-size: 14px; font-weight: 700; color: var(--ink); margin: 0 0 6px; }
        .cta-card p { font-size: 13px; color: var(--ink-2); line-height: 1.6; margin: 0 0 14px; }

        /* ==========================================================
           EMPTY STATE
        ========================================================== */
        .empty-state { background: var(--surface); border: 1px dashed #cbd5e1; border-radius: var(--radius-lg); padding: 56px 24px; text-align: center; }
        .empty-icon { width: 56px; height: 56px; margin: 0 auto 16px; border-radius: 50%; background: var(--primary-soft); color: var(--primary); display: flex; align-items: center; justify-content: center; }
        .empty-icon svg { width: 24px; height: 24px; }
        .empty-state h3 { font-size: 17px; font-weight: 700; color: var(--ink); margin: 0 0 6px; }
        .empty-state p { font-size: 13.5px; color: var(--muted); margin: 0 auto 20px; max-width: 380px; line-height: 1.6; }

        /* ==========================================================
           PAGINATION
        ========================================================== */
        .pagination-wrap { margin-top: 20px; font-size: 13px; }

        /* ==========================================================
           CONTRACT MODAL
        ========================================================== */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(15, 23, 42, .65);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal-card {
            background: #ffffff !important;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, .35), 0 0 0 1px rgba(15, 23, 42, .06);
            overflow: hidden;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, sans-serif;
            color: #0f172a;
            position: relative;
            z-index: 10000;
        }
        .modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 20px 24px;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
        }
        .modal-title {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }
        .modal-close {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            line-height: 1;
            color: #64748b;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            transition: all .15s;
        }
        .modal-close:hover {
            background: #e2e8f0;
            color: #0f172a;
        }
        .modal-desc {
            font-size: 13.5px;
            color: #475569;
            line-height: 1.6;
            padding: 16px 24px 0;
            margin: 0;
            background: #ffffff;
        }
        .modal-desc strong {
            color: #0f172a;
            font-weight: 600;
        }
        .modal-form {
            padding: 16px 24px 24px;
            background: #ffffff;
        }
        .modal-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .modal-input {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13.5px;
            color: #0f172a;
            background: #ffffff !important;
            margin-bottom: 16px;
            transition: border-color .15s, box-shadow .15s;
            font-family: inherit;
            box-sizing: border-box;
        }
        .modal-input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .18);
        }
        .modal-error {
            color: #dc2626;
            font-size: 12.5px;
            margin: -10px 0 14px;
        }
        .modal-foot {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 10px;
            border-top: 1px solid #f1f5f9;
            margin-top: 8px;
        }

        /* ==========================================================
           RESPONSIVE
        ========================================================== */
        @media (max-width: 1023px) {
            .layout-grid { grid-template-columns: minmax(0, 1fr); }
            .sidebar { position: static; }
        }
        @media (max-width: 767px) {
            .container-x { padding-left: 18px; padding-right: 18px; }
            .page-title { font-size: 20px; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .proposal-body { padding: 16px; gap: 12px; }
            .proposal-avatar { width: 42px; height: 42px; min-width: 42px; border-radius: 10px; font-size: 15px; }
            .proposal-head { flex-direction: column; gap: 10px; }
            .proposal-head-right { width: 100%; justify-content: space-between; }
            .proposal-actions { padding: 12px 16px; }
            .proposal-actions .btn { flex: 1; }
            .proposal-actions form { flex: 1; }
            .proposal-actions form .btn { width: 100%; }
        }
        @media (max-width: 479px) {
            .stat-card { padding: 12px; gap: 10px; }
            .stat-icon { width: 34px; height: 34px; }
        }
    </style>

    @php
        // Labels used by the tabs, the cards and the empty state
        $tabLabels = ['freelancer' => 'Freelancers', 'employee' => 'Employees', 'student' => 'Students'];
        $typeNames = ['freelancer' => 'Freelancer', 'employee' => 'Employee', 'student' => 'Student'];
        $bidWord   = $type === 'freelancer' ? 'Bid' : 'Application';
        $hasFilter = request()->hasAny(['search', 'status', 'sort']);
        $clearUrl  = route('employer.projects.proposals.index', ['project' => $project, 'type' => $type]);
    @endphp

    <div class="proposals-page">

        {{-- ======================= PAGE HEADER ======================= --}}
        <div class="page-header">
            <div class="container-x page-header-inner">

                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('employer.projects.index') }}">Projects</a>
                    <span class="sep">/</span>
                    <span class="current">Proposals</span>
                </nav>

                <div class="header-row">
                    <div class="min-w-0">
                        <h1 class="page-title">{{ $project->title }}</h1>
                        <p class="page-subtitle">Review, shortlist and hire from the proposals received for this project.</p>

                        <div class="chip-row">
                            <span class="chip chip-blue">
                                {{ collect((array) $project->visibility)->map(fn($v) => ucfirst($v))->implode(' / ') }}
                            </span>
                            <span class="chip">{{ ucfirst($project->project_type) }}</span>
                            @if (!empty($project->budget))
                                <span class="chip chip-green">Budget: {{ $project->budget }}</span>
                            @endif
                            @if (!empty($project->duration))
                                <span class="chip">{{ $project->duration }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="header-actions">
                        <a href="{{ route('employer.projects.show', $project) }}" class="btn">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                            View Project
                        </a>
                        <a href="{{ route('employer.projects.edit', $project) }}" class="btn btn-primary">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 20h9"></path>
                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                            </svg>
                            Edit Project
                        </a>
                    </div>
                </div>
            </div>
        </div>


        {{-- ======================= MAIN CONTENT ======================= --}}
        <div class="container-x page-body">

            @if (session('success'))
                <div class="alert alert-success">
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path stroke-linecap="round" d="M12 8v5M12 16h.01"></path>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path stroke-linecap="round" d="M12 8v5M12 16h.01"></path>
                    </svg>
                    {{ $errors->first() }}
                </div>
            @endif


            <div class="layout-grid">

                {{-- ======================= PROPOSAL LIST ======================= --}}
                <section style="min-width:0;">

                    {{-- AUDIENCE TABS --}}
                    <div class="type-tabs">
                        @foreach ($audiences as $tab)
                            <a href="{{ route('employer.projects.proposals.index', ['project' => $project, 'type' => $tab]) }}"
                                class="type-tab {{ $type === $tab ? 'active' : '' }}">
                                {{ $tabLabels[$tab] }}
                                <span class="tab-count">{{ $tabCounts[$tab] ?? 0 }}</span>
                            </a>
                        @endforeach
                    </div>


                    {{-- STAT CARDS (for the active tab) --}}
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon i-blue">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="stat-label">Total</p>
                                <p class="stat-value">{{ $counts['all'] ?? 0 }}</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon i-amber">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M12 7v5l3 2"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="stat-label">Pending</p>
                                <p class="stat-value">{{ $counts['pending'] ?? 0 }}</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon i-violet">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m12 2 3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="stat-label">Shortlisted</p>
                                <p class="stat-value">{{ $counts['shortlisted'] ?? 0 }}</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon i-green">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <path d="m22 4-10 10-3-3"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="stat-label">Accepted</p>
                                <p class="stat-value">{{ $counts['accepted'] ?? 0 }}</p>
                            </div>
                        </div>
                    </div>


                    {{-- FILTER BAR --}}
                    <form method="GET" class="filter-bar">

                        {{-- keep the active tab when filtering --}}
                        <input type="hidden" name="type" value="{{ $type }}">

                        <div class="search-wrap">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg>
                            <input type="text" name="search" class="field" value="{{ request('search') }}"
                                placeholder="Search by name or email...">
                        </div>

                        <select name="status" class="field">
                            <option value="">All Statuses</option>
                            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                            <option value="shortlisted" @selected(request('status') === 'shortlisted')>Shortlisted</option>
                            <option value="accepted" @selected(request('status') === 'accepted')>Accepted</option>
                            <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                            <option value="withdrawn" @selected(request('status') === 'withdrawn')>Withdrawn</option>
                        </select>

                        <select name="sort" class="field">
                            <option value="">Newest First</option>
                            <option value="oldest" @selected(request('sort') === 'oldest')>Oldest First</option>
                            @if ($type === 'freelancer')
                                <option value="bid_low" @selected(request('sort') === 'bid_low')>Lowest Bid</option>
                                <option value="bid_high" @selected(request('sort') === 'bid_high')>Highest Bid</option>
                            @endif
                        </select>

                        <button type="submit" class="btn btn-primary">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"></path>
                            </svg>
                            Filter
                        </button>

                        @if ($hasFilter)
                            <a href="{{ $clearUrl }}" class="btn">Clear</a>
                        @endif
                    </form>


                    {{-- ======================= PROPOSAL CARDS ======================= --}}
                    @forelse ($applications as $application)
                        @php
                            $status = strtolower($application->status ?? 'pending');

                            $statusClass = match ($status) {
                                'pending' => 'st-pending',
                                'shortlisted' => 'st-shortlisted',
                                'accepted' => 'st-accepted',
                                'rejected' => 'st-rejected',
                                'withdrawn' => 'st-withdrawn',
                                default => 'st-pending',
                            };

                            $isAccepted = $status === 'accepted';

                            // ---- Normalise the three different models into one set of variables ----
                            $name = 'Applicant';
                            $email = $phone = $avatar = $role = $company = null;
                            $letter = $application->cover_letter ?? null;
                            $delivery = null;
                            $bid = null;
                            $resume = $github = $linkedin = $portfolio = null;
                            $skills = collect();

                            if ($type === 'employee') {
                                $employee = $application->employee;
                                $user = $employee?->user;

                                $name = $user?->name ?? 'Employee';
                                $email = $user?->email;
                                $phone = $user?->phone;
                                $avatar = $employee?->profile_photo;
                                $role = $employee?->designation ?? 'Employee';
                                $company = $employee?->company_name;
                                $delivery = $application->availability ?? null;
                                $resume = $application->resume_path ?? ($employee?->resume ?? null);
                                $github = $application->github ?? null;
                                $linkedin = $application->linkedin ?? ($employee?->linkedin ?? null);
                                $portfolio = $application->portfolio_path ?? null;

                                if (!empty($employee?->skills)) {
                                    $skills = is_array($employee->skills)
                                        ? collect($employee->skills)
                                        : collect(explode(',', $employee->skills));
                                }
                            } elseif ($type === 'freelancer') {
                                $f = $application->freelancer;

                                // Adjust these column names to match freelancer_registrations
                                $name = $f?->user?->name ?? ($f?->name ?? ($f?->full_name ?? 'Freelancer'));
                                $email = $f?->user?->email ?? ($f?->email ?? null);
                                $phone = $f?->user?->phone ?? ($f?->phone ?? ($f?->mobile ?? null));
                                $avatar = $f?->profile_photo ?? ($f?->photo ?? null);
                                $role = $f?->specialization ?? ($f?->title ?? ($f?->designation ?? 'Freelancer'));
                                $bid = $application->bid_amount;
                                $delivery = $application->estimated_days;
                                $letter = $application->cover_letter ?: ($application->comments ?? null);
                                $resume = $f?->resume ?? null;
                                $github = $f?->github ?? null;
                                $linkedin = $f?->linkedin ?? null;
                                $portfolio = $f?->portfolio_link ?? null;

                                if (!empty($f?->skills ?? null)) {
                                    $skills = is_array($f->skills) ? collect($f->skills) : collect(explode(',', $f->skills));
                                }
                            } else {
                                // student
                                $u = $application->user;

                                $name = $u?->name ?? 'Student';
                                $email = $u?->email;
                                $phone = $u?->phone ?? null;
                                $role = 'Student';
                                $delivery = $application->availability;
                                $resume = $application->resume;
                                $github = $application->github;
                                $linkedin = $application->linkedin;
                            }
                        @endphp

                        <article class="proposal-card sc-{{ $status }}">
                            <div class="proposal-body">

                                {{-- AVATAR --}}
                                <div class="proposal-avatar">
                                    @if ($avatar)
                                        <img src="{{ tln_media_url($avatar) }}" alt="{{ $name }}">
                                    @else
                                        {{ strtoupper(substr($name, 0, 1)) }}
                                    @endif
                                </div>

                                <div class="proposal-main">

                                    {{-- HEADER --}}
                                    <div class="proposal-head">
                                        <div>
                                            <div class="proposal-name-row">
                                                <h3 class="proposal-name">{{ $name }}</h3>
                                                <span class="verified-dot" title="Verified">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="m5 12 4 4L19 6"></path>
                                                    </svg>
                                                </span>
                                                <span class="type-pill t-{{ $type }}">{{ $typeNames[$type] }}</span>
                                            </div>

                                            <p class="proposal-role">
                                                {{ $role }}
                                                @if ($company)
                                                    <span style="color:#94a3b8;"> ¡¤ {{ $company }}</span>
                                                @endif
                                            </p>
                                        </div>

                                        <div class="proposal-head-right">
                                            <span class="status-badge {{ $statusClass }}">{{ ucfirst($status) }}</span>

                                            @if ($resume || $portfolio || $github || $linkedin)
                                                <details class="proposal-menu">
                                                    <summary aria-label="More options">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="2">
                                                            <circle cx="12" cy="5" r="1"></circle>
                                                            <circle cx="12" cy="12" r="1"></circle>
                                                            <circle cx="12" cy="19" r="1"></circle>
                                                        </svg>
                                                    </summary>

                                                    <div class="proposal-menu-panel">
                                                        @if ($resume)
                                                            <a href="{{ asset('storage/' . $resume) }}" target="_blank">View Resume</a>
                                                        @endif
                                                        @if ($portfolio)
                                                            <a href="{{ $portfolio }}" target="_blank">View Portfolio</a>
                                                        @endif
                                                        @if ($github)
                                                            <a href="{{ $github }}" target="_blank">GitHub</a>
                                                        @endif
                                                        @if ($linkedin)
                                                            <a href="{{ $linkedin }}" target="_blank">LinkedIn</a>
                                                        @endif
                                                    </div>
                                                </details>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- META --}}
                                    <div class="proposal-meta">

                                        @if ($bid !== null)
                                            <span class="meta-bid">6´4{{ number_format((float) $bid, 2) }}</span>
                                        @endif

                                        @if ($delivery)
                                            <span class="meta-item">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="9"></circle>
                                                    <path d="M12 7v5l3 2"></path>
                                                </svg>
                                                {{ $type === 'freelancer' ? $delivery : ucwords(str_replace('_', ' ', $delivery)) }}
                                            </span>
                                        @endif

                                        <span class="meta-item">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                                                <path d="M16 2v4M8 2v4M3 10h18"></path>
                                            </svg>
                                            Applied {{ optional($application->created_at)->diffForHumans() }}
                                        </span>

                                        @if ($email)
                                            <span class="meta-item">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2Z"></path>
                                                    <path d="m22 6-10 7L2 6"></path>
                                                </svg>
                                                {{ $email }}
                                            </span>
                                        @endif

                                        @if ($phone)
                                            <span class="meta-item">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92Z"></path>
                                                </svg>
                                                {{ $phone }}
                                            </span>
                                        @endif
                                    </div>

                                    {{-- COVER LETTER --}}
                                    @if ($letter)
                                        <div class="proposal-letter">{{ $letter }}</div>
                                    @endif

                                    {{-- SKILLS --}}
                                    @if ($skills->isNotEmpty())
                                        <div class="proposal-skills">
                                            @foreach ($skills as $skill)
                                                @if (trim($skill))
                                                    <span class="skill-pill">{{ trim($skill) }}</span>
                                                @endif
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>


                            {{-- ACTIONS --}}
                            <div class="proposal-actions">

                                @if ($resume)
                                    <a href="{{ asset('storage/' . $resume) }}" target="_blank" class="btn">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <path d="M14 2v6h6"></path>
                                            <path d="M8 13h8M8 17h5"></path>
                                        </svg>
                                        View Resume
                                    </a>
                                @endif

                                @if ($type === 'student')
                                    @if ($github)
                                        <a href="{{ $github }}" target="_blank" class="btn">GitHub</a>
                                    @endif
                                    @if ($linkedin)
                                        <a href="{{ $linkedin }}" target="_blank" class="btn">LinkedIn</a>
                                    @endif
                                @endif


                                {{-- PENDING --}}
                                @if ($status === 'pending')

                                    @php
                                        // Employee uses its own routes; freelancer & student use the shared "decide" route
                                        $acceptUrl = $type === 'employee'
                                            ? route('employer.projects.proposals.accept', ['project' => $project->id, 'application' => $application->id])
                                            : route('employer.projects.proposals.decide', ['project' => $project->id, 'type' => $type, 'id' => $application->id, 'action' => 'accept']);

                                        $rejectUrl = $type === 'employee'
                                            ? route('employer.projects.proposals.reject', ['project' => $project->id, 'application' => $application->id])
                                            : route('employer.projects.proposals.decide', ['project' => $project->id, 'type' => $type, 'id' => $application->id, 'action' => 'reject']);
                                    @endphp

                                    <form method="POST" action="{{ $acceptUrl }}">
                                        @csrf
                                        <button type="submit" class="btn btn-primary"
                                            onclick="return confirm('Are you sure you want to accept this {{ strtolower($bidWord) }}?')">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m5 12 4 4L19 6"></path>
                                            </svg>
                                            Accept {{ $bidWord }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ $rejectUrl }}">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger"
                                            onclick="return confirm('Are you sure you want to reject this {{ strtolower($bidWord) }}?')">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M6 6l12 12"></path>
                                                <path d="M18 6 6 18"></path>
                                            </svg>
                                            Reject {{ $bidWord }}
                                        </button>
                                    </form>

                                {{-- ACCEPTED --}}
                                @elseif ($status === 'accepted')

                                    <span class="btn btn-static is-success">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m5 12 4 4L19 6"></path>
                                        </svg>
                                        Accepted
                                    </span>

                                    {{-- Freelancer contract flow --}}
                                    @if ($type === 'freelancer')
                                        @php
                                            $hasContract = !empty($application->contract_document);
                                            $isSigned = !empty($application->signed_contract_document);
                                            $sendUrl = route('employer.projects.proposals.send-freelancer-contract', ['project' => $project->id, 'application' => $application->id]);
                                        @endphp

                                        {{-- Display Send Contract button beside Accepted status only if contract_document is empty --}}
                                        @if (!$hasContract)
                                            <button type="button" class="btn" data-contract-open
                                                data-action="{{ $sendUrl }}"
                                                data-name="{{ $name }}">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                    <path d="M14 2v6h6"></path>
                                                </svg>
                                                Send Contract
                                            </button>
                                        @endif

                                        @if ($hasContract)
                                            @php
                                                $contractUrl = Route::has('employer.projects.proposals.view-contract')
                                                    ? route('employer.projects.proposals.view-contract', ['project' => $project->id, 'type' => 'freelancer', 'id' => $application->id, 'fileType' => 'sent'])
                                                    : (Route::has('employer.freelancer.bids.contract')
                                                        ? route('employer.freelancer.bids.contract', $application->id)
                                                        : asset('storage/' . $application->contract_document));
                                            @endphp
                                            <a href="{{ $contractUrl }}" target="_blank" class="btn">
                                                View Sent Contract
                                            </a>
                                        @endif

                                        @if ($application->contract_sent_at)
                                            <span class="contract-note">
                                                Sent {{ $application->contract_sent_at->diffForHumans() }}
                                            </span>
                                        @endif

                                        @if ($isSigned)
                                            @php
                                                $signedUrl = Route::has('employer.projects.proposals.view-contract')
                                                    ? route('employer.projects.proposals.view-contract', ['project' => $project->id, 'type' => 'freelancer', 'id' => $application->id, 'fileType' => 'signed'])
                                                    : (Route::has('employer.freelancer.bids.signed-contract')
                                                        ? route('employer.freelancer.bids.signed-contract', $application->id)
                                                        : asset('storage/' . $application->signed_contract_document));
                                            @endphp
                                            <span class="status-badge st-accepted">
                                                Signed {{ $application->signed_contract_received_at?->format('d M Y, h:i A') }}
                                            </span>
                                            <a href="{{ $signedUrl }}" target="_blank" class="btn btn-primary">
                                                View Signed Contract
                                            </a>
                                        @elseif ($hasContract)
                                            <span class="status-badge st-pending">Awaiting signature</span>
                                        @endif
                                    @endif

                                    {{-- Contract flow (employee + student) --}}
                                    @if (in_array($type, ['employee', 'student']))
                                        @php
                                            $isSigned = !empty($application->signed_contract_path);
                                            $isCancelled = !empty($application->contract_cancelled_at);
                                            $canSend = !$isSigned || $isCancelled;

                                            $sendUrl = $type === 'student'
                                                ? route('employer.projects.proposals.send-student-contract', ['project' => $project->id, 'application' => $application->id])
                                                : route('employer.projects.proposals.send-contract', ['project' => $project->id, 'application' => $application->id]);
                                        @endphp

                                        @if ($canSend)
                                            <button type="button" class="btn" data-contract-open
                                                data-action="{{ $sendUrl }}"
                                                data-name="{{ $name }}">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                    <path d="M14 2v6h6"></path>
                                                </svg>
                                                {{ $application->contract_sent_at ? 'Resend Contract' : 'Send Contract' }}
                                            </button>
                                        @endif

                                        @if ($application->contract_path && !$isCancelled)
                                            @php
                                                $empContractUrl = Route::has('employer.projects.proposals.view-contract')
                                                    ? route('employer.projects.proposals.view-contract', ['project' => $project->id, 'type' => $type, 'id' => $application->id, 'fileType' => 'sent'])
                                                    : asset('storage/' . $application->contract_path);
                                            @endphp
                                            <a href="{{ $empContractUrl }}" target="_blank" class="btn">
                                                View Sent Contract
                                            </a>
                                        @endif

                                        @if ($application->contract_sent_at)
                                            <span class="contract-note">
                                                Sent {{ $application->contract_sent_at->diffForHumans() }}
                                            </span>
                                        @endif

                                        @if ($isSigned && !$isCancelled)
                                            @php
                                                $empSignedUrl = Route::has('employer.projects.proposals.view-contract')
                                                    ? route('employer.projects.proposals.view-contract', ['project' => $project->id, 'type' => $type, 'id' => $application->id, 'fileType' => 'signed'])
                                                    : asset('storage/' . $application->signed_contract_path);
                                            @endphp
                                            <span class="status-badge st-accepted">
                                                Signed {{ $application->contract_signed_at?->format('d M Y, h:i A') }}
                                            </span>
                                            <a href="{{ $empSignedUrl }}" target="_blank" class="btn btn-primary">
                                                View Signed Contract
                                            </a>
                                        @elseif ($application->contract_sent_at && !$isCancelled)
                                            <span class="status-badge st-pending">Awaiting signature</span>
                                        @endif

                                        @if ($isCancelled)
                                            <div class="contract-cancelled">
                                                <strong>Contract cancelled</strong>
                                                {{ $application->contract_cancelled_at->format('d M Y, h:i A') }}
                                                @if ($application->contract_cancel_reason)
                                                    <div>Reason: {{ $application->contract_cancel_reason }}</div>
                                                @endif
                                            </div>
                                        @endif
                                    @endif

                                {{-- REJECTED --}}
                                @elseif ($status === 'rejected')
                                    <span class="btn btn-static is-danger">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M6 6l12 12"></path>
                                            <path d="M18 6 6 18"></path>
                                        </svg>
                                        Rejected
                                    </span>
                                @endif

                            </div>
                        </article>

                    @empty

                        <div class="empty-state">
                            <div class="empty-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path>
                                    <path d="M14 3v6h6"></path>
                                    <path d="M8 13h8M8 17h5"></path>
                                </svg>
                            </div>

                            <h3>
                                @if ($hasFilter)
                                    No proposals match your filters
                                @else
                                    No {{ strtolower($tabLabels[$type]) }} proposals yet
                                @endif
                            </h3>

                            <p>
                                @if ($hasFilter)
                                    Try adjusting your search or clearing the filters.
                                @else
                                    Once {{ strtolower($tabLabels[$type]) }} apply to this project, their proposals will appear here.
                                @endif
                            </p>

                            @if ($hasFilter)
                                <a href="{{ $clearUrl }}" class="btn btn-primary">Clear Filters</a>
                            @else
                                <a href="{{ route('employer.projects.index') }}" class="btn btn-primary">Back to Projects</a>
                            @endif
                        </div>
                    @endforelse


                    {{-- PAGINATION --}}
                    @if ($applications->hasPages())
                        <div class="pagination-wrap">
                            {{ $applications->withQueryString()->links() }}
                        </div>
                    @endif

                </section>


                {{-- ======================= SIDEBAR ======================= --}}
                <aside class="sidebar">

                    <div class="side-card">
                        <h3 class="side-card-title">Project Summary</h3>

                        <div class="side-row">
                            <span class="side-row-label">Type</span>
                            <span class="side-row-value">
                                {{ collect((array) $project->visibility)->map(fn($v) => ucfirst($v))->implode(' / ') }}
                            </span>
                        </div>

                        <div class="side-row">
                            <span class="side-row-label">Category</span>
                            <span class="side-row-value">{{ ucfirst($project->project_type) }}</span>
                        </div>

                        @if (!empty($project->budget))
                            <div class="side-row">
                                <span class="side-row-label">Budget</span>
                                <span class="side-row-value is-green">{{ $project->budget }}</span>
                            </div>
                        @endif

                        @if (!empty($project->duration))
                            <div class="side-row">
                                <span class="side-row-label">Duration</span>
                                <span class="side-row-value">{{ $project->duration }}</span>
                            </div>
                        @endif

                        <div class="side-row">
                            <span class="side-row-label">Status</span>
                            <span class="side-row-value">{{ ucfirst($project->status) }}</span>
                        </div>

                        <div class="side-row">
                            <span class="side-row-label">Posted</span>
                            <span class="side-row-value">{{ optional($project->created_at)->diffForHumans() }}</span>
                        </div>

                        <div class="side-row">
                            <span class="side-row-label">All proposals</span>
                            <span class="side-row-value">{{ array_sum($tabCounts) }}</span>
                        </div>
                    </div>


                    <div class="side-card">
                        <h3 class="side-card-title">Hiring Tips</h3>
                        <ul class="tips-list">
                            @foreach (['Read the full cover letter', 'Compare bids against scope', 'Check portfolio & reviews', 'Shortlist before you hire', 'Message to clarify details'] as $tip)
                                <li>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m5 12 4 4L19 6"></path>
                                    </svg>
                                    {{ $tip }}
                                </li>
                            @endforeach
                        </ul>
                    </div>


                    <div class="cta-card">
                        <h3>Not getting good proposals?</h3>
                        <p>A clearer scope and realistic budget attract better applicants.</p>
                        <a href="{{ route('employer.projects.edit', $project) }}" class="btn btn-primary">
                            Improve Project
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>

                </aside>
    {{-- ======================= CONTRACT MODAL ======================= --}}
    @if (in_array($type, ['employee', 'student', 'freelancer']))
        <div id="contractModal" class="modal-overlay">
            <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="contractTitle">

                <div class="modal-head">
                    <h3 class="modal-title" id="contractTitle">Send Contract</h3>
                    <button type="button" id="contractClose" class="modal-close" aria-label="Close">&times;</button>
                </div>

                <p class="modal-desc">
                    Upload the contract for <strong id="contractEmployeeName"></strong>.
                    It will be emailed as an attachment.
                </p>

                <form id="contractForm" method="POST" enctype="multipart/form-data" class="modal-form">
                    @csrf

                    <label class="modal-label">Contract Document (PDF, DOC, DOCX, max 5 MB)</label>
                    <input type="file" name="contract" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required class="modal-input">

                    @error('contract')
                        <p class="modal-error">{{ $message }}</p>
                    @enderror

                    <label class="modal-label">Message for {{ $typeNames[$type] ?? 'Applicant' }} (optional)</label>
                    <textarea name="message" rows="3" maxlength="1000" class="modal-input"
                        placeholder="Enter a message for the {{ strtolower($typeNames[$type] ?? 'applicant') }}..."></textarea>

                    <div class="modal-foot">
                        <button type="button" id="contractCancel" class="btn">Cancel</button>
                        <button type="submit" id="contractSubmit" class="btn btn-primary">Send Contract</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

        </div>
    </div>


    <script>
        /* 3-dot menus */
        (function() {
            const menus = document.querySelectorAll('.proposal-menu');

            function closeMenu(menu) {
                menu.removeAttribute('open');
                const card = menu.closest('.proposal-card');
                if (card) card.classList.remove('menu-active');
            }

            menus.forEach(function(menu) {
                menu.addEventListener('toggle', function() {
                    const card = menu.closest('.proposal-card');
                    if (menu.open) {
                        menus.forEach(function(other) { if (other !== menu) closeMenu(other); });
                        if (card) card.classList.add('menu-active');
                    } else if (card) {
                        card.classList.remove('menu-active');
                    }
                });
                menu.addEventListener('click', function(e) { e.stopPropagation(); });
            });

            document.addEventListener('click', function() {
                menus.forEach(closeMenu);
            });
        })();

        /* Contract modal (employee + student tabs) */
        (function() {
            const modal = document.getElementById('contractModal');
            if (!modal) return;

            const form = document.getElementById('contractForm');
            const nameEl = document.getElementById('contractEmployeeName');
            const submit = document.getElementById('contractSubmit');

            function openModal(action, name) {
                form.reset();
                form.action = action;
                nameEl.textContent = name;
                modal.style.display = 'flex';
            }

            function closeModal() {
                modal.style.display = 'none';
            }

            document.querySelectorAll('[data-contract-open]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    openModal(btn.dataset.action, btn.dataset.name);
                });
            });

            document.getElementById('contractClose').addEventListener('click', closeModal);
            document.getElementById('contractCancel').addEventListener('click', closeModal);
            modal.addEventListener('click', function(e) { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeModal(); });

            form.addEventListener('submit', function() {
                submit.disabled = true;
                submit.textContent = 'Sending...';
            });
        })();
    </script>

@endsection