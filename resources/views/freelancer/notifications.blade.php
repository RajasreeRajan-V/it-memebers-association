@extends('layouts.app') {{-- change to your layout --}}

@section('content')
@php
    $unreadCount = $notifications->getCollection()->whereNull('read_at')->count();
@endphp

<div class="notif-page">

    {{-- Header --}}
    <div class="notif-head">
        <div>
            <h1 class="notif-title-main">Notifications</h1>
            <p class="notif-sub">
                Stay up to date with your proposals, jobs and account activity.
            </p>
        </div>

        <div class="notif-head-right">
            <span class="notif-count">
                <strong>{{ $notifications->total() }}</strong>
                {{ \Illuminate\Support\Str::plural('notification', $notifications->total()) }}
            </span>

            @if($unreadCount > 1)
                <form method="POST" action="{{ route('freelancer.notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="notif-readall">
                        <i class="fa-solid fa-check-double"></i> Mark all as read
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- List --}}
    <div class="notif-panel">
        @forelse($notifications as $n)
            @php
                $key = strtolower(($n->type ?? '') . ' ' . $n->title);
                if (str_contains($key, 'proposal')) {
                    $icon = 'fa-circle-exclamation'; $tone = 'amber';
                } elseif (str_contains($key, 'article')) {
                    $icon = 'fa-file-lines'; $tone = 'violet';
                } elseif (str_contains($key, 'job')) {
                    $icon = 'fa-briefcase'; $tone = 'blue';
                } else {
                    $icon = 'fa-bell'; $tone = 'blue';
                }
                $unread = is_null($n->read_at);
            @endphp

            <div class="notif-item {{ $unread ? 'is-unread' : '' }}">
                <div class="notif-icon tone-{{ $tone }}">
                    <i class="fa-solid {{ $icon }}"></i>
                </div>

                <div class="notif-body">
                    <div class="notif-line">
                        <a href="{{ route('freelancer.notifications.read', $n->id) }}" class="notif-title">
                            {{ $n->title }}
                        </a>
                        @if($unread)<span class="notif-badge">New</span>@endif
                    </div>
                    <p class="notif-msg">{{ $n->message }}</p>
                    <span class="notif-time">
                        <i class="fa-regular fa-clock"></i> {{ $n->created_at->diffForHumans() }}
                    </span>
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
                        <button type="submit" class="notif-btn notif-btn-danger" title="Delete" aria-label="Delete">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="notif-empty">
                <span class="notif-empty-icon"><i class="fa-regular fa-bell"></i></span>
                <h3>You're all caught up</h3>
                <p>You have no notifications yet. New activity will show up here.</p>
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div class="notif-pagination">{{ $notifications->links() }}</div>
    @endif
</div>

<style>
    .notif-page {
        --n-blue: #3c76f8;
        --n-ink: #0f1b3d;
        --n-slate: #64708a;
        --n-line: #e6eaf4;
        max-width: 960px; margin: 0 auto; padding: 32px 16px 64px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    /* Header */
    .notif-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; flex-wrap: wrap; margin-bottom: 22px; }
    .notif-title-main { margin: 0; font-size: 1.35rem; font-weight: 700; letter-spacing: -.015em; color: var(--n-ink); }
    .notif-sub { margin: 3px 0 0; font-size: .8125rem; color: var(--n-slate); }
    .notif-head-right { display: flex; align-items: center; gap: 12px; }
    .notif-head-right form { margin: 0; }
    .notif-count {
        font-size: .75rem; color: var(--n-slate); background: #fff; border: 1px solid var(--n-line);
        padding: 6px 12px; border-radius: 999px;
    }
    .notif-count strong { color: var(--n-ink); }
    .notif-readall {
        display: inline-flex; align-items: center; gap: 7px; cursor: pointer;
        background: var(--n-blue); color: #fff; border: 0; border-radius: 8px;
        font-size: .75rem; font-weight: 600; padding: 8px 14px;
        box-shadow: 0 6px 14px -6px rgba(60,118,248,.5); transition: background .15s, transform .15s;
    }
    .notif-readall:hover { background: #2f66e0; transform: translateY(-1px); }

    /* Panel + items */
    .notif-panel {
        background: #fff; border: 1px solid var(--n-line); border-radius: 14px; overflow: hidden;
        box-shadow: 0 1px 2px rgba(15,27,61,.04), 0 8px 24px -14px rgba(15,27,61,.12);
    }
    .notif-item {
        position: relative; display: flex; align-items: flex-start; gap: 14px;
        padding: 14px 20px; border-bottom: 1px solid var(--n-line); background: #fff;
        transition: background .15s;
    }
    .notif-item:last-child { border-bottom: 0; }
    .notif-item:hover { background: #f8faff; }
    .notif-item.is-unread { background: #f5f8ff; }
    .notif-item.is-unread::before {
        content: ""; position: absolute; left: 0; top: 0; bottom: 0; width: 3px; background: var(--n-blue);
    }

    .notif-icon {
        width: 38px; height: 38px; flex-shrink: 0; border-radius: 10px;
        display: flex; align-items: center; justify-content: center; font-size: 15px;
    }
    .tone-blue   { background: #e8efff; color: #3c76f8; }
    .tone-amber  { background: #fff3dc; color: #d98a06; }
    .tone-violet { background: #f0eaff; color: #7c4ddb; }

    .notif-body { flex: 1; min-width: 0; }
    .notif-line { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .notif-title { font-size: .875rem; font-weight: 600; color: var(--n-ink); text-decoration: none; }
    .notif-title:hover { color: var(--n-blue); }
    .notif-badge {
        font-size: .6rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase;
        color: var(--n-blue); background: #e0eaff; padding: 2px 7px; border-radius: 999px;
    }
    .notif-msg { margin: 3px 0 6px; color: #475569; font-size: .8125rem; line-height: 1.5; overflow-wrap: anywhere; }
    .notif-time { display: inline-flex; align-items: center; gap: 5px; color: #94a3b8; font-size: .72rem; }

    /* Actions */
    .notif-actions { display: flex; gap: 8px; flex-shrink: 0; }
    .notif-actions form { margin: 0; }
    .notif-btn {
        width: 30px; height: 30px; border-radius: 8px; border: 1px solid var(--n-line); cursor: pointer;
        background: #fff; color: var(--n-slate); font-size: 12px;
        display: flex; align-items: center; justify-content: center; transition: all .15s;
    }
    .notif-btn:hover { background: #eef3ff; border-color: #c9d8fb; color: var(--n-blue); }
    .notif-btn-danger:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }

    /* Empty state */
    .notif-empty { padding: 56px 24px; text-align: center; }
    .notif-empty-icon {
        display: inline-flex; align-items: center; justify-content: center;
        width: 60px; height: 60px; border-radius: 16px; background: #eef3ff; color: var(--n-blue);
        font-size: 24px; margin-bottom: 14px;
    }
    .notif-empty h3 { margin: 0 0 6px; font-size: .95rem; font-weight: 700; color: var(--n-ink); }
    .notif-empty p { margin: 0; font-size: .8125rem; color: var(--n-slate); }

    /* Pagination (small blue square boxes) */
    .notif-pagination { margin-top: 26px; display: flex; justify-content: center; }
    .notif-pagination nav { display: flex; align-items: center; justify-content: center; flex-wrap: wrap; gap: 6px; }
    .notif-pagination nav > div:first-child { display: none !important; }
    .notif-pagination nav > div:last-child { display: flex; align-items: center; gap: 6px; }
    .notif-pagination nav a,
    .notif-pagination nav span[aria-current="page"],
    .notif-pagination nav span[aria-disabled="true"],
    .notif-pagination ul.pagination { display: flex; gap: 6px; list-style: none; margin: 0; padding: 0; }
    .notif-pagination nav a,
    .notif-pagination nav span[aria-current="page"] > span,
    .notif-pagination nav span[aria-disabled="true"] > span,
    .notif-pagination ul.pagination li > a,
    .notif-pagination ul.pagination li > span {
        display: inline-flex !important; align-items: center; justify-content: center;
        width: 30px; height: 30px; min-width: 30px; padding: 0 !important;
        border: 1px solid var(--n-line) !important; border-radius: 7px !important;
        background: #fff !important; color: #334155 !important;
        font-size: 12px; font-weight: 600; text-decoration: none; line-height: 1;
        transition: all .15s;
    }
    .notif-pagination nav a:hover,
    .notif-pagination ul.pagination li > a:hover {
        background: var(--n-blue) !important; border-color: var(--n-blue) !important; color: #fff !important;
    }
    .notif-pagination nav span[aria-current="page"] > span,
    .notif-pagination ul.pagination li.active > span {
        background: var(--n-blue) !important; border-color: var(--n-blue) !important; color: #fff !important;
    }
    .notif-pagination nav span[aria-disabled="true"] > span,
    .notif-pagination ul.pagination li.disabled > span { opacity: .45; cursor: not-allowed; }
    .notif-pagination svg { width: 14px !important; height: 14px !important; }

    @media (max-width: 576px) {
        .notif-item { flex-wrap: wrap; padding: 16px; gap: 12px; }
        .notif-icon { width: 34px; height: 34px; font-size: 14px; }
        .notif-body { flex-basis: calc(100% - 48px); }
        .notif-actions { margin-left: 48px; }
        .notif-head-right { width: 100%; justify-content: space-between; }
    }
</style>
@endsection