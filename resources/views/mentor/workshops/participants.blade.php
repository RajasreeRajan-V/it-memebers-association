@extends('layouts.app')

@section('content')
@include('shared.workshops._styles')

<style>
    /* Participants page: visual styling only; existing routes and behaviour retained */
    .ws-page.ws-participants-page {
        --p-blue: #3376f2;
        --p-blue-dark: #245fd4;
        --p-ink: #20304a;
        --p-muted: #7b899e;
        --p-border: #dce8fa;
        max-width: 1180px;
        margin: 0 auto;
        padding: 28px 22px 48px;
        color: var(--p-ink);
    }
    .ws-participants-page .ws-head {
        display:flex; align-items:center; justify-content:space-between; gap:18px;
        margin-bottom:22px; padding:23px 25px;
        border:1px solid var(--p-border); border-radius:17px;
        background:linear-gradient(115deg,#f4f8ff,#fff 75%);
        box-shadow:0 5px 18px rgba(38,83,150,.045);
    }
    .ws-participants-page .ws-head h1 {
        margin:0 0 6px; color:var(--p-ink);
        font-size:clamp(22px,3vw,28px); font-weight:780; letter-spacing:-.65px;
    }
    .ws-participants-page .ws-head p { margin:0; color:var(--p-muted); font-size:13px; }
    .ws-participants-page .ws-btn {
        display:inline-flex; min-height:39px; align-items:center; justify-content:center;
        padding:9px 16px; border:1px solid var(--p-blue); border-radius:9px;
        background:var(--p-blue); color:#fff; font-family:inherit; font-size:12px;
        font-weight:750; line-height:1.2; text-decoration:none; cursor:pointer;
        transition:all .18s ease;
    }
    .ws-participants-page .ws-btn:hover {
        border-color:var(--p-blue-dark); background:var(--p-blue-dark); color:#fff;
        box-shadow:0 5px 12px rgba(51,118,242,.17); transform:translateY(-1px);
    }
    .ws-participants-page .ws-btn.ghost {
        border-color:#cbdcf7; background:#fff; color:#42618f;
    }
    .ws-participants-page .ws-btn.ghost:hover {
        border-color:#a9c5f4; background:#f2f7ff; color:var(--p-blue); box-shadow:none;
    }
    .ws-participants-page .ws-btn.sm { min-height:35px; padding:8px 13px; font-size:11px; }
    .ws-participants-page .ws-alert {
        margin:0 0 16px; padding:12px 15px; border:1px solid var(--p-border);
        border-radius:11px; font-size:13px;
    }
    .ws-participants-page .ws-alert.ok { border-color:#c9ebd9; background:#f0fbf5; color:#18794e; }
    .ws-participants-page .ws-alert.err { border-color:#f2d0d0; background:#fff6f6; color:#b42318; }
    .ws-participants-page .ws-card {
        overflow:hidden; border:1px solid var(--p-border); border-radius:15px;
        background:#fff; box-shadow:0 5px 18px rgba(38,83,150,.045);
    }
    .ws-participants-page .ws-attendance-card { margin-bottom:27px; }
    .ws-participants-page .ws-table-wrap { width:100%; overflow-x:auto; }
    .ws-participants-page .ws-table { width:100%; min-width:650px; border-collapse:separate; border-spacing:0; }
    .ws-participants-page .ws-table thead th {
        padding:14px 17px; border-bottom:1px solid #e3ecf9; background:#f4f7ff;
        color:#64748b; font-size:10px; font-weight:800; letter-spacing:.065em;
        text-align:left; text-transform:uppercase; white-space:nowrap;
    }
    .ws-participants-page .ws-table tbody td {
        padding:14px 17px; border-bottom:1px solid #edf2fa;
        color:#40516a; font-size:12px; vertical-align:middle;
    }
    .ws-participants-page .ws-table tbody tr:last-child td { border-bottom:0; }
    .ws-participants-page .ws-table tbody tr:hover td { background:#fbfcff; }
    .ws-participants-page .ws-table select,
    .ws-participants-page .ws-field select,
    .ws-participants-page .ws-field input,
    .ws-participants-page .ws-field textarea {
        display:block; width:100%; min-height:39px; padding:9px 11px;
        border:1px solid #d5e3f7 !important; border-radius:9px !important;
        outline:none; background:#f3f7ff !important; color:#34445d !important;
        font-family:inherit; font-size:12px !important; box-shadow:none !important;
        transition:border-color .18s ease,background .18s ease,box-shadow .18s ease;
    }
    .ws-participants-page .ws-table select { min-width:125px; max-width:155px; }
    .ws-participants-page .ws-field textarea { min-height:92px; resize:vertical; line-height:1.6; }
    .ws-participants-page .ws-table select:focus,
    .ws-participants-page .ws-field select:focus,
    .ws-participants-page .ws-field input:focus,
    .ws-participants-page .ws-field textarea:focus {
        border-color:#80a9f5 !important; background:#fff !important;
        box-shadow:0 0 0 3px rgba(51,118,242,.11) !important;
    }
    .ws-participants-page .ws-badge {
        display:inline-flex; min-height:25px; align-items:center; justify-content:center;
        padding:5px 9px; border:1px solid #e1e9f4; border-radius:999px;
        background:#f5f7fb; color:#65748b; font-size:10px; font-weight:750;
        line-height:1.2; white-space:nowrap;
    }
    .ws-participants-page .ws-badge.green { border-color:#ccebd9; background:#effaf4; color:#198754; }
    .ws-participants-page .ws-badge.amber { border-color:#f4e2bd; background:#fff8e9; color:#a66a12; }
    .ws-participants-page .ws-badge.gray { border-color:#e0e8f3; background:#f3f6fb; color:#65748b; }
    .ws-participants-page .ws-attendance-actions {
        display:flex; align-items:center; flex-wrap:wrap; gap:12px;
        padding:15px 17px; border-top:1px solid #eaf0f9; background:#fbfcff;
    }
    .ws-participants-page .ws-hint { color:var(--p-muted); font-size:11px; line-height:1.55; }
    .ws-participants-page h2 {
        display:flex; align-items:center; gap:10px; margin:0 0 15px;
        color:var(--p-ink); font-size:18px; font-weight:760; letter-spacing:-.3px;
    }
    .ws-participants-page .ws-submission-card { margin-bottom:14px; padding:18px; }
    .ws-participants-page .ws-submission-top {
        display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap;
        gap:10px; padding-bottom:12px; border-bottom:1px solid #edf2fa;
    }
    .ws-participants-page .ws-submission-top strong { color:#2b3b54; font-size:13px; font-weight:750; }
    .ws-participants-page .ws-submission-link {
        display:inline-flex; align-items:center; gap:7px; margin:12px 0;
        color:var(--p-blue); font-size:12px; font-weight:650;
        text-decoration:none; overflow-wrap:anywhere;
    }
    .ws-participants-page .ws-submission-link:hover { color:var(--p-blue-dark); text-decoration:underline; }
    .ws-participants-page .ws-participant-note {
        margin:8px 0 12px; padding:10px 12px; border:1px solid #e2ebf9;
        border-radius:9px; background:#f7f9ff; color:#65748b;
        font-size:11px; line-height:1.6; overflow-wrap:anywhere;
    }
    .ws-participants-page .ws-evaluation-form {
        margin-top:14px; padding:15px; border:1px solid var(--p-border);
        border-radius:12px; background:#f8faff;
    }
    .ws-participants-page .ws-row { gap:13px; }
    .ws-participants-page .ws-field { min-width:0; margin-bottom:12px; }
    .ws-participants-page .ws-field label {
        display:block; margin-bottom:7px; color:#52627a; font-size:11px; font-weight:750;
    }
    .ws-participants-page .ws-empty {
        padding:24px 16px !important; color:#8794a8 !important;
        font-size:12px !important; text-align:center;
    }
    @media(max-width:700px) {
        .ws-page.ws-participants-page { padding:18px 13px 35px; }
        .ws-participants-page .ws-head { align-items:flex-start; flex-direction:column; padding:18px; }
        .ws-participants-page .ws-head .ws-btn { width:100%; }
        .ws-participants-page .ws-submission-card { padding:14px; }
        .ws-participants-page .ws-evaluation-form { padding:12px; }
        .ws-participants-page .ws-attendance-actions { align-items:stretch; flex-direction:column; }
        .ws-participants-page .ws-attendance-actions .ws-btn { width:100%; }
    }
    .ws-participants-page .ws-char-count { display:block; margin-top:4px; color:#8995a7; font-size:10px; text-align:right; }
</style>

<div class="ws-page ws-participants-page">
    <div class="ws-head">
        <div><h1>Participants</h1><p>{{ $workshop->title }}</p></div>
        <a class="ws-btn ghost" href="{{ route('mentor.workshops.show', $workshop) }}">Back to workshop</a>
    </div>

    @if(session('success'))<div class="ws-alert ok">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="ws-alert err">{{ $errors->first() }}</div>@endif

    <form method="POST" action="{{ route('mentor.workshops.attendance', $workshop) }}" class="ws-card ws-attendance-card">
        @csrf
        @method('PUT')
        <div class="ws-table-wrap">
            <table class="ws-table">
                <thead>
                    <tr>
                        <th>Name</th><th>Type</th><th>Registered</th><th>Attendance</th>
                        @if($workshop->submission_required)<th>Submission</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $r)
                        <tr>
                            <td>{{ $r->member->name ?? ('Member #'.$r->member_id) }}</td>
                            <td><span class="ws-badge gray">{{ ucfirst($r->member_type) }}</span></td>
                            <td>{{ $r->created_at->format('d M Y') }}</td>
                            <td>
                                <select name="attendance[{{ $r->id }}]">
                                    @foreach(['pending','present','absent'] as $s)
                                        <option value="{{ $s }}" @selected($r->attendance === $s)>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                            </td>
                            @if($workshop->submission_required)
                                <td>{!! $r->submission ? '<span class="ws-badge green">'.e(ucfirst(str_replace('_',' ',$r->submission->status))).'</span>' : '<span class="ws-badge amber">Not submitted</span>' !!}</td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="5" class="ws-empty">Nobody has registered yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($registrations->count())
            <div class="ws-attendance-actions">
                <button type="submit" class="ws-btn">Save Attendance</button>
                @if($workshop->certificate_available)
                    <span class="ws-hint">Certificates are issued to participants marked present.</span>
                @endif
            </div>
        @endif
    </form>

    @if($workshop->submission_required)
        <h2>Practical Submissions</h2>
        @forelse($registrations->filter(fn ($r) => $r->submission) as $r)
            @php $s = $r->submission; @endphp
            <div class="ws-card ws-submission-card">
                <div class="ws-submission-top">
                    <strong>{{ $r->member->name ?? ('Member #'.$r->member_id) }}</strong>
                    <span class="ws-hint">Submitted {{ $s->created_at->diffForHumans() }}</span>
                </div>
                <div style="margin:8px 0">
                    @if($s->github_url)
                        <a class="ws-submission-link" href="{{ $s->github_url }}" target="_blank" rel="noopener">{{ $s->github_url }}</a>
                    @elseif($s->file_path)
                        <a class="ws-submission-link" href="{{ asset('storage/'.$s->file_path) }}" target="_blank">Download submitted file</a>
                    @endif
                </div>
                @if($s->notes)<div class="ws-participant-note">Participant note: {{ $s->notes }}</div>@endif

                @if($workshop->mentor_evaluation)
                    <form method="POST" action="{{ route('mentor.workshops.submissions.evaluate', $s) }}" class="ws-evaluation-form">
                        @csrf
                        <div class="ws-row">
                            <div class="ws-field">
                                <label>Result</label>
                                <select name="status">
                                    <option value="reviewed" @selected($s->status === 'reviewed')>Reviewed</option>
                                    <option value="needs_changes" @selected($s->status === 'needs_changes')>Needs changes</option>
                                </select>
                            </div>
                            <div class="ws-field">
                                <label>Score (0-100)</label>
                                <input type="number" name="score" min="0" max="100" value="{{ $s->score }}">
                            </div>
                        </div>
                        <div class="ws-field">
                            <label>Feedback / Remarks</label>
                            <textarea name="mentor_remarks" maxlength="1000">{{ $s->mentor_remarks }}</textarea>
                        </div>
                        <button type="submit" class="ws-btn sm">Save Evaluation</button>
                    </form>
                @endif
            </div>
        @empty
            <div class="ws-card ws-empty">No submissions yet.</div>
        @endforelse
    @endif
</div>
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
