@extends('layouts.app')

@section('content')
@include('shared.workshops._styles')

<style>
    /* My Workshops page - scoped UI refresh only */
    .ws-page.ws-my-workshops {
        --mw-blue: #3376f2;
        --mw-blue-dark: #245fd4;
        --mw-ink: #24344d;
        --mw-muted: #78879d;
        --mw-border: #dce8f8;
        max-width: 1180px;
        margin: 0 auto;
        padding: 28px 22px 48px;
        color: var(--mw-ink);
    }
    .ws-my-workshops .ws-head {
        display:flex; align-items:center; justify-content:space-between; gap:18px;
        margin-bottom:23px; padding:24px 26px;
        border:1px solid var(--mw-border); border-radius:17px;
        background:linear-gradient(115deg,#f2f7ff 0%,#fff 76%);
        box-shadow:0 5px 20px rgba(37,83,150,.045);
    }
    .ws-my-workshops .ws-head h1 {
        margin:0 0 7px; color:var(--mw-ink);
        font-size:clamp(23px,3vw,29px); font-weight:780; letter-spacing:-.7px;
    }
    .ws-my-workshops .ws-head p { margin:0; color:var(--mw-muted); font-size:13px; line-height:1.6; }
    .ws-my-workshops .ws-btn {
        display:inline-flex; min-height:39px; align-items:center; justify-content:center;
        gap:7px; padding:9px 16px; border:1px solid var(--mw-blue);
        border-radius:9px; background:var(--mw-blue); color:#fff;
        font-family:inherit; font-size:12px; font-weight:750; line-height:1.2;
        text-decoration:none; white-space:nowrap; cursor:pointer; transition:all .18s ease;
    }
    .ws-my-workshops .ws-btn:hover {
        border-color:var(--mw-blue-dark); background:var(--mw-blue-dark); color:#fff;
        box-shadow:0 5px 13px rgba(51,118,242,.16); transform:translateY(-1px);
    }
    .ws-my-workshops .ws-btn.ghost {
        border-color:var(--mw-blue);
        background:var(--mw-blue);
        color:#fff;
    }
    .ws-my-workshops .ws-btn.ghost:hover {
        border-color:var(--mw-blue-dark);
        background:var(--mw-blue-dark);
        color:#fff;
        box-shadow:0 5px 13px rgba(51,118,242,.16);
        transform:translateY(-1px);
    }
    .ws-my-workshops .ws-btn.sm { min-height:33px; padding:7px 12px; font-size:11px; }
    .ws-my-workshops .ws-alert {
        margin:0 0 17px; padding:13px 16px; border:1px solid #ccebd9;
        border-radius:11px; background:#f0fbf5; color:#18794e; font-size:12px; line-height:1.5;
    }
    .ws-my-workshops .ws-card {
        overflow:hidden; border:1px solid var(--mw-border); border-radius:15px;
        background:#fff; box-shadow:0 5px 19px rgba(37,83,150,.045);
    }
    .ws-my-workshops .ws-table-wrap { width:100%; overflow-x:auto; }
    .ws-my-workshops .ws-table {
        width:100%; min-width:850px; border-collapse:separate; border-spacing:0;
    }
    .ws-my-workshops .ws-table thead th {
        padding:15px 16px; border-bottom:1px solid #e3ecf9; background:#f3f7ff;
        color:#66758c; font-size:10px; font-weight:800; letter-spacing:.065em;
        text-align:left; text-transform:uppercase; white-space:nowrap;
    }
    .ws-my-workshops .ws-table tbody td {
        padding:16px; border-bottom:1px solid #edf2fa;
        color:#46566e; font-size:12px; vertical-align:middle;
    }
    .ws-my-workshops .ws-table tbody tr:last-child td { border-bottom:0; }
    .ws-my-workshops .ws-table tbody tr:hover td { background:#fbfcff; }
    .ws-my-workshops .ws-workshop-name {
        display:block; max-width:260px; color:#293a54;
        font-size:12px; font-weight:750; line-height:1.5;
    }
    .ws-my-workshops .ws-mentor-name {
        display:block; margin-top:4px; color:#8795a9; font-size:11px; line-height:1.4;
    }
    .ws-my-workshops .ws-hint { color:var(--mw-muted); font-size:11px; line-height:1.5; }
    .ws-my-workshops .ws-badge {
        display:inline-flex; min-height:25px; align-items:center; justify-content:center;
        padding:5px 9px; border:1px solid #e0e8f3; border-radius:999px;
        background:#f3f6fb; color:#65748b; font-size:10px; font-weight:750;
        line-height:1.2; white-space:nowrap;
    }
    .ws-my-workshops .ws-badge.green { border-color:#ccebd9; background:#effaf4; color:#198754; }
    .ws-my-workshops .ws-badge.red { border-color:#f2d1d1; background:#fff2f2; color:#c34b4b; }
    .ws-my-workshops .ws-badge.amber { border-color:#f4e2bd; background:#fff8e9; color:#a66a12; }
    .ws-my-workshops .ws-badge.gray { border-color:#e0e8f3; background:#f3f6fb; color:#65748b; }
    .ws-my-workshops .ws-certificate-link {
        display:inline-flex; align-items:center; gap:6px; color:var(--mw-blue);
        font-size:11px; font-weight:750; text-decoration:none;
    }
    .ws-my-workshops .ws-certificate-link:hover { color:var(--mw-blue-dark); text-decoration:underline; }
    .ws-my-workshops .ws-empty {
        padding:34px 18px !important; color:#8290a5 !important;
        font-size:12px !important; text-align:center;
    }
    @media(max-width:700px) {
        .ws-page.ws-my-workshops { padding:18px 13px 35px; }
        .ws-my-workshops .ws-head { align-items:flex-start; flex-direction:column; padding:19px; }
        .ws-my-workshops .ws-head .ws-btn { width:100%; }
        .ws-my-workshops .ws-table { min-width:820px; }
    }
</style>

<div class="ws-page ws-my-workshops">
    <div class="ws-head">
        <div>
            <h1>My Workshops</h1>
            <p>Workshops you registered for, with attendance and submission status.</p>
        </div>
        <a href="{{ route($routePrefix.'.index') }}" class="ws-btn ghost">Browse workshops</a>
    </div>

    @if(session('success'))
        <div class="ws-alert ok">{{ session('success') }}</div>
    @endif

    <div class="ws-card">
        <div class="ws-table-wrap">
            <table class="ws-table">
                <thead>
                    <tr>
                        <th>Workshop</th><th>Date</th><th>Mode</th><th>Attendance</th>
                        <th>Submission</th><th>Certificate</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $r)
                        @php $w = $r->workshop; @endphp
                        @continue(! $w)
                        <tr>
                            <td>
                                <strong class="ws-workshop-name">{{ $w->title }}</strong>
                                <span class="ws-mentor-name">{{ $w->mentor->name ?? '' }}</span>
                            </td>
                            <td>{{ $w->workshop_date->format('d M Y') }}</td>
                            <td>{{ ucfirst($w->mode) }}</td>
                            <td>
                                <span class="ws-badge {{ ['present'=>'green','absent'=>'red','pending'=>'amber'][$r->attendance] }}">
                                    {{ ucfirst($r->attendance) }}
                                </span>
                            </td>
                            <td>
                                @if(! $w->submission_required)
                                    -
                                @elseif($r->submission)
                                    <span class="ws-badge green">{{ ucfirst(str_replace('_',' ',$r->submission->status)) }}</span>
                                @else
                                    <span class="ws-badge amber">Pending</span>
                                @endif
                            </td>
                            <td>
                                @if($r->certificate_issued_at)
                                    <a class="ws-certificate-link" href="{{ route($routePrefix.'.certificate', $w) }}" target="_blank">View</a>
                                @else
                                    <span class="ws-hint">—</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route($routePrefix.'.show', $w) }}" class="ws-btn ghost sm">Open</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="ws-empty">You have not registered for any workshop yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
