@extends('admin.layout.app')

@section('content')
<div class="cm-wrap">

    <a href="{{ route('admin.contact-messages.index') }}" class="cm-back">&larr; Back to messages</a>

    @if(session('success'))
        <div class="cm-alert">{{ session('success') }}</div>
    @endif

    <div class="cm-card">
        <div class="cm-top">
            <h1>{{ $message->subject }}</h1>
            <span class="cm-pill {{ $message->is_read ? 'read' : 'new' }}">{{ $message->is_read ? 'Read' : 'New' }}</span>
        </div>

        <div class="cm-meta">
            <div><span>From</span><strong>{{ $message->name }}</strong></div>
            <div><span>Email</span><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></div>
            <div><span>Received</span><strong>{{ $message->created_at->format('d M Y, h:i A') }}</strong></div>
            <div><span>IP</span><strong>{{ $message->ip_address ?? '—' }}</strong></div>
        </div>

        <div class="cm-body">{{ $message->message }}</div>

        <div class="cm-actions">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}" class="cm-btn primary">Reply by email</a>

            <form action="{{ route('admin.contact-messages.toggle-read', $message) }}" method="POST">
                @csrf @method('PATCH')
                <button type="submit" class="cm-btn">Mark as {{ $message->is_read ? 'unread' : 'read' }}</button>
            </form>

            <form action="{{ route('admin.contact-messages.destroy', $message) }}" method="POST"
                  onsubmit="return confirm('Delete this message?')">
                @csrf @method('DELETE')
                <button type="submit" class="cm-btn danger">Delete</button>
            </form>
        </div>
    </div>
</div>

<style>
    .cm-wrap{padding:24px;font-family:'Inter','Segoe UI',Arial,sans-serif;color:#334155;max-width:860px}
    .cm-back{display:inline-block;margin-bottom:14px;color:#64748b;text-decoration:none;font-size:13.5px}
    .cm-back:hover{color:#2563eb}
    .cm-alert{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;padding:10px 14px;border-radius:8px;margin-bottom:14px;font-size:13.5px}
    .cm-card{background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:24px}
    .cm-top{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:18px}
    .cm-top h1{margin:0;font-size:20px;color:#0f172a}
    .cm-pill{padding:3px 10px;border-radius:20px;font-size:11.5px;font-weight:600;white-space:nowrap}
    .cm-pill.new{background:#dbeafe;color:#1d4ed8}
    .cm-pill.read{background:#f1f5f9;color:#64748b}
    .cm-meta{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;padding:16px;background:#f8fafc;border-radius:10px;margin-bottom:20px}
    .cm-meta span{display:block;font-size:11px;text-transform:uppercase;letter-spacing:.6px;color:#94a3b8;margin-bottom:3px}
    .cm-meta strong,.cm-meta a{font-size:13.5px;color:#0f172a;word-break:break-all}
    .cm-body{white-space:pre-wrap;line-height:1.7;font-size:14.5px;color:#334155;padding:4px 2px 22px;border-bottom:1px solid #f1f5f9}
    .cm-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
    .cm-actions form{margin:0}
    .cm-btn{display:inline-block;padding:9px 16px;border:1px solid #e2e8f0;background:#fff;border-radius:8px;font-size:13px;color:#475569;text-decoration:none;cursor:pointer;font-family:inherit}
    .cm-btn:hover{border-color:#3376f2;color:#2563eb}
    .cm-btn.primary{background:#3376f2;border-color:#3376f2;color:#fff}
    .cm-btn.primary:hover{background:#2563eb;color:#fff}
    .cm-btn.danger:hover{border-color:#dc2626;color:#dc2626}
</style>
@endsection