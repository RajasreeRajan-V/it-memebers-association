@extends('layouts.app')

@section('title', $opportunity->title . ' | Investment Opportunities')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
/* =========================================================
   INVESTMENT DETAILS PAGE — SCOPED STYLES
========================================================= */

.inv-detail-page {
    --id-blue: #2563eb;
    --id-blue-dark: #1d4ed8;
    --id-blue-light: #eff6ff;
    --id-text: #0f172a;
    --id-muted: #64748b;
    --id-border: #e2e8f0;
    --id-bg: #f8fafc;
    color: var(--id-text);
    background: var(--id-bg);
    min-height: 100vh;
    padding-bottom: 60px;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

.inv-detail-page *,
.inv-detail-page *::before,
.inv-detail-page *::after {
    box-sizing: border-box;
}

.inv-detail-page a {
    text-decoration: none;
}

.inv-detail-page .id-container {
    width: min(1200px, calc(100% - 40px));
    margin: 0 auto;
}

/* BUTTONS */
.inv-detail-page .id-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 38px;
    padding: 8px 15px;
    border: 1px solid transparent;
    border-radius: 9px;
    font-family: inherit;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.4;
    cursor: pointer;
    transition: all .18s ease;
    white-space: nowrap;
}

.inv-detail-page .id-btn:hover {
    transform: translateY(-1px);
}

.inv-detail-page .id-btn-primary {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #fff;
    box-shadow: 0 4px 12px rgba(37, 99, 235, .22);
}

.inv-detail-page .id-btn-primary:hover {
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    color: #fff;
    box-shadow: 0 6px 16px rgba(37, 99, 235, .3);
}

.inv-detail-page .id-btn-secondary {
    background: #fff;
    color: #334155;
    border-color: var(--id-border);
    box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
}

.inv-detail-page .id-btn-secondary:hover {
    border-color: #bfdbfe;
    background: var(--id-blue-light);
    color: var(--id-blue);
}

.inv-detail-page .id-btn-danger {
    background: #fff;
    color: #dc2626;
    border-color: #fecaca;
}

.inv-detail-page .id-btn-danger:hover {
    background: #fef2f2;
    border-color: #fca5a5;
    color: #b91c1c;
}

.inv-detail-page .id-btn-success {
    background: #16a34a;
    color: #fff;
    border-color: #16a34a;
    box-shadow: 0 2px 6px rgba(22, 163, 74, .2);
}

.inv-detail-page .id-btn-success:hover {
    background: #15803d;
    border-color: #15803d;
    color: #fff;
}

.inv-detail-page .id-btn-sm {
    min-height: 32px;
    padding: 6px 12px;
    font-size: 11px;
    border-radius: 7px;
}

/* =========================================================
   PAGE HERO / HEADER
========================================================= */
.inv-detail-page .id-hero {
    position: relative;
    overflow: hidden;
    padding: 28px 0 32px;
    background:
        radial-gradient(circle at 50% 15%, rgba(37, 99, 235, .09), transparent 50%),
        linear-gradient(135deg, #ffffff 0%, #f4f8ff 50%, #ebf3ff 100%);
    border-bottom: 1px solid #dce6f8;
    box-shadow: 0 4px 16px rgba(37, 99, 235, 0.04);
}

.inv-detail-page .id-hero-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
    margin-bottom: 22px;
    width: 100%;
}

.inv-detail-page .id-breadcrumb {
    display: inline-flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin: 0;
    color: var(--id-muted);
    font-size: 12px;
}

.inv-detail-page .id-breadcrumb a {
    color: #3b82f6;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.inv-detail-page .id-breadcrumb a:hover {
    color: var(--id-blue-dark);
}

.inv-detail-page .id-breadcrumb i.fa-chevron-right {
    font-size: 9px;
    color: #94a3b8;
}

.inv-detail-page .id-hero-main {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    width: 100%;
}

.inv-detail-page .id-heading {
    min-width: 0;
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.inv-detail-page .id-eyebrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    margin-bottom: 10px;
    padding: 5px 14px;
    border: 1px solid #bfdbfe;
    border-radius: 999px;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 10.5px;
    font-weight: 750;
    letter-spacing: .05em;
    text-transform: uppercase;
    text-align: center;
}

.inv-detail-page .id-title {
    margin: 0 0 10px;
    color: #0f172a;
    font-size: clamp(24px, 3.2vw, 36px);
    font-weight: 800;
    letter-spacing: -.02em;
    line-height: 1.25;
    text-align: center;
    max-width: 820px;
}

.inv-detail-page .id-subtitle {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: center;
    gap: 10px;
    color: var(--id-muted);
    font-size: 12.5px;
    line-height: 1.6;
    text-align: center;
}

.inv-detail-page .id-subtitle-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.inv-detail-page .id-subtitle-item i {
    color: var(--id-blue);
    font-size: 12px;
}

.inv-detail-page .id-separator {
    color: #cbd5e1;
}

.inv-detail-page .id-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin: 0;
    margin-left: auto;
}

.inv-detail-page .id-actions form {
    margin: 0;
}

/* STATUS LABELS */
.inv-detail-page .id-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    width: fit-content;
    padding: 4px 10px;
    border-radius: 999px;
    background: #f1f5f9;
    color: #64748b;
    font-size: 10.5px;
    font-weight: 750;
    white-space: nowrap;
    border: 1px solid transparent;
}

.inv-detail-page .id-status::before {
    content: "";
    width: 6px;
    height: 6px;
    flex-shrink: 0;
    border-radius: 50%;
    background: currentColor;
}

.inv-detail-page .id-status-pending,
.inv-detail-page .id-status-under_review {
    background: #fef3c7;
    color: #b45309;
    border-color: #fde68a;
}

.inv-detail-page .id-status-approved,
.inv-detail-page .id-status-published,
.inv-detail-page .id-status-accepted {
    background: #dcfce7;
    color: #15803d;
    border-color: #bbf7d0;
}

.inv-detail-page .id-status-rejected,
.inv-detail-page .id-status-declined {
    background: #fee2e2;
    color: #b91c1c;
    border-color: #fecaca;
}

.inv-detail-page .id-status-interested {
    background: #eff6ff;
    color: #2563eb;
    border-color: #bfdbfe;
}

.inv-detail-page .id-status-closed,
.inv-detail-page .id-status-completed {
    background: #f3e8ff;
    color: #7c3aed;
    border-color: #e9d5ff;
}

.inv-detail-page .id-status-draft {
    background: #f1f5f9;
    color: #64748b;
    border-color: #e2e8f0;
}

/* =========================================================
   ALERTS
========================================================= */
.inv-detail-page .id-alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 18px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 12px;
    font-size: 12.5px;
    line-height: 1.6;
}

.inv-detail-page .id-alert > i {
    margin-top: 2px;
    font-size: 16px;
}

.inv-detail-page .id-alert-success {
    border-color: #bbf7d0;
    background: #f0fdf4;
    color: #166534;
}

.inv-detail-page .id-alert-error {
    border-color: #fecaca;
    background: #fef2f2;
    color: #991b1b;
}

.inv-detail-page .id-alert-info {
    border-color: #bfdbfe;
    background: #eff6ff;
    color: #1d4ed8;
}

.inv-detail-page .id-alert strong {
    font-weight: 750;
}

/* =========================================================
   SECTION HEADINGS & LAYOUT GRIDS
========================================================= */
.inv-detail-page .id-content {
    padding-top: 26px;
}

.inv-detail-page .id-section-header {
    margin: 38px auto 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    max-width: 680px;
    width: 100%;
}

.inv-detail-page .id-section-header > div {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    width: 100%;
}

.inv-detail-page .id-section-header:first-child {
    margin-top: 0;
}

.inv-detail-page .id-section-eyebrow {
    display: block;
    color: var(--id-blue);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .08em;
    text-transform: uppercase;
    margin-bottom: 4px;
    text-align: center;
}

.inv-detail-page .id-section-title {
    margin: 0;
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -.02em;
    color: #0f172a;
    text-align: center;
}

.inv-detail-page .id-section-desc {
    margin: 4px 0 0;
    font-size: 12.5px;
    color: var(--id-muted);
    line-height: 1.6;
    text-align: center;
}

/* =========================================================
   UNIFORM EQUAL-SIZED GRIDS
========================================================= */

/* 4 STAT BOXES (ROW 1) */
.inv-detail-page .id-stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}

.inv-detail-page .id-stat-tile {
    background: #ffffff;
    border: 1px solid var(--id-border);
    border-radius: 14px;
    padding: 16px 18px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
    display: flex;
    align-items: center;
    gap: 14px;
    min-height: 86px;
    height: 100%;
    min-width: 0;
    transition: transform .2s ease, box-shadow .2s ease;
}

.inv-detail-page .id-stat-tile:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(37, 99, 235, .08);
}

.inv-detail-page .id-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 42px;
    height: 42px;
    border-radius: 11px;
    font-size: 17px;
    flex-shrink: 0;
}

.inv-detail-page .id-stat-icon.blue {
    background: #eff6ff;
    color: #2563eb;
}

.inv-detail-page .id-stat-icon.green {
    background: #ecfdf5;
    color: #10b981;
}

.inv-detail-page .id-stat-icon.purple {
    background: #f5f3ff;
    color: #8b5cf6;
}

.inv-detail-page .id-stat-icon.amber {
    background: #fffbeb;
    color: #f59e0b;
}

.inv-detail-page .id-stat-content {
    min-width: 0;
    flex: 1;
}

.inv-detail-page .id-stat-label {
    display: block;
    color: var(--id-muted);
    font-size: 10.5px;
    font-weight: 750;
    text-transform: uppercase;
    letter-spacing: .04em;
    margin-bottom: 2px;
}

.inv-detail-page .id-stat-val {
    display: block;
    color: #0f172a;
    font-size: 16px;
    font-weight: 800;
    line-height: 1.25;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* 2x2 EQUAL-SIZED DETAIL BOXES (ROW 2) */
.inv-detail-page .id-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 24px;
    align-items: stretch;
}

/* 3 EQUAL-SIZED ENGAGEMENT BOXES (ROW 3) */
.inv-detail-page .id-grid-3 {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 24px;
    align-items: stretch;
}

/* =========================================================
   CARDS & DETAILS
========================================================= */
.inv-detail-page .id-card {
    min-width: 0;
    padding: 22px;
    border: 1px solid var(--id-border);
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 2px 10px rgba(15, 23, 42, .035);
    display: flex;
    flex-direction: column;
    height: 100%;
}

.inv-detail-page .id-card-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 18px;
    padding-bottom: 14px;
    border-bottom: 1px solid #f1f5f9;
}

.inv-detail-page .id-card-title-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
}

.inv-detail-page .id-card-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 38px;
    width: 38px;
    height: 38px;
    border-radius: 11px;
    background: #eff6ff;
    color: var(--id-blue);
    font-size: 15px;
}

.inv-detail-page .id-card-icon.green {
    background: #ecfdf5;
    color: #10b981;
}

.inv-detail-page .id-card-icon.purple {
    background: #f5f3ff;
    color: #8b5cf6;
}

.inv-detail-page .id-card-icon.amber {
    background: #fffbeb;
    color: #f59e0b;
}

.inv-detail-page .id-card-title {
    margin: 0;
    color: #0f172a;
    font-size: 15.5px;
    font-weight: 800;
    line-height: 1.3;
}

.inv-detail-page .id-card-subtitle {
    margin: 2px 0 0;
    color: var(--id-muted);
    font-size: 11.5px;
    line-height: 1.4;
}

.inv-detail-page .id-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 26px;
    height: 26px;
    padding: 0 8px;
    border: 1px solid #bfdbfe;
    border-radius: 999px;
    background: #eff6ff;
    color: #1d4ed8;
    font-size: 11px;
    font-weight: 800;
}

.inv-detail-page .id-card-body {
    flex: 1;
    display: flex;
    flex-direction: column;
}

/* KEY-VALUE DETAIL LIST */
.inv-detail-page .id-kv {
    display: flex;
    flex-direction: column;
    gap: 0;
    margin: 0;
    flex: 1;
}

.inv-detail-page .id-kv-row {
    display: grid;
    grid-template-columns: 145px minmax(0, 1fr);
    gap: 16px;
    padding: 13px 0;
    border-bottom: 1px solid #f1f5f9;
    align-items: baseline;
}

.inv-detail-page .id-kv-row:first-child {
    padding-top: 0;
}

.inv-detail-page .id-kv-row:last-child {
    padding-bottom: 0;
    border-bottom: 0;
}

.inv-detail-page .id-kv-label {
    color: var(--id-muted);
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .03em;
    line-height: 1.5;
}

.inv-detail-page .id-kv-val {
    min-width: 0;
    color: #1e293b;
    font-size: 12.5px;
    font-weight: 500;
    line-height: 1.65;
    overflow-wrap: anywhere;
    white-space: pre-line;
}

.inv-detail-page .id-kv-val strong {
    font-weight: 750;
    color: #0f172a;
}

.inv-detail-page .id-kv-val a {
    color: var(--id-blue);
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.inv-detail-page .id-kv-val a:hover {
    text-decoration: underline;
    color: var(--id-blue-dark);
}

/* DOCUMENTS BLOCK */
.inv-detail-page .id-doc-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 14px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    margin-bottom: 10px;
    transition: all .15s ease;
}

.inv-detail-page .id-doc-item:last-child {
    margin-bottom: 0;
}

.inv-detail-page .id-doc-item:hover {
    border-color: #bfdbfe;
    background: #f1f6ff;
}

.inv-detail-page .id-doc-info {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.inv-detail-page .id-doc-info i {
    font-size: 18px;
    color: var(--id-blue);
}

.inv-detail-page .id-doc-name {
    font-size: 12.5px;
    font-weight: 700;
    color: #0f172a;
}

.inv-detail-page .id-doc-hint {
    font-size: 11px;
    color: var(--id-muted);
}

.inv-detail-page .id-doc-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 7px;
    background: var(--id-blue);
    color: #fff !important;
    font-size: 11px;
    font-weight: 700;
    transition: background .15s;
    white-space: nowrap;
}

.inv-detail-page .id-doc-btn:hover {
    background: var(--id-blue-dark);
}

.inv-detail-page .id-doc-empty {
    font-size: 12px;
    color: var(--id-muted);
    font-style: italic;
}

.inv-detail-page .id-card-note {
    margin-top: auto;
    padding-top: 14px;
    font-size: 11.5px;
    color: var(--id-muted);
    line-height: 1.6;
    border-top: 1px solid #f1f5f9;
}

/* =========================================================
   INTERACTION STREAM CARDS
========================================================= */
.inv-detail-page .id-interaction-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.inv-detail-page .id-interaction {
    padding: 15px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    background: #ffffff;
    box-shadow: 0 1px 3px rgba(15, 23, 42, .03);
    transition: all .2s ease;
}

.inv-detail-page .id-interaction:hover {
    border-color: #bfdbfe;
    background: #fcfdff;
}

.inv-detail-page .id-interaction-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
}

.inv-detail-page .id-person {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.inv-detail-page .id-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 36px;
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #eff6ff;
    color: var(--id-blue);
    font-size: 14px;
}

.inv-detail-page .id-person-name {
    margin: 0;
    color: #0f172a;
    font-size: 12.5px;
    font-weight: 750;
    line-height: 1.35;
    overflow-wrap: anywhere;
}

.inv-detail-page .id-person-meta {
    margin-top: 1px;
    color: var(--id-muted);
    font-size: 10.5px;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.inv-detail-page .id-date {
    color: #94a3b8;
    font-size: 10px;
    font-weight: 600;
    margin-top: 2px;
}

.inv-detail-page .id-message {
    margin: 10px 0 0;
    padding: 9px 12px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid #edf2f7;
    color: #334155;
    font-size: 11.5px;
    line-height: 1.65;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

.inv-detail-page .id-approved-note {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin-top: 10px;
    padding: 10px 12px;
    border: 1px solid #bbf7d0;
    border-radius: 8px;
    background: #f0fdf4;
    color: #166534;
    font-size: 11px;
    line-height: 1.6;
    overflow-wrap: anywhere;
}

.inv-detail-page .id-approved-note i {
    margin-top: 2px;
}

.inv-detail-page .id-response-form {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px dashed #e2e8f0;
}

.inv-detail-page .id-input {
    width: 100%;
    min-height: 36px;
    padding: 8px 11px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    outline: none;
    background: #fff;
    color: #0f172a;
    font-family: inherit;
    font-size: 12px;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.inv-detail-page .id-input:focus {
    border-color: var(--id-blue);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
}

.inv-detail-page .id-input::placeholder {
    color: #94a3b8;
}

.inv-detail-page .id-response-actions {
    display: flex;
    gap: 8px;
    width: 100%;
}

.inv-detail-page .id-response-actions .id-btn {
    flex: 1;
}

/* UNIFORM EMPTY STATES */
.inv-detail-page .id-empty-state {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 32px 18px;
    border: 1.5px dashed #cbd5e1;
    border-radius: 12px;
    background: #fafcff;
    text-align: center;
    min-height: 220px;
}

.inv-detail-page .id-empty-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 44px;
    height: 44px;
    margin-bottom: 12px;
    border-radius: 12px;
    background: #eff6ff;
    color: var(--id-blue);
    font-size: 18px;
}

.inv-detail-page .id-empty-icon.green {
    background: #ecfdf5;
    color: #10b981;
}

.inv-detail-page .id-empty-icon.purple {
    background: #f5f3ff;
    color: #8b5cf6;
}

.inv-detail-page .id-empty-icon.amber {
    background: #fffbeb;
    color: #f59e0b;
}

.inv-detail-page .id-empty-title {
    margin: 0 0 4px;
    color: #1e293b;
    font-size: 13px;
    font-weight: 750;
}

.inv-detail-page .id-empty-text {
    margin: 0;
    color: var(--id-muted);
    font-size: 11.5px;
    line-height: 1.6;
    max-width: 240px;
}

/* =========================================================
   EQUAL-SIZED GUIDANCE & COMPLIANCE CARDS
========================================================= */
.inv-detail-page .id-guidance-card {
    background: #ffffff;
    border: 1px solid var(--id-border);
    border-radius: 16px;
    padding: 22px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.inv-detail-page .id-checklist {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin: 14px 0 18px;
}

.inv-detail-page .id-checklist-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 12px;
    color: #334155;
    line-height: 1.6;
}

.inv-detail-page .id-checklist-item i {
    color: #16a34a;
    margin-top: 3px;
    font-size: 12px;
    flex-shrink: 0;
}

.inv-detail-page .id-checklist-item i.info-icon {
    color: var(--id-blue);
}

.inv-detail-page .id-guidance-btn {
    margin-top: auto;
    width: 100%;
}

/* =========================================================
   RESPONSIVE BREAKPOINTS
========================================================= */
@media (max-width: 1080px) {
    .inv-detail-page .id-stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .inv-detail-page .id-grid-3 {
        grid-template-columns: 1fr;
    }

    .inv-detail-page .id-grid-2 {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .inv-detail-page .id-hero-top {
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 12px;
    }

    .inv-detail-page .id-breadcrumb {
        justify-content: center;
    }

    .inv-detail-page .id-hero-main {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .inv-detail-page .id-actions {
        justify-content: center;
        width: 100%;
        margin-left: 0;
    }

    .inv-detail-page .id-actions .id-btn {
        flex: 1 1 auto;
    }
}

@media (max-width: 560px) {
    .inv-detail-page .id-container {
        width: calc(100% - 24px);
    }

    .inv-detail-page .id-stats-grid {
        grid-template-columns: 1fr;
    }

    .inv-detail-page .id-kv-row {
        grid-template-columns: 1fr;
        gap: 4px;
    }

    .inv-detail-page .id-card {
        padding: 16px;
    }

    .inv-detail-page .id-guidance-card {
        padding: 16px;
    }
}
</style>
@endpush

@section('content')
@php
    $o = $opportunity;
    $base = $role . '.investments.';
@endphp

<div class="inv-detail-page">

    {{-- =====================================================
         HERO / PROJECT HEADER
    ====================================================== --}}
    <section class="id-hero">
        <div class="id-container">

            <div class="id-hero-top">
                <div class="id-breadcrumb">
                    <a href="{{ route($base . 'index') }}">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Investment Opportunities</span>
                    </a>
                    <i class="fa-solid fa-chevron-right"></i>
                    <span>Opportunity Details</span>
                </div>

                <div class="id-actions">
                    <a class="id-btn id-btn-secondary" href="{{ route($base . 'index') }}">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back</span>
                    </a>

                    @if($o->status !== 'closed')
                        <a class="id-btn id-btn-secondary" href="{{ route($base . 'edit', $o) }}">
                            <i class="fa-solid fa-pen"></i>
                            <span>Edit</span>
                        </a>
                    @endif

                    @if(in_array($o->status, ['draft', 'rejected']))
                        <form method="POST" action="{{ route($base . 'submit', $o) }}">
                            @csrf
                            <button class="id-btn id-btn-primary" type="submit">
                                <i class="fa-solid fa-paper-plane"></i>
                                <span>Submit for Review</span>
                            </button>
                        </form>
                    @endif

                    @if(in_array($o->status, ['approved', 'pending']))
                        <form method="POST"
                              action="{{ route($base . 'close', $o) }}"
                              onsubmit="return confirm('Close this project? It will be hidden from investors.')">
                            @csrf
                            <button class="id-btn id-btn-danger" type="submit">
                                <i class="fa-solid fa-circle-stop"></i>
                                <span>Close</span>
                            </button>
                        </form>
                    @endif

                    @if(in_array($o->status, ['draft', 'rejected', 'closed']))
                        <form method="POST"
                              action="{{ route($base . 'destroy', $o) }}"
                              onsubmit="return confirm('Delete permanently?')">
                            @csrf
                            @method('DELETE')
                            <button class="id-btn id-btn-danger" type="submit">
                                <i class="fa-solid fa-trash"></i>
                                <span>Delete</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="id-hero-main">

                <div class="id-heading">
                    <div class="id-eyebrow">
                        <i class="fa-solid fa-chart-line"></i>
                        <span>Investment Opportunity</span>
                    </div>

                    <h1 class="id-title">{{ $o->title }}</h1>

                    <div class="id-subtitle">
                        <span class="id-status id-status-{{ \Illuminate\Support\Str::slug((string) $o->status, '_') }}">
                            {{ $o->status_label }}
                        </span>

                        @if($o->industry)
                            <span class="id-separator">•</span>
                            <span class="id-subtitle-item">
                                <i class="fa-solid fa-layer-group"></i>
                                <span>{{ $o->industry }}</span>
                            </span>
                        @endif

                        <span class="id-separator">•</span>
                        <span class="id-subtitle-item">
                            <i class="fa-solid fa-stairs"></i>
                            <span>{{ $o->stage_label }}</span>
                        </span>

                        <span class="id-separator">•</span>
                        <span class="id-subtitle-item">
                            <i class="fa-solid fa-coins"></i>
                            <span>{{ $o->formatted_amount }}</span>
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- =====================================================
         MAIN CONTENT AREA
    ====================================================== --}}
    <div class="id-container id-content">

        {{-- STATUS ALERTS --}}
        @if(session('success'))
            <div class="id-alert id-alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="id-alert id-alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="id-alert id-alert-error">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <div>
                    <strong>Please check your submission.</strong>
                    <div>Please fix the highlighted problems and try again.</div>
                </div>
            </div>
        @endif

        @if($o->status === 'rejected' && $o->rejection_reason)
            <div class="id-alert id-alert-error">
                <i class="fa-solid fa-circle-xmark"></i>
                <div>
                    <strong>Opportunity not approved:</strong>
                    <div>{{ $o->rejection_reason }}</div>
                    <div style="margin-top:5px;font-weight:600;">Edit the project and submit it again.</div>
                </div>
            </div>
        @elseif($o->status === 'pending')
            <div class="id-alert id-alert-info">
                <i class="fa-solid fa-clock"></i>
                <div>
                    <strong>Under review by Tech Leaders Network:</strong>
                    <div>Your opportunity is being verified. It will become visible to prospective investors once published.</div>
                </div>
            </div>
        @endif

        {{-- =====================================================
             1. QUICK FACTS (4 EQUAL-SIZED STAT BOXES)
        ====================================================== --}}
        <div class="id-stats-grid">
            {{-- BOX 1: FUNDING --}}
            <div class="id-stat-tile">
                <div class="id-stat-icon blue">
                    <i class="fa-solid fa-coins"></i>
                </div>
                <div class="id-stat-content">
                    <span class="id-stat-label">Funding Required</span>
                    <strong class="id-stat-val">{{ $o->formatted_amount }}</strong>
                </div>
            </div>

            {{-- BOX 2: STAGE --}}
            <div class="id-stat-tile">
                <div class="id-stat-icon green">
                    <i class="fa-solid fa-seedling"></i>
                </div>
                <div class="id-stat-content">
                    <span class="id-stat-label">Project Stage</span>
                    <strong class="id-stat-val">{{ $o->stage_label }}</strong>
                </div>
            </div>

            {{-- BOX 3: STATUS --}}
            <div class="id-stat-tile">
                <div class="id-stat-icon purple">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div class="id-stat-content">
                    <span class="id-stat-label">Opportunity Status</span>
                    <strong class="id-stat-val">{{ $o->status_label }}</strong>
                </div>
            </div>

            {{-- BOX 4: INDUSTRY --}}
            <div class="id-stat-tile">
                <div class="id-stat-icon amber">
                    <i class="fa-solid fa-layer-group"></i>
                </div>
                <div class="id-stat-content">
                    <span class="id-stat-label">Target Industry</span>
                    <strong class="id-stat-val">{{ $o->industry ?: 'Technology' }}</strong>
                </div>
            </div>
        </div>

        {{-- =====================================================
             2. OPPORTUNITY DETAILS (2x2 EQUAL-SIZED BOXES)
        ====================================================== --}}
        <div class="id-section-header">
            <div>
                <span class="id-section-eyebrow">OPPORTUNITY BLUEPRINT</span>
                <h2 class="id-section-title">Project &amp; Funding Details</h2>
                <p class="id-section-desc">Key details, commercial model, startup identity, and supporting investor assets.</p>
            </div>
        </div>

        <div class="id-grid-2">

            {{-- BOX 1: PROJECT OVERVIEW --}}
            <section class="id-card">
                <div class="id-card-heading">
                    <div class="id-card-title-wrap">
                        <div class="id-card-icon">
                            <i class="fa-solid fa-lightbulb"></i>
                        </div>
                        <div>
                            <h3 class="id-card-title">Project Overview</h3>
                            <p class="id-card-subtitle">Executive summary &amp; value proposition</p>
                        </div>
                    </div>
                </div>

                <div class="id-card-body">
                    <dl class="id-kv">
                        <div class="id-kv-row">
                            <dt class="id-kv-label">Summary</dt>
                            <dd class="id-kv-val">{{ $o->summary }}</dd>
                        </div>

                        @if($o->problem)
                            <div class="id-kv-row">
                                <dt class="id-kv-label">Problem Solved</dt>
                                <dd class="id-kv-val">{{ $o->problem }}</dd>
                            </div>
                        @endif

                        @if($o->target_customers)
                            <div class="id-kv-row">
                                <dt class="id-kv-label">Target Market</dt>
                                <dd class="id-kv-val">{{ $o->target_customers }}</dd>
                            </div>
                        @endif

                        @if($o->business_model)
                            <div class="id-kv-row">
                                <dt class="id-kv-label">Business Model</dt>
                                <dd class="id-kv-val">{{ $o->business_model }}</dd>
                            </div>
                        @endif

                        @if($o->website)
                            <div class="id-kv-row">
                                <dt class="id-kv-label">Official Website</dt>
                                <dd class="id-kv-val">
                                    <a href="{{ $o->website }}" target="_blank" rel="noopener noreferrer">
                                        <span>{{ $o->website }}</span>
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                    </a>
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </section>

            {{-- BOX 2: FUNDING & TRACTION --}}
            <section class="id-card">
                <div class="id-card-heading">
                    <div class="id-card-title-wrap">
                        <div class="id-card-icon green">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <div>
                            <h3 class="id-card-title">Funding &amp; Traction</h3>
                            <p class="id-card-subtitle">Capital allocation &amp; growth metrics</p>
                        </div>
                    </div>
                </div>

                <div class="id-card-body">
                    <dl class="id-kv">
                        <div class="id-kv-row">
                            <dt class="id-kv-label">Funding Ask</dt>
                            <dd class="id-kv-val">
                                <strong>{{ $o->formatted_amount }}</strong>
                            </dd>
                        </div>

                        <div class="id-kv-row">
                            <dt class="id-kv-label">Use of Funds</dt>
                            <dd class="id-kv-val">{{ $o->funds_purpose }}</dd>
                        </div>

                        <div class="id-kv-row">
                            <dt class="id-kv-label">Current Stage</dt>
                            <dd class="id-kv-val">{{ $o->stage_label }}</dd>
                        </div>

                        @if($o->traction)
                            <div class="id-kv-row">
                                <dt class="id-kv-label">Traction &amp; Milestones</dt>
                                <dd class="id-kv-val">{{ $o->traction }}</dd>
                            </div>
                        @else
                            <div class="id-kv-row">
                                <dt class="id-kv-label">Traction</dt>
                                <dd class="id-kv-val text-muted">Early stage &mdash; metrics to be shared in discussion</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </section>

            {{-- BOX 3: COMPANY & FOUNDER PROFILE --}}
            <section class="id-card">
                <div class="id-card-heading">
                    <div class="id-card-title-wrap">
                        <div class="id-card-icon purple">
                            <i class="fa-solid fa-building"></i>
                        </div>
                        <div>
                            <h3 class="id-card-title">Company &amp; Founder</h3>
                            <p class="id-card-subtitle">Entity details &amp; representation</p>
                        </div>
                    </div>
                </div>

                <div class="id-card-body">
                    <dl class="id-kv">
                        @if($o->startupProfile)
                            <div class="id-kv-row">
                                <dt class="id-kv-label">Startup Name</dt>
                                <dd class="id-kv-val">
                                    <strong>{{ $o->startupProfile->startup_name }}</strong>
                                </dd>
                            </div>
                        @endif

                        <div class="id-kv-row">
                            <dt class="id-kv-label">Project Owner</dt>
                            <dd class="id-kv-val">{{ $o->owner_display ?? auth()->user()->name }}</dd>
                        </div>

                        <div class="id-kv-row">
                            <dt class="id-kv-label">Owner Category</dt>
                            <dd class="id-kv-val">{{ $o->owner_type_label }}</dd>
                        </div>

                        <div class="id-kv-row">
                            <dt class="id-kv-label">Sector Focus</dt>
                            <dd class="id-kv-val">{{ $o->industry ?: 'Technology' }}</dd>
                        </div>

                        @if($o->startupProfile?->location)
                            <div class="id-kv-row">
                                <dt class="id-kv-label">Location</dt>
                                <dd class="id-kv-val">{{ $o->startupProfile->location }}</dd>
                            </div>
                        @endif
                    </dl>

                    <div class="id-card-note">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Direct contact details are released to prospective investors only upon your approval.</span>
                    </div>
                </div>
            </section>

            {{-- BOX 4: SUPPORTING DOCUMENTS --}}
            <section class="id-card">
                <div class="id-card-heading">
                    <div class="id-card-title-wrap">
                        <div class="id-card-icon amber">
                            <i class="fa-solid fa-folder-open"></i>
                        </div>
                        <div>
                            <h3 class="id-card-title">Supporting Documents</h3>
                            <p class="id-card-subtitle">Pitch deck &amp; confidential file assets</p>
                        </div>
                    </div>
                </div>

                <div class="id-card-body">
                    {{-- Pitch Deck Item --}}
                    <div class="id-doc-item">
                        <div class="id-doc-info">
                            <i class="fa-solid fa-file-powerpoint"></i>
                            <div>
                                <div class="id-doc-name">Executive Pitch Deck</div>
                                <div class="id-doc-hint">Publicly downloadable by verified investors</div>
                            </div>
                        </div>

                        @if($o->pitch_deck_path)
                            <a class="id-doc-btn" href="{{ route($base . 'documents.download', [$o, 'pitch_deck']) }}">
                                <i class="fa-solid fa-download"></i>
                                <span>Download</span>
                            </a>
                        @else
                            <span class="id-doc-empty">Not uploaded</span>
                        @endif
                    </div>

                    {{-- Confidential Document Item --}}
                    <div class="id-doc-item">
                        <div class="id-doc-info">
                            <i class="fa-solid fa-file-shield" style="color:#8b5cf6;"></i>
                            <div>
                                <div class="id-doc-name">Confidential Documents</div>
                                <div class="id-doc-hint">Protected &mdash; requires your approved access</div>
                            </div>
                        </div>

                        @if($o->confidential_document_path)
                            <a class="id-doc-btn" style="background:#7c3aed;" href="{{ route($base . 'documents.download', [$o, 'confidential']) }}">
                                <i class="fa-solid fa-download"></i>
                                <span>Download</span>
                            </a>
                        @else
                            <span class="id-doc-empty">Not uploaded</span>
                        @endif
                    </div>

                    <div class="id-card-note">
                        <i class="fa-solid fa-lock"></i>
                        <span>Confidential files remain encrypted and are never accessible without an approved document request.</span>
                    </div>
                </div>
            </section>

        </div>

        {{-- =====================================================
             3. INVESTOR ENGAGEMENTS (3-COLUMN EQUAL-SIZED BOXES)
        ====================================================== --}}
        <div class="id-section-header">
            <div>
                <span class="id-section-eyebrow">COMMUNICATION PIPELINE</span>
                <h2 class="id-section-title">Investor Interactions &amp; Requests</h2>
                <p class="id-section-desc">Manage introductions, document releases, and discussion requests from active investors.</p>
            </div>
        </div>

        <div class="id-grid-3">

            {{-- COLUMN 1: INVESTOR INTEREST --}}
            <section class="id-card">
                <div class="id-card-heading">
                    <div class="id-card-title-wrap">
                        <div class="id-card-icon green">
                            <i class="fa-solid fa-handshake"></i>
                        </div>
                        <div>
                            <h3 class="id-card-title">Investor Interest</h3>
                            <p class="id-card-subtitle">Expressed interest &amp; connections</p>
                        </div>
                    </div>
                    <span class="id-count">{{ $o->interests->count() }}</span>
                </div>

                <div class="id-card-body">
                    @forelse($o->interests as $i)
                        <div class="id-interaction-list">
                            <article class="id-interaction">
                                <div class="id-interaction-top">
                                    <div class="id-person">
                                        <div class="id-avatar">
                                            <i class="fa-solid fa-user-tie"></i>
                                        </div>
                                        <div>
                                            <h4 class="id-person-name">{{ $i->investor->name ?? 'Investor' }}</h4>
                                            <div class="id-person-meta">
                                                @if($i->investorProfile?->organization)
                                                    <i class="fa-solid fa-building"></i> {{ $i->investorProfile->organization }}
                                                @else
                                                    Verified Investor
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div style="display:flex;flex-direction:column;align-items:flex-end;gap:4px;">
                                        <span class="id-status id-status-{{ \Illuminate\Support\Str::slug((string) $i->status, '_') }}">
                                            {{ ucfirst($i->status) }}
                                        </span>
                                        <span class="id-date">{{ $i->created_at->format('d M Y') }}</span>
                                    </div>
                                </div>

                                @if($i->message)
                                    <p class="id-message">{{ $i->message }}</p>
                                @endif

                                @if($i->status === 'accepted')
                                    <div class="id-approved-note">
                                        <i class="fa-solid fa-circle-check"></i>
                                        <div>
                                            <strong>Introduction Approved:</strong><br>
                                            Investor Email: {{ $i->investor->email ?? 'Available in contacts' }}
                                        </div>
                                    </div>
                                @endif

                                @if($i->status === 'interested')
                                    <form method="POST"
                                          action="{{ route($base . 'interests.respond', [$o, $i]) }}"
                                          class="id-response-form">
                                        @csrf
                                        <input type="text"
                                               name="owner_response"
                                               class="id-input"
                                               placeholder="Optional note to investor">

                                        <div class="id-response-actions">
                                            <button name="decision" value="accept" class="id-btn id-btn-success id-btn-sm" type="submit">
                                                <i class="fa-solid fa-check"></i> Approve
                                            </button>
                                            <button name="decision" value="decline" class="id-btn id-btn-danger id-btn-sm" type="submit">
                                                <i class="fa-solid fa-xmark"></i> Decline
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </article>
                        </div>
                    @empty
                        <div class="id-empty-state">
                            <div class="id-empty-icon green">
                                <i class="fa-solid fa-user-group"></i>
                            </div>
                            <h4 class="id-empty-title">No investor interest yet</h4>
                            <p class="id-empty-text">Expressions of interest from verified investors will appear here.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- COLUMN 2: DOCUMENT REQUESTS --}}
            <section class="id-card">
                <div class="id-card-heading">
                    <div class="id-card-title-wrap">
                        <div class="id-card-icon purple">
                            <i class="fa-solid fa-file-shield"></i>
                        </div>
                        <div>
                            <h3 class="id-card-title">Document Requests</h3>
                            <p class="id-card-subtitle">Confidential access inquiries</p>
                        </div>
                    </div>
                    <span class="id-count">{{ $o->documentRequests->count() }}</span>
                </div>

                <div class="id-card-body">
                    @forelse($o->documentRequests as $r)
                        <div class="id-interaction-list">
                            <article class="id-interaction">
                                <div class="id-interaction-top">
                                    <div class="id-person">
                                        <div class="id-avatar" style="background:#f5f3ff;color:#8b5cf6;">
                                            <i class="fa-solid fa-file-circle-question"></i>
                                        </div>
                                        <div>
                                            <h4 class="id-person-name">{{ $r->investor->name ?? 'Investor' }}</h4>
                                            <div class="id-person-meta">Requested: {{ $r->type_label }}</div>
                                        </div>
                                    </div>

                                    <span class="id-status id-status-{{ \Illuminate\Support\Str::slug((string) $r->status, '_') }}">
                                        {{ ucfirst($r->status) }}
                                    </span>
                                </div>

                                @if($r->message)
                                    <p class="id-message">{{ $r->message }}</p>
                                @endif

                                @if($r->status === 'pending')
                                    <form method="POST"
                                          action="{{ route($base . 'documents.respond', [$o, $r]) }}"
                                          class="id-response-form">
                                        @csrf
                                        <input type="text"
                                               name="owner_response"
                                               class="id-input"
                                               placeholder="Optional note">

                                        <div class="id-response-actions">
                                            <button name="decision" value="approve" class="id-btn id-btn-success id-btn-sm" type="submit">
                                                <i class="fa-solid fa-check"></i> Approve
                                            </button>
                                            <button name="decision" value="decline" class="id-btn id-btn-danger id-btn-sm" type="submit">
                                                <i class="fa-solid fa-xmark"></i> Decline
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </article>
                        </div>
                    @empty
                        <div class="id-empty-state">
                            <div class="id-empty-icon purple">
                                <i class="fa-solid fa-folder-open"></i>
                            </div>
                            <h4 class="id-empty-title">No document requests</h4>
                            <p class="id-empty-text">Investor requests for confidential documents will appear here.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- COLUMN 3: MEETING REQUESTS --}}
            <section class="id-card">
                <div class="id-card-heading">
                    <div class="id-card-title-wrap">
                        <div class="id-card-icon amber">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <div>
                            <h3 class="id-card-title">Meeting Requests</h3>
                            <p class="id-card-subtitle">One-on-one discussion invites</p>
                        </div>
                    </div>
                    <span class="id-count">{{ $o->meetings->count() }}</span>
                </div>

                <div class="id-card-body">
                    @forelse($o->meetings as $m)
                        <div class="id-interaction-list">
                            <article class="id-interaction">
                                <div class="id-interaction-top">
                                    <div class="id-person">
                                        <div class="id-avatar" style="background:#fffbeb;color:#d97706;">
                                            <i class="fa-solid fa-calendar-days"></i>
                                        </div>
                                        <div>
                                            <h4 class="id-person-name">{{ $m->investor->name ?? 'Investor' }}</h4>
                                            <div class="id-person-meta">Investment Discussion</div>
                                        </div>
                                    </div>

                                    <span class="id-status id-status-{{ \Illuminate\Support\Str::slug((string) $m->status, '_') }}">
                                        {{ ucfirst($m->status) }}
                                    </span>
                                </div>

                                @if($m->message)
                                    <p class="id-message">{{ $m->message }}</p>
                                @endif

                                @if($m->status === 'pending')
                                    <form method="POST"
                                          action="{{ route($base . 'meetings.respond', [$o, $m]) }}"
                                          class="id-response-form">
                                        @csrf
                                        <input type="text"
                                               name="owner_response"
                                               class="id-input"
                                               placeholder="Optional note or meeting link">

                                        <div class="id-response-actions">
                                            <button name="decision" value="approve" class="id-btn id-btn-success id-btn-sm" type="submit">
                                                <i class="fa-solid fa-check"></i> Approve
                                            </button>
                                            <button name="decision" value="decline" class="id-btn id-btn-danger id-btn-sm" type="submit">
                                                <i class="fa-solid fa-xmark"></i> Decline
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </article>
                        </div>
                    @empty
                        <div class="id-empty-state">
                            <div class="id-empty-icon amber">
                                <i class="fa-solid fa-calendar-xmark"></i>
                            </div>
                            <h4 class="id-empty-title">No meeting requests yet</h4>
                            <p class="id-empty-text">Direct meeting and pitch requests from investors will appear here.</p>
                        </div>
                    @endforelse
                </div>
            </section>

        </div>

        {{-- =====================================================
             4. GUIDANCE & PROTOCOL (2 EQUAL-SIZED HELPER BOXES)
        ====================================================== --}}
        <div class="id-section-header">
            <div>
                <span class="id-section-eyebrow">BEST PRACTICES &amp; SECURITY</span>
                <h2 class="id-section-title">Owner Guidance &amp; Confidentiality</h2>
                <p class="id-section-desc">Preparation checklist to maximize deal traction, along with data protection rules.</p>
            </div>
        </div>

        <div class="id-grid-2">

            {{-- BOX 1: FUNDING CHECKLIST --}}
            <div class="id-guidance-card">
                <div>
                    <div class="id-card-heading">
                        <div class="id-card-title-wrap">
                            <div class="id-card-icon">
                                <i class="fa-solid fa-list-check"></i>
                            </div>
                            <div>
                                <h3 class="id-card-title">Funding Preparation Checklist</h3>
                                <p class="id-card-subtitle">Keep your proposal compelling &amp; comprehensive</p>
                            </div>
                        </div>
                    </div>

                    <div class="id-checklist">
                        <div class="id-checklist-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Clearly articulate the core problem your product solves and your unique advantage.</span>
                        </div>
                        <div class="id-checklist-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Explain your revenue model, pricing structure, and target customer profile.</span>
                        </div>
                        <div class="id-checklist-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Specify exact allocation percentages for hiring, R&amp;D, marketing, and runway.</span>
                        </div>
                        <div class="id-checklist-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Ensure your pitch deck and confidential financial metrics are up to date.</span>
                        </div>
                    </div>
                </div>

                @if($o->status !== 'closed')
                    <a href="{{ route($base . 'edit', $o) }}" class="id-btn id-btn-primary id-guidance-btn">
                        <i class="fa-solid fa-pen"></i>
                        <span>Update Opportunity Blueprint</span>
                    </a>
                @endif
            </div>

            {{-- BOX 2: CONFIDENTIALITY REMINDER --}}
            <div class="id-guidance-card">
                <div>
                    <div class="id-card-heading">
                        <div class="id-card-title-wrap">
                            <div class="id-card-icon" style="background:#f1f5f9;color:#334155;">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <div>
                                <h3 class="id-card-title">Confidentiality &amp; Data Security</h3>
                                <p class="id-card-subtitle">Guidelines on document and information release</p>
                            </div>
                        </div>
                    </div>

                    <div class="id-checklist">
                        <div class="id-checklist-item">
                            <i class="fa-solid fa-shield-halved info-icon"></i>
                            <span>Review information requests carefully before approving access to confidential documents.</span>
                        </div>
                        <div class="id-checklist-item">
                            <i class="fa-solid fa-shield-halved info-icon"></i>
                            <span>Share proprietary files only through the approved network portal rather than insecure email.</span>
                        </div>
                        <div class="id-checklist-item">
                            <i class="fa-solid fa-shield-halved info-icon"></i>
                            <span>Direct communication details are exchanged only once both sides confirm mutual interest.</span>
                        </div>
                        <div class="id-checklist-item">
                            <i class="fa-solid fa-shield-halved info-icon"></i>
                            <span>Never disclose proprietary server keys, source code, or banking info in response notes.</span>
                        </div>
                    </div>
                </div>

                <div class="id-card-note" style="margin-top:auto;">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>For assistance with investor relations or term sheets, reach out to Tech Leaders Network support.</span>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
