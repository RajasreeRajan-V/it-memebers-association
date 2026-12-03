@extends('admin.layout.app')

@section('content')
<div class="cm-wrap">

    <div class="cm-head">
        <div>
            <h1>Contact Messages</h1>
            <p>Messages submitted from the website contact form.
                @if($unreadCount > 0)<strong>{{ $unreadCount }} unread</strong>@endif
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="cm-alert">{{ session('success') }}</div>
    @endif

    <form method="GET" class="cm-filters">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search name, email, subject, message...">
        <select name="status">
            <option value="">All</option>
            <option value="unread" @selected(request('status') === 'unread')>Unread</option>
            <option value="read" @selected(request('status') === 'read')>Read</option>
        </select>
        <button type="submit">Filter</button>
        @if(request()->hasAny(['q', 'status']))
            <a href="{{ route('admin.contact-messages.index') }}" class="cm-clear">Clear</a>
        @endif
    </form>

    <div class="cm-card">
        <table class="cm-table">
            <thead>
                <tr>
                    <th>Sender</th>
                    <th>Subject</th>
                    <th>Received</th>
                    <th>Status</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($messages as $msg)
                <tr class="{{ $msg->is_read ? '' : 'cm-unread' }}">
                    <td>
                        <div class="cm-name">{{ $msg->name }}</div>
                        <div class="cm-email">{{ $msg->email }}</div>
                    </td>
                    <td>
                        <a href="{{ route('admin.contact-messages.show', $msg) }}" class="cm-subject">{{ $msg->subject }}</a>
                        <div class="cm-snippet">{{ \Illuminate\Support\Str::limit($msg->message, 70) }}</div>
                    </td>
                    <td>{{ $msg->created_at->format('d M Y, h:i A') }}</td>
                    <td>
                        <span class="cm-pill {{ $msg->is_read ? 'read' : 'new' }}">{{ $msg->is_read ? 'Read' : 'New' }}</span>
                    </td>
                    <td style="text-align:right; white-space:nowrap">
                        <a href="{{ route('admin.contact-messages.show', $msg) }}" class="cm-btn">View</a>
                        <form action="{{ route('admin.contact-messages.destroy', $msg) }}" method="POST" style="display:inline"
                              onsubmit="return confirm('Delete this message?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="cm-btn danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="cm-empty">No messages yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="cm-pagination">{{ $messages->links() }}</div>
</div>

<style>
    .cm-wrap{padding:24px;font-family:'Inter','Segoe UI',Arial,sans-serif;color:#334155}
    .cm-head h1{margin:0 0 4px;font-size:22px;color:#0f172a}
    .cm-head p{margin:0 0 18px;color:#64748b;font-size:13.5px}
    .cm-head strong{color:#2563eb;margin-left:6px}
    .cm-alert{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;padding:10px 14px;border-radius:8px;margin-bottom:14px;font-size:13.5px}
    .cm-filters{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}
    .cm-filters input,.cm-filters select{padding:9px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:13.5px;background:#fff}
    .cm-filters input{flex:1;min-width:220px}
    .cm-filters button{padding:9px 16px;background:#3376f2;color:#fff;border:none;border-radius:8px;font-weight:600;cursor:pointer}
    .cm-clear{align-self:center;color:#64748b;font-size:13px}
    .cm-card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow-x:auto}
    .cm-table{width:100%;border-collapse:collapse;font-size:13.5px}
    .cm-table th{text-align:left;padding:12px 16px;background:#f8fafc;color:#64748b;font-size:11.5px;text-transform:uppercase;letter-spacing:.6px;border-bottom:1px solid #e5e7eb}
    .cm-table td{padding:14px 16px;border-bottom:1px solid #f1f5f9;vertical-align:top}
    .cm-unread{background:#f5f9ff}
    .cm-unread .cm-name,.cm-unread .cm-subject{font-weight:700}
    .cm-name{color:#0f172a}
    .cm-email,.cm-snippet{color:#94a3b8;font-size:12.5px}
    .cm-subject{color:#0f172a;text-decoration:none}
    .cm-subject:hover{color:#2563eb}
    .cm-pill{padding:3px 10px;border-radius:20px;font-size:11.5px;font-weight:600}
    .cm-pill.new{background:#dbeafe;color:#1d4ed8}
    .cm-pill.read{background:#f1f5f9;color:#64748b}
    .cm-btn{display:inline-block;padding:6px 12px;border:1px solid #e2e8f0;background:#fff;border-radius:6px;font-size:12.5px;color:#475569;text-decoration:none;cursor:pointer}
    .cm-btn:hover{border-color:#3376f2;color:#2563eb}
    .cm-btn.danger:hover{border-color:#dc2626;color:#dc2626}
    .cm-empty{text-align:center;color:#94a3b8;padding:40px !important}
    .cm-pagination{margin-top:16px}
</style>
@endsection