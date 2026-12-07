@php
    $activeStatus = $status ?? null;
    $activeCat    = $category ?? ($activeCategory ?? null);
    $total        = $totalCount ?? (method_exists($notifications, 'total') ? $notifications->total() : $notifications->count());
    $unread       = $unreadCount ?? 0;
    $read         = $readCount ?? max(0, $total - $unread);
@endphp

<style>
.tln-notif-wrap {
    max-width: 1040px;
    margin: 0 auto;
    padding: 32px 16px 56px;
    font-family: inherit;
    color: #0f172a;
}
.tln-notif-head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 24px;
}
.tln-notif-title {
    margin: 0;
    font-size: 26px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.25;
}
.tln-notif-sub {
    margin: 6px 0 0;
    font-size: 14px;
    color: #64748b;
}
.tln-notif-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 40px;
    padding: 9px 16px;
    border-radius: 10px;
    border: none;
    background: #2563eb;
    color: #ffffff;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background 0.15s ease;
}
.tln-notif-btn-primary:hover {
    background: #1d4ed8;
    color: #ffffff;
}
.tln-notif-btn-ghost {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-height: 36px;
    padding: 7px 14px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: background 0.15s ease;
}
.tln-notif-btn-ghost:hover {
    background: #f8fafc;
}
.tln-notif-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 22px;
}
.tln-notif-stat {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 20px;
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
}
.tln-notif-stat-label {
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #64748b;
}
.tln-notif-stat-val {
    margin-top: 6px;
    font-size: 26px;
    font-weight: 700;
    color: #0f172a;
}
.tln-notif-stat.is-unread .tln-notif-stat-label,
.tln-notif-stat.is-unread .tln-notif-stat-val { color: #d97706; }
.tln-notif-stat.is-read .tln-notif-stat-label,
.tln-notif-stat.is-read .tln-notif-stat-val { color: #059669; }
.tln-notif-tabs,
.tln-notif-cats {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin-bottom: 16px;
}
.tln-notif-cats {
    margin-bottom: 22px;
}
.tln-notif-tab {
    display: inline-flex;
    align-items: center;
    padding: 8px 16px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #475569;
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s ease;
}
.tln-notif-tab:hover {
    background: #f8fafc;
    color: #0f172a;
}
.tln-notif-tab.is-active {
    background: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
}
.tln-notif-cat {
    display: inline-flex;
    align-items: center;
    padding: 6px 13px;
    border-radius: 999px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #475569;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.15s ease;
}
.tln-notif-cat:hover {
    background: #f8fafc;
    color: #0f172a;
}
.tln-notif-cat.is-active {
    background: #2563eb;
    border-color: #2563eb;
    color: #ffffff;
    box-shadow: 0 2px 6px rgba(37, 99, 235, 0.22);
}
.tln-notif-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.tln-notif-card {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 20px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
}
.tln-notif-card.is-unread {
    border-color: #bfdbfe;
    background: #eff6ff;
}
.tln-notif-card-body {
    min-width: 0;
    flex: 1 1 300px;
}
.tln-notif-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
    margin-bottom: 6px;
}
.tln-notif-dot {
    width: 8px;
    height: 8px;
    border-radius: 999px;
    background: #2563eb;
    display: inline-block;
}
.tln-notif-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    background: #f1f5f9;
    color: #334155;
    font-size: 11.5px;
    font-weight: 600;
}
.tln-notif-time {
    font-size: 12px;
    color: #64748b;
}
.tln-notif-item-title {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
}
.tln-notif-item-msg {
    margin: 4px 0 0;
    font-size: 13.5px;
    color: #475569;
    line-height: 1.5;
}
.tln-notif-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}
.tln-notif-empty {
    background: #ffffff;
    border: 1px dashed #cbd5e1;
    border-radius: 14px;
    padding: 44px 20px;
    text-align: center;
    color: #64748b;
    font-size: 14px;
}
@media (max-width: 640px) {
    .tln-notif-stats {
        grid-template-columns: 1fr;
    }
    .tln-notif-card {
        padding: 16px;
    }
}
</style>

<div class="tln-notif-wrap">
    <div class="tln-notif-head">
        <div>
            <h1 class="tln-notif-title">Notifications</h1>
            <p class="tln-notif-sub">Stay updated on your activity, applications, and portal alerts.</p>
        </div>
        @if ($unread > 0 && !empty($readAllRoute) && Route::has($readAllRoute))
            <form action="{{ route($readAllRoute) }}" method="POST">
                @csrf
                <button type="submit" class="tln-notif-btn-primary">
                    <i class="fa-solid fa-check-double" aria-hidden="true"></i>
                    <span>Mark all as read</span>
                </button>
            </form>
        @endif
    </div>

    <div class="tln-notif-stats">
        <div class="tln-notif-stat">
            <div class="tln-notif-stat-label">Total Notifications</div>
            <div class="tln-notif-stat-val">{{ $total }}</div>
        </div>
        <div class="tln-notif-stat is-unread">
            <div class="tln-notif-stat-label">Unread</div>
            <div class="tln-notif-stat-val">{{ $unread }}</div>
        </div>
        <div class="tln-notif-stat is-read">
            <div class="tln-notif-stat-label">Read</div>
            <div class="tln-notif-stat-val">{{ $read }}</div>
        </div>
    </div>

    <div class="tln-notif-tabs">
        @foreach ([null => 'All', 'unread' => 'Unread', 'read' => 'Read'] as $stKey => $stLabel)
            <a href="{{ route($indexRoute, array_filter(['status' => $stKey, 'category' => $activeCat])) }}"
               class="tln-notif-tab {{ $activeStatus === $stKey ? 'is-active' : '' }}">
                {{ $stLabel }}
            </a>
        @endforeach
    </div>

    @if (!empty($categories))
        <div class="tln-notif-cats">
            <a href="{{ route($indexRoute, array_filter(['status' => $activeStatus])) }}"
               class="tln-notif-cat {{ empty($activeCat) ? 'is-active' : '' }}">
                All Categories
            </a>
            @foreach ($categories as $key => $label)
                <a href="{{ route($indexRoute, array_filter(['category' => $key, 'status' => $activeStatus])) }}"
                   class="tln-notif-cat {{ $activeCat === $key ? 'is-active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    @endif

    <div class="tln-notif-list">
        @forelse ($notifications as $n)
            @php
                $isUnread = empty($n->read_at);
                $catLabel = $categories[$n->category ?? ''] ?? ucfirst(str_replace('_', ' ', $n->category ?? 'General'));
            @endphp
            <div class="tln-notif-card {{ $isUnread ? 'is-unread' : '' }}">
                <div class="tln-notif-card-body">
                    <div class="tln-notif-meta">
                        @if ($isUnread)
                            <span class="tln-notif-dot" aria-label="Unread"></span>
                        @endif
                        <span class="tln-notif-badge">{{ $catLabel }}</span>
                        <span class="tln-notif-time">{{ $n->created_at?->diffForHumans() }}</span>
                    </div>
                    <h2 class="tln-notif-item-title">{{ $n->title ?? 'Notification' }}</h2>
                    @if (!empty($n->message))
                        <p class="tln-notif-item-msg">{{ $n->message }}</p>
                    @endif
                </div>

                <div class="tln-notif-actions">
                    @if (!empty($openRoute) && Route::has($openRoute))
                        <a href="{{ route($openRoute, $n) }}" class="tln-notif-btn-primary">
                            Open
                        </a>
                    @endif
                    @if ($isUnread && !empty($readRoute) && Route::has($readRoute))
                        <form action="{{ route($readRoute, $n) }}" method="POST">
                            @csrf
                            <button type="submit" class="tln-notif-btn-ghost">
                                Mark read
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="tln-notif-empty">
                No notifications found for this filter.
            </div>
        @endforelse
    </div>

    @if (method_exists($notifications, 'links'))
        <div style="margin-top: 24px;">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
