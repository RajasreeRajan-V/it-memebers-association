@extends('admin.layout.app')

@section('title', 'Events')

@section('content')
<style>
    .ev-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:20px}
    .ev-head h2{font-size:20px;font-weight:700;color:#0f172a;margin:0}
    .ev-head p{font-size:13px;color:#64748b;margin:4px 0 0}
    .ev-tools{display:flex;gap:10px;flex-wrap:wrap}
    .ev-search{padding:9px 12px;font-size:13px;border:1px solid #d9dee7;border-radius:8px;min-width:220px;outline:none}
    .ev-search:focus{border-color:#3376f2;box-shadow:0 0 0 3px rgba(51,118,242,.12)}
    .ev-btn{display:inline-flex;align-items:center;gap:8px;padding:9px 16px;font-size:13px;font-weight:600;border-radius:8px;border:1px solid transparent;cursor:pointer;text-decoration:none}
    .ev-btn-primary{background:#3376f2;color:#fff}
    .ev-btn-primary:hover{background:#2563eb;color:#fff}
    .ev-table-wrap{background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow-x:auto}
    .ev-table{width:100%;border-collapse:collapse;font-size:13px}
    .ev-table th{padding:12px 16px;text-align:left;font-size:11px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:.6px;background:#f8fafc;border-bottom:1px solid #e5e7eb;white-space:nowrap}
    .ev-table td{padding:14px 16px;color:#475569;border-bottom:1px solid #f1f5f9;vertical-align:middle}
    .ev-table tr:last-child td{border-bottom:none}
    .ev-thumb{width:84px;height:48px;object-fit:cover;border-radius:6px;border:1px solid #e5e7eb;background:#f1f5f9}
    .ev-name{font-weight:600;color:#0f172a}
    .ev-sub{font-size:12px;color:#94a3b8;margin-top:2px}
    .ev-tag{display:inline-block;padding:3px 9px;margin:0 4px 4px 0;font-size:11px;font-weight:600;color:#2563eb;background:#eef4ff;border-radius:20px}
    .ev-tag.site{color:#047857;background:#ecfdf5}
    .ev-status{display:inline-block;padding:3px 10px;font-size:11px;font-weight:600;border-radius:20px}
    .ev-status.upcoming{color:#b45309;background:#fffbeb}
    .ev-status.ongoing{color:#047857;background:#ecfdf5}
    .ev-status.completed{color:#64748b;background:#f1f5f9}
    .ev-actions{display:flex;gap:6px}
    .ev-icon{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;color:#64748b;background:#fff;border:1px solid #e5e7eb;border-radius:8px;cursor:pointer;text-decoration:none;transition:all .15s}
    .ev-icon:hover{color:#2563eb;background:#eef4ff;border-color:#c7dafc}
    .ev-icon.danger:hover{color:#dc2626;background:#fef2f2;border-color:#fecaca}
    .ev-empty{padding:48px 20px;text-align:center;color:#94a3b8}
    .ev-alert{padding:12px 16px;margin-bottom:16px;font-size:13px;color:#047857;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:8px}
</style>

<div class="ev-head">
    <div>
        <h2>Events</h2>
        <p>Manage events and control which audiences can see them.</p>
    </div>

    <div class="ev-tools">
        <form method="GET" action="{{ route('admin.events.index') }}">
            <input type="text" name="search" value="{{ request('search') }}" class="ev-search" placeholder="Search name or location">
        </form>
        <a href="{{ route('admin.events.create') }}" class="ev-btn ev-btn-primary">
            <i class="fa-solid fa-plus"></i> Add Event
        </a>
    </div>
</div>

@if(session('success'))
    <div class="ev-alert">{{ session('success') }}</div>
@endif

<div class="ev-table-wrap">
    <table class="ev-table">
        <thead>
            <tr>
                <th>Banner</th>
                <th>Event</th>
                <th>Date &amp; Time</th>
                <th>Visible To</th>
                <th>Status</th>
                <th style="text-align:right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
                <tr>
                    <td>
                        @if($event->banner)
                            <img src="{{ $event->banner_url }}" alt="" class="ev-thumb">
                        @else
                            <div class="ev-thumb"></div>
                        @endif
                    </td>
                    <td>
                        <div class="ev-name">{{ $event->name }}</div>
                        <div class="ev-sub"><i class="fa-solid fa-location-dot"></i> {{ $event->location }}</div>
                    </td>
                    <td>
                        <div>{{ $event->start_date->format('d M Y') }}
                            @if($event->start_date->ne($event->end_date))
                                – {{ $event->end_date->format('d M Y') }}
                            @endif
                        </div>
                        <div class="ev-sub">
                            {{ \Carbon\Carbon::createFromFormat('H:i:s', $event->start_time)->format('h:i A') }}
                            – {{ \Carbon\Carbon::createFromFormat('H:i:s', $event->end_time)->format('h:i A') }}
                        </div>
                    </td>
                    <td style="max-width:260px">
                        @foreach(($event->visibility ?? []) as $aud)
                            <span class="ev-tag {{ $aud === 'website' ? 'site' : '' }}">
                                {{ $audiences[$aud] ?? ucfirst($aud) }}
                            </span>
                        @endforeach
                    </td>
                    <td><span class="ev-status {{ $event->status }}">{{ ucfirst($event->status) }}</span></td>
                    <td>
                        <div class="ev-actions" style="justify-content:flex-end">
                            <a href="{{ route('admin.events.show', $event) }}" class="ev-icon" title="View"><i class="fa-solid fa-eye"></i></a>
                            <a href="{{ route('admin.events.edit', $event) }}" class="ev-icon" title="Edit"><i class="fa-solid fa-pen"></i></a>
                            <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                                  onsubmit="return confirm('Delete this event? This cannot be undone.');" style="margin:0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ev-icon danger" title="Delete"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <div class="ev-empty">
                            <i class="fa-solid fa-calendar-xmark" style="font-size:28px;margin-bottom:10px"></i>
                            <div>No events yet. Click “Add Event” to create one.</div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top:16px">{{ $events->links() }}</div>
@endsection