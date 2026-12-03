{{-- resources/views/employees/resume/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Resume Feedback')

@section('content')

@php
    $statusMap = [
        'completed' => ['accepted', 'Reviewed',    'fa-solid fa-check'],
        'in_review' => ['time',     'In Progress', 'fa-solid fa-magnifying-glass'],
        'pending'   => ['pending',  'Pending',     'fa-solid fa-hourglass-half'],
    ];
    $totalRequests = $requestCounts['total'] ?? $myRequests->count();
@endphp

{{-- =========================================================
RESUME FEEDBACK PAGE
Fully mobile responsive + iOS input-zoom fix
Unique CSS prefix: rf-
========================================================= --}}

<style>
    html {
        scroll-behavior: smooth;
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    .rf-page {
        --rf-blue: #2563EB;
        --rf-blue-dark: #1D4ED8;
        --rf-border: #E2E8F0;
        --rf-title: #0F172A;
        --rf-green: #16A34A;
        --rf-red: #DC2626;
    }

    .rf-page, .rf-page *, .rf-page *::before, .rf-page *::after { box-sizing: border-box; }
    .rf-page { width: 100%; max-width: 100%; min-height: 100vh; background: #fff; color: var(--rf-title); overflow-x: clip; }
    .rf-page a { text-decoration: none; }
    .rf-page img { max-width: 100%; }
    .rf-container { width: min(1320px, calc(100% - 32px)); margin: 0 auto; }

    /* =========================================================
       iOS / MOBILE ZOOM FIX (text fields, search field, select)
       iOS Safari zooms in when a focused field is < 16px.
       This also covers the header search bar from layouts.app.
    ========================================================= */
    @media (max-width: 1024px) {
        input,
        input[type="text"],
        input[type="search"],
        input[type="email"],
        input[type="number"],
        input[type="tel"],
        input[type="url"],
        input[type="password"],
        select,
        textarea {
            font-size: 16px !important;
        }
    }

    /* ================= HERO ================= */
    .rf-hero { background: linear-gradient(to bottom, #F5F8FF 0%, #FFFFFF 100%); border-bottom: 1px solid #EEF2F7; }
    .rf-hero-inner { max-width: 1180px; margin: 0 auto; padding: 58px 24px 55px; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 55px; align-items: center; }
    .rf-hero-left { display: flex; flex-direction: column; align-items: flex-start; min-width: 0; }
    .rf-hero-badge { display: inline-flex; align-items: center; gap: 7px; padding: 7px 13px; border-radius: 999px; background: #DBEAFE; color: #1D4ED8; font-size: 11px; font-weight: 700; letter-spacing: .03em; margin-bottom: 18px; }
    .rf-hero-title { margin: 0 0 15px; color: #0F172A; font-size: clamp(29px, 4.4vw, 44px); line-height: 1.12; font-weight: 700; letter-spacing: -1.2px; overflow-wrap: anywhere; }
    .rf-hero-title span { color: var(--rf-blue); }
    .rf-hero-description { max-width: 520px; margin: 0 0 26px; color: #64748B; font-size: 15px; line-height: 1.75; }
    .rf-hero-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .rf-hero-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 44px; padding: 0 18px; border-radius: 9px; font-size: 13px; font-weight: 600; transition: .2s ease; -webkit-tap-highlight-color: transparent; }
    .rf-hero-btn-primary { background: var(--rf-blue); color: #fff !important; box-shadow: 0 8px 18px rgba(37,99,235,.18); }
    .rf-hero-btn-primary:hover { background: var(--rf-blue-dark); transform: translateY(-1px); }
    .rf-hero-btn-outline { background: #fff; color: #334155 !important; border: 1px solid #CBD5E1; }
    .rf-hero-btn-outline:hover { border-color: var(--rf-blue); color: var(--rf-blue) !important; }

    .rf-hero-visual { position: relative; min-height: 350px; min-width: 0; display: flex; align-items: center; justify-content: center; }
    .rf-hero-image { width: 100%; max-width: 500px; height: 350px; object-fit: contain; display: block; border-radius: 16px; }
    .rf-floating-card { position: absolute; display: flex; align-items: center; gap: 9px; max-width: calc(100% - 8px); padding: 10px 14px; background: #fff; border: 1px solid #E8EDF5; border-radius: 11px; box-shadow: 0 10px 28px rgba(15,23,42,.09); font-size: 12px; font-weight: 600; color: #334155; }
    .rf-floating-card-left { left: 0; top: 60px; }
    .rf-floating-card-bottom { left: 5px; bottom: 35px; }
    .rf-floating-icon { width: 31px; height: 31px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .rf-floating-blue { background: #DBEAFE; color: #2563EB; }
    .rf-floating-green { background: #DCFCE7; color: #16A34A; }

    /* ================= MAIN GRID ================= */
    .rf-main { display: grid; grid-template-columns: 250px minmax(0, 1fr) 280px; gap: 28px; padding: 35px 0 60px; align-items: stretch; }
    .rf-main > * { min-width: 0; }

    /* ================= LEFT SIDEBAR ================= */
    .rf-sidebar { display: flex; flex-direction: column; background: #fff; border: 1px solid var(--rf-border); border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(15,23,42,.025); }
    .rf-sidebar-heading { display: flex; align-items: center; gap: 8px; padding-bottom: 15px; border-bottom: 1px solid #F1F5F9; color: #334155; font-size: 14px; font-weight: 700; }
    .rf-sidebar-heading i { color: var(--rf-blue); font-size: 13px; }
    .rf-side-block { padding: 17px 0; border-bottom: 1px solid #F1F5F9; }
    .rf-side-title { margin-bottom: 10px; color: #94A3B8; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; }
    .rf-side-link { display: flex; align-items: center; gap: 9px; width: 100%; padding: 8px 9px; margin-bottom: 2px; border-radius: 7px; color: #64748B; font-size: 12.5px; font-weight: 500; transition: .18s ease; }
    .rf-side-link:hover { background: #F8FAFC; color: var(--rf-blue); }
    .rf-side-link.active { background: #EFF6FF; color: var(--rf-blue); font-weight: 600; }
    .rf-side-link i { width: 15px; text-align: center; }
    .rf-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .rf-stat { padding: 12px 10px; border-radius: 10px; background: #F8FAFC; border: 1px solid #F1F5F9; text-align: center; }
    .rf-stat-number { color: var(--rf-blue); font-size: 18px; font-weight: 700; line-height: 1.2; }
    .rf-stat-label { margin-top: 3px; color: #94A3B8; font-size: 10px; font-weight: 500; }
    .rf-tip { display: flex; align-items: flex-start; gap: 9px; padding: 7px 0; color: #64748B; font-size: 11.5px; line-height: 1.55; }
    .rf-tip i { margin-top: 3px; color: var(--rf-green); font-size: 11px; flex-shrink: 0; }
    .rf-help-card { margin-top: auto; padding: 16px; border-radius: 11px; background: linear-gradient(135deg, #EFF6FF, #F5F3FF); border: 1px solid #DBEAFE; }
    .rf-help-icon { width: 34px; height: 34px; margin-bottom: 10px; display: flex; align-items: center; justify-content: center; border-radius: 9px; background: #fff; color: var(--rf-blue); font-size: 13px; box-shadow: 0 2px 8px rgba(37,99,235,.12); }
    .rf-help-title { color: #1E293B; font-size: 13px; font-weight: 700; }
    .rf-help-text { margin: 5px 0 0; color: #64748B; font-size: 11px; line-height: 1.6; }

    /* ================= CENTER ================= */
    .rf-results-header { display: flex; align-items: center; justify-content: space-between; gap: 15px; margin-bottom: 16px; }
    .rf-results-title { margin: 0; color: #64748B; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .12em; }
    .rf-results-title span { color: #94A3B8; font-weight: 500; text-transform: none; letter-spacing: normal; }
    .rf-section { margin-bottom: 26px; scroll-margin-top: 90px; }

    .rf-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 11px; overflow: hidden; }
    .rf-card-header { padding: 15px 20px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .rf-card-title { display: flex; align-items: center; gap: 8px; color: #334155; font-size: 13px; font-weight: 700; }
    .rf-card-title i { color: var(--rf-blue); }
    .rf-card-count { color: #94A3B8; font-size: 11px; white-space: nowrap; }
    .rf-card-body { padding: 20px; }

    /* ================= FORM ================= */
    .rf-alert { margin: 16px 20px 0; padding: 12px 14px; border-radius: 9px; font-size: 12.5px; }
    .rf-alert-success { background: #ECFDF5; color: #166534; border: 1px solid #D1FAE5; }
    .rf-alert-danger { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }

    .rf-form .rf-group { margin-bottom: 18px; min-width: 0; }
    .rf-form .rf-group > label { display: block; margin-bottom: 8px; color: #334155; font-size: 12.5px; font-weight: 700; }
    .rf-required { color: #EF4444; }

    .rf-form input[type="text"],
    .rf-form select {
        display: block;
        width: 100%;
        max-width: 100%;
        height: 46px;
        padding: 0 13px;
        border: 1px solid #CBD5E1;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #334155;
        font-family: inherit;
        font-size: 14px; /* 16px on touch screens via the zoom fix above */
        transition: border-color .15s, box-shadow .15s;
        -webkit-appearance: none;
        appearance: none;
    }

    .rf-form input[type="text"]::placeholder { color: #A0AEC0; }

    .rf-form select {
        padding-right: 38px;
        text-overflow: ellipsis;
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8' fill='none'><path d='M1 1.5l5 5 5-5' stroke='%2394A3B8' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/></svg>");
        background-repeat: no-repeat;
        background-position: right 14px center;
    }

    .rf-form input[type="text"]:focus, .rf-form select:focus { border-color: var(--rf-blue); box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    .rf-row { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 16px; }

    .rf-upload { position: relative; overflow: hidden; border: 1px dashed #CBD5E1; border-radius: 10px; background: #F8FAFC; transition: .2s; }
    .rf-upload:hover, .rf-upload.drag-over { border-color: var(--rf-blue); background: #EFF6FF; }
    .rf-upload-label { display: flex !important; align-items: center; gap: 12px; margin: 0 !important; padding: 18px; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    .rf-upload-icon { display: flex; align-items: center; justify-content: center; width: 42px; height: 42px; flex: 0 0 42px; border-radius: 9px; background: #DBEAFE; color: var(--rf-blue); font-size: 16px; }
    .rf-upload-content { min-width: 0; }
    .rf-upload-content strong, .rf-upload-content span { display: block; }
    .rf-upload-content strong { color: #334155; font-size: 12.5px; }
    .rf-upload-content span { margin-top: 3px; color: #94A3B8; font-size: 11px; }
    .rf-selected-file { display: flex; align-items: center; gap: 10px; padding: 12px 14px; border-top: 1px solid #E2E8F0; background: #fff; }
    .rf-selected-icon { display: flex; align-items: center; justify-content: center; width: 36px; height: 36px; flex-shrink: 0; border-radius: 8px; background: #FEF2F2; color: var(--rf-red); font-size: 14px; }
    .rf-selected-info { min-width: 0; flex: 1; }
    .rf-selected-info strong, .rf-selected-info span { display: block; }
    .rf-selected-info strong { overflow: hidden; color: #334155; font-size: 12.5px; text-overflow: ellipsis; white-space: nowrap; }
    .rf-selected-info span { margin-top: 2px; color: #94A3B8; font-size: 11px; }
    .rf-remove-file { width: 36px; height: 36px; flex-shrink: 0; border: 0; border-radius: 7px; background: #FEF2F2; color: var(--rf-red); cursor: pointer; }

    .rf-checks { display: flex; gap: 8px; flex-wrap: wrap; }
    .rf-check { display: inline-flex !important; align-items: center; gap: 6px; min-height: 40px; padding: 8px 13px; margin: 0 !important; border: 1px solid #E2E8F0; border-radius: 8px; background: #F8FAFC; color: #64748B !important; font-size: 12px !important; font-weight: 500 !important; cursor: pointer; -webkit-tap-highlight-color: transparent; }
    .rf-check input { width: 16px; height: 16px; margin: 0; accent-color: var(--rf-blue); }
    .rf-error { display: block; margin-top: 6px; color: var(--rf-red); font-size: 11.5px; }

    .rf-btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; min-height: 40px; padding: 0 16px; border-radius: 8px; font-size: 12px; font-weight: 600; border: 0; cursor: pointer; font-family: inherit; transition: .18s ease; -webkit-tap-highlight-color: transparent; }
    .rf-btn-primary { background: var(--rf-blue); color: #fff !important; }
    .rf-btn-primary:hover { background: var(--rf-blue-dark); }
    .rf-btn-primary:disabled { opacity: .65; cursor: not-allowed; }
    .rf-btn-outline { background: #fff; border: 1px solid #CBD5E1; color: #475569 !important; }
    .rf-btn-outline:hover { border-color: var(--rf-blue); color: var(--rf-blue) !important; }
    .rf-submit { width: 100%; min-height: 46px; font-size: 13px; }
    .rf-secure { display: flex; align-items: center; gap: 6px; margin-top: 12px; color: #94A3B8; font-size: 11.5px; line-height: 1.5; }
    .rf-secure i { color: var(--rf-green); }

    /* ================= TABLE ================= */
    .rf-table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .rf-table { width: 100%; min-width: 620px; border-collapse: collapse; }
    .rf-table th { padding: 11px 20px; background: #F8FAFC; color: #94A3B8; font-size: 10px; font-weight: 700; text-align: left; text-transform: uppercase; letter-spacing: .08em; border-bottom: 1px solid #F1F5F9; }
    .rf-table td { padding: 14px 20px; border-bottom: 1px solid #F1F5F9; color: #64748B; font-size: 12px; vertical-align: middle; }
    .rf-table tbody tr:last-child td { border-bottom: 0; }
    .rf-table tbody tr:hover { background: #FBFDFF; }
    .rf-topic-cell { color: #334155; font-weight: 700; }
    .rf-date-cell { white-space: nowrap; }
    .rf-person { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .rf-person-avatar { width: 32px; height: 32px; border-radius: 8px; background: #EFF6FF; color: var(--rf-blue); display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 800; flex-shrink: 0; }
    .rf-person-name { color: #334155; font-size: 12px; font-weight: 700; overflow-wrap: anywhere; }
    .rf-link { display: inline-flex; align-items: center; gap: 6px; color: var(--rf-blue); font-size: 12px; font-weight: 600; white-space: nowrap; background: none; border: 0; padding: 0; cursor: pointer; font-family: inherit; -webkit-tap-highlight-color: transparent; }
    .rf-link:hover { color: var(--rf-blue-dark); }
    .rf-pill { display: inline-flex; align-items: center; gap: 5px; padding: 5px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; white-space: nowrap; flex-shrink: 0; }
    .rf-pill.pending { color: #B45309; background: #FFFBEB; }
    .rf-pill.accepted { color: #15803D; background: #ECFDF5; }
    .rf-pill.time { color: var(--rf-blue); background: #EFF6FF; }
    .rf-pagination { padding: 14px 20px; border-top: 1px solid #F1F5F9; overflow-x: auto; }
    .rf-pagination nav { max-width: 100%; }
    .rf-pagination .pagination { flex-wrap: wrap; gap: 5px; justify-content: center; }
    .rf-pagination-flush { padding: 12px 0 0; }

    .rf-table-empty { padding: 50px 20px; text-align: center; }
    .rf-table-empty i { display: block; margin-bottom: 12px; color: #CBD5E1; font-size: 26px; }
    .rf-table-empty strong { display: block; margin-bottom: 6px; color: #334155; font-size: 13px; }
    .rf-table-empty span { display: block; color: #94A3B8; font-size: 11.5px; line-height: 1.6; }
    .rf-table-empty-action { margin-top: 16px; }

    /* ================= RIGHT SIDEBAR ================= */
    .rf-right-column { display: flex; flex-direction: column; gap: 20px; }
    .rf-right-box { background: #fff; border: 1px solid #E2E8F0; border-radius: 11px; padding: 18px; }
    .rf-right-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 14px; }
    .rf-right-title { margin: 0; color: #334155; font-size: 13px; font-weight: 700; }
    .rf-right-title-spaced { margin-bottom: 14px; }
    .rf-mentor-list { max-height: 340px; overflow-y: auto; -webkit-overflow-scrolling: touch; }
    .rf-mentor-item { display: flex; align-items: center; gap: 10px; padding: 10px 6px; border-bottom: 1px solid #F1F5F9; border-radius: 8px; transition: .18s ease; }
    .rf-mentor-item:first-child { padding-top: 4px; }
    .rf-mentor-item:last-child { border-bottom: 0; }
    .rf-mentor-item.selected { background: #EFF6FF; border-color: transparent; }
    .rf-mentor-avatar { width: 36px; height: 36px; flex: 0 0 36px; border-radius: 9px; object-fit: cover; }
    .rf-mentor-info { min-width: 0; flex: 1; }
    .rf-mentor-info strong { display: block; color: #334155; font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .rf-mentor-info span { display: block; margin-top: 2px; color: #94A3B8; font-size: 10.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .rf-select-btn { flex-shrink: 0; min-height: 34px; padding: 6px 12px; border: 1px solid #CBD5E1; border-radius: 7px; background: #fff; color: var(--rf-blue); font-size: 11px; font-weight: 600; cursor: pointer; font-family: inherit; transition: .15s; -webkit-tap-highlight-color: transparent; }
    .rf-select-btn:hover, .rf-mentor-item.selected .rf-select-btn { background: var(--rf-blue); border-color: var(--rf-blue); color: #fff; }
    .rf-mentor-empty { text-align: center; padding: 10px 0 4px; color: #94A3B8; font-size: 11px; line-height: 1.6; }
    .rf-mentor-empty i { display: block; margin-bottom: 8px; color: #CBD5E1; font-size: 22px; }

    .rf-promo { background: linear-gradient(135deg, #2563EB, #3B82F6); border-radius: 11px; padding: 20px; color: #fff; }
    .rf-promo-icon { width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 10px; background: rgba(255,255,255,.15); margin-bottom: 13px; }
    .rf-promo-title { margin: 0 0 7px; font-size: 16px; font-weight: 700; }
    .rf-promo-text { margin: 0; color: #DBEAFE; font-size: 11px; line-height: 1.65; }

    .rf-benefit { display: flex; align-items: flex-start; gap: 10px; padding: 10px 0; border-bottom: 1px solid #F1F5F9; }
    .rf-benefit:first-of-type { padding-top: 0; }
    .rf-benefit:last-child { border-bottom: 0; padding-bottom: 0; }
    .rf-benefit-icon { width: 30px; height: 30px; flex-shrink: 0; border-radius: 8px; display: flex; align-items: center; justify-content: center; background: #EFF6FF; color: var(--rf-blue); font-size: 11px; }
    .rf-benefit-title { color: #334155; font-size: 11.5px; font-weight: 600; }
    .rf-benefit-text { margin-top: 2px; color: #94A3B8; font-size: 10px; line-height: 1.5; }

    .rf-process { display: flex; flex-direction: column; gap: 12px; }
    .rf-process-item { display: flex; align-items: flex-start; gap: 9px; }
    .rf-process-number { width: 23px; height: 23px; border-radius: 7px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; background: #EFF6FF; color: var(--rf-blue); font-size: 10px; font-weight: 700; }
    .rf-process-title { color: #475569; font-size: 11px; font-weight: 600; }
    .rf-process-text { margin-top: 2px; color: #94A3B8; font-size: 9.5px; line-height: 1.45; }

    /* ================= MODAL ================= */
    .rf-modal { overflow: hidden; border: 0; border-radius: 14px; box-shadow: 0 24px 64px rgba(25,49,83,.16); }
    .rf-modal .modal-header { padding: 22px 26px; border-bottom: 1px solid #F1F5F9; background: #F8FAFF; align-items: flex-start; }
    .rf-modal .modal-header > div { min-width: 0; }
    .rf-modal-label { display: block; margin-bottom: 5px; color: var(--rf-blue); font-size: 10px; font-weight: 700; letter-spacing: .1em; }
    .rf-modal .modal-title { margin-bottom: 9px; color: #0F172A; font-size: 20px; font-weight: 700; overflow-wrap: anywhere; }
    .rf-modal .modal-body { padding: 24px 26px; }
    .rf-modal .modal-footer { padding: 14px 26px; border-top: 1px solid #F1F5F9; }
    .rf-info-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; margin-bottom: 22px; }
    .rf-info-grid > div { min-width: 0; }
    .rf-info-grid span, .rf-content-block > span { display: block; margin-bottom: 5px; color: #94A3B8; font-size: 11.5px; }
    .rf-info-grid strong, .rf-info-grid a { color: #334155; font-size: 13.5px; font-weight: 600; overflow-wrap: anywhere; }
    .rf-info-grid a { color: var(--rf-blue); }
    .rf-content-block { margin-bottom: 18px; }
    .rf-content-block p { margin: 0; color: #64748B; font-size: 13px; line-height: 1.65; overflow-wrap: anywhere; }
    .rf-tags { display: flex; flex-wrap: wrap; gap: 7px; }
    .rf-tags span { display: inline-flex; padding: 6px 12px; border: 1px solid #E2E8F0; border-radius: 999px; background: #F8FAFC; color: #64748B; font-size: 11.5px; }
    .rf-feedback-heading h5 { margin: 0 0 14px; color: #0F172A; font-size: 17px; font-weight: 700; }
    .rf-rating-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 18px; }
    .rf-rating-box { padding: 12px; border: 1px solid #F1F5F9; border-radius: 10px; background: #F8FAFC; }
    .rf-rating-box span { display: block; color: #94A3B8; font-size: 11px; }
    .rf-rating-box strong { display: block; margin-top: 5px; color: #334155; font-size: 16px; }
    .rf-rating-box i { color: #F59E0B; font-size: 13px; }
    .rf-feedback-block { display: flex; gap: 12px; margin-bottom: 12px; padding: 14px 16px; border-radius: 10px; background: #F8FAFC; }
    .rf-feedback-block > div:last-child { min-width: 0; }
    .rf-feedback-block.success { background: #ECFDF5; }
    .rf-feedback-block.warning { background: #FFFBEB; }
    .rf-feedback-icon { color: var(--rf-blue); font-size: 16px; }
    .rf-feedback-block.success .rf-feedback-icon { color: var(--rf-green); }
    .rf-feedback-block.warning .rf-feedback-icon { color: #D97706; }
    .rf-feedback-block strong { display: block; margin-bottom: 4px; color: #334155; font-size: 13px; }
    .rf-feedback-block p { margin: 0; color: #64748B; font-size: 12.5px; line-height: 1.65; overflow-wrap: anywhere; }
    .rf-waiting { padding: 36px 20px; text-align: center; }
    .rf-waiting-icon { display: flex; align-items: center; justify-content: center; width: 58px; height: 58px; margin: 0 auto 14px; border-radius: 15px; color: #D97706; background: #FFFBEB; font-size: 22px; }
    .rf-waiting h4 { margin-bottom: 8px; color: #334155; font-size: 17px; }
    .rf-waiting p { max-width: 400px; margin: auto; color: #94A3B8; font-size: 12.5px; line-height: 1.6; }

    /* =========================================================
       RESPONSIVE — SMALL LAPTOP
    ========================================================= */
    @media (max-width: 1150px) {
        .rf-main { grid-template-columns: 220px minmax(0, 1fr); }
        .rf-right-column { grid-column: 1 / -1; display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: start; }
        .rf-hero-inner { gap: 35px; }
    }

    /* =========================================================
       RESPONSIVE — TABLET
       Sidebar becomes a compact strip (menu chips + overview)
    ========================================================= */
    @media (max-width: 900px) {
        .rf-hero-inner { grid-template-columns: minmax(0, 1fr); padding-top: 45px; }
        .rf-hero-visual { min-height: 300px; }
        .rf-main { grid-template-columns: minmax(0, 1fr); gap: 20px; }

        .rf-sidebar { padding: 16px; }
        .rf-sidebar-heading, .rf-side-tips, .rf-help-card { display: none; }
        .rf-side-block { padding: 0 0 16px; margin-bottom: 16px; }
        .rf-side-block:last-of-type { border-bottom: 0; margin-bottom: 0; padding-bottom: 0; }

        .rf-side-menu-links { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 2px; scrollbar-width: none; -webkit-overflow-scrolling: touch; }
        .rf-side-menu-links::-webkit-scrollbar { display: none; }
        .rf-side-menu-links .rf-side-link { width: auto; flex-shrink: 0; margin: 0; padding: 10px 14px; min-height: 42px; border: 1px solid #E2E8F0; border-radius: 999px; white-space: nowrap; }
        .rf-side-menu-links .rf-side-link.active { border-color: #BFDBFE; }

        .rf-stats { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }

    @media (max-width: 760px) {
        .rf-right-column { grid-template-columns: minmax(0, 1fr); }
    }

    /* =========================================================
       RESPONSIVE — PHONES
    ========================================================= */
    @media (max-width: 650px) {
        .rf-container { width: calc(100% - 24px); padding-left: env(safe-area-inset-left); padding-right: env(safe-area-inset-right); }
        .rf-hero-inner { padding: 32px 16px 36px; gap: 24px; }
        .rf-hero-description { font-size: 14px; margin-bottom: 22px; }
        .rf-hero-visual { min-height: 240px; }
        .rf-hero-image { height: 250px; }
        .rf-floating-card-left { left: 0; top: 14px; }
        .rf-floating-card-bottom { left: 0; bottom: 8px; }
        .rf-main { padding: 22px 0 calc(40px + env(safe-area-inset-bottom)); }
        .rf-section { scroll-margin-top: 70px; margin-bottom: 20px; }

        .rf-card-header { padding: 14px 16px; }
        .rf-card-body { padding: 16px; }
        .rf-alert { margin: 14px 16px 0; }

        /* form */
        .rf-row { grid-template-columns: minmax(0, 1fr); gap: 0; }
        .rf-form input[type="text"], .rf-form select { height: 50px; }
        .rf-upload-label { padding: 16px; }
        .rf-upload-content strong { font-size: 13.5px; }
        .rf-upload-content span { font-size: 12px; }
        .rf-form .rf-group > label { font-size: 13px; }
        .rf-checks { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
        .rf-check { min-height: 46px; padding: 10px 12px; font-size: 12.5px !important; }
        .rf-submit { min-height: 50px; font-size: 14px; }
        .rf-secure { font-size: 12px; }
        .rf-error { font-size: 12px; }

        /* request history table → stacked cards */
        .rf-table-wrap { overflow-x: visible; }
        .rf-table { min-width: 0; display: block; }
        .rf-table thead { display: none; }
        .rf-table tbody { display: block; }
        .rf-table tbody tr { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 14px; padding: 16px; border-bottom: 1px solid #F1F5F9; }
        .rf-table tbody tr:last-child { border-bottom: 0; }
        .rf-table tbody tr:hover { background: transparent; }
        .rf-table td { display: block; padding: 0; border: 0; min-width: 0; }
        .rf-table td::before { content: attr(data-label); display: block; margin-bottom: 5px; color: #94A3B8; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; }
        .rf-table td:nth-child(1), .rf-table td:nth-child(2), .rf-table td:nth-child(5) { grid-column: 1 / -1; }
        .rf-table td:nth-child(5)::before { display: none; }
        .rf-topic-cell { font-size: 14px; }
        .rf-person-name { font-size: 13px; }
        .rf-date-cell { font-size: 12.5px; }
        .rf-pill { font-size: 11px; }
        .rf-table td .rf-link { width: 100%; min-height: 44px; justify-content: center; border: 1px solid #DBEAFE; border-radius: 9px; background: #EFF6FF; font-size: 13px; }
        .rf-pagination { padding: 14px 10px; }

        /* right column */
        .rf-right-column { gap: 16px; }
        .rf-right-box { padding: 16px; }
        .rf-right-title { font-size: 14px; }
        .rf-mentor-list { max-height: 300px; }
        .rf-mentor-info strong { font-size: 13px; }
        .rf-mentor-info span { font-size: 11.5px; }
        .rf-select-btn { min-height: 40px; padding: 8px 14px; font-size: 12px; }
        .rf-promo { display: none; }
        .rf-benefit-title, .rf-process-title { font-size: 12.5px; }
        .rf-benefit-text, .rf-process-text { font-size: 11.5px; }

        /* modal */
        .rf-modal .modal-header { padding: 18px 18px; }
        .rf-modal .modal-title { font-size: 18px; }
        .rf-modal .modal-body { padding: 18px; }
        .rf-modal .modal-footer { padding: 12px 18px; }
        .rf-modal .modal-footer .rf-btn { width: 100%; min-height: 46px; }
        .rf-info-grid { grid-template-columns: minmax(0, 1fr); gap: 14px; margin-bottom: 18px; }
        .rf-rating-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .rf-feedback-block { padding: 13px 14px; }
        .rf-waiting { padding: 28px 10px; }
    }

    /* =========================================================
       RESPONSIVE — PHONES (smaller)
    ========================================================= */
    @media (max-width: 500px) {
        .rf-hero-title { letter-spacing: -.8px; }
        .rf-hero-actions { width: 100%; }
        .rf-hero-btn { flex: 1 1 100%; min-height: 48px; }
        .rf-hero-visual { min-height: 200px; }
        .rf-hero-image { height: 210px; }
        .rf-floating-card { padding: 8px 10px; font-size: 10.5px; }
        .rf-floating-icon { width: 27px; height: 27px; }

        .rf-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .rf-stat-number { font-size: 19px; }
        .rf-stat-label { font-size: 11px; }
    }

    @media (max-width: 380px) {
        .rf-container { width: calc(100% - 16px); }
        .rf-hero-inner { padding: 26px 12px 30px; }
        .rf-hero-title { font-size: 27px; }
        .rf-card-body { padding: 14px; }
        .rf-checks { grid-template-columns: minmax(0, 1fr); }
        .rf-rating-grid { grid-template-columns: minmax(0, 1fr); }
    }

    /* ================= TOUCH DEVICES ================= */
    @media (hover: none) {
        .rf-hero-btn-primary:hover { transform: none; }
    }

    @media (prefers-reduced-motion: reduce) {
        html { scroll-behavior: auto; }
        .rf-page * { transition: none !important; }
    }
</style>

<div class="rf-page">

{{-- ===================== HERO ===================== --}}
<section class="rf-hero">
    <div class="rf-hero-inner">

        <div class="rf-hero-left">
            <div class="rf-hero-badge">
                <i class="fa-solid fa-file-lines"></i>
                RESUME FEEDBACK
            </div>

            <h1 class="rf-hero-title">
                Get Your Resume<br>
                <span>Reviewed by Mentors</span>
            </h1>

            <p class="rf-hero-description">
                Upload your resume, choose a mentor and receive constructive,
                actionable feedback to help you stand out and land the roles
                you are aiming for.
            </p>

            <div class="rf-hero-actions">
                <a href="#submit-resume-request" class="rf-hero-btn rf-hero-btn-primary">
                    <i class="fa-solid fa-file-arrow-up"></i>
                    Submit a Resume
                </a>
                <a href="#recent-requests" class="rf-hero-btn rf-hero-btn-outline">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    View Requests
                </a>
            </div>
        </div>

        <div class="rf-hero-visual">
            <img src="{{ asset('assets/img/2.webp') }}" alt="Resume Feedback" class="rf-hero-image" onerror="this.style.display='none'">

            <div class="rf-floating-card rf-floating-card-left">
                <span class="rf-floating-icon rf-floating-blue"><i class="fa-solid fa-user-check"></i></span>
                <span>Expert Mentors</span>
            </div>

            <div class="rf-floating-card rf-floating-card-bottom">
                <span class="rf-floating-icon rf-floating-green"><i class="fa-solid fa-star"></i></span>
                <span>Quality Feedback</span>
            </div>
        </div>

    </div>
</section>


{{-- ===================== MAIN ===================== --}}
<div class="rf-container">
    <div class="rf-main">

        {{-- ============ LEFT SIDEBAR ============ --}}
        <aside class="rf-sidebar">

            <div class="rf-sidebar-heading">
                <i class="fa-solid fa-file-lines"></i>
                Resume Feedback
            </div>

            <div class="rf-side-block rf-side-menu">
                <div class="rf-side-title">Menu</div>

                <div class="rf-side-menu-links">
                    <a href="#submit-resume-request" class="rf-side-link active">
                        <i class="fa-solid fa-file-arrow-up"></i> Submit Resume
                    </a>
                    <a href="{{ route('employee.mentors.index') }}" class="rf-side-link">
                        <i class="fa-solid fa-user-group"></i> Find a Mentor
                    </a>
                    <a href="#recent-requests" class="rf-side-link">
                        <i class="fa-solid fa-clock-rotate-left"></i> Request History
                    </a>
                </div>
            </div>

            <div class="rf-side-block rf-side-overview">
                <div class="rf-side-title">Overview</div>

                <div class="rf-stats">
                    <div class="rf-stat">
                        <div class="rf-stat-number">{{ $requestCounts['total'] ?? 0 }}</div>
                        <div class="rf-stat-label">Requests</div>
                    </div>
                    <div class="rf-stat">
                        <div class="rf-stat-number">{{ $requestCounts['pending'] ?? 0 }}</div>
                        <div class="rf-stat-label">Pending</div>
                    </div>
                    <div class="rf-stat">
                        <div class="rf-stat-number">{{ $requestCounts['in_review'] ?? 0 }}</div>
                        <div class="rf-stat-label">In Progress</div>
                    </div>
                    <div class="rf-stat">
                        <div class="rf-stat-number">{{ $requestCounts['completed'] ?? 0 }}</div>
                        <div class="rf-stat-label">Reviewed</div>
                    </div>
                </div>
            </div>

            <div class="rf-side-block rf-side-tips">
                <div class="rf-side-title">Resume Tips</div>

                <div class="rf-tip"><i class="fa-solid fa-circle-check"></i> State a clear goal for your review.</div>
                <div class="rf-tip"><i class="fa-solid fa-circle-check"></i> Upload the latest version of your resume.</div>
                <div class="rf-tip"><i class="fa-solid fa-circle-check"></i> Pick the areas you want feedback on.</div>
            </div>

            <div class="rf-help-card">
                <div class="rf-help-icon"><i class="fa-solid fa-circle-question"></i></div>
                <div class="rf-help-title">Need a Mentor?</div>
                <p class="rf-help-text">
                    Browse verified mentors and pick the one who matches your career goals.
                </p>
            </div>

        </aside>


        {{-- ============ CENTER ============ --}}
        <main>

            <div class="rf-results-header">
                <h2 class="rf-results-title">
                    Resume Feedback
                    <span>· {{ $counts['pending'] ?? 0 }} awaiting review</span>
                </h2>
            </div>

            {{-- SUBMIT FORM --}}
            <div class="rf-section" id="submit-resume-request">
                <div class="rf-card">

                    <div class="rf-card-header">
                        <div class="rf-card-title">
                            <i class="fa-solid fa-file-arrow-up"></i>
                            Submit Resume Request
                        </div>
                    </div>

                    @if(session('success'))
                        <div class="rf-alert rf-alert-success">
                            <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="rf-alert rf-alert-danger">
                            <i class="fa-solid fa-exclamation-circle"></i> Please fix the errors below.
                        </div>
                    @endif

                    <form
                        action="{{ route('employee.resume-reviews.store') }}"
                        method="POST"
                        enctype="multipart/form-data"
                        id="resumeReviewForm"
                        class="rf-form rf-card-body"
                        novalidate
                    >
                        @csrf

                        {{-- MENTOR --}}
                        <div class="rf-group">
                            <label for="mentor_id">Select Mentor <span class="rf-required">*</span></label>

                            <select name="mentor_id" id="mentor_id" required>
                                <option value="">Choose a mentor</option>
                                @foreach($mentors as $mentor)
                                    <option value="{{ $mentor->id }}" {{ old('mentor_id') == $mentor->id ? 'selected' : '' }}>
                                        {{ $mentor->name }} - {{ $mentor->title ?? 'Resume Mentor' }}
                                    </option>
                                @endforeach
                            </select>

                            @error('mentor_id')
                                <small class="rf-error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- UPLOAD --}}
                        <div class="rf-group">
                            <label for="resume">Upload Your Resume <span class="rf-required">*</span></label>

                            <div class="rf-upload" id="resumeUploadBox">
                                <input type="file" name="resume" id="resume" accept=".pdf,.doc,.docx" hidden>

                                <label for="resume" class="rf-upload-label" id="uploadLabel">
                                    <div class="rf-upload-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                    <div class="rf-upload-content">
                                        <strong>Click to upload or drag and drop</strong>
                                        <span>PDF, DOC, DOCX (Max. 5MB)</span>
                                    </div>
                                </label>

                                <div class="rf-selected-file" id="selectedFile" style="display:none;">
                                    <div class="rf-selected-icon"><i class="fa-solid fa-file-pdf"></i></div>
                                    <div class="rf-selected-info">
                                        <strong id="fileName">Resume.pdf</strong>
                                        <span id="fileSize">0 KB</span>
                                    </div>
                                    <button type="button" class="rf-remove-file" id="removeFile" aria-label="Remove resume">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </div>

                            @error('resume')
                                <small class="rf-error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- REVIEW TYPE --}}
                        <div class="rf-group">
                            <label for="review_type">What type of review do you need? <span class="rf-required">*</span></label>

                            <select name="review_type" id="review_type" required>
                                <option value="">Select review type</option>
                                @foreach (['General Resume Review', 'ATS Optimization', 'Job Specific Review', 'Career Change', 'Experienced Professional', 'Fresher Resume'] as $type)
                                    <option value="{{ $type }}" {{ old('review_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                                @endforeach
                            </select>

                            @error('review_type')
                                <small class="rf-error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- GOAL --}}
                        <div class="rf-group">
                            <label for="goal">What is your goal? <span class="rf-required">*</span></label>

                            <input
                                type="text"
                                name="goal"
                                id="goal"
                                value="{{ old('goal') }}"
                                placeholder="I want to improve my resume for job applications in software development."
                                required
                            >

                            @error('goal')
                                <small class="rf-error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- FOCUS --}}
                        <div class="rf-group">
                            <label>What areas would you like feedback on? <span class="rf-required">*</span></label>

                            <div class="rf-checks">
                                @foreach (['Overall Structure', 'Skills Section', 'Experience', 'Projects'] as $focus)
                                    <label class="rf-check">
                                        <input
                                            type="checkbox"
                                            name="feedback_focus[]"
                                            value="{{ $focus }}"
                                            {{ in_array($focus, old('feedback_focus', [])) ? 'checked' : '' }}
                                        >
                                        <span>{{ $focus }}</span>
                                    </label>
                                @endforeach
                            </div>

                            @error('feedback_focus')
                                <small class="rf-error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- TIME + NOTES --}}
                        <div class="rf-row">
                            <div class="rf-group">
                                <label for="preferred_completion_time">Preferred Completion Time</label>

                                <select name="preferred_completion_time" id="preferred_completion_time">
                                    <option value="">Select time</option>
                                    @foreach (['Within 1 day', 'Within 3 days', 'Within 5 days', 'Within 7 days'] as $time)
                                        <option value="{{ $time }}" {{ old('preferred_completion_time') === $time ? 'selected' : '' }}>{{ $time }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="rf-group">
                                <label for="additional_instructions">Additional Notes</label>

                                <input
                                    type="text"
                                    name="additional_instructions"
                                    id="additional_instructions"
                                    value="{{ old('additional_instructions') }}"
                                    placeholder="Any specific instructions for the mentor..."
                                >
                            </div>
                        </div>

                        <button type="submit" class="rf-btn rf-btn-primary rf-submit" id="submitRequestBtn">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Submit Request</span>
                        </button>

                        <div class="rf-secure">
                            <i class="fa-solid fa-shield-halved"></i>
                            Your resume will be sent to the mentor after submission.
                        </div>

                    </form>
                </div>
            </div>


            {{-- REQUEST HISTORY --}}
            <div class="rf-section" id="recent-requests">
                <div class="rf-card">

                    <div class="rf-card-header">
                        <div class="rf-card-title">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            Your Recent Requests
                        </div>
                        <span class="rf-card-count">{{ $totalRequests }} Requests</span>
                    </div>

                    @if($myRequests->count() > 0)

                        <div class="rf-table-wrap">
                            <table class="rf-table">
                                <thead>
                                    <tr>
                                        <th>Review Type</th>
                                        <th>Mentor</th>
                                        <th>Status</th>
                                        <th>Requested</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($myRequests as $request)
                                        @php
                                            $st = $statusMap[$request->status] ?? $statusMap['pending'];
                                            $mentorName = $request->mentor->name ?? 'Unassigned';
                                        @endphp

                                        <tr>
                                            <td data-label="Review Type"><span class="rf-topic-cell">{{ $request->review_type }}</span></td>

                                            <td data-label="Mentor">
                                                <div class="rf-person">
                                                    <div class="rf-person-avatar">{{ strtoupper(substr($mentorName, 0, 1)) }}</div>
                                                    <div class="rf-person-name">{{ $mentorName }}</div>
                                                </div>
                                            </td>

                                            <td data-label="Status">
                                                <span class="rf-pill {{ $st[0] }}">
                                                    <i class="{{ $st[2] }}"></i>
                                                    {{ $st[1] }}
                                                </span>
                                            </td>

                                            <td data-label="Requested">
                                                <span class="rf-date-cell">
                                                    {{ $request->created_at ? $request->created_at->format('d M Y') : '—' }}
                                                </span>
                                            </td>

                                            <td data-label="Action">
                                                <button type="button" class="rf-link" data-modal-target="#requestModal{{ $request->id }}">
                                                    View
                                                    <i class="fa-solid fa-arrow-right"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($myRequests->hasPages())
                            <div class="rf-pagination">{{ $myRequests->links() }}</div>
                        @endif

                    @else

                        <div class="rf-table-empty">
                            <i class="fa-solid fa-inbox"></i>
                            <strong>No Requests Yet</strong>
                            <span>Submit your resume to get feedback from a mentor.</span>

                            <div class="rf-table-empty-action">
                                <a href="#submit-resume-request" class="rf-btn rf-btn-outline">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    Submit Request
                                </a>
                            </div>
                        </div>

                    @endif

                </div>
            </div>

        </main>


        {{-- ============ RIGHT SIDEBAR ============ --}}
        <aside class="rf-right-column">

            {{-- SELECT A MENTOR --}}
            <div class="rf-right-box">

                <div class="rf-right-head">
                    <h3 class="rf-right-title">Select a Mentor</h3>
                    <a href="{{ route('employee.mentors.index') }}" class="rf-link">View All</a>
                </div>

                <div class="rf-mentor-list">
                    @forelse ($mentors as $mentor)
                        <div class="rf-mentor-item">
                            <img
                                src="{{ $mentor->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($mentor->name) . '&background=random' }}"
                                alt="{{ $mentor->name }}"
                                class="rf-mentor-avatar"
                            >

                            <div class="rf-mentor-info">
                                <strong>{{ $mentor->name }}</strong>
                                <span>{{ $mentor->title ?? 'Resume Mentor' }}</span>
                            </div>

                            <button
                                type="button"
                                class="rf-select-btn"
                                data-mentor-id="{{ $mentor->id }}"
                                data-mentor-name="{{ $mentor->name }}"
                            >
                                Select
                            </button>
                        </div>
                    @empty
                        <div class="rf-mentor-empty">
                            <i class="fa-solid fa-user-slash"></i>
                            No mentors available right now.
                        </div>
                    @endforelse
                </div>

                @if(method_exists($mentors, 'hasPages') && $mentors->hasPages())
                    <div class="rf-pagination rf-pagination-flush">{{ $mentors->links() }}</div>
                @endif

            </div>


            {{-- PROMO --}}
            <div class="rf-promo">
                <div class="rf-promo-icon"><i class="fa-solid fa-file-circle-check"></i></div>
                <h3 class="rf-promo-title">Stand Out to Recruiters</h3>
                <p class="rf-promo-text">
                    Review students' resumes and provide constructive feedback to help them
                    improve and land the roles they are aiming for.
                </p>
            </div>


            {{-- WHY --}}
            <div class="rf-right-box">
                <h3 class="rf-right-title rf-right-title-spaced">Why Resume Review?</h3>

                <div class="rf-benefit">
                    <div class="rf-benefit-icon"><i class="fa-solid fa-users"></i></div>
                    <div>
                        <div class="rf-benefit-title">Expert Mentors</div>
                        <div class="rf-benefit-text">Verified professionals.</div>
                    </div>
                </div>

                <div class="rf-benefit">
                    <div class="rf-benefit-icon"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <div class="rf-benefit-title">Quick Turnaround</div>
                        <div class="rf-benefit-text">Feedback within days.</div>
                    </div>
                </div>

                <div class="rf-benefit">
                    <div class="rf-benefit-icon"><i class="fa-solid fa-star"></i></div>
                    <div>
                        <div class="rf-benefit-title">Quality Feedback</div>
                        <div class="rf-benefit-text">Actionable insights.</div>
                    </div>
                </div>
            </div>


            {{-- HOW IT WORKS --}}
            <div class="rf-right-box">
                <h3 class="rf-right-title rf-right-title-spaced">How It Works</h3>

                <div class="rf-process">
                    <div class="rf-process-item">
                        <div class="rf-process-number">1</div>
                        <div>
                            <div class="rf-process-title">Submit Request</div>
                            <div class="rf-process-text">Upload your resume and share your goal.</div>
                        </div>
                    </div>

                    <div class="rf-process-item">
                        <div class="rf-process-number">2</div>
                        <div>
                            <div class="rf-process-title">Choose a Mentor</div>
                            <div class="rf-process-text">Select based on expertise and experience.</div>
                        </div>
                    </div>

                    <div class="rf-process-item">
                        <div class="rf-process-number">3</div>
                        <div>
                            <div class="rf-process-title">Get Feedback</div>
                            <div class="rf-process-text">Your mentor reviews and suggests improvements.</div>
                        </div>
                    </div>

                    <div class="rf-process-item">
                        <div class="rf-process-number">4</div>
                        <div>
                            <div class="rf-process-title">Improve &amp; Apply</div>
                            <div class="rf-process-text">Update your resume and apply with confidence.</div>
                        </div>
                    </div>
                </div>
            </div>

        </aside>

    </div>
</div>


{{-- ===================== REQUEST DETAIL MODALS ===================== --}}
@foreach ($myRequests as $request)

    @php
        $st = $statusMap[$request->status] ?? $statusMap['pending'];

        $ratings = [
            'Overall Rating' => $request->overall_rating,
            'Resume Quality' => $request->resume_quality,
            'Relevance'      => $request->relevance,
            'Presentation'   => $request->presentation,
        ];
    @endphp

    <div class="modal fade" id="requestModal{{ $request->id }}" tabindex="-1" aria-labelledby="requestModalLabel{{ $request->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content rf-modal">

                <div class="modal-header">
                    <div>
                        <span class="rf-modal-label">RESUME REVIEW</span>
                        <h5 class="modal-title" id="requestModalLabel{{ $request->id }}">{{ $request->review_type }}</h5>
                        <span class="rf-pill {{ $st[0] }}"><i class="{{ $st[2] }}"></i> {{ $st[1] }}</span>
                    </div>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">

                    <div class="rf-info-grid">
                        <div>
                            <span>Mentor</span>
                            <strong>
                                @if ($request->mentor)
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($request->mentor->name) }}&background=random" width="28" height="28" class="rounded-circle me-1" alt="">
                                    {{ $request->mentor->name }}
                                @else
                                    Unassigned
                                @endif
                            </strong>
                        </div>

                        <div>
                            <span>Requested</span>
                            <strong>{{ $request->created_at ? $request->created_at->format('d M Y, h:i A') : '—' }}</strong>
                        </div>

                        <div>
                            <span>Preferred Completion</span>
                            <strong>{{ $request->preferred_completion_time ?? '—' }}</strong>
                        </div>

                        <div>
                            <span>Resume</span>

                            @if ($request->resume_path)
                                <a href="{{ Storage::url($request->resume_path) }}" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-solid fa-file-arrow-down"></i>
                                    {{ $request->resume_original_name ?? 'View Resume' }}
                                </a>
                            @else
                                <strong>Resume unavailable</strong>
                            @endif
                        </div>
                    </div>

                    @if ($request->goal)
                        <div class="rf-content-block">
                            <span>Goal</span>
                            <p>{{ $request->goal }}</p>
                        </div>
                    @endif

                    @if (!empty($request->feedback_focus))
                        <div class="rf-content-block">
                            <span>Feedback Focus</span>
                            <div class="rf-tags">
                                @foreach ($request->feedback_focus as $focus)
                                    <span>{{ $focus }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <hr>

                    @if ($request->status === 'completed')

                        <div class="rf-feedback-heading">
                            <span class="rf-modal-label">MENTOR FEEDBACK</span>
                            <h5>Your Resume Evaluation</h5>
                        </div>

                        <div class="rf-rating-grid">
                            @foreach ($ratings as $label => $value)
                                <div class="rf-rating-box">
                                    <span>{{ $label }}</span>
                                    <strong>
                                        @if ($value !== null)
                                            {{ $value }}/5 <i class="fa-solid fa-star"></i>
                                        @else
                                            —
                                        @endif
                                    </strong>
                                </div>
                            @endforeach
                        </div>

                        @if ($request->strengths)
                            <div class="rf-feedback-block success">
                                <div class="rf-feedback-icon"><i class="fa-solid fa-circle-check"></i></div>
                                <div>
                                    <strong>Strengths</strong>
                                    <p>{{ $request->strengths }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($request->areas_to_improve)
                            <div class="rf-feedback-block warning">
                                <div class="rf-feedback-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                                <div>
                                    <strong>Areas to Improve</strong>
                                    <p>{{ $request->areas_to_improve }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($request->additional_comments)
                            <div class="rf-feedback-block">
                                <div class="rf-feedback-icon"><i class="fa-solid fa-message"></i></div>
                                <div>
                                    <strong>Additional Comments</strong>
                                    <p>{{ $request->additional_comments }}</p>
                                </div>
                            </div>
                        @endif

                    @else

                        <div class="rf-waiting">
                            <div class="rf-waiting-icon"><i class="fa-regular fa-clock"></i></div>
                            <h4>Feedback Is On The Way</h4>
                            <p>
                                Your mentor hasn't submitted feedback yet.
                                We'll update this request once the review is complete.
                            </p>
                        </div>

                    @endif

                </div>

                <div class="modal-footer">
                    <button type="button" class="rf-btn rf-btn-outline" data-bs-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

@endforeach

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ============ 1. FILE UPLOAD ============
    const fileInput = document.getElementById('resume');
    const uploadBox = document.getElementById('resumeUploadBox');
    const uploadLabel = document.getElementById('uploadLabel');
    const selectedFile = document.getElementById('selectedFile');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const removeFileBtn = document.getElementById('removeFile');

    if (fileInput) {

        fileInput.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                const file = this.files[0];
                const ext = file.name.split('.').pop().toLowerCase();

                if (!['pdf', 'doc', 'docx'].includes(ext)) {
                    alert('Please upload a PDF, DOC, or DOCX file.');
                    this.value = '';
                    return;
                }

                if (file.size > 5 * 1024 * 1024) {
                    alert('File size must be less than 5MB.');
                    this.value = '';
                    return;
                }

                fileName.textContent = file.name;

                const sizeInKB = file.size / 1024;
                fileSize.textContent = sizeInKB >= 1024
                    ? (file.size / (1024 * 1024)).toFixed(2) + ' MB'
                    : sizeInKB.toFixed(1) + ' KB';

                uploadLabel.style.display = 'none';
                selectedFile.style.display = 'flex';
            }
        });

        if (removeFileBtn) {
            removeFileBtn.addEventListener('click', function (e) {
                e.preventDefault();
                fileInput.value = '';
                uploadLabel.style.display = 'flex';
                selectedFile.style.display = 'none';
            });
        }

        if (uploadBox) {
            uploadBox.addEventListener('dragover', function (e) {
                e.preventDefault();
                this.classList.add('drag-over');
            });

            uploadBox.addEventListener('dragleave', function (e) {
                e.preventDefault();
                this.classList.remove('drag-over');
            });

            uploadBox.addEventListener('drop', function (e) {
                e.preventDefault();
                this.classList.remove('drag-over');

                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    fileInput.dispatchEvent(new Event('change'));
                }
            });
        }
    }

    // ============ 2. MENTOR SELECT BUTTONS ============
    function markSelectedMentor(id) {
        document.querySelectorAll('.rf-mentor-item').forEach(function (item) {
            const btn = item.querySelector('.rf-select-btn');
            const active = btn && btn.getAttribute('data-mentor-id') === String(id);
            item.classList.toggle('selected', active);
            if (btn) btn.textContent = active ? 'Selected' : 'Select';
        });
    }

    document.querySelectorAll('.rf-select-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            const selectElement = document.getElementById('mentor_id');
            if (!selectElement) return;

            selectElement.value = this.getAttribute('data-mentor-id');
            selectElement.dispatchEvent(new Event('change'));
            markSelectedMentor(selectElement.value);

            const submitPanel = document.getElementById('submit-resume-request');
            if (submitPanel) {
                submitPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    const mentorSelectEl = document.getElementById('mentor_id');
    if (mentorSelectEl) {
        mentorSelectEl.addEventListener('change', function () { markSelectedMentor(this.value); });
        if (mentorSelectEl.value) markSelectedMentor(mentorSelectEl.value);
    }

    // ============ 3. FORM SUBMISSION ============
    const form = document.getElementById('resumeReviewForm');
    const submitBtn = document.getElementById('submitRequestBtn');

    if (form) {
        form.addEventListener('submit', function (e) {

            const resumeInput = document.getElementById('resume');
            if (!resumeInput || !resumeInput.files || resumeInput.files.length === 0) {
                e.preventDefault();
                alert('Please upload your resume.');
                return false;
            }

            const mentorSelect = document.getElementById('mentor_id');
            if (!mentorSelect || !mentorSelect.value) {
                e.preventDefault();
                alert('Please select a mentor.');
                if (mentorSelect) mentorSelect.focus();
                return false;
            }

            const reviewType = document.getElementById('review_type');
            if (!reviewType || !reviewType.value) {
                e.preventDefault();
                alert('Please select a review type.');
                if (reviewType) reviewType.focus();
                return false;
            }

            const goal = document.getElementById('goal');
            if (!goal || !goal.value.trim()) {
                e.preventDefault();
                alert('Please describe your goal.');
                if (goal) goal.focus();
                return false;
            }

            if (form.querySelectorAll('input[name="feedback_focus[]"]:checked').length === 0) {
                e.preventDefault();
                alert('Please select at least one feedback area.');
                return false;
            }

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i><span>Submitting...</span>';
            }

            return true;
        });
    }

    // ============ 4. MODAL HANDLING ============
    function openModal(item) {
        const target = item.getAttribute('data-modal-target');
        if (!target) return;

        const modal = document.querySelector(target);
        if (!modal) return;

        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modal).show();
            return;
        }

        // Fallback when Bootstrap JS is not loaded
        modal.style.display = 'block';
        modal.classList.add('show');
        document.body.classList.add('modal-open');

        let backdrop = document.querySelector('.modal-backdrop');
        if (!backdrop) {
            backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade show';
            document.body.appendChild(backdrop);
        }

        const closeModal = function () {
            modal.style.display = 'none';
            modal.classList.remove('show');
            document.body.classList.remove('modal-open');
            const bd = document.querySelector('.modal-backdrop');
            if (bd) bd.remove();
        };

        modal.querySelectorAll('.btn-close, .rf-btn-outline').forEach(function (b) {
            b.addEventListener('click', closeModal, { once: true });
        });
    }

    document.querySelectorAll('[data-modal-target]').forEach(function (item) {
        item.addEventListener('click', function () { openModal(this); });
    });

});
</script>

@endsection