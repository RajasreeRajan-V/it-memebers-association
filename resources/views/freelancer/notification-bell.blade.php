@extends('layouts.app') {{-- change to your layout --}}

@section('content')
<div class="notif-page">

    {{-- Header --}}
    <div class="notif-head">
        <h2>Recent activity</h2>
        <div class="notif-head-right">
            @php $unreadCount = $notifications->getCollection()->whereNull('read_at')->count(); @endphp
            @if($unreadCount > 1)
                <form method="POST" action="{{ route('freelancer.notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="notif-readall">Mark all as read</button>
                </form>
            @endif
            <span class="notif-count">
                {{ $notifications->total() }} {{ \Illuminate\Support\Str::plural('notification', $notifications->total()) }}
            </span>
        </div>
    </div>

    {{-- Timeline --}}
    <div class="notif-list">
        @forelse($notifications as $n)
            @php
                $key = strtolower(($n->type ?? '') . ' ' . $n->title);
                if (str_contains($key, 'proposal')) {
                    $icon = 'fa-circle-exclamation'; $color = '#f59e0b';
                } elseif (str_contains($key, 'article')) {
                    $icon = 'fa-file-lines'; $color = '#8b5cf6';
                } elseif (str_contains($key, 'job')) {
                    $icon = 'fa-briefcase'; $color = '#3364d7';
                } else {
                    $icon = 'fa-bell'; $color = '#3364d7';
                }
                $unread = is_null($n->read_at);
            @endphp

            <div class="notif-row">
                <div class="notif-icon" style="background: {{ $color }}">
                    <i class="fa-solid {{ $icon }}"></i>
                </div>

                <div class="notif-card {{ $unread ? 'is-unread' : '' }}">
                    <div class="notif-body">
                        <a href="{{ route('freelancer.notifications.read', $n->id) }}" class="notif-title">
                            {{ $n->title }}
                            @if($unread)<span class="notif-dot"></span>@endif
                        </a>
                        <p class="notif-msg">{{ $n->message }}</p>
                        <span class="notif-time">{{ $n->created_at->diffForHumans() }}</span>
                    </div>

                    <div class="notif-actions">
                        @if($unread)
                            <form method="POST" action="{{ route('freelancer.notifications.mark-read', $n->id) }}">
                                @csrf
                                <button type="submit" class="notif-btn" title="Mark as read" aria-label="Mark as read">
                                    <i class="fa-solid fa-check"></i>
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('freelancer.notifications.destroy', $n->id) }}"
                              onsubmit="return confirm('Delete this notification?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="notif-btn" title="Delete" aria-label="Delete">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="notif-empty">You have no notifications yet.</div>
        @endforelse
    </div>

    <div class="mt-3">{{ $notifications->links() }}</div>
</div>

<style>
    .notif-page { max-width: 1150px; margin: 0 auto; padding: 32px 16px 56px; }

    .notif-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; gap: 12px; flex-wrap: wrap; }
    .notif-head h2 { font-size: 1.6rem; font-weight: 700; color: #111827; margin: 0; }
    .notif-head-right { display: flex; align-items: center; gap: 16px; }
    .notif-head-right form { margin: 0; }
    .notif-count { font-size: .9rem; color: #6b7280; }
    .notif-readall { background: none; border: 0; color: #3364d7; font-weight: 600; font-size: .85rem; cursor: pointer; padding: 0; }
    .notif-readall:hover { text-decoration: underline; }

    .notif-row { display: flex; gap: 22px; position: relative; padding-bottom: 18px; }
    /* vertical connector line */
    .notif-row:not(:last-child)::before {
        content: ""; position: absolute; left: 22px; top: 46px; bottom: 0;
        width: 2px; background: #e5e7eb;
    }

    .notif-icon {
        width: 46px; height: 46px; flex-shrink: 0; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 17px; z-index: 1;
    }

    .notif-card {
        flex: 1; display: flex; justify-content: space-between; align-items: flex-start; gap: 16px;
        background: #fbfcff; border: 1px solid #dfe6f5; border-radius: 16px;
        padding: 18px 22px; transition: box-shadow .2s, border-color .2s;
    }
    .notif-card:hover { box-shadow: 0 6px 20px rgba(17,24,39,.08); border-color: #c9d6f2; }
    .notif-card:not(.is-unread) { background: #fff; }

    .notif-title { font-size: 1.05rem; font-weight: 600; color: #111827; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
    .notif-title:hover { color: #3364d7; }
    .notif-dot { width: 8px; height: 8px; border-radius: 50%; background: #4f46e5; display: inline-block; }
    .notif-msg { margin: 6px 0 10px; color: #374151; font-size: .95rem; }
    .notif-time { color: #9ca3af; font-size: .85rem; }

    .notif-actions { display: flex; gap: 10px; flex-shrink: 0; }
    .notif-actions form { margin: 0; }
    .notif-btn {
        width: 40px; height: 40px; border-radius: 50%; border: 0; cursor: pointer;
        background: #eef2fb; color: #374151; font-size: 14px;
        display: flex; align-items: center; justify-content: center;
        transition: background .2s, color .2s;
    }
    .notif-btn:hover { background: #dbe6ff; color: #3364d7; }

    .notif-empty { padding: 40px; text-align: center; color: #6b7280; background: #fff; border: 1px solid #dfe6f5; border-radius: 16px; }

    @media (max-width: 576px) {
        .notif-row { gap: 12px; }
        .notif-icon { width: 38px; height: 38px; font-size: 14px; }
        .notif-row:not(:last-child)::before { left: 18px; top: 38px; }
        .notif-card { padding: 14px; flex-direction: column; }
        .notif-actions { align-self: flex-end; }
    }
</style>
@endsection