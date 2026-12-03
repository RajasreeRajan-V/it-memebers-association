{{-- Expects: $reg (WebinarRegistration with webinar.mentor), $routePrefix ('employee'|'student') --}}
@php
    $w        = $reg->webinar;
    $attended = $reg->attendance_status === 'attended';
    $absent   = $reg->attendance_status === 'absent';
    $isPast   = $w->scheduled_date->lt(\Illuminate\Support\Carbon::today());
    $time     = $w->scheduled_time ? \Illuminate\Support\Carbon::parse($w->scheduled_time)->format('h:i A') : null;

    if ($attended)                     { $badge = ['✓ Completed', 'wbc-ok']; }
    elseif ($reg->status === 'pending') { $badge = ['⏳ Waitlisted', 'wbc-warn']; }
    elseif ($absent)                   { $badge = ['✗ Absent', 'wbc-bad']; }
    elseif ($isPast)                   { $badge = ['⏳ Attendance pending', 'wbc-warn']; }
    else                               { $badge = ['✓ Registered', 'wbc-reg']; }
@endphp

<div class="sidebar-card wbc-card">
    <div class="wbc-row">
        <div class="wbc-main">
            <div class="wbc-tags">
                <span class="wbc-type">{{ strtoupper($w->type) }}</span>
                @if($w->category)<span class="wbc-cat">{{ strtoupper($w->category) }}</span>@endif
            </div>
            <h3 class="wbc-title">{{ $w->title }}</h3>
            <p class="wbc-meta">
                {{ $w->scheduled_date->format('d M, Y') }}
                @if($time) &middot; {{ $time }} @endif
                @if($w->mentor) &middot; {{ $w->mentor->name }} @endif
                @if($w->platform) &middot; {{ $w->platform }} @endif
            </p>
        </div>
        <span class="wbc-badge {{ $badge[1] }}">{{ $badge[0] }}</span>
    </div>

    <div class="wbc-actions">
        <a href="{{ route($routePrefix . '.webinars.show', $w) }}" class="btn" style="border:1px solid #e5e7eb;padding:7px 16px;font-size:0.8rem;">View Details</a>

        @if($attended && $w->certificate_enabled)
            <a href="{{ route($routePrefix . '.webinars.certificate', $w) }}" target="_blank" class="btn btn-primary" style="padding:7px 16px;font-size:0.8rem;">🏆 Certificate</a>
        @elseif(!$attended && !$w->hasEnded() && !$isPast && $reg->status === 'approved' && $w->meeting_link)
            <a href="{{ $w->meeting_link }}" target="_blank" class="btn btn-primary" style="padding:7px 16px;font-size:0.8rem;">🎥 Join</a>
        @endif
    </div>
</div>

@once
<style>
    .wbc-card   { padding:18px 20px;margin-bottom:14px; }
    .wbc-row    { display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap; }
    .wbc-main   { min-width:0;flex:1; }
    .wbc-tags   { display:flex;gap:6px;margin-bottom:6px; }
    .wbc-type, .wbc-cat { font-size:10px;font-weight:700;padding:3px 8px;border-radius:99px; }
    .wbc-type   { background:#eef4ff;color:#3376F2; }
    .wbc-cat    { background:#fff7e8;color:#b77908; }
    .wbc-title  { font-size:1rem;font-weight:700;margin:0 0 4px; }
    .wbc-meta   { font-size:0.82rem;color:#8c93a3;margin:0; }
    .wbc-badge  { padding:6px 14px;border-radius:8px;font-size:0.78rem;font-weight:600;white-space:nowrap; }
    .wbc-ok     { background:#ecfdf5;color:#047857;border:1px solid #10b981; }
    .wbc-reg    { background:#eef4ff;color:#245fd0;border:1px solid #bcd0fb; }
    .wbc-warn   { background:#fffbeb;color:#b45309;border:1px solid #f59e0b; }
    .wbc-bad    { background:#fef2f2;color:#b91c1c;border:1px solid #ef4444; }
    .wbc-actions{ display:flex;gap:8px;margin-top:14px;flex-wrap:wrap; }
</style>
@endonce
