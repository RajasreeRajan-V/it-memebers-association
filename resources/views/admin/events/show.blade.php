@extends('admin.layout.app')

@section('title', $event->name)

@section('content')
<style>
.ev-show{max-width:1000px;color:#0f172a}.ev-show-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px}
.ev-show h2{font-size:22px;font-weight:750;margin:0}.ev-show p{color:#64748b;font-size:13px}
.ev-show .ev-panel{background:#fff;border:1px solid #e5eaf2;border-radius:14px;overflow:hidden}
.ev-show .ev-banner{width:100%;max-height:360px;object-fit:cover;display:block}
.ev-show .ev-details{padding:22px;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
.ev-show .ev-label{font-size:11px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;color:#64748b;margin-bottom:5px}
.ev-show .ev-value{font-size:14px;color:#0f172a;overflow-wrap:anywhere}
.ev-show .ev-btn{padding:10px 15px;border-radius:8px;font-size:13px;font-weight:650;text-decoration:none;border:1px solid #d7dfeb;color:#475569;background:#fff}
.ev-show .ev-primary{background:#3376f2;color:#fff;border-color:#3376f2}
.ev-show .ev-tags{padding:0 22px 22px;display:flex;gap:7px;flex-wrap:wrap}
.ev-show .ev-tag{background:#eff6ff;color:#1d4ed8;border-radius:20px;padding:5px 10px;font-size:12px}
@media(max-width:600px){.ev-show .ev-details{grid-template-columns:1fr;padding:16px}.ev-show .ev-tags{padding:0 16px 16px}}
</style>

<div class="ev-show">
    <div class="ev-show-head">
        <div>
            <h2>{{ $event->name }}</h2>
            <p style="margin:5px 0 0">Event details and publishing information</p>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a class="ev-btn" href="{{ route('admin.events.index') }}">Back</a>
            <a class="ev-btn ev-primary" href="{{ route('admin.events.edit', $event) }}">Edit Event</a>
        </div>
    </div>

    <div class="ev-panel">
        @if($event->banner)
            <img class="ev-banner" src="{{ $event->banner_url }}" alt="{{ $event->name }}">
        @endif

        <div class="ev-details">
            <div><div class="ev-label">Category</div><div class="ev-value">{{ $categories[$event->category] ?? ucfirst($event->category) }}</div></div>
            <div><div class="ev-label">Publishing Status</div><div class="ev-value">{{ $statuses[$event->status] ?? ucfirst($event->status) }}</div></div>
            <div><div class="ev-label">Schedule</div><div class="ev-value">{{ $event->start_date->format('d M Y') }} – {{ $event->end_date->format('d M Y') }}</div></div>
            <div><div class="ev-label">Time</div><div class="ev-value">{{ \Illuminate\Support\Carbon::parse($event->start_time)->format('h:i A') }} – {{ \Illuminate\Support\Carbon::parse($event->end_time)->format('h:i A') }}</div></div>
            <div><div class="ev-label">Format</div><div class="ev-value">{{ $formats[$event->format] ?? ucfirst($event->format) }}</div></div>
            <div><div class="ev-label">Venue / City</div><div class="ev-value">{{ $event->location ?: 'Not specified' }}</div></div>
            <div><div class="ev-label">Full Address</div><div class="ev-value">{{ $event->venue_address ?: 'Not specified' }}</div></div>
            <div><div class="ev-label">Online Platform</div><div class="ev-value">{{ $event->online_platform ?: 'Not applicable' }}</div></div>
            <div><div class="ev-label">Meeting Link</div><div class="ev-value">@if($event->meeting_link)<a href="{{ $event->meeting_link }}" target="_blank" rel="noopener">Open meeting link</a>@else Not added @endif</div></div>
            <div><div class="ev-label">Registration</div><div class="ev-value">{{ $event->registration_type === 'paid' ? 'Paid · ₹'.number_format((float)$event->fee, 2) : 'Free' }}</div></div>
            <div><div class="ev-label">Registration Deadline</div><div class="ev-value">{{ $event->registration_deadline?->format('d M Y') ?? 'Not specified' }}</div></div>
            <div><div class="ev-label">Maximum Participants</div><div class="ev-value">{{ $event->max_participants ?: 'No limit' }}</div></div>
            <div><div class="ev-label">Organizer</div><div class="ev-value">{{ $event->organizer_name }} ({{ $organizerTypes[$event->organizer_type] ?? $event->organizer_type }})</div></div>
            <div><div class="ev-label">Organizer Email</div><div class="ev-value">{{ $event->organizer_email ?: 'Not specified' }}</div></div>
            <div><div class="ev-label">Event Visibility</div><div class="ev-value">{{ $event->event_visibility === 'members' ? 'Registered Members Only' : 'Public' }}</div></div>
            <div><div class="ev-label">Certificate</div><div class="ev-value">{{ $event->certificate_available ? 'Available' : 'Not available' }}</div></div>
        </div>

        <div style="padding:0 22px 18px">
            <div class="ev-label">Short Description</div>
            <p style="color:#334155;white-space:pre-line">{{ $event->short_description }}</p>
            @if($event->description)
                <div class="ev-label">Full Description</div>
                <p style="color:#334155;white-space:pre-line">{{ $event->description }}</p>
            @endif
            @if($event->speakers)
                <div class="ev-label">Speakers</div>
                <p style="color:#334155;white-space:pre-line">{{ $event->speakers }}</p>
            @endif
        </div>

        <div class="ev-tags">
            @foreach(($event->visibility ?? []) as $aud)
                <span class="ev-tag">{{ $audiences[$aud] ?? ucfirst($aud) }}</span>
            @endforeach
        </div>
    </div>
</div>
@endsection
