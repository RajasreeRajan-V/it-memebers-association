@extends('layouts.app')

@section('content')
    @php
        // Inline icon paths (Feather-style, 24x24, stroke).
        $icons = [
            'bookmark' => '<path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>',
            'send' => '<line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/>',
            'file' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/>',
            'mic' => '<path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/>',
            'archive' => '<polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/>',
            'clock' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
            'check' => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
            'pen' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4z"/>',
            'report' => '<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/>',
            'tool' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
            'plus' => '<line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>',
            'message' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
            'news' => '<path d="M4 22h14a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><line x1="10" y1="6" x2="16" y2="6"/><line x1="10" y1="10" x2="16" y2="10"/><line x1="10" y1="14" x2="16" y2="14"/>',
            'edit' => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4z"/>',
            'bolt' => '<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>',
            // categories
            'monitor' => '<rect x="2" y="4" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="18" x2="12" y2="21"/>',
            'phone' => '<rect x="7" y="2" width="10" height="20" rx="2"/><line x1="11" y1="18" x2="13" y2="18"/>',
            'design' => '<circle cx="8" cy="8" r="5"/><circle cx="16" cy="16" r="5"/>',
            'wp' => '<circle cx="12" cy="12" r="10"/><path d="M8 12h8M12 8v8"/>',
            'star' => '<path d="M12 2l3 7h7l-5.5 4.5L18 21l-6-4-6 4 1.5-7.5L2 9h7z"/>',
            'megaphone' => '<path d="M3 11l18-7-7 18-2-8-9-3z"/>',
            'doc' => '<path d="M4 19V5a2 2 0 0 1 2-2h8l6 6v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2z"/><path d="M14 3v6h6"/>',
            'video' => '<rect x="2" y="6" width="14" height="12" rx="2"/><path d="M16 10l6-4v12l-6-4"/>',
            // how it works
            'user-plus' => '<circle cx="9" cy="8" r="4"/><path d="M2 21v-1a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v1"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="16" y1="11" x2="22" y2="11"/>',
            'search' => '<circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>',
            'briefcase' => '<rect x="2" y="7" width="20" height="13" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>',
            'shield' => '<path d="M12 2l7 4v6c0 5-3.5 8-7 10-3.5-2-7-5-7-10V6l7-4z"/><polyline points="9 12 11 14 15 10"/>',
        ];

        // Quick actions: [label, route, icon, stats key (null = no count), tint]
        $quick = [
            ['My services', route('freelancer.services.index'), 'tool', 'services', 'blue'],
            ['Add service', route('freelancer.services.create'), 'plus', null, 'green'],
            ['Service inquiries', route('freelancer.inquiries.index'), 'message', 'inquiries', 'purple'],
            ['My proposals', route('freelancer.proposals'), 'file', 'applied', 'orange'],
            ['Applied jobs', route('freelancer.applied'), 'send', 'applied', 'blue'],
            ['Saved jobs', route('freelancer.saved-jobs'), 'bookmark', 'saved', 'pink'],
            ['Interviews', route('freelancer.interviews'), 'mic', 'interviews', 'purple'],
            ['Hired', route('freelancer.hired'), 'check', 'hired', 'green'],
            ['In progress', route('freelancer.in-progress'), 'clock', 'in_progress', 'orange'],
            ['Work reports', route('freelancer.work-reports.index'), 'report', null, 'blue'],
        ];

        // Workspace: [label, route, icon, stats key (null = link only)]
        $workspace = [
            [
                'title' => 'Jobs & proposals',
                'hint' => 'Track what you saved and applied to',
                'icon' => 'briefcase',
                'items' => [
                    ['Saved jobs', route('freelancer.saved-jobs'), 'bookmark', 'saved'],
                    ['Applied jobs', route('freelancer.applied'), 'send', 'applied'],
                    ['My proposals', route('freelancer.proposals'), 'file', 'applied'],
                    ['Interviews', route('freelancer.interviews'), 'mic', 'interviews'],
                    ['Archived', route('freelancer.archived'), 'archive', null],
                ],
            ],
            [
                'title' => 'Active work',
                'hint' => 'Contracts and delivery in progress',
                'icon' => 'clock',
                'items' => [
                    ['In progress', route('freelancer.in-progress'), 'clock', 'in_progress'],
                    ['Hired', route('freelancer.hired'), 'check', 'hired'],
                    ['My signed jobs', route('freelancer.signed-jobs'), 'pen', 'hired'],
                    ['Work reports', route('freelancer.work-reports.index'), 'report', null],
                ],
            ],
            [
                'title' => 'Services & content',
                'hint' => 'Sell services and publish articles',
                'icon' => 'tool',
                'items' => [
                    ['My services', route('freelancer.services.index'), 'tool', 'services'],
                    ['Add service', route('freelancer.services.create'), 'plus', null],
                    ['Service inquiries', route('freelancer.inquiries.index'), 'message', 'inquiries'],
                    ['Articles', route('freelancer.articles.index'), 'news', null],
                    ['Write article', route('freelancer.articles.create'), 'edit', null],
                ],
            ],
        ];

        $categories = [
            ['Web Development', 'Web Development', 'monitor'],
            ['Mobile Development', 'Mobile Development', 'phone'],
            ['UI/UX Design', 'UI/UX Design', 'design'],
            ['WordPress', 'WordPress', 'wp'],
            ['Graphics & Design', 'Graphics', 'star'],
            ['Digital Marketing', 'Digital Marketing', 'megaphone'],
            ['Writing & Translation', 'Writing', 'doc'],
            ['Video & Animation', 'Video', 'video'],
        ];

        $steps = [
            ['Create account', 'Sign up and build your professional freelancer profile.', 'user-plus'],
            ['Find opportunities', 'Browse jobs that match your skills and experience.', 'search'],
            ['Work and deliver', 'Work with clients and deliver quality results on time.', 'send'],
            ['Get paid', 'Receive payments and build your reputation.', 'briefcase'],
        ];

        $features = [
            ['Secure payments', 'Safe and trusted transactions for every project you complete.', 'shield', 'blue'],
            ['Verified clients', 'Work with genuine, verified employers you can rely on.', 'check', 'green'],
            ['Flexible work', 'Set your own schedule and pick the projects you love.', 'clock', 'orange'],
            ['Career growth', 'Build your profile, reputation and earnings over time.', 'star', 'purple'],
        ];
    @endphp

    <style>
        .tl-page {
            --blue: #3C76F8;
            --blue-dark: #2F63D8;
            --blue-soft: #EAF1FF;
            --ink: #0F1B3D;
            --text: #2a3447;
            --muted: #64708A;
            --line: #E6EAF4;
            --soft: #F3F6FC;
            --green: #16A34A;
            --amber: #e8a317;
            --radius: 18px;

            /* inherit the site's font */
            font-family: inherit;
            font-size: 14px;
            color: var(--text);
            background: #F7F9FD;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }

        .tl-page *,
        .tl-page *::before,
        .tl-page *::after { box-sizing: border-box; font-family: inherit; }

        .tl-page a { color: inherit; text-decoration: none; }
        /* keep button / link colours (the rule above would otherwise override them) */
        .tl-page a.tl-btn-primary { color: #fff; }
        .tl-page a.tl-btn-ghost,
        .tl-page a.tl-link { color: var(--blue); }
        .tl-page ul { list-style: none; margin: 0; padding: 0; }
        .tl-page h1, .tl-page h2, .tl-page h3, .tl-page h4, .tl-page p, .tl-page figure { margin: 0; }

        .tl-page :focus-visible { outline: 3px solid rgba(60, 118, 248, .45); outline-offset: 2px; }

        .tl-wrap { max-width: 1180px; margin: 0 auto; padding: 0 24px; }
        .tl-section { padding: 56px 0 0; }

        .tl-ico {
            width: 18px; height: 18px;
            fill: none; stroke: currentColor; stroke-width: 1.8;
            stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0;
        }

        /* ---------- Buttons ---------- */
        .tl-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 12px 22px; border-radius: 12px;
            font-weight: 600; font-size: 13.5px; line-height: 1;
            border: 1.5px solid transparent;
            transition: transform .15s, box-shadow .15s, background-color .15s, border-color .15s;
        }
        .tl-btn:hover { transform: translateY(-1px); }
        .tl-btn-primary { background: var(--blue); color: #fff; box-shadow: 0 10px 22px -10px rgba(60, 118, 248, .75); }
        .tl-btn-primary:hover { background: var(--blue-dark); }
        .tl-btn-ghost { background: #fff; color: var(--blue); border-color: rgba(60, 118, 248, .3); }
        .tl-btn-ghost:hover { background: var(--blue-soft); border-color: var(--blue); }

        /* ---------- Hero ---------- */
        .tl-hero-outer { padding: 24px 0 0; }

        .tl-hero {
            position: relative;
            overflow: hidden;
            border-radius: 30px;
            background:
                radial-gradient(620px 320px at 90% 10%, rgba(147, 180, 255, .5), transparent 62%),
                radial-gradient(420px 240px at 0% 100%, rgba(60, 118, 248, .1), transparent 60%),
                linear-gradient(135deg, #EEF3FF 0%, #F6F8FF 55%, #E9F0FF 100%);
            border: 1px solid rgba(15, 27, 61, .05);
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 16px;
            padding: 44px 48px 0 56px;
            min-height: 400px;
        }

        .tl-hero::after {
            /* dotted pattern */
            content: '';
            position: absolute; left: 44%; top: 26px;
            width: 110px; height: 110px;
            background-image: radial-gradient(rgba(60, 118, 248, .35) 1.6px, transparent 1.6px);
            background-size: 14px 14px;
            opacity: .6; pointer-events: none;
        }

        .tl-hero-copy { position: relative; z-index: 2; padding-bottom: 44px; }

        .tl-pill {
            display: inline-flex; align-items: center; gap: 8px;
            background: #fff; color: var(--blue);
            font-size: 12px; font-weight: 600;
            padding: 6px 13px; border-radius: 999px; margin-bottom: 18px;
            box-shadow: 0 6px 16px -10px rgba(15, 27, 61, .25);
        }
        .tl-pill i { width: 7px; height: 7px; border-radius: 50%; background: #22c55e; }

        .tl-hero h1 {
            font-size: 40px; line-height: 1.12; font-weight: 700;
            letter-spacing: -1px; color: var(--ink);
        }
        .tl-hero h1 span {
            color: var(--blue);
            background: linear-gradient(transparent 70%, rgba(60, 118, 248, .18) 70%);
        }

        .tl-hero-copy p {
            color: var(--muted); font-size: 14.5px;
            margin: 16px 0 26px; max-width: 430px;
        }

        .tl-hero-ctas { display: flex; gap: 10px; flex-wrap: wrap; }

        .tl-hero-art {
            position: relative; z-index: 1;
            align-self: end;
            display: flex; justify-content: center; align-items: flex-end;
            min-height: 360px;
        }

        .tl-blob {
            position: absolute; bottom: -90px; left: 50%;
            width: 400px; height: 400px; margin-left: -200px;
            border-radius: 50%;
            background: linear-gradient(160deg, #CFE0FF 0%, #A8C4FF 100%);
            opacity: .75;
        }
        .tl-blob::after {
            content: '';
            position: absolute; inset: 34px; border-radius: 50%;
            background: rgba(255, 255, 255, .45);
        }

        {{-- your own image goes here --}}
        .tl-hero-art img {
            position: relative; z-index: 2;
            width: 100%; max-width: 440px; max-height: 380px;
            height: auto; object-fit: contain; object-position: bottom;
        }

        .tl-float {
            position: absolute; z-index: 3;
            background: #fff; color: var(--ink);
            border-radius: 14px; padding: 11px 14px;
            box-shadow: 0 16px 34px -16px rgba(15, 27, 61, .3);
            border: 1px solid rgba(15, 27, 61, .04);
        }
        .tl-float-a { top: 36px; right: 4px; width: 172px; }
        .tl-float-b { bottom: 40px; left: 0; width: 190px; }
        .tl-float small { display: block; font-size: 11px; color: var(--muted); font-weight: 500; }
        .tl-float strong { display: block; font-size: 19px; font-weight: 700; letter-spacing: -.3px; margin: 1px 0; }
        .tl-float .up { font-size: 11px; font-weight: 600; color: var(--green); }

        .tl-faces { display: flex; margin: 6px 0 5px; }
        .tl-faces span {
            width: 24px; height: 24px; border-radius: 50%; border: 2px solid #fff; margin-left: -7px;
            display: flex; align-items: center; justify-content: center;
            font-size: 9px; font-weight: 700; color: #fff;
        }
        .tl-faces span:first-child { margin-left: 0; }
        .tl-rating { font-size: 11px; color: var(--muted); font-weight: 500; }
        .tl-rating b { color: var(--amber); letter-spacing: 1px; font-weight: 400; }

        /* ---------- Stats strip ---------- */
        .tl-stats {
            position: relative; z-index: 3;
            margin: -28px 36px 0;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: 0 16px 36px -20px rgba(15, 27, 60, .22);
            display: grid; grid-template-columns: repeat(4, 1fr);
        }
        .tl-stat { display: flex; align-items: center; gap: 12px; padding: 18px 22px; border-left: 1px solid var(--line); }
        .tl-stat:first-child { border-left: none; }
        .tl-stat-ico {
            width: 40px; height: 40px; border-radius: 12px;
            background: var(--blue-soft); color: var(--blue);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .tl-stat b { display: block; font-size: 18px; line-height: 1.15; font-weight: 700; color: var(--ink); letter-spacing: -.3px; }
        .tl-stat span { font-size: 12px; color: var(--muted); }

        /* ---------- Section heads ---------- */
        .tl-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 22px; }
        .tl-eyebrow { display: block; font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--blue); margin-bottom: 4px; }
        .tl-head h2 { font-size: 22px; font-weight: 600; letter-spacing: -.4px; color: var(--ink); }
        .tl-head p { font-size: 13.5px; color: var(--muted); margin-top: 3px; }
        .tl-link { font-size: 13px; font-weight: 600; color: var(--blue); white-space: nowrap; }
        .tl-link:hover { text-decoration: underline; }

        /* ---------- Quick actions ---------- */
        .tl-qa { display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px; }

        .tl-qa-item {
            position: relative;
            display: flex; flex-direction: column; align-items: flex-start; gap: 14px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 18px;
            box-shadow: 0 1px 2px rgba(15, 27, 61, .03);
            transition: transform .18s, box-shadow .18s, border-color .18s;
        }
        .tl-qa-item:hover {
            transform: translateY(-3px);
            border-color: rgba(60, 118, 248, .4);
            box-shadow: 0 18px 30px -18px rgba(60, 118, 248, .45);
        }

        .tl-qa-ico {
            width: 42px; height: 42px; border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
        }
        .tl-qa-ico .tl-ico { width: 20px; height: 20px; }

        .tl-tint-blue   { background: #EAF1FF; color: #3C76F8; }
        .tl-tint-green  { background: #E3F7EC; color: #16A34A; }
        .tl-tint-purple { background: #F0E9FF; color: #7C3AED; }
        .tl-tint-orange { background: #FFF1E0; color: #EA7A0C; }
        .tl-tint-pink   { background: #FFE9F1; color: #DB2777; }

        .tl-qa-label { font-size: 13.5px; font-weight: 600; color: var(--ink); line-height: 1.25; }

        .tl-qa-count {
            position: absolute; top: 16px; right: 16px;
            min-width: 24px; height: 22px; padding: 0 7px;
            border-radius: 999px;
            display: flex; align-items: center; justify-content: center;
            font-size: 11px; font-weight: 800;
            background: var(--soft); color: var(--muted);
        }
        .tl-qa-count.has { background: var(--blue); color: #fff; }

        /* ---------- Workspace ---------- */
        .tl-ws { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; align-items: stretch; }

        .tl-panel {
            display: flex; flex-direction: column;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(15, 27, 61, .04), 0 12px 28px -18px rgba(15, 27, 61, .14);
        }
        .tl-panel-head {
            display: flex; align-items: center; gap: 12px;
            padding: 18px 20px;
            border-bottom: 1px solid var(--line);
            background: linear-gradient(135deg, #F2F6FF, #fff);
        }
        .tl-panel-ico {
            width: 38px; height: 38px; border-radius: 12px;
            background: var(--blue); color: #fff;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
            box-shadow: 0 10px 18px -10px rgba(60, 118, 248, .8);
        }
        .tl-panel-head h3 { font-size: 15px; font-weight: 600; color: var(--ink); }
        .tl-panel-head p { font-size: 12px; color: var(--muted); margin-top: 1px; }

        /* equal-height cards: rows stretch to fill the panel */
        .tl-panel ul { flex: 1; display: flex; flex-direction: column; }
        .tl-panel li { flex: 1; display: flex; }

        .tl-row {
            flex: 1;
            display: flex; align-items: center; gap: 12px;
            padding: 12px 20px; border-bottom: 1px solid var(--line);
            transition: background-color .15s;
        }
        .tl-panel li:last-child .tl-row { border-bottom: none; }
        .tl-row:hover { background: #F8FAFF; }

        .tl-row-ico {
            width: 32px; height: 32px; border-radius: 9px;
            background: var(--blue-soft); color: var(--blue);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .tl-row-ico .tl-ico { width: 16px; height: 16px; }
        .tl-row-label { font-size: 13.5px; font-weight: 600; color: var(--ink); flex: 1; }

        .tl-count {
            min-width: 28px; text-align: center;
            font-size: 12px; font-weight: 800; color: var(--ink);
            background: var(--soft); border: 1px solid var(--line);
            border-radius: 999px; padding: 1px 9px;
        }
        .tl-count.has { background: var(--blue); border-color: var(--blue); color: #fff; }

        .tl-chev {
            width: 15px; height: 15px; color: #a2acbd;
            fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round;
            transition: transform .15s, color .15s;
        }
        .tl-row:hover .tl-chev { color: var(--blue); transform: translateX(2px); }

        /* ---------- Categories ---------- */
        .tl-cats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
        .tl-cat {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 16px; border: 1px solid var(--line); border-radius: 16px;
            background: #fff;
            transition: transform .15s, border-color .15s, box-shadow .15s;
        }
        .tl-cat:hover { transform: translateY(-2px); border-color: var(--blue); box-shadow: 0 14px 24px -16px rgba(60, 118, 248, .45); }
        .tl-cat-ico {
            width: 40px; height: 40px; border-radius: 12px;
            background: var(--blue-soft); color: var(--blue);
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .tl-cat span { font-size: 13.5px; font-weight: 600; color: var(--ink); line-height: 1.3; }

        /* ---------- How it works ---------- */
        .tl-how-wrap {
            background: linear-gradient(180deg, #EEF3FF, #F5F8FF);
            margin-top: 56px; padding: 56px 0;
        }
        .tl-how { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; counter-reset: step; }
        .tl-step {
            position: relative; background: #fff;
            border: 1px solid var(--line); border-radius: var(--radius);
            padding: 24px 20px 22px;
            box-shadow: 0 12px 28px -20px rgba(15, 27, 61, .18);
        }
        .tl-step-ico {
            width: 44px; height: 44px; border-radius: 14px;
            background: var(--blue); color: #fff;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 16px;
            box-shadow: 0 10px 20px -10px rgba(60, 118, 248, .75);
        }
        .tl-step::after {
            counter-increment: step; content: counter(step);
            position: absolute; top: 18px; right: 20px;
            font-size: 26px; font-weight: 800; color: #DCE5F7; line-height: 1;
        }
        .tl-step h4 { font-size: 15px; font-weight: 600; color: var(--ink); margin-bottom: 5px; }
        .tl-step p { font-size: 13px; color: var(--muted); }

        /* ---------- Why choose us ---------- */
        .tl-feat { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
        .tl-feat-card {
            position: relative; overflow: hidden;
            background: #fff;
            border: 1px solid var(--line); border-radius: var(--radius);
            padding: 24px 22px;
            box-shadow: 0 12px 28px -20px rgba(15, 27, 61, .18);
            transition: transform .18s, box-shadow .18s, border-color .18s;
        }
        .tl-feat-card::before {
            content: ''; position: absolute; left: 0; right: 0; top: 0; height: 3px;
            background: linear-gradient(90deg, var(--blue), #93B4FF);
            opacity: 0; transition: opacity .18s;
        }
        .tl-feat-card:hover {
            transform: translateY(-3px);
            border-color: rgba(60, 118, 248, .35);
            box-shadow: 0 20px 34px -20px rgba(60, 118, 248, .4);
        }
        .tl-feat-card:hover::before { opacity: 1; }
        .tl-feat-ico {
            width: 46px; height: 46px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 16px;
        }
        .tl-feat-ico .tl-ico { width: 22px; height: 22px; }
        .tl-feat-card h4 { font-size: 15px; font-weight: 600; color: var(--ink); margin-bottom: 5px; }
        .tl-feat-card p { font-size: 13px; color: var(--muted); }

        /* ---------- Closing CTA ---------- */
        .tl-cta-wrap { padding: 56px 0 64px; }
        .tl-cta {
            position: relative; overflow: hidden;
            background:
                radial-gradient(520px 240px at 100% 0%, rgba(147, 180, 255, .55), transparent 60%),
                linear-gradient(135deg, #EEF3FF 0%, #E1EBFF 100%);
            border: 1px solid rgba(60, 118, 248, .12);
            border-radius: 24px; padding: 34px 40px;
            display: flex; align-items: center; justify-content: space-between;
            gap: 20px; flex-wrap: wrap;
        }
        .tl-cta h3 { font-size: 21px; font-weight: 600; color: var(--ink); letter-spacing: -.3px; }
        .tl-cta p { color: var(--muted); font-size: 14px; margin-top: 5px; }

        /* ---------- Responsive ---------- */
        @media (max-width: 1100px) {
            .tl-hero { padding: 40px 32px 0 36px; }
            .tl-hero h1 { font-size: 36px; }
            .tl-cats { grid-template-columns: repeat(3, 1fr); }
            .tl-qa { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 1024px) {
            .tl-hero { grid-template-columns: 1fr; padding-bottom: 36px; min-height: 0; }
            .tl-hero-art { display: none; }
            .tl-hero-copy { padding-bottom: 0; }
            .tl-hero::after { display: none; }
            .tl-stats { margin: 22px 0 0; grid-template-columns: repeat(2, 1fr); }
            .tl-stat:nth-child(3) { border-left: none; }
            .tl-stat:nth-child(n+3) { border-top: 1px solid var(--line); }
            .tl-ws { grid-template-columns: 1fr 1fr; }
            .tl-how { grid-template-columns: 1fr 1fr; }
            .tl-feat { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 768px) {
            .tl-section { padding-top: 44px; }
            .tl-hero { padding: 30px 22px; border-radius: 22px; }
            .tl-hero h1 { font-size: 32px; }
            .tl-qa { grid-template-columns: 1fr 1fr; }
            .tl-ws { grid-template-columns: 1fr; }
            .tl-cats { grid-template-columns: 1fr 1fr; }
            .tl-cta { padding: 28px 22px; }
            .tl-how-wrap { margin-top: 44px; padding: 44px 0; }
        }

        @media (max-width: 520px) {
            .tl-wrap { padding: 0 16px; }
            .tl-hero h1 { font-size: 28px; }
            .tl-stat { padding: 14px; gap: 10px; }
            .tl-stat-ico { display: none; }
            .tl-cats, .tl-how, .tl-feat { grid-template-columns: 1fr; }
            .tl-qa { grid-template-columns: 1fr; }
            .tl-head { flex-direction: column; align-items: flex-start; }
            .tl-hero-ctas .tl-btn, .tl-cta .tl-btn { width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            .tl-page * { transition: none !important; }
        }
    </style>

    <div class="tl-page">

        <!-- Hero -->
        <div class="tl-hero-outer">
            <div class="tl-wrap">
                <section class="tl-hero">
                    <div class="tl-hero-copy">
                        <span class="tl-pill"><i></i> The platform for freelancers worldwide</span>
                        <h1>Work freely.<br><span>Earn globally.</span></h1>
                        <p>Tech Leaders Network helps you find great projects, build a professional profile, and grow your
                            career with clients around the world.</p>
                        <div class="tl-hero-ctas">
                            <a class="tl-btn tl-btn-primary" href="{{ route('freelancer.job') }}">Find jobs</a>
                            <a class="tl-btn tl-btn-ghost" href="{{ route('freelancer.services.index') }}">Your services</a>
                        </div>
                    </div>

                    <div class="tl-hero-art">
                        <div class="tl-blob"></div>

                        {{-- Replace this path with your own image --}}
                        <img src="{{ asset('assets/img/ve.webp') }}" alt="Freelancer working on a laptop"
                            onerror="this.style.display='none'">

                        @php
                            $monthlyEarnings = (float) ($stats['monthly_earnings'] ?? 0);
                            $hiredCount = (int) ($stats['hired'] ?? 0);
                            $servicesCount = (int) ($stats['services'] ?? 0);
                            $appliedCount = (int) ($stats['applied'] ?? 0);
                        @endphp
                        <div class="tl-float tl-float-a">
                            <small>Earnings this month</small>
                            <strong>&#8377;{{ number_format($monthlyEarnings, 0) }}</strong>
                            <span>{{ $monthlyEarnings > 0 ? ($hiredCount . ' active ' . \Illuminate\Support\Str::plural('contract', $hiredCount)) : 'No earnings yet this month' }}</span>
                        </div>
                        <div class="tl-float tl-float-b">
                            <small>Your activity</small>
                            <div class="tl-rating">
                                @if ($appliedCount > 0 || $servicesCount > 0)
                                    {{ $appliedCount }} {{ \Illuminate\Support\Str::plural('proposal', $appliedCount) }} &middot; {{ $servicesCount }} {{ \Illuminate\Support\Str::plural('service', $servicesCount) }}
                                @else
                                    No reviews yet
                                @endif
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Stats -->
                <div class="tl-stats">
                    <div class="tl-stat">
                        <div class="tl-stat-ico"><svg class="tl-ico" viewBox="0 0 24 24">{!! $icons['briefcase'] !!}</svg></div>
                        <div><b>500+</b><span>Projects posted</span></div>
                    </div>
                    <div class="tl-stat">
                        <div class="tl-stat-ico">
                            <svg class="tl-ico" viewBox="0 0 24 24">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>
                        <div><b>200+</b><span>Freelancers</span></div>
                    </div>
                    <div class="tl-stat">
                        <div class="tl-stat-ico">
                            <svg class="tl-ico" viewBox="0 0 24 24">
                                <path d="M12 2l7 4v6c0 5-3.5 8-7 10-3.5-2-7-5-7-10V6l7-4z"/>
                            </svg>
                        </div>
                        <div><b>98%</b><span>Success rate</span></div>
                    </div>
                    <div class="tl-stat">
                        <div class="tl-stat-ico">
                            <svg class="tl-ico" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/>
                                <path d="M12 2a15 15 0 0 1 0 20 15 15 0 0 1 0-20"/>
                            </svg>
                        </div>
                        <div><b>5+</b><span>Countries</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick actions -->
        <section class="tl-section">
            <div class="tl-wrap">
                <div class="tl-head">
                    <div>
                        <span class="tl-eyebrow">Shortcuts</span>
                        <h2>Quick actions</h2>
                        <p>Jump straight to the things you use most.</p>
                    </div>
                </div>
                <div class="tl-qa">
                    @foreach ($quick as [$label, $url, $icon, $key, $tint])
                        @php $qcount = $key ? (int) ($stats[$key] ?? 0) : null; @endphp
                        <a class="tl-qa-item" href="{{ $url }}">
                            <span class="tl-qa-ico tl-tint-{{ $tint }}">
                                <svg class="tl-ico" viewBox="0 0 24 24">{!! $icons[$icon] !!}</svg>
                            </span>
                            <span class="tl-qa-label">{{ $label }}</span>
                            @if ($qcount !== null)
                                <span class="tl-qa-count {{ $qcount > 0 ? 'has' : '' }}">{{ $qcount }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- My Workspace -->
        <section class="tl-section">
            <div class="tl-wrap">
                <div class="tl-head">
                    <div>
                        <span class="tl-eyebrow">Dashboard</span>
                        <h2>My workspace</h2>
                        <p>Everything you're working on, in one place.</p>
                    </div>
                    <a class="tl-link" href="{{ route('freelancer.job') }}">Find new jobs</a>
                </div>

                <div class="tl-ws">
                    @foreach ($workspace as $group)
                        <div class="tl-panel">
                            <div class="tl-panel-head">
                                <span class="tl-panel-ico">
                                    <svg class="tl-ico" viewBox="0 0 24 24">{!! $icons[$group['icon']] !!}</svg>
                                </span>
                                <div>
                                    <h3>{{ $group['title'] }}</h3>
                                    <p>{{ $group['hint'] }}</p>
                                </div>
                            </div>
                            <ul>
                                @foreach ($group['items'] as [$label, $url, $icon, $key])
                                    @php $count = $key ? (int) ($stats[$key] ?? 0) : null; @endphp
                                    <li>
                                        <a class="tl-row" href="{{ $url }}">
                                            <span class="tl-row-ico">
                                                <svg class="tl-ico" viewBox="0 0 24 24">{!! $icons[$icon] !!}</svg>
                                            </span>
                                            <span class="tl-row-label">{{ $label }}</span>
                                            @if ($count !== null)
                                                <span class="tl-count {{ $count > 0 ? 'has' : '' }}">{{ $count }}</span>
                                            @else
                                                <svg class="tl-chev" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                                            @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Popular Categories -->
        <section class="tl-section" id="jobs">
            <div class="tl-wrap">
                <div class="tl-head">
                    <div>
                        <span class="tl-eyebrow">Browse</span>
                        <h2>Popular categories</h2>
                        <p>Jump straight to the kind of work you do best.</p>
                    </div>
                    <a class="tl-link" href="{{ route('freelancer.job') }}">View all categories</a>
                </div>
                <div class="tl-cats">
                    @foreach ($categories as [$label, $query, $icon])
                        <a class="tl-cat" href="{{ route('freelancer.job', ['q' => $query]) }}">
                            <span class="tl-cat-ico">
                                <svg class="tl-ico" viewBox="0 0 24 24">{!! $icons[$icon] !!}</svg>
                            </span>
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="tl-how-wrap">
            <div class="tl-wrap">
                <div class="tl-head">
                    <div>
                        <span class="tl-eyebrow">Getting started</span>
                        <h2>How Tech Leaders Network works</h2>
                        <p>From sign-up to payment in four steps.</p>
                    </div>
                </div>
                <div class="tl-how">
                    @foreach ($steps as [$title, $text, $icon])
                        <div class="tl-step">
                            <div class="tl-step-ico">
                                <svg class="tl-ico" viewBox="0 0 24 24">{!! $icons[$icon] !!}</svg>
                            </div>
                            <h4>{{ $title }}</h4>
                            <p>{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Why choose us -->
        <section class="tl-section">
            <div class="tl-wrap">
                <div class="tl-head">
                    <div>
                        <span class="tl-eyebrow">Why us</span>
                        <h2>Why freelancers choose us</h2>
                        <p>Everything you need to work with confidence.</p>
                    </div>
                </div>
                <div class="tl-feat">
                    @foreach ($features as [$title, $text, $icon, $tint])
                        <div class="tl-feat-card">
                            <span class="tl-feat-ico tl-tint-{{ $tint }}">
                                <svg class="tl-ico" viewBox="0 0 24 24">{!! $icons[$icon] !!}</svg>
                            </span>
                            <h4>{{ $title }}</h4>
                            <p>{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Closing CTA -->
        <section class="tl-cta-wrap">
            <div class="tl-wrap">
                <div class="tl-cta">
                    <div>
                        <h3>Ready for your next project?</h3>
                        <p>Browse open jobs or list a service so clients can find you.</p>
                    </div>
                    <a class="tl-btn tl-btn-primary" href="{{ route('freelancer.job') }}">Browse jobs</a>
                </div>
            </div>
        </section>
    </div>
@endsection