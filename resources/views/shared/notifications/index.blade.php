@php
    $activeStatus = $status ?? null;
    $activeCat    = $category ?? ($activeCategory ?? null);
    $total        = $totalCount ?? (method_exists($notifications, 'total') ? $notifications->total() : $notifications->count());
    $unread       = $unreadCount ?? 0;
    $read         = $readCount ?? max(0, $total - $unread);
@endphp

<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Notifications</h1>
            <p class="text-sm text-slate-600 mt-1">Stay updated on your activity, applications, and portal alerts.</p>
        </div>
        @if ($unread > 0 && !empty($readAllRoute) && Route::has($readAllRoute))
            <form action="{{ route($readAllRoute) }}" method="POST">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 text-white text-sm font-semibold px-4 py-2.5 hover:bg-blue-700 transition">
                    <i class="fa-solid fa-check-double" aria-hidden="true"></i>
                    <span>Mark all as read</span>
                </button>
            </form>
        @endif
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Notifications</div>
            <div class="text-2xl font-bold text-slate-900 mt-1">{{ $total }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <div class="text-xs font-semibold uppercase tracking-wider text-amber-600">Unread</div>
            <div class="text-2xl font-bold text-amber-600 mt-1">{{ $unread }}</div>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-4">
            <div class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Read</div>
            <div class="text-2xl font-bold text-emerald-600 mt-1">{{ $read }}</div>
        </div>
    </div>

    {{-- Status Tabs --}}
    <div class="flex flex-wrap items-center gap-2 mb-4">
        @foreach ([null => 'All', 'unread' => 'Unread', 'read' => 'Read'] as $stKey => $stLabel)
            <a href="{{ route($indexRoute, array_filter(['status' => $stKey, 'category' => $activeCat])) }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold border transition {{ $activeStatus === $stKey ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                {{ $stLabel }}
            </a>
        @endforeach
    </div>

    {{-- Category Pills --}}
    @if (!empty($categories))
        <div class="flex flex-wrap items-center gap-2 mb-6">
            <a href="{{ route($indexRoute, array_filter(['status' => $activeStatus])) }}"
               class="px-3 py-1.5 rounded-full text-xs font-semibold border transition {{ empty($activeCat) ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                All Categories
            </a>
            @foreach ($categories as $key => $label)
                <a href="{{ route($indexRoute, array_filter(['category' => $key, 'status' => $activeStatus])) }}"
                   class="px-3 py-1.5 rounded-full text-xs font-semibold border transition {{ $activeCat === $key ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    @endif

    {{-- Notification List --}}
    <div class="space-y-3">
        @forelse ($notifications as $n)
            @php
                $isUnread = empty($n->read_at);
                $catLabel = $categories[$n->category ?? ''] ?? ucfirst(str_replace('_', ' ', $n->category ?? 'General'));
            @endphp
            <div class="bg-white rounded-xl border {{ $isUnread ? 'border-blue-200 bg-blue-50/30' : 'border-slate-200' }} p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        @if ($isUnread)
                            <span class="inline-block w-2 h-2 rounded-full bg-blue-600" aria-label="Unread"></span>
                        @endif
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                            {{ $catLabel }}
                        </span>
                        <span class="text-xs text-slate-400">{{ $n->created_at?->diffForHumans() }}</span>
                    </div>
                    <h2 class="text-sm sm:text-base font-bold text-slate-900">{{ $n->title ?? 'Notification' }}</h2>
                    @if (!empty($n->message))
                        <p class="text-sm text-slate-600 mt-1">{{ $n->message }}</p>
                    @endif
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @if (!empty($openRoute) && Route::has($openRoute))
                        <a href="{{ route($openRoute, $n) }}"
                           class="px-3.5 py-2 rounded-lg bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition">
                            Open
                        </a>
                    @endif
                    @if ($isUnread && !empty($readRoute) && Route::has($readRoute))
                        <form action="{{ route($readRoute, $n) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                Mark read
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-10 text-center">
                <p class="text-slate-600 text-sm">No notifications found for this filter.</p>
            </div>
        @endforelse
    </div>

    @if (method_exists($notifications, 'links'))
        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
