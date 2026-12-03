@extends('layouts.app')
@section('content')
@include('shared.workshops._styles')

<style>
    /* Workshop create/edit page - scoped UI refresh only */
    .ws-page.ws-workshop-form {
        --wf-blue: #3376f2;
        --wf-blue-dark: #245fd4;
        --wf-ink: #23334d;
        --wf-muted: #74839a;
        --wf-border: #dce7f7;
        max-width: 1040px !important;
        margin: 0 auto;
        padding: 28px 22px 48px;
        color: var(--wf-ink);
    }

    .ws-workshop-form .ws-head {
        display:flex; align-items:center; justify-content:space-between; gap:18px;
        margin-bottom:24px; padding:24px 26px;
        border:1px solid var(--wf-border); border-radius:17px;
        background:linear-gradient(115deg,#f2f7ff 0%,#fff 76%);
        box-shadow:0 5px 20px rgba(37,83,150,.045);
    }
    .ws-workshop-form .ws-head h1 {
        margin:0 0 7px; color:var(--wf-ink);
        font-size:clamp(23px,3vw,29px); font-weight:780; letter-spacing:-.7px;
    }
    .ws-workshop-form .ws-head p { margin:0; color:var(--wf-muted); font-size:13px; line-height:1.6; }

    .ws-workshop-form .ws-card {
        margin-bottom:20px !important; padding:23px 24px;
        border:1px solid var(--wf-border); border-radius:15px;
        background:#fff; box-shadow:0 4px 17px rgba(37,83,150,.04);
    }
    .ws-workshop-form .ws-section-title {
        display:flex; align-items:center; gap:12px;
        margin:0 0 21px; color:var(--wf-ink);
        font-size:17px; font-weight:760; letter-spacing:-.25px;
    }
    .ws-workshop-form .ws-section-title > span {
        display:inline-flex; width:34px; height:34px; flex:0 0 34px;
        align-items:center; justify-content:center; border-radius:10px;
        background:#edf4ff; color:var(--wf-blue);
        font-size:11px; font-weight:800;
    }
    .ws-workshop-form .ws-char-count { display:block; margin-top:5px; color:#8997aa; font-size:10px; text-align:right; }\n    .ws-workshop-form .ws-char-count.near-limit { color:#b7791f; }\n    .ws-workshop-form .ws-char-count.at-limit { color:#c03945; }\n    .ws-workshop-form .ws-hint {
        color:var(--wf-muted); font-size:11px; line-height:1.6;
    }
    .ws-workshop-form .ws-field { min-width:0; margin-bottom:16px; }
    .ws-workshop-form .ws-field:last-child { margin-bottom:0; }
    .ws-workshop-form .ws-field > label {
        display:block; margin-bottom:7px; color:#465873;
        font-size:12px; font-weight:700; line-height:1.45;
    }
    .ws-workshop-form .req { color:#e05252; font-weight:800; }

    .ws-workshop-form input:not([type="checkbox"]):not([type="radio"]),
    .ws-workshop-form select,
    .ws-workshop-form textarea {
        display:block; width:100%; min-height:43px; padding:10px 12px;
        border:1px solid #d7e4f7 !important; border-radius:9px !important;
        outline:none; background:#f6f9ff !important; color:#34445d !important;
        font-family:inherit; font-size:13px !important; line-height:1.5;
        box-shadow:none !important;
        transition:border-color .18s ease,background .18s ease,box-shadow .18s ease;
    }
    .ws-workshop-form textarea { min-height:105px; resize:vertical; }
    .ws-workshop-form input::placeholder,
    .ws-workshop-form textarea::placeholder { color:#9aa8bc; opacity:1; }
    .ws-workshop-form input:focus,
    .ws-workshop-form select:focus,
    .ws-workshop-form textarea:focus {
        border-color:#85aaf2 !important; background:#fff !important;
        box-shadow:0 0 0 3px rgba(51,118,242,.10) !important;
    }
    .ws-workshop-form input[type="file"] {
        min-height:auto !important; padding:9px !important;
        background:#f6f9ff !important;
    }
    .ws-workshop-form input[type="file"]::file-selector-button {
        margin-right:10px; padding:7px 11px; border:0; border-radius:7px;
        background:#e8f0ff; color:#3268ce; font-size:11px; font-weight:700;
        cursor:pointer;
    }
    .ws-workshop-form input[type="checkbox"],
    .ws-workshop-form input[type="radio"] {
        width:15px; height:15px; accent-color:var(--wf-blue);
        vertical-align:middle;
    }
    .ws-workshop-form .ws-row {
        display:flex; align-items:flex-start; gap:15px;
    }
    .ws-workshop-form .ws-row > .ws-field { flex:1 1 0; min-width:0; }

    .ws-workshop-form .ws-radio {
        display:flex; flex-wrap:wrap; align-items:center; gap:10px;
        min-height:43px; padding:7px 10px; border:1px solid #dce7f7;
        border-radius:9px; background:#f7f9ff;
    }
    .ws-workshop-form .ws-radio label,
    .ws-workshop-form .ws-field > label:has(input[type="checkbox"]) {
        display:inline-flex; align-items:center; gap:8px;
        margin:0; color:#52627a; font-size:12px; font-weight:600;
        cursor:pointer;
    }
    .ws-workshop-form .ws-field > label:has(input[type="checkbox"]) {
        padding:12px 13px; border:1px solid #dce7f7;
        border-radius:9px; background:#f7f9ff;
    }

    .ws-workshop-form .ws-btn {
        display:inline-flex; min-height:41px; align-items:center; justify-content:center;
        gap:8px; padding:10px 17px; border:1px solid var(--wf-blue);
        border-radius:9px; background:var(--wf-blue); color:#fff;
        font-family:inherit; font-size:12px; font-weight:750;
        line-height:1.2; text-decoration:none; cursor:pointer;
        transition:all .18s ease;
    }
    .ws-workshop-form .ws-btn:hover {
        border-color:var(--wf-blue-dark); background:var(--wf-blue-dark);
        color:#fff; box-shadow:0 5px 13px rgba(51,118,242,.16);
        transform:translateY(-1px);
    }
    .ws-workshop-form .ws-btn.ghost {
        border-color:#cbdcf7; background:#fff; color:#42618f;
    }
    .ws-workshop-form .ws-btn.ghost:hover {
        border-color:#a9c5f4; background:#f1f6ff; color:var(--wf-blue); box-shadow:none;
    }
    .ws-workshop-form .ws-btn.danger {
        border-color:#f1d1d1; background:#fff6f6; color:#c34b4b;
    }
    .ws-workshop-form .ws-btn.danger:hover {
        border-color:#e9b5b5; background:#ffeded; color:#ad3333; box-shadow:none;
    }
    .ws-workshop-form .ws-btn.sm { min-height:33px; padding:7px 11px; font-size:11px; }

    .ws-workshop-form .ws-alert {
        margin:0 0 18px; padding:14px 16px; border-radius:11px; font-size:12px;
    }
    .ws-workshop-form .ws-alert.err {
        border:1px solid #f0cccc; background:#fff7f7; color:#a83c3c;
    }
    .ws-workshop-form .ws-alert ul { padding-left:18px; }
    .ws-workshop-form .act {
        margin:0 0 13px !important; padding:17px !important;
        border:1px solid #dce8fa !important; border-radius:12px;
        background:#f8faff !important; box-shadow:none !important;
    }
    .ws-workshop-form .act .act-no {
        color:#344b70; font-size:13px; font-weight:750;
    }
    .ws-workshop-form #activities { margin-top:4px; }
    .ws-workshop-form #onlineBox,
    .ws-workshop-form #offlineBox,
    .ws-workshop-form #submissionBox { min-width:0; }
    .ws-workshop-form .ws-form-actions {
        display:flex; justify-content:flex-end; align-items:center;
        gap:10px; padding-top:2px;
    }

    @media (max-width:760px) {
        .ws-page.ws-workshop-form { padding:18px 13px 35px; }
        .ws-workshop-form .ws-head {
            align-items:flex-start; flex-direction:column; padding:19px;
        }
        .ws-workshop-form .ws-head .ws-btn { width:100%; }
        .ws-workshop-form .ws-card { padding:17px 15px; }
        .ws-workshop-form .ws-row { flex-direction:column; gap:0; }
        .ws-workshop-form .ws-row > .ws-field { width:100%; }
        .ws-workshop-form .ws-form-actions {
            display:grid; grid-template-columns:1fr 1fr;
        }
        .ws-workshop-form .ws-form-actions .ws-btn { width:100%; }
    }
    @media (max-width:420px) {
        .ws-workshop-form .ws-section-title { font-size:15px; }
        .ws-workshop-form .act { padding:13px !important; }
        .ws-workshop-form .ws-radio { gap:8px; }
    }
</style>

@php
    $isEdit = $workshop->exists;
    $val    = fn ($k, $d = null) => old($k, $workshop->{$k} ?? $d);
    $acts   = old('activities', $activities);
    if (empty($acts)) { $acts = [[]]; }
    $bool   = fn ($k, $d = 0) => (int) old($k, isset($workshop->{$k}) ? (int) $workshop->{$k} : $d);
@endphp

<div class="ws-page ws-workshop-form" style="max-width:980px">
    <div class="ws-head">
        <div>
            <h1>{{ $isEdit ? 'Edit Workshop' : 'Create Workshop' }}</h1>
            <p>Workshops are published immediately. No admin approval is required.</p>
        </div>
        <a href="{{ route('mentor.workshops.index') }}" class="ws-btn ghost">Back</a>
    </div>

    @if($errors->any())
        <div class="ws-alert err">Please fix the highlighted fields.<ul style="margin:6px 0 0 18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $isEdit ? route('mentor.workshops.update', $workshop) : route('mentor.workshops.store') }}">
        @csrf
        @if($isEdit) @method('PUT') @endif

        {{-- 01 BASIC INFORMATION --}}
        <div class="ws-card" style="margin-bottom:20px">
            <h2 class="ws-section-title"><span>01</span> Basic Information</h2>
            <div class="ws-field"><label>Workshop Title <b class="req">*</b></label>
                <input type="text" name="title" value="{{ $val('title') }}" placeholder="Build Your First Laravel Application" required maxlength="150"></div>
            <div class="ws-row">
                <div class="ws-field"><label>Category <b class="req">*</b></label>
                    <select name="category" required>
                        <option value="">Select category</option>
                        @foreach($categories as $c)<option value="{{ $c }}" @selected($val('category') === $c)>{{ $c }}</option>@endforeach
                    </select></div>
                <div class="ws-field"><label>Target Audience <b class="req">*</b></label>
                    <select name="target_audience" required>
                        @foreach(['both'=>'Students & Employees','students'=>'Students only','employees'=>'Employees only'] as $k=>$l)
                            <option value="{{ $k }}" @selected($val('target_audience','both') === $k)>{{ $l }}</option>
                        @endforeach
                    </select></div>
                <div class="ws-field"><label>Language</label>
                    <input type="text" name="language" value="{{ $val('language') }}" placeholder="English, Malayalam, Hindi" maxlength="60"></div>
            </div>
            <div class="ws-field"><label>Short Description <b class="req">*</b></label>
                <input type="text" name="short_description" maxlength="300" value="{{ $val('short_description') }}" required></div>
            <div class="ws-field"><label>Detailed Description <b class="req">*</b></label>
                <textarea name="description" required maxlength="5000">{{ $val('description') }}</textarea></div>
            <div class="ws-field"><label>Learning Outcomes <b class="req">*</b></label>
                <textarea name="learning_outcomes" required placeholder="One skill per line" maxlength="2000">{{ $val('learning_outcomes') }}</textarea></div>
            <div class="ws-field"><label>Banner Image</label>
                <input type="file" name="banner_image" accept="image/*">
                @if($isEdit && $workshop->banner_image)<div class="ws-hint">A banner is already uploaded. Choose a file only to replace it.</div>@endif</div>
        </div>

        {{-- 02 PRACTICAL ACTIVITIES --}}
        <div class="ws-card" style="margin-bottom:20px">
            <h2 class="ws-section-title"><span>02</span> Practical Activities</h2>
            <p class="ws-hint" style="margin:-8px 0 16px">This is what makes it a workshop. Add every task participants will perform.</p>
            <div id="activities"></div>
            <button type="button" class="ws-btn ghost" id="addActivity"><i class="fa-solid fa-plus"></i> Add Activity</button>
        </div>

        {{-- 03 SCHEDULE & LOCATION --}}
        <div class="ws-card" style="margin-bottom:20px">
            <h2 class="ws-section-title"><span>03</span> Schedule &amp; Location</h2>
            <div class="ws-row">
                <div class="ws-field"><label>Workshop Date <b class="req">*</b></label>
                    <input type="date" name="workshop_date" value="{{ old('workshop_date', $workshop->workshop_date?->format('Y-m-d')) }}" required></div>
                <div class="ws-field"><label>Start Time <b class="req">*</b></label>
                    <input type="time" name="start_time" id="start_time" value="{{ old('start_time', $workshop->start_time ? substr($workshop->start_time,0,5) : '') }}" required></div>
                <div class="ws-field"><label>End Time <b class="req">*</b></label>
                    <input type="time" name="end_time" id="end_time" value="{{ old('end_time', $workshop->end_time ? substr($workshop->end_time,0,5) : '') }}" required></div>
                <div class="ws-field"><label>Duration</label>
                    <input type="text" id="duration" readonly placeholder="Calculated automatically"></div>
            </div>
            <div class="ws-row">
                <div class="ws-field"><label>Mode <b class="req">*</b></label>
                    <select name="mode" id="mode" required>
                        @foreach(['online'=>'Online','offline'=>'Offline','hybrid'=>'Hybrid'] as $k=>$l)
                            <option value="{{ $k }}" @selected($val('mode','online') === $k)>{{ $l }}</option>
                        @endforeach
                    </select></div>
                <div class="ws-field"><label>Registration Deadline</label>
                    <input type="date" name="registration_deadline" value="{{ old('registration_deadline', $workshop->registration_deadline?->format('Y-m-d')) }}"></div>
                <div class="ws-field"><label>Maximum Participants <b class="req">*</b></label>
                    <input type="number" name="max_participants" min="1" value="{{ $val('max_participants') }}" required></div>
            </div>
            <div id="onlineBox" class="ws-row">
                <div class="ws-field"><label>Platform <b class="req">*</b></label>
                    <input type="text" name="platform" value="{{ $val('platform') }}" placeholder="Google Meet, Zoom, Teams" maxlength="100"></div>
                <div class="ws-field"><label>Meeting Link</label>
                    <input type="url" name="meeting_link" value="{{ $val('meeting_link') }}" placeholder="Can be added later" maxlength="500"></div>
            </div>
            <div id="offlineBox">
                <div class="ws-field"><label>Venue / Location <b class="req">*</b></label>
                    <textarea name="venue" style="min-height:70px" maxlength="500">{{ $val('venue') }}</textarea></div>
            </div>
        </div>

        {{-- 04 PARTICIPANT REQUIREMENTS --}}
        <div class="ws-card" style="margin-bottom:20px">
            <h2 class="ws-section-title"><span>04</span> Participant Requirements</h2>
            <div class="ws-row">
                <div class="ws-field"><label>Prerequisites</label><textarea name="prerequisites" placeholder="Basic PHP knowledge" maxlength="1000">{{ $val('prerequisites') }}</textarea></div>
                <div class="ws-field"><label>Required Skills</label><textarea name="required_skills" placeholder="HTML, CSS, PHP" maxlength="500">{{ $val('required_skills') }}</textarea></div>
                <div class="ws-field"><label>Required Software</label><textarea name="required_software" placeholder="VS Code, XAMPP" maxlength="500">{{ $val('required_software') }}</textarea></div>
                <div class="ws-field"><label>Equipment</label><textarea name="equipment" placeholder="Laptop" maxlength="300">{{ $val('equipment') }}</textarea></div>
            </div>
            <div class="ws-field"><label>Preparation Instructions</label>
                <textarea name="preparation_instructions" placeholder="Install VS Code before attending" maxlength="2000">{{ $val('preparation_instructions') }}</textarea></div>
        </div>

        {{-- 05 SUBMISSION & EVALUATION --}}
        <div class="ws-card" style="margin-bottom:20px">
            <h2 class="ws-section-title"><span>05</span> Submission &amp; Evaluation</h2>
            <div class="ws-field"><label>Practical Submission Required <b class="req">*</b></label>
                <div class="ws-radio">
                    <label><input type="radio" name="submission_required" value="1" @checked($bool('submission_required') === 1)> Yes</label>
                    <label><input type="radio" name="submission_required" value="0" @checked($bool('submission_required') === 0)> No</label>
                </div></div>
            <div id="submissionBox">
                <div class="ws-row">
                    <div class="ws-field"><label>Submission Type <b class="req">*</b></label>
                        <select name="submission_type">
                            @foreach(['file'=>'File','zip'=>'ZIP','pdf'=>'PDF','github_url'=>'GitHub URL'] as $k=>$l)
                                <option value="{{ $k }}" @selected($val('submission_type') === $k)>{{ $l }}</option>
                            @endforeach
                        </select></div>
                    <div class="ws-field"><label>Submission Deadline <b class="req">*</b></label>
                        <input type="date" name="submission_deadline" value="{{ old('submission_deadline', $workshop->submission_deadline?->format('Y-m-d')) }}"></div>
                </div>
                <div class="ws-field"><label><input type="checkbox" name="mentor_evaluation" value="1" @checked($bool('mentor_evaluation'))> Mentor evaluates submissions and gives feedback / remarks</label></div>
            </div>
        </div>

        {{-- 06 ADDITIONAL SETTINGS --}}
        <div class="ws-card" style="margin-bottom:20px">
            <h2 class="ws-section-title"><span>06</span> Additional Settings</h2>
            <div class="ws-row">
                <div class="ws-field"><label>Certificate Available <b class="req">*</b></label>
                    <div class="ws-radio">
                        <label><input type="radio" name="certificate_available" value="1" @checked($bool('certificate_available') === 1)> Yes</label>
                        <label><input type="radio" name="certificate_available" value="0" @checked($bool('certificate_available') === 0)> No</label>
                    </div></div>
                <div class="ws-field"><label>Recording Available <b class="req">*</b></label>
                    <div class="ws-radio">
                        <label><input type="radio" name="recording_available" value="1" @checked($bool('recording_available') === 1)> Yes</label>
                        <label><input type="radio" name="recording_available" value="0" @checked($bool('recording_available') === 0)> No</label>
                    </div></div>
                <div class="ws-field"><label>Allow Q&amp;A (optional)</label>
                    <label><input type="checkbox" name="allow_qa" value="1" @checked($bool('allow_qa'))> Questions are handled during the session</label></div>
            </div>
            <div class="ws-field"><label>Additional Instructions</label>
                <textarea name="additional_instructions" maxlength="2000">{{ $val('additional_instructions') }}</textarea>
                <div class="ws-hint">Slides, source code and PDFs can be added after the workshop from the Manage page.</div></div>
        </div>

        <div class="ws-form-actions" style="display:flex;gap:12px;justify-content:flex-end">
            <a href="{{ route('mentor.workshops.index') }}" class="ws-btn ghost">Cancel</a>
            <button type="submit" class="ws-btn">{{ $isEdit ? 'Save Changes' : 'Publish Workshop' }}</button>
        </div>
    </form>
</div>

<script>
(function () {
    var initial = @json(array_values($acts));
    var box = document.getElementById('activities');
    var counter = 0;

    function attachCharacterCounters(root) {
        (root || document).querySelectorAll('input[maxlength], textarea[maxlength]').forEach(function (field) {
            if (field.dataset.counterReady) return;
            field.dataset.counterReady = '1';
            var counterEl = document.createElement('small');
            counterEl.className = 'ws-char-count';
            field.insertAdjacentElement('afterend', counterEl);
            function updateCount() {
                var max = Number(field.getAttribute('maxlength'));
                var length = field.value.length;
                counterEl.textContent = length + ' / ' + max + ' characters';
                counterEl.classList.toggle('near-limit', length >= max * .85 && length < max);
                counterEl.classList.toggle('at-limit', length >= max);
            }
            field.addEventListener('input', updateCount);
            updateCount();
        });
    }
    attachCharacterCounters(document);


    function esc(s) {
        return String(s == null ? '' : s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function addActivity(a) {
        a = a || {};
        var i = counter++;
        var n = 'activities[' + i + ']';
        var el = document.createElement('div');
        el.className = 'ws-card act';
        el.style.cssText = 'background:#f8faff;margin-bottom:14px';
        el.innerHTML =
            '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">' +
            '<strong class="act-no"></strong>' +
            '<button type="button" class="ws-btn danger sm rm">Remove</button></div>' +
            '<div class="ws-field"><label>Activity Title <b class="req">*</b></label><input type="text" name="' + n + '[title]" maxlength="150" value="' + esc(a.title) + '" required></div>' +
            '<div class="ws-field"><label>Activity Description <b class="req">*</b></label><textarea name="' + n + '[description]" maxlength="1000" required>' + esc(a.description) + '</textarea></div>' +
            '<div class="ws-field"><label>Instructions (step by step) <b class="req">*</b></label><textarea name="' + n + '[instructions]" maxlength="2000" required>' + esc(a.instructions) + '</textarea></div>' +
            '<div class="ws-row">' +
            '<div class="ws-field"><label>Required Tools / Software</label><input type="text" name="' + n + '[required_tools]" maxlength="200" value="' + esc(a.required_tools) + '"></div>' +
            '<div class="ws-field"><label>Duration (minutes)</label><input type="number" min="1" name="' + n + '[duration_minutes]" value="' + esc(a.duration_minutes) + '"></div></div>' +
            '<div class="ws-field"><label>Expected Output</label><textarea name="' + n + '[expected_output]" maxlength="1000" style="min-height:60px">' + esc(a.expected_output) + '</textarea></div>' +
            '<div class="ws-field"><label>Reference Materials (documents or links)</label><textarea name="' + n + '[reference_materials]" maxlength="500" style="min-height:60px">' + esc(a.reference_materials) + '</textarea></div>';
        el.querySelector('.rm').addEventListener('click', function () {
            if (box.querySelectorAll('.act').length > 1) { el.remove(); renumber(); }
        });
        box.appendChild(el);
        renumber();
    }

    function renumber() {
        box.querySelectorAll('.act').forEach(function (el, k) {
            el.querySelector('.act-no').textContent = 'Activity ' + (k + 1);
        });
    }

    initial.forEach(addActivity);
    document.getElementById('addActivity').addEventListener('click', function () { addActivity({}); });

    // Online / Offline / Hybrid
    var mode = document.getElementById('mode');
    function syncMode() {
        document.getElementById('onlineBox').style.display  = mode.value === 'offline' ? 'none' : '';
        document.getElementById('offlineBox').style.display = mode.value === 'online'  ? 'none' : '';
    }
    mode.addEventListener('change', syncMode); syncMode();

    // Submission settings
    function syncSubmission() {
        var on = document.querySelector('input[name=submission_required]:checked');
        document.getElementById('submissionBox').style.display = (on && on.value === '1') ? '' : 'none';
    }
    document.querySelectorAll('input[name=submission_required]').forEach(function (r) { r.addEventListener('change', syncSubmission); });
    syncSubmission();

    // Automatic duration
    var s = document.getElementById('start_time'), e = document.getElementById('end_time'), d = document.getElementById('duration');
    function calc() {
        if (!s.value || !e.value) { d.value = ''; return; }
        var a = s.value.split(':'), b = e.value.split(':');
        var m = (b[0] * 60 + +b[1]) - (a[0] * 60 + +a[1]);
        d.value = m > 0 ? Math.floor(m / 60) + ' h ' + (m % 60) + ' min' : 'End time must be after start time';
    }
    s.addEventListener('change', calc); e.addEventListener('change', calc); calc();
})();
</script>
@endsection