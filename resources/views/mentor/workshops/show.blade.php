@extends('layouts.app')

@section('content')
<style>
    /* =========================================================
       MENTOR WORKSHOP DETAILS
       Clean, responsive, light-blue SaaS interface
    ========================================================== */
    .wsx {
        --primary: #3376f2;
        --primary-dark: #245fd4;
        --primary-soft: #eef4ff;
        --primary-tint: #f7faff;
        --text: #172033;
        --muted: #718096;
        --line: #dce8fa;
        --surface: #ffffff;
        --page: #f7f9fd;
        --success: #16834a;
        --success-soft: #eaf8f0;
        --warning: #a9650a;
        --warning-soft: #fff6e8;
        --danger: #c33b43;
        --danger-soft: #fff0f0;
        width: min(1160px, 100%);
        margin: 0 auto;
        padding: 30px 22px 64px;
        color: var(--text);
        font-size: 14px;
        line-height: 1.6;
    }

    .wsx *,
    .wsx *::before,
    .wsx *::after { box-sizing: border-box; }

    .wsx a { color: var(--primary); text-decoration: none; }
    .wsx a:hover { color: var(--primary-dark); text-decoration: underline; }

    /* Header */
    .wsx-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #64748b !important;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 18px;
        transition: color .2s ease;
    }
    .wsx-back:hover { color: var(--primary) !important; }

    .wsx-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 22px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }
    .wsx-head-main { min-width: 0; flex: 1 1 420px; }
    .wsx-title {
        margin: 10px 0 13px;
        color: #172033;
        font-size: clamp(25px, 3vw, 32px);
        line-height: 1.2;
        letter-spacing: -.8px;
        font-weight: 750;
        overflow-wrap: anywhere;
    }
    .wsx-meta { display: flex; flex-wrap: wrap; gap: 8px; }
    .wsx-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        min-height: 30px;
        padding: 5px 11px;
        border: 1px solid #e6ecf5;
        border-radius: 999px;
        background: #fff;
        color: #64748b;
        font-size: 12px;
        font-weight: 550;
    }
    .wsx-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 9px;
        flex: 0 1 auto;
    }
    .wsx-actions form { margin: 0; }

    /* Layout and cards */
    .wsx-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 310px;
        gap: 22px;
        align-items: start;
    }
    .wsx-main { min-width: 0; }
    .wsx-side { position: sticky; top: 18px; min-width: 0; }
    .wsx-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 17px;
        padding: 22px;
        margin-bottom: 18px;
        box-shadow: 0 4px 18px rgba(25, 52, 94, .035);
    }
    .wsx-card > h3 {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0 0 7px;
        color: #1b2940;
        font-size: 16px;
        line-height: 1.4;
        font-weight: 700;
        letter-spacing: -.2px;
    }
    .wsx-card h4 {
        margin: 20px 0 7px;
        color: #7b8799;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .075em;
        font-weight: 700;
    }
    .wsx-sub { margin: 0 0 17px; color: var(--muted); font-size: 13px; }
    .wsx-text { white-space: pre-line; overflow-wrap: anywhere; color: #475569; }
    .wsx-empty {
        padding: 13px 14px;
        border: 1px dashed #dce5f2;
        border-radius: 11px;
        background: #fafcff;
        color: #8995a7;
        font-size: 13px;
    }

    /* Status labels */
    .wsx-badge {
        display: inline-flex;
        align-items: center;
        width: fit-content;
        padding: 5px 11px;
        border: 1px solid transparent;
        border-radius: 999px;
        background: var(--primary-soft);
        color: var(--primary-dark);
        font-size: 11px;
        line-height: 1.3;
        font-weight: 750;
        letter-spacing: .025em;
        text-transform: capitalize;
    }
    .wsx-badge.ok { background: var(--success-soft); color: var(--success); }
    .wsx-badge.warn { background: var(--warning-soft); color: var(--warning); }
    .wsx-badge.bad { background: var(--danger-soft); color: var(--danger); }
    .wsx-badge.gray { background: #f0f3f8; color: #667085; }

    /* Statistics */
    .wsx-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 22px;
    }
    .wsx-stat {
        position: relative;
        overflow: hidden;
        min-height: 88px;
        padding: 16px 18px;
        border: 1px solid #dce8fa;
        border-radius: 15px;
        background: linear-gradient(135deg, #fff 0%, #f7faff 100%);
    }
    .wsx-stat b {
        display: block;
        margin-bottom: 3px;
        color: #1c2c49;
        font-size: 23px;
        line-height: 1.25;
        font-weight: 750;
        letter-spacing: -.5px;
        overflow-wrap: anywhere;
    }
    .wsx-stat span { color: #7b8799; font-size: 12px; font-weight: 550; }

    /* Activity rows */
    .wsx-row {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 15px 0;
        border-top: 1px solid #edf1f7;
    }
    .wsx-row:first-of-type { padding-top: 9px; border-top: 0; }
    .wsx-num {
        display: flex;
        flex: 0 0 30px;
        width: 30px;
        height: 30px;
        align-items: center;
        justify-content: center;
        border: 1px solid #dce8ff;
        border-radius: 10px;
        background: #eff5ff;
        color: var(--primary);
        font-size: 12px;
        font-weight: 750;
    }
    .wsx-row-content { min-width: 0; flex: 1; }
    .wsx-row-title { color: #27364d; font-size: 14px; font-weight: 700; }
    .wsx-row-hint { margin-top: 2px; color: #8792a4; font-size: 12px; }
    .wsx-row-description { margin-top: 6px; color: #536176; font-size: 13px; white-space: pre-line; }

    /* Resource links */
    .wsx-link-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-top: 1px solid #edf1f7;
    }
    .wsx-link-row:first-of-type { border-top: 0; }
    .wsx-resource-link {
        min-width: 0;
        overflow-wrap: anywhere;
        font-size: 13px;
        font-weight: 650;
    }
    .wsx-link-row form { flex: 0 0 auto; margin: 0; }

    /* Buttons */
    .wsx-btn {
        display: inline-flex;
        min-height: 39px;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        border: 1px solid var(--primary);
        border-radius: 10px;
        background: var(--primary);
        color: #fff !important;
        font-family: inherit;
        font-size: 12px;
        line-height: 1.25;
        font-weight: 700;
        text-align: center;
        text-decoration: none !important;
        white-space: normal;
        cursor: pointer;
        transition: background .2s ease, border-color .2s ease, box-shadow .2s ease, transform .2s ease;
    }
    .wsx-btn:hover {
        border-color: var(--primary-dark);
        background: var(--primary-dark);
        color: #fff !important;
        box-shadow: 0 5px 12px rgba(51, 118, 242, .16);
        transform: translateY(-1px);
    }
    .wsx-btn:focus-visible { outline: 3px solid #cfe0ff; outline-offset: 2px; }
    .wsx-btn.ghost {
        border-color: #dfe7f2;
        background: #fff;
        color: #475569 !important;
    }
    .wsx-btn.ghost:hover { border-color: #bcd1f7; background: #f5f8ff; color: var(--primary-dark) !important; }
    .wsx-btn.danger { border-color: #f2d4d4; background: #fff; color: var(--danger) !important; }
    .wsx-btn.danger:hover { border-color: #efbcbc; background: #fff5f5; box-shadow: none; }
    .wsx-btn.sm { min-height: 34px; padding: 7px 12px; font-size: 11px; }

    /* Forms: soft blue fields and clear focus state */
    .wsx-field { min-width: 0; margin-bottom: 15px; }
    .wsx-field:last-child { margin-bottom: 0; }
    .wsx-field label {
        display: block;
        margin: 0 0 6px;
        color: #42516a;
        font-size: 12px;
        font-weight: 700;
    }
    .wsx-field input[type="text"],
    .wsx-field input[type="url"],
    .wsx-field input[type="file"],
    .wsx-field select,
    .wsx-field textarea {
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #dce7f7;
        border-radius: 10px;
        outline: none;
        background: #f5f8ff;
        color: #26364d;
        font-family: inherit;
        font-size: 13px;
        line-height: 1.45;
        box-shadow: inset 0 1px 2px rgba(29, 58, 104, .025);
        transition: border-color .2s ease, background .2s ease, box-shadow .2s ease;
    }
    .wsx-field input::placeholder,
    .wsx-field textarea::placeholder { color: #9aa8bb; }
    .wsx-field input[type="file"] { padding: 8px 10px; color: #68778d; }
    .wsx-field input[type="file"]::file-selector-button {
        margin-right: 10px;
        padding: 6px 10px;
        border: 0;
        border-radius: 7px;
        background: #e7efff;
        color: #2f65d6;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }
    .wsx-field textarea { min-height: 96px; resize: vertical; }
    .wsx-field input:focus,
    .wsx-field select:focus,
    .wsx-field textarea:focus {
        border-color: #78a5ff;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(51, 118, 242, .12);
    }
    .wsx-field input:disabled,
    .wsx-field select:disabled,
    .wsx-field textarea:disabled { opacity: .65; cursor: not-allowed; }
    .wsx-two { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .wsx-form-divider { margin-top: 19px; padding-top: 18px; border-top: 1px solid #edf1f7; }

    /* Feedback */
    .wsx-alert {
        margin-bottom: 16px;
        padding: 12px 15px;
        border: 1px solid transparent;
        border-radius: 11px;
        font-size: 13px;
        font-weight: 550;
    }
    .wsx-alert.ok { border-color: #ccebd8; background: #effaf3; color: #187344; }
    .wsx-alert.err { border-color: #f4d0d0; background: #fff3f3; color: #b8323b; }
    .wsx-note { margin-top: 10px; padding: 12px 14px; border-radius: 11px; background: #f3f7ff; color: #5d6f8a; font-size: 12px; }

    /* Q&A component styling */
    .wsx-q { display: flex; gap: 12px; padding: 16px 0; border-top: 1px solid #edf1f7; }
    .wsx-q:first-of-type { padding-top: 5px; border-top: 0; }
    .wsx-avatar {
        display: flex;
        flex: 0 0 36px;
        width: 36px;
        height: 36px;
        align-items: center;
        justify-content: center;
        border: 1px solid #dce8ff;
        border-radius: 50%;
        background: #eff5ff;
        color: var(--primary);
        font-size: 13px;
        font-weight: 750;
    }
    .wsx-q-body { min-width: 0; flex: 1; }
    .wsx-q-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-wrap: wrap; }
    .wsx-q-name { color: #334155; font-size: 13px; font-weight: 700; }
    .wsx-q-time { margin-left: 5px; color: #96a0af; font-size: 11px; font-weight: 450; }
    .wsx-answer { margin-top: 10px; padding: 11px 13px; border-left: 3px solid #76a1f5; border-radius: 0 10px 10px 0; background: #f3f7ff; color: #536176; }
    .wsx-answer small { display: block; margin-bottom: 3px; color: #3971dc; font-size: 10px; font-weight: 750; letter-spacing: .06em; text-transform: uppercase; }

    @media (max-width: 960px) {
        .wsx-grid { grid-template-columns: minmax(0, 1fr) 280px; gap: 16px; }
        .wsx-card { padding: 19px; }
        .wsx-actions { justify-content: flex-start; }
    }
    @media (max-width: 760px) {
        .wsx { padding: 22px 16px 45px; }
        .wsx-grid { grid-template-columns: 1fr; }
        .wsx-side { position: static; }
        .wsx-head { gap: 16px; }
        .wsx-actions { width: 100%; justify-content: flex-start; }
    }
    @media (max-width: 560px) {
        .wsx { padding: 18px 13px 36px; font-size: 13px; }
        .wsx-title { font-size: 25px; }
        .wsx-stats { grid-template-columns: 1fr; gap: 9px; }
        .wsx-stat { min-height: 75px; padding: 13px 15px; }
        .wsx-stat b { font-size: 21px; }
        .wsx-two { grid-template-columns: 1fr; gap: 0; }
        .wsx-card { padding: 17px 15px; border-radius: 14px; }
        .wsx-actions { display: grid; grid-template-columns: 1fr 1fr; }
        .wsx-actions > * { min-width: 0; }
        .wsx-actions .wsx-btn { width: 100%; }
        .wsx-actions form { width: 100%; }
        .wsx-actions form .wsx-btn { width: 100%; }
        .wsx-link-row { align-items: flex-start; }
    }
    @media (max-width: 370px) {
        .wsx-actions { grid-template-columns: 1fr; }
        .wsx-meta { gap: 6px; }
        .wsx-chip { font-size: 11px; }
    }
    .wsx .ws-char-count { display:block; margin-top:4px; color:#8995a7; font-size:10px; text-align:right; }
</style>

@php
    $statusClass = ['published' => 'ok', 'completed' => 'gray', 'cancelled' => 'bad'][$workshop->status] ?? 'gray';
@endphp

<div class="wsx">
    <a href="{{ route('mentor.workshops.index') }}" class="wsx-back">&larr; All workshops</a>

    <div class="wsx-head">
        <div class="wsx-head-main">
            <span class="wsx-badge {{ $statusClass }}">{{ ucfirst($workshop->status) }}</span>
            <h1 class="wsx-title">{{ $workshop->title }}</h1>
            <div class="wsx-meta">
                <span class="wsx-chip">{{ $workshop->workshop_date->format('D, d M Y') }}</span>
                <span class="wsx-chip">{{ substr($workshop->start_time, 0, 5) }} - {{ substr($workshop->end_time, 0, 5) }}</span>
                <span class="wsx-chip">{{ ucfirst($workshop->mode) }}</span>
                @if($workshop->category)
                    <span class="wsx-chip">{{ $workshop->category }}</span>
                @endif
            </div>
        </div>

        <div class="wsx-actions">
            <a class="wsx-btn" href="{{ route('mentor.workshops.participants', $workshop) }}">Participants &amp; Submissions</a>
            <a class="wsx-btn" href="{{ route('mentor.workshops.edit', $workshop) }}">Edit workshop</a>
            @if($workshop->status === 'published')
                <form method="POST" action="{{ route('mentor.workshops.complete', $workshop) }}">
                    @csrf
                    <button type="submit" class="wsx-btn" onclick="return confirm('Mark this workshop as completed?')">Mark completed</button>
                </form>
            @endif
            <form method="POST" action="{{ route('mentor.workshops.destroy', $workshop) }}" onsubmit="return confirm('Delete this workshop? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="wsx-btn danger">Delete workshop</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="wsx-alert ok">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="wsx-alert err">{{ $errors->first() }}</div>
    @endif

    <div class="wsx-stats">
        <div class="wsx-stat">
            <b>{{ $workshop->registrations_count }} / {{ $workshop->max_participants }}</b>
            <span>Registered participants</span>
        </div>
        <div class="wsx-stat">
            <b>{{ ucfirst($workshop->mode) }}</b>
            <span>Workshop mode</span>
        </div>
        <div class="wsx-stat">
            <b>{{ $workshop->activities->count() }}</b>
            <span>Practical activities</span>
        </div>
    </div>

    <div class="wsx-grid">
        {{-- MAIN COLUMN --}}
        <div class="wsx-main">
            <div class="wsx-card">
                <h3>Practical activities</h3>

                @forelse($workshop->activities as $a)
                    <div class="wsx-row">
                        <div class="wsx-num">{{ $loop->iteration }}</div>
                        <div class="wsx-row-content">
                            <div class="wsx-row-title">{{ $a->title }}</div>
                            <div class="wsx-row-hint">
                                {{ $a->duration_minutes ? $a->duration_minutes . ' min' : '' }}
                                @if($a->required_tools)
                                    &middot; {{ $a->required_tools }}
                                @endif
                            </div>
                            @if($a->description)
                                <div class="wsx-row-description">{{ $a->description }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="wsx-empty">No activities added.</div>
                @endforelse
            </div>

            @if($workshop->allow_qa)
                @include('shared.workshops._qa', ['mode' => 'mentor'])
            @endif

            <div class="wsx-card">
                <h3>Resources</h3>
                <p class="wsx-sub">Add slides, source code, PDFs or links. Registered participants can see them.</p>

                @forelse($workshop->resources as $r)
                    <div class="wsx-link-row">
                        <a class="wsx-resource-link"
                           href="{{ $r->type === 'file' ? asset('storage/' . $r->file_path) : $r->url }}"
                           target="_blank" rel="noopener">
                            {{ $r->title }}
                        </a>
                        <form method="POST" action="{{ route('mentor.workshops.resources.destroy', $r) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="wsx-btn danger sm"
                                    onclick="return confirm('Remove this resource?')">Remove</button>
                        </form>
                    </div>
                @empty
                    <div class="wsx-empty">No resources added yet.</div>
                @endforelse

                <form method="POST" enctype="multipart/form-data"
                      action="{{ route('mentor.workshops.resources.store', $workshop) }}"
                      class="wsx-form-divider">
                    @csrf

                    <div class="wsx-two">
                        <div class="wsx-field">
                            <label for="resourceTitle">Resource title</label>
                            <input id="resourceTitle" type="text" name="title" placeholder="e.g. Workshop presentation" required maxlength="150">
                        </div>
                        <div class="wsx-field">
                            <label for="resType">Resource type</label>
                            <select name="type" id="resType">
                                <option value="link">External link</option>
                                <option value="file">Upload a file</option>
                            </select>
                        </div>
                    </div>

                    <div class="wsx-field" id="resUrl">
                        <label for="resourceUrl">Resource URL</label>
                        <input id="resourceUrl" type="url" name="url" placeholder="https://example.com/resource" maxlength="500">
                    </div>

                    <div class="wsx-field" id="resFile" style="display:none">
                        <label for="resourceFile">Choose file <span style="color:#8995a7;font-weight:500">(max 20 MB)</span></label>
                        <input id="resourceFile" type="file" name="file">
                    </div>

                    <button type="submit" class="wsx-btn sm">Add resource</button>
                </form>
            </div>
        </div>

        {{-- SIDEBAR --}}
        <aside class="wsx-side">
            @if($workshop->showsOnlineDetails())
                <div class="wsx-card">
                    <h3>Meeting details</h3>
                    <p class="wsx-sub">Add the platform and meeting link for participants.</p>
                    <form method="POST" action="{{ route('mentor.workshops.meeting-link', $workshop) }}">
                        @csrf
                        @method('PATCH')

                        <div class="wsx-field">
                            <label for="meetingPlatform">Platform</label>
                            <input id="meetingPlatform" type="text" name="platform" maxlength="100"
                                   value="{{ $workshop->platform }}" placeholder="e.g. Google Meet">
                        </div>
                        <div class="wsx-field">
                            <label for="meetingLink">Meeting link</label>
                            <input id="meetingLink" type="url" name="meeting_link" maxlength="500"
                                   value="{{ $workshop->meeting_link }}" placeholder="https://..." required>
                        </div>
                        <button type="submit" class="wsx-btn sm">Save meeting link</button>
                    </form>
                </div>
            @endif

            @if($workshop->showsVenue())
                <div class="wsx-card">
                    <h3>Workshop venue</h3>
                    <div class="wsx-text">{{ $workshop->venue }}</div>
                </div>
            @endif

            @if($workshop->recording_available)
                <div class="wsx-card">
                    <h3>Session recording</h3>
                    <p class="wsx-sub">Share the recording link with registered participants.</p>
                    <form method="POST" action="{{ route('mentor.workshops.recording', $workshop) }}">
                        @csrf
                        @method('PATCH')

                        <div class="wsx-field">
                            <label for="recordingUrl">Recording URL</label>
                            <input id="recordingUrl" type="url" name="recording_url" maxlength="500"
                                   value="{{ $workshop->recording_url }}" placeholder="https://..." required>
                        </div>
                        <button type="submit" class="wsx-btn sm">Save recording</button>
                    </form>
                </div>
            @endif
        </aside>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const resourceType = document.getElementById('resType');
    const resourceUrl = document.getElementById('resUrl');
    const resourceFile = document.getElementById('resFile');
    const urlInput = document.getElementById('resourceUrl');
    const fileInput = document.getElementById('resourceFile');

    if (!resourceType || !resourceUrl || !resourceFile) return;

    function toggleResourceFields() {
        const isFile = resourceType.value === 'file';

        resourceUrl.style.display = isFile ? 'none' : '';
        resourceFile.style.display = isFile ? '' : 'none';

        if (urlInput) {
            urlInput.required = !isFile;
            if (isFile) urlInput.value = '';
        }

        if (fileInput) {
            fileInput.required = isFile;
            if (!isFile) fileInput.value = '';
        }
    }

    resourceType.addEventListener('change', toggleResourceFields);
    toggleResourceFields();
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('input[maxlength], textarea[maxlength]').forEach(function (field) {
        if (field.dataset.counterReady) return;
        field.dataset.counterReady = '1';
        var counter = document.createElement('small');
        counter.className = 'ws-char-count';
        field.insertAdjacentElement('afterend', counter);
        var update = function () { counter.textContent = field.value.length + ' / ' + field.maxLength + ' characters'; };
        field.addEventListener('input', update); update();
    });
});
</script>
@endsection