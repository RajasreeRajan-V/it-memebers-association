{{-- resources/views/admin/dashboard.blade.php --}}
@extends('admin.layout.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

@php
    $hour = now()->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    $adminName = $admin->name ?? 'Admin';

    $statusColors = [
        'approved'     => '#10b981',
        'published'    => '#10b981',
        'resolved'     => '#10b981',
        'pending'      => '#f59e0b',
        'submitted'    => '#f59e0b',
        'under_review' => '#3376f2',
        'assigned'     => '#8b5cf6',
        'in_progress'  => '#06b6d4',
        'rejected'     => '#ef4444',
        'closed'       => '#94a3b8',
    ];

    // Square pagination, drawn inline (no separate blade file needed)
    $pager = function ($paginator) {
        // Plain collections (no pagination) are simply skipped instead of crashing
        if (! method_exists($paginator, 'hasPages') || ! $paginator->hasPages()) {
            return '';
        }

        $current = $paginator->currentPage();
        $last    = $paginator->lastPage();
        $start   = max(1, $current - 1);
        $end     = min($last, $current + 1);

        $link = fn ($url, $label, $extra = '') => '<a class="sq-page" href="' . e($url) . '" ' . $extra . '>' . $label . '</a>';
        $off  = fn ($label) => '<span class="sq-page disabled">' . $label . '</span>';
        $prev = '<i class="fa-solid fa-chevron-left"></i>';
        $next = '<i class="fa-solid fa-chevron-right"></i>';

        $html  = '<nav class="sq-pager" aria-label="Pagination">';
        $html .= '<span class="sq-pager-info">' . $paginator->firstItem() . '&ndash;' . $paginator->lastItem() . ' of ' . $paginator->total() . '</span>';
        $html .= '<div class="sq-pager-links">';

        // Previous
        $html .= $paginator->onFirstPage()
            ? $off($prev)
            : $link($paginator->previousPageUrl(), $prev, 'rel="prev" aria-label="Previous"');

        // First page + dots
        if ($start > 1) {
            $html .= $link($paginator->url(1), '1');
            if ($start > 2) {
                $html .= $off('&hellip;');
            }
        }

        // Page window
        for ($i = $start; $i <= $end; $i++) {
            $html .= $i === $current
                ? '<span class="sq-page active" aria-current="page">' . $i . '</span>'
                : $link($paginator->url($i), $i);
        }

        // Dots + last page
        if ($end < $last) {
            if ($end < $last - 1) {
                $html .= $off('&hellip;');
            }
            $html .= $link($paginator->url($last), $last);
        }

        // Next
        $html .= $paginator->hasMorePages()
            ? $link($paginator->nextPageUrl(), $next, 'rel="next" aria-label="Next"')
            : $off($next);

        $html .= '</div></nav>';

        return new \Illuminate\Support\HtmlString($html);
    };
@endphp

<style>
    .dsh, .dsh * { box-sizing: border-box; }
    .dsh { font-family: 'Inter', 'Segoe UI', Arial, sans-serif; color: #334155; }

    /* Every box is square-cornered */
    .dsh-card {
        background: #fff;
        border: 1px solid #dfe5ee;
        border-radius: 0;
        padding: 20px;
        box-shadow: none;
    }
    .dsh-card h3 { margin: 0; font-size: 15px; font-weight: 700; color: #0f172a; }
    .dsh-card-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; gap: 10px; }
    .dsh-card-head small { color: #94a3b8; font-size: 12px; }
    .dsh-link { font-size: 12.5px; color: #2563eb; text-decoration: none; font-weight: 600; }
    .dsh-link:hover { text-decoration: underline; }

    /* Hero */
    .dsh-hero {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
        min-height: 290px;
        padding: 40px 44px;
        margin-bottom: 22px;
        color: #fff;
        border-radius: 0;
        background: #0b1b3a;
    }
    .dsh-hero-bg {
        position: absolute; inset: 0; width: 100%; height: 100%; z-index: 0;
    }
    /* Dark fade on the left so the text is always readable */
    .dsh-hero::before {
        content: ''; position: absolute; inset: 0; z-index: 1;
        background: linear-gradient(90deg, rgba(8,20,48,.94) 0%, rgba(8,20,48,.74) 42%, rgba(8,20,48,.12) 100%);
    }
    /* Accent bar */
    .dsh-hero::after {
        content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 5px; z-index: 2; background: #3b82f6;
    }
    .dsh-hero-text { position: relative; z-index: 3; max-width: 580px; }
    .dsh-hero-meta { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 16px; }
    .dsh-hero-eyebrow {
        display: inline-flex; align-items: center; gap: 7px; padding: 5px 11px; border-radius: 0;
        font-size: 11px; font-weight: 700; letter-spacing: .9px; text-transform: uppercase;
        color: #bfdbfe; background: rgba(59,130,246,.22); border: 1px solid rgba(147,197,253,.4);
    }
    .dsh-hero-date { display: inline-flex; align-items: center; gap: 7px; font-size: 12.5px; color: #cbd5e1; }
    .dsh-hero-text h1 { margin: 0 0 10px; font-size: 30px; font-weight: 800; line-height: 1.2; color: #fff; letter-spacing: -.3px; }
    .dsh-hero-text h1 span { color: #7dd3fc; }
    .dsh-hero-text p { margin: 0 0 22px; font-size: 14.5px; color: #dbeafe; line-height: 1.65; max-width: 500px; }
    .dsh-hero-actions { display: flex; gap: 10px; flex-wrap: wrap; }
    .dsh-btn {
        display: inline-flex; align-items: center; gap: 8px; padding: 11px 20px; border-radius: 0;
        font-size: 13px; font-weight: 600; text-decoration: none; transition: background .15s, border-color .15s;
    }
    .dsh-btn-light { background: #fff; color: #1d4ed8; border: 1px solid #fff; }
    .dsh-btn-light:hover { background: #dbeafe; border-color: #dbeafe; color: #1d4ed8; }
    .dsh-btn-ghost { background: rgba(255,255,255,.06); color: #fff; border: 1px solid rgba(255,255,255,.55); }
    .dsh-btn-ghost:hover { background: rgba(255,255,255,.16); color: #fff; }

    .dsh-hero-badge {
        position: relative; z-index: 3; flex-shrink: 0; min-width: 190px; text-align: center;
        padding: 20px 28px 18px; border-radius: 0; color: #fff; text-decoration: none;
        background: rgba(8,20,48,.62); border: 1px solid rgba(147,197,253,.38); border-top: 3px solid #38bdf8;
        backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px);
        transition: background .15s;
    }
    .dsh-hero-badge:hover { background: rgba(8,20,48,.78); color: #fff; }
    .dsh-hero-badge strong { display: block; font-size: 46px; line-height: 1; font-weight: 800; }
    .dsh-hero-badge .dsh-badge-label { display: block; margin-top: 6px; font-size: 12px; color: #bfdbfe; letter-spacing: .4px; }
    .dsh-hero-badge .dsh-badge-link { display: inline-flex; align-items: center; gap: 6px; margin-top: 12px; font-size: 11.5px; font-weight: 600; color: #7dd3fc; }

    @media (max-width: 767.98px) {
        .dsh-hero { min-height: 0; }
        .dsh-hero::before { background: rgba(8,20,48,.84); }
        .dsh-hero-text h1 { font-size: 22px; }
        .dsh-hero-badge { width: 100%; }
    }

    /* Grids */
    .dsh-row { display: grid; gap: 18px; margin-bottom: 22px; }
    .dsh-row-3 { grid-template-columns: 1.4fr 1fr 1fr; }
    .dsh-row-3b { grid-template-columns: 1fr 1fr 1fr; }

    .dsh-chart { position: relative; height: 270px; }
    .dsh-chart-sm { position: relative; height: 230px; }

    /* Queue progress bars */
    .dsh-queue-item { display: block; text-decoration: none; margin-bottom: 14px; }
    .dsh-queue-item:last-child { margin-bottom: 0; }
    .dsh-queue-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; }
    .dsh-queue-name { display: flex; align-items: center; gap: 9px; font-size: 13px; color: #334155; font-weight: 500; }
    .dsh-queue-name i { width: 26px; height: 26px; border-radius: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; }
    .dsh-queue-count { font-size: 13px; font-weight: 700; color: #0f172a; }
    .dsh-bar { height: 8px; background: #f1f5f9; border-radius: 0; overflow: hidden; }
    .dsh-bar > span { display: block; height: 100%; border-radius: 0; transition: width .6s ease; }

    /* Calendar */
    .dsh-cal-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
    .dsh-cal-title { font-weight: 700; color: #0f172a; font-size: 15px; }
    .dsh-cal-nav { display: flex; gap: 6px; }
    .dsh-cal-nav button {
        width: 30px; height: 30px; border: 1px solid #dfe5ee; background: #fff; border-radius: 0;
        cursor: pointer; color: #64748b; font-size: 11px;
    }
    .dsh-cal-nav button:hover { background: #f1f5f9; color: #2563eb; }
    .dsh-cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; text-align: center; }
    .dsh-cal-dow { font-size: 11px; font-weight: 600; color: #94a3b8; padding: 6px 0; text-transform: uppercase; }
    .dsh-cal-day {
        position: relative; aspect-ratio: 1 / 1; display: flex; align-items: center; justify-content: center;
        border-radius: 0; font-size: 12.5px; cursor: pointer; color: #475569; border: 1px solid #f1f5f9;
    }
    .dsh-cal-day:hover { background: #f1f5f9; }
    .dsh-cal-day.muted { color: #cbd5e1; border-color: transparent; cursor: default; }
    .dsh-cal-day.today { background: #2563eb; color: #fff; font-weight: 700; border-color: #2563eb; }
    .dsh-cal-day.selected { border-color: #2563eb; box-shadow: inset 0 0 0 1px #2563eb; }
    .dsh-cal-day.has-event::after {
        content: ''; position: absolute; bottom: 4px; width: 6px; height: 6px; border-radius: 0; background: #f59e0b;
    }
    .dsh-cal-day.today.has-event::after { background: #fff; }
    .dsh-cal-events { margin-top: 14px; border-top: 1px dashed #dfe5ee; padding-top: 12px; min-height: 52px; }

    /* Lists */
    .dsh-list { list-style: none; margin: 0; padding: 0; }
    .dsh-list li { display: flex; align-items: center; gap: 12px; padding: 11px 0; border-bottom: 1px solid #f1f5f9; }
    .dsh-list li:last-child { border-bottom: none; padding-bottom: 0; }
    .dsh-list li:first-child { padding-top: 0; }
    .dsh-avatar {
        width: 36px; height: 36px; flex-shrink: 0; border-radius: 0; display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 13px; color: #2563eb; background: #eef4ff;
    }
    .dsh-li-main { flex: 1; min-width: 0; }
    .dsh-li-title { font-size: 13px; font-weight: 600; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .dsh-li-sub { font-size: 11.5px; color: #94a3b8; margin-top: 2px; }
    .dsh-pill { display: inline-block; padding: 3px 9px; border-radius: 0; font-size: 11px; font-weight: 600; white-space: nowrap; }
    .dsh-empty { text-align: center; color: #94a3b8; font-size: 13px; padding: 22px 0; }

    .dsh-event {
        display: flex; align-items: center; gap: 10px; padding: 9px 11px; border-radius: 0; background: #fffbeb;
        border-left: 3px solid #f59e0b; margin-bottom: 7px; font-size: 12.5px; color: #92400e;
    }

    /* Square pagination */
    .sq-pager {
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;
        margin-top: 16px; padding-top: 14px; border-top: 1px solid #f1f5f9;
    }
    .sq-pager-info { font-size: 12px; color: #94a3b8; }
    .sq-pager-links { display: flex; gap: 4px; }
    .sq-page {
        min-width: 30px; height: 30px; padding: 0 8px; display: inline-flex; align-items: center; justify-content: center;
        border: 1px solid #dfe5ee; border-radius: 0; background: #fff; color: #475569;
        font-size: 12px; font-weight: 600; text-decoration: none; transition: background .15s, color .15s;
    }
    a.sq-page:hover { background: #eef4ff; color: #2563eb; border-color: #2563eb; }
    .sq-page.active { background: #2563eb; border-color: #2563eb; color: #fff; }
    .sq-page.disabled { color: #cbd5e1; background: #f8fafc; cursor: default; }

    /* Responsive */
    @media (max-width: 1199.98px) {
        .dsh-row-3, .dsh-row-3b { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 767.98px) {
        .dsh-hero { flex-direction: column; align-items: flex-start; padding: 24px 22px; }
        .dsh-row-3, .dsh-row-3b { grid-template-columns: 1fr; }
    }
</style>

<div class="dsh">

    {{-- ============ HERO ============ --}}
    <section class="dsh-hero">

        {{-- Original IT / technology illustration: circuit board, chip, network and code --}}
        <svg class="dsh-hero-bg" viewBox="0 0 1400 420" preserveAspectRatio="xMaxYMid slice"
             xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
            <defs>
                <linearGradient id="heroBg" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#091633"/>
                    <stop offset=".55" stop-color="#11306e"/>
                    <stop offset="1" stop-color="#1d4ed8"/>
                </linearGradient>
                <pattern id="heroGrid" width="40" height="40" patternUnits="userSpaceOnUse">
                    <path d="M40 0H0V40" fill="none" stroke="#60a5fa" stroke-opacity=".13" stroke-width="1"/>
                </pattern>
                <radialGradient id="heroGlow" cx=".8" cy=".5" r=".5">
                    <stop offset="0" stop-color="#38bdf8" stop-opacity=".5"/>
                    <stop offset="1" stop-color="#38bdf8" stop-opacity="0"/>
                </radialGradient>
            </defs>

            <rect width="1400" height="420" fill="url(#heroBg)"/>
            <rect width="1400" height="420" fill="url(#heroGrid)"/>
            <rect width="1400" height="420" fill="url(#heroGlow)"/>

            {{-- Binary rain --}}
            <g font-family="Consolas, Menlo, monospace" font-size="13" fill="#93c5fd" fill-opacity=".22">
                <text x="520" y="36">0110 1001 0011</text>
                <text x="660" y="392">1100 0101 1010</text>
                <text x="880" y="30">0101 1110 0001</text>
                <text x="1150" y="398">1001 0110 1101</text>
                <text x="470" y="250">0011 1010</text>
                <text x="1260" y="52">1010 0111</text>
            </g>

            {{-- Code symbols --}}
            <g font-family="Consolas, Menlo, monospace" font-weight="700" fill="#bfdbfe" fill-opacity=".16">
                <text x="610" y="130" font-size="78">&lt;/&gt;</text>
                <text x="820" y="372" font-size="70">&#123; &#125;</text>
                <text x="1230" y="196" font-size="60">&#35;</text>
            </g>

            {{-- Network graph --}}
            <g stroke="#7dd3fc" stroke-opacity=".32" stroke-width="1.5" fill="none">
                <path d="M560 300L650 240L760 290L850 220L930 270"/>
                <path d="M650 240L690 170L790 150L850 220"/>
                <path d="M690 170L610 110"/>
                <path d="M790 150L880 90"/>
                <path d="M760 290L740 360"/>
            </g>
            <g fill="#0b2a6b" stroke="#7dd3fc" stroke-opacity=".7" stroke-width="2">
                <rect x="554" y="294" width="12" height="12"/>
                <rect x="644" y="234" width="12" height="12"/>
                <rect x="754" y="284" width="12" height="12"/>
                <rect x="844" y="214" width="12" height="12"/>
                <rect x="924" y="264" width="12" height="12"/>
                <rect x="684" y="164" width="12" height="12"/>
                <rect x="784" y="144" width="12" height="12"/>
                <rect x="604" y="104" width="12" height="12"/>
                <rect x="874" y="84" width="12" height="12"/>
                <rect x="734" y="354" width="12" height="12"/>
            </g>

            {{-- Circuit traces (left of chip) --}}
            <g fill="none" stroke="#7dd3fc" stroke-opacity=".55" stroke-width="2">
                <path d="M1066 140H1000V100H950"/>
                <path d="M1066 170H1010"/>
                <path d="M1066 200H1030V240H985V215H940"/>
                <path d="M1066 230H1020V290H970"/>
                <path d="M1066 260H1040V330H990H950"/>
                <path d="M1066 290H1000V360H960"/>
            </g>
            <g fill="#38bdf8">
                <circle cx="950" cy="100" r="5"/>
                <circle cx="1010" cy="170" r="5"/>
                <circle cx="940" cy="215" r="5"/>
                <circle cx="970" cy="290" r="5"/>
                <circle cx="950" cy="330" r="5"/>
                <circle cx="960" cy="360" r="5"/>
            </g>

            {{-- Circuit traces (right of chip) --}}
            <g fill="none" stroke="#7dd3fc" stroke-opacity=".55" stroke-width="2">
                <path d="M1284 150H1330V90H1400"/>
                <path d="M1284 230H1360V300H1400"/>
                <path d="M1284 280H1320V350H1400"/>
            </g>
            <g fill="#38bdf8">
                <circle cx="1330" cy="90" r="5"/>
                <circle cx="1360" cy="300" r="5"/>
                <circle cx="1320" cy="350" r="5"/>
            </g>

            {{-- Processor chip --}}
            <g>
                <rect x="1060" y="95" width="230" height="230" fill="#38bdf8" fill-opacity=".08"/>
                <g stroke="#7dd3fc" stroke-opacity=".85" stroke-width="3">
                    <path d="M1066 140h14M1066 170h14M1066 200h14M1066 230h14M1066 260h14M1066 290h14"/>
                    <path d="M1270 150h14M1270 180h14M1270 230h14M1270 280h14"/>
                    <path d="M1110 101v14M1140 101v14M1170 101v14M1200 101v14M1230 101v14"/>
                    <path d="M1110 305v14M1140 305v14M1170 305v14M1200 305v14M1230 305v14"/>
                </g>
                <rect x="1080" y="115" width="190" height="190" fill="#0b2a6b" fill-opacity=".78" stroke="#7dd3fc" stroke-width="2.5"/>
                <rect x="1105" y="140" width="140" height="140" fill="none" stroke="#38bdf8" stroke-opacity=".7" stroke-width="1.5"/>
                <g stroke="#38bdf8" stroke-opacity=".28" stroke-width="1">
                    <path d="M1140 140v140M1175 140v140M1210 140v140"/>
                    <path d="M1105 175h140M1105 210h140M1105 245h140"/>
                </g>
                <text x="1175" y="225" text-anchor="middle" font-family="Consolas, Menlo, monospace"
                      font-size="44" font-weight="700" fill="#e0f2fe">&lt;/&gt;</text>
            </g>

            {{-- Floating squares --}}
            <g fill="none" stroke="#bfdbfe" stroke-opacity=".28" stroke-width="1.5">
                <rect x="500" y="70" width="26" height="26"/>
                <rect x="1000" y="30" width="18" height="18"/>
                <rect x="1330" y="380" width="22" height="22"/>
                <rect x="900" y="390" width="16" height="16"/>
            </g>
        </svg>

        <div class="dsh-hero-text">
            <div class="dsh-hero-meta">
                <span class="dsh-hero-eyebrow"><i class="fa-solid fa-shield-halved"></i> Admin Console</span>
                <span class="dsh-hero-date"><i class="fa-regular fa-calendar"></i> {{ now()->format('l, d F Y') }}</span>
            </div>

            <h1>{{ $greeting }}, <span>{{ $adminName }}</span></h1>

            <p>
                @if($queueTotal > 0)
                    You have <strong>{{ $queueTotal }}</strong> item{{ $queueTotal === 1 ? '' : 's' }} waiting for your review.
                    Here's a quick look at how the community is doing today.
                @else
                    You're all caught up. Nothing is waiting for review right now.
                @endif
            </p>

            <div class="dsh-hero-actions">
                <a href="{{ Route::has('admin.registrations.index') ? route('admin.registrations.index') : '#' }}" class="dsh-btn dsh-btn-light">
                    <i class="fa-solid fa-user-check"></i> Review Registrations
                </a>
                <a href="{{ Route::has('admin.members.index') ? route('admin.members.index') : '#' }}" class="dsh-btn dsh-btn-ghost">
                    <i class="fa-solid fa-users"></i> View Members
                </a>
            </div>
        </div>

        <a href="{{ Route::has('admin.registrations.index') ? route('admin.registrations.index') : '#' }}" class="dsh-hero-badge">
            <strong>{{ $queueTotal }}</strong>
            <span class="dsh-badge-label">Pending actions</span>
            <span class="dsh-badge-link">Review now <i class="fa-solid fa-arrow-right"></i></span>
        </a>
    </section>

    {{-- ============ CHARTS ROW ============ --}}
    <section class="dsh-row dsh-row-3">

        {{-- Bar chart --}}
        <div class="dsh-card">
            <div class="dsh-card-head">
                <div>
                    <h3>New Members</h3>
                    <small>Registrations in the last 6 months</small>
                </div>
            </div>
            <div class="dsh-chart"><canvas id="growthChart"></canvas></div>
        </div>

        {{-- Pie chart --}}
        <div class="dsh-card">
            <div class="dsh-card-head">
                <div>
                    <h3>Members by Role</h3>
                    <small>Share of each member type</small>
                </div>
            </div>
            <div class="dsh-chart"><canvas id="roleChart"></canvas></div>
        </div>

        {{-- Waiting for action --}}
        <div class="dsh-card">
            <div class="dsh-card-head">
                <div>
                    <h3>Waiting for Action</h3>
                    <small>Items that need your review</small>
                </div>
            </div>

            @foreach($queue as $item)
                <a href="{{ Route::has($item['route']) ? route($item['route']) : '#' }}" class="dsh-queue-item">
                    <div class="dsh-queue-top">
                        <span class="dsh-queue-name">
                            <i class="fa-solid {{ $item['icon'] }}"
                               style="background: {{ $item['color'] }}1a; color: {{ $item['color'] }};"></i>
                            {{ $item['label'] }}
                        </span>
                        <span class="dsh-queue-count">{{ $item['count'] }}</span>
                    </div>
                    <div class="dsh-bar">
                        <span style="width: {{ $queueMax ? round(($item['count'] / $queueMax) * 100) : 0 }}%; background: {{ $item['color'] }};"></span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ============ CALENDAR + STATUS CHARTS ============ --}}
    <section class="dsh-row dsh-row-3b">

        {{-- Calendar --}}
        <div class="dsh-card">
            <div class="dsh-card-head" style="margin-bottom: 6px;">
                <h3>Calendar</h3>
                <small>Squares mark mentorship sessions</small>
            </div>

            <div class="dsh-cal-head">
                <span class="dsh-cal-title" id="calTitle"></span>
                <div class="dsh-cal-nav">
                    <button type="button" id="calPrev" aria-label="Previous month"><i class="fa-solid fa-chevron-left"></i></button>
                    <button type="button" id="calNext" aria-label="Next month"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
            </div>

            <div class="dsh-cal-grid" id="calGrid"></div>

            <div class="dsh-cal-events" id="calEvents">
                <div class="dsh-empty" style="padding: 8px 0;">Select a day to see its sessions.</div>
            </div>
        </div>

        {{-- Legal requests doughnut --}}
        <div class="dsh-card">
            <div class="dsh-card-head">
                <div>
                    <h3>Legal Requests</h3>
                    <small>Breakdown by status</small>
                </div>
                <a class="dsh-link" href="{{ Route::has('admin.legal-help.index') ? route('admin.legal-help.index') : '#' }}">View all</a>
            </div>
            @if(array_sum($legalStatus) > 0)
                <div class="dsh-chart-sm"><canvas id="legalChart"></canvas></div>
            @else
                <div class="dsh-empty">No legal requests yet.</div>
            @endif
        </div>

        {{-- Articles bars --}}
        <div class="dsh-card">
            <div class="dsh-card-head">
                <div>
                    <h3>Articles</h3>
                    <small>Submissions by status</small>
                </div>
                <a class="dsh-link" href="{{ Route::has('admin.articles.index') ? route('admin.articles.index') : '#' }}">View all</a>
            </div>
            @if(array_sum($articleStatus) > 0)
                <div class="dsh-chart-sm"><canvas id="articleChart"></canvas></div>
            @else
                <div class="dsh-empty">No articles yet.</div>
            @endif
        </div>
    </section>

    {{-- ============ LATEST ACTIVITY (paginated) ============ --}}
    <section class="dsh-row dsh-row-3b">

        {{-- Latest members --}}
        <div class="dsh-card" id="members-card">
            <div class="dsh-card-head">
                <h3>Latest Members</h3>
                <a class="dsh-link" href="{{ Route::has('admin.members.index') ? route('admin.members.index') : '#' }}">View all</a>
            </div>

            @if($latestMembers->count())
                <ul class="dsh-list">
                    @foreach($latestMembers as $member)
                        @php
                            $vs = $member->verification_status ?? 'pending';
                            $pill = [
                                'approved' => ['#ecfdf5', '#047857'],
                                'rejected' => ['#fef2f2', '#b91c1c'],
                                'pending'  => ['#fffbeb', '#b45309'],
                            ][$vs] ?? ['#f1f5f9', '#475569'];
                        @endphp
                        <li>
                            <div class="dsh-avatar">{{ strtoupper(substr($member->name ?? '?', 0, 1)) }}</div>
                            <div class="dsh-li-main">
                                <div class="dsh-li-title">{{ $member->name }}</div>
                                <div class="dsh-li-sub">{{ ucfirst($member->role) }} · {{ optional($member->created_at)->diffForHumans() }}</div>
                            </div>
                            <span class="dsh-pill" style="background: {{ $pill[0] }}; color: {{ $pill[1] }};">{{ ucfirst($vs) }}</span>
                        </li>
                    @endforeach
                </ul>

                {{ $pager($latestMembers) }}
            @else
                <div class="dsh-empty">No members yet.</div>
            @endif
        </div>

        {{-- Latest articles --}}
        <div class="dsh-card" id="articles-card">
            <div class="dsh-card-head">
                <h3>Latest Articles</h3>
                <a class="dsh-link" href="{{ Route::has('admin.articles.index') ? route('admin.articles.index') : '#' }}">View all</a>
            </div>

            @if($latestArticles->count())
                <ul class="dsh-list">
                    @foreach($latestArticles as $article)
                        @php
                            $c = $statusColors[$article->status] ?? '#94a3b8';
                        @endphp
                        <li>
                            <div class="dsh-avatar" style="background: {{ $c }}1a; color: {{ $c }};">
                                <i class="fa-solid fa-newspaper" style="font-size: 13px;"></i>
                            </div>
                            <div class="dsh-li-main">
                                <div class="dsh-li-title">{{ $article->title }}</div>
                                <div class="dsh-li-sub">
                                    {{ $article->author->name ?? 'Unknown' }} · {{ optional($article->created_at)->diffForHumans() }}
                                </div>
                            </div>
                            <span class="dsh-pill" style="background: {{ $c }}1a; color: {{ $c }};">{{ ucfirst($article->status) }}</span>
                        </li>
                    @endforeach
                </ul>

                {{ $pager($latestArticles) }}
            @else
                <div class="dsh-empty">No articles yet.</div>
            @endif
        </div>

        {{-- Latest legal requests --}}
        <div class="dsh-card" id="legal-card">
            <div class="dsh-card-head">
                <h3>Latest Legal Requests</h3>
                <a class="dsh-link" href="{{ Route::has('admin.legal-help.index') ? route('admin.legal-help.index') : '#' }}">View all</a>
            </div>

            @if($latestLegal->count())
                <ul class="dsh-list">
                    @foreach($latestLegal as $req)
                        @php
                            $c = $statusColors[$req->status] ?? '#94a3b8';
                        @endphp
                        <li>
                            <div class="dsh-avatar" style="background: {{ $c }}1a; color: {{ $c }};">
                                <i class="fa-solid fa-scale-balanced" style="font-size: 13px;"></i>
                            </div>
                            <div class="dsh-li-main">
                                <div class="dsh-li-title">{{ $req->issue_title }}</div>
                                <div class="dsh-li-sub">
                                    {{ $req->request_number }} · {{ optional($req->created_at)->diffForHumans() }}
                                </div>
                            </div>
                            <span class="dsh-pill" style="background: {{ $c }}1a; color: {{ $c }};">
                                {{ ucwords(str_replace('_', ' ', $req->status)) }}
                            </span>
                        </li>
                    @endforeach
                </ul>

                {{ $pager($latestLegal) }}
            @else
                <div class="dsh-empty">No legal requests yet.</div>
            @endif
        </div>
    </section>

    {{-- ============ UPCOMING SESSIONS (paginated) ============ --}}
    <section class="dsh-row" style="grid-template-columns: 1fr;">
        <div class="dsh-card" id="sessions-card">
            <div class="dsh-card-head">
                <div>
                    <h3>Upcoming Mentorship Sessions</h3>
                    <small>Next scheduled sessions</small>
                </div>
                <a class="dsh-link" href="{{ Route::has('admin.mentorship.active') ? route('admin.mentorship.active') : '#' }}">View mentorships</a>
            </div>

            @if($upcoming->count())
                <ul class="dsh-list">
                    @foreach($upcoming as $session)
                        <li>
                            <div class="dsh-avatar" style="background: #fffbeb; color: #d97706; flex-direction: column; line-height: 1.1;">
                                <span style="font-size: 14px;">{{ $session->scheduled_at->format('d') }}</span>
                                <span style="font-size: 9px; text-transform: uppercase;">{{ $session->scheduled_at->format('M') }}</span>
                            </div>
                            <div class="dsh-li-main">
                                <div class="dsh-li-title">Mentorship session</div>
                                <div class="dsh-li-sub">
                                    {{ $session->scheduled_at->format('l, h:i A') }} · {{ $session->scheduled_at->diffForHumans() }}
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                {{ $pager($upcoming) }}
            @else
                <div class="dsh-empty">No upcoming sessions scheduled.</div>
            @endif
        </div>
    </section>

</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
(function () {
    const roleChart      = @json($roleChart);
    const growthChart    = @json($growthChart);
    const legalStatus    = @json($legalStatus);
    const articleStatus  = @json($articleStatus);
    const calendarEvents = @json($calendarEvents);

    const statusColors = {
        approved: '#10b981', published: '#10b981', resolved: '#10b981',
        pending: '#f59e0b', submitted: '#f59e0b',
        under_review: '#3376f2', assigned: '#8b5cf6', in_progress: '#06b6d4',
        rejected: '#ef4444', closed: '#94a3b8'
    };
    const palette = ['#3376f2', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#06b6d4'];

    function pretty(s) {
        return s.replace(/_/g, ' ').replace(/\b\w/g, function (c) { return c.toUpperCase(); });
    }

    /* ---------- Charts ---------- */
    if (window.Chart) {
        Chart.defaults.font.family = "'Inter', 'Segoe UI', Arial, sans-serif";
        Chart.defaults.color = '#64748b';

        const legendOptions = { position: 'bottom', labels: { usePointStyle: false, boxWidth: 12, boxHeight: 12, padding: 14 } };

        // Bar: new members
        const growthEl = document.getElementById('growthChart');
        if (growthEl) {
            new Chart(growthEl, {
                type: 'bar',
                data: {
                    labels: growthChart.labels,
                    datasets: [{
                        label: 'New members',
                        data: growthChart.data,
                        backgroundColor: '#3376f2',
                        borderRadius: 0,
                        maxBarThickness: 38
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' }, border: { display: false } },
                        x: { grid: { display: false }, border: { display: false } }
                    }
                }
            });
        }

        // Pie: members by role
        const roleEl = document.getElementById('roleChart');
        if (roleEl) {
            new Chart(roleEl, {
                type: 'pie',
                data: {
                    labels: roleChart.labels,
                    datasets: [{
                        data: roleChart.data,
                        backgroundColor: palette,
                        borderColor: '#fff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: legendOptions }
                }
            });
        }

        // Doughnut: legal requests
        const legalEl = document.getElementById('legalChart');
        if (legalEl) {
            const keys = Object.keys(legalStatus);
            new Chart(legalEl, {
                type: 'doughnut',
                data: {
                    labels: keys.map(pretty),
                    datasets: [{
                        data: keys.map(function (k) { return legalStatus[k]; }),
                        backgroundColor: keys.map(function (k) { return statusColors[k] || '#94a3b8'; }),
                        borderColor: '#fff',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: { legend: legendOptions }
                }
            });
        }

        // Horizontal bars: articles
        const articleEl = document.getElementById('articleChart');
        if (articleEl) {
            const keys = Object.keys(articleStatus);
            new Chart(articleEl, {
                type: 'bar',
                data: {
                    labels: keys.map(pretty),
                    datasets: [{
                        data: keys.map(function (k) { return articleStatus[k]; }),
                        backgroundColor: keys.map(function (k) { return statusColors[k] || '#94a3b8'; }),
                        borderRadius: 0,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' }, border: { display: false } },
                        y: { grid: { display: false }, border: { display: false } }
                    }
                }
            });
        }
    }

    /* ---------- Calendar ---------- */
    const monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    const dows = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];

    const eventsByDate = {};
    calendarEvents.forEach(function (e) {
        (eventsByDate[e.date] = eventsByDate[e.date] || []).push(e);
    });

    const today = new Date();
    let viewYear = today.getFullYear();
    let viewMonth = today.getMonth();
    let selected = null;

    const grid = document.getElementById('calGrid');
    const title = document.getElementById('calTitle');
    const eventsBox = document.getElementById('calEvents');

    function pad(n) { return n < 10 ? '0' + n : '' + n; }
    function key(y, m, d) { return y + '-' + pad(m + 1) + '-' + pad(d); }

    function showEvents(k, label) {
        const list = eventsByDate[k] || [];
        if (!list.length) {
            eventsBox.innerHTML = '<div class="dsh-empty" style="padding:8px 0;">No sessions on ' + label + '.</div>';
            return;
        }
        eventsBox.innerHTML = list.map(function (e) {
            return '<div class="dsh-event"><i class="fa-regular fa-clock"></i><strong>' + e.time + '</strong> ' + e.title + '</div>';
        }).join('');
    }

    function render() {
        title.textContent = monthNames[viewMonth] + ' ' + viewYear;
        grid.innerHTML = '';

        dows.forEach(function (d) {
            const el = document.createElement('div');
            el.className = 'dsh-cal-dow';
            el.textContent = d;
            grid.appendChild(el);
        });

        const first = new Date(viewYear, viewMonth, 1).getDay();
        const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
        const daysInPrev = new Date(viewYear, viewMonth, 0).getDate();

        for (let i = first - 1; i >= 0; i--) {
            const el = document.createElement('div');
            el.className = 'dsh-cal-day muted';
            el.textContent = daysInPrev - i;
            grid.appendChild(el);
        }

        for (let d = 1; d <= daysInMonth; d++) {
            const k = key(viewYear, viewMonth, d);
            const el = document.createElement('div');
            el.className = 'dsh-cal-day';
            el.textContent = d;

            if (eventsByDate[k]) el.classList.add('has-event');
            if (d === today.getDate() && viewMonth === today.getMonth() && viewYear === today.getFullYear()) el.classList.add('today');
            if (selected === k) el.classList.add('selected');

            el.addEventListener('click', function () {
                selected = k;
                render();
                showEvents(k, d + ' ' + monthNames[viewMonth]);
            });

            grid.appendChild(el);
        }

        const filled = first + daysInMonth;
        const trailing = (7 - (filled % 7)) % 7;
        for (let i = 1; i <= trailing; i++) {
            const el = document.createElement('div');
            el.className = 'dsh-cal-day muted';
            el.textContent = i;
            grid.appendChild(el);
        }
    }

    document.getElementById('calPrev').addEventListener('click', function () {
        viewMonth--;
        if (viewMonth < 0) { viewMonth = 11; viewYear--; }
        render();
    });

    document.getElementById('calNext').addEventListener('click', function () {
        viewMonth++;
        if (viewMonth > 11) { viewMonth = 0; viewYear++; }
        render();
    });

    render();

    // Show today's sessions by default
    const todayKey = key(today.getFullYear(), today.getMonth(), today.getDate());
    if (eventsByDate[todayKey]) {
        selected = todayKey;
        render();
        showEvents(todayKey, 'today');
    }
})();
</script>

@endsection