@extends('investment.layout')

@php
    $titles = [
        'saved'       => ['Saved Opportunities', 'Opportunities you bookmarked.'],
        'interests'   => ['My Investment Interests', 'Opportunities you expressed interest in and the owner’s response.'],
        'requests'    => ['Pitch Deck / Document Requests', 'Access and information requests you sent to project owners.'],
        'connections' => ['Founder & Project Owner Connections', 'Owners who approved an introduction.'],
        'meetings'    => ['Meetings & Pitch Events', 'Meeting requests and confirmed meetings.'],
    ];

    $icons = [
        'saved'       => 'fa-bookmark',
        'interests'   => 'fa-heart',
        'requests'    => 'fa-file-lines',
        'connections' => 'fa-handshake',
        'meetings'    => 'fa-calendar-check',
    ];

    // Tab-specific empty-state messages
    $emptyStates = [
        'saved' => [
            'title' => 'No saved opportunities yet',
            'message' => 'Opportunities you bookmark will appear here.',
        ],
        'interests' => [
            'title' => 'No investment interests yet',
            'message' => 'You have not expressed interest in any investment opportunities yet. Explore opportunities to find projects that match your interests.',
        ],
        'requests' => [
            'title' => 'No document requests yet',
            'message' => 'Your pitch deck and document access requests will appear here.',
        ],
        'connections' => [
            'title' => 'No connections yet',
            'message' => 'Founder and project owner connections will appear here once your introductions are approved.',
        ],
        'meetings' => [
            'title' => 'No meetings yet',
            'message' => 'Your meeting requests and confirmed meetings will appear here.',
        ],
    ];

    [$title, $sub] = $titles[$tab];
    $icon = $icons[$tab] ?? 'fa-list';
    $emptyState = $emptyStates[$tab] ?? [
        'title' => 'Nothing here yet',
        'message' => 'Your information will appear here when available.',
    ];

    $total = method_exists($items, 'total') ? $items->total() : $items->count();
@endphp

@section('title', $title)

@section('content')
<style>
    .xl{--blue:#2563eb;--blue-d:#1d4ed8;--ink:#0f1e4a;--muted:#64748b;--line:#e5eaf5;--soft:#f3f6ff;font-family:inherit;color:var(--ink)}
    .xl *{box-sizing:border-box}
    .xl a{text-decoration:none}
    .xl button,.xl input{font-family:inherit}

    /* header */
    .xl-hero{border-radius:22px;padding:26px 32px;background:linear-gradient(120deg,#eef2ff 0%,#e6efff 55%,#dbe8ff 100%);border:1px solid var(--line);display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap;margin-bottom:20px}
    .xl-hero-l{display:flex;gap:16px;align-items:center;min-width:0}
    .xl-hero-ic{width:52px;height:52px;border-radius:15px;background:#fff;color:var(--blue);display:grid;place-items:center;font-size:21px;box-shadow:0 6px 16px rgba(37,99,235,.15);flex:none}
    .xl-hero h1{margin:0;font-size:26px;line-height:1.2;font-weight:600;color:var(--blue-d);letter-spacing:-.01em}
    .xl-hero p{margin:5px 0 0;font-size:14px;color:#111}

    /* card + table */
    .xl-card{background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 2px 8px rgba(15,30,74,.04);overflow:hidden}
    .xl-bar{display:flex;justify-content:space-between;align-items:center;padding:16px 22px;border-bottom:1px solid var(--line);font-size:14px;font-weight:600}
    .xl-count{font-size:12px;font-weight:600;color:var(--blue);background:var(--soft);border:1px solid #d4e1ff;border-radius:999px;padding:4px 12px}
    .xl-scroll{overflow-x:auto}
    .xl table{width:100%;min-width:680px;border-collapse:collapse}
    .xl thead th{background:#f8faff;color:var(--muted);font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;text-align:left;padding:12px 22px;border-bottom:1px solid var(--line);white-space:nowrap}
    .xl tbody td{padding:16px 22px;border-bottom:1px solid var(--line);vertical-align:middle;font-size:14px;line-height:1.5}
    .xl tbody tr:last-child td{border-bottom:0}
    .xl tbody tr:hover{background:#fafbff}
    .xl td a{color:var(--blue)}

    .xl-opp{display:flex;gap:12px;align-items:center;min-width:220px}
    .xl-opp-ic{width:40px;height:40px;border-radius:11px;background:var(--soft);color:var(--blue);display:grid;place-items:center;font-size:15px;flex:none}
    .xl-opp strong{display:block;font-weight:600;color:var(--ink);font-size:14px}
    .xl-opp a:hover strong{color:var(--blue)}
    .xl-opp .meta{font-size:12px}
    .xl-amt{font-weight:600;color:var(--blue-d);white-space:nowrap}
    .xl-stage{display:inline-block;font-size:11px;font-weight:600;padding:4px 11px;border-radius:7px;background:#dcfce7;color:#15803d;white-space:nowrap}
    .xl-dash{color:#94a3b8}
    .xl-sub{font-size:12px;color:var(--muted);margin-top:3px}
    .xl-dl{display:inline-flex;gap:6px;align-items:center;margin-top:6px;font-size:12px;font-weight:600}
    .xl td form{margin:0}

    /* empty */
    .xl-empty{background:#fff;border:1px dashed #cfd9ee;border-radius:16px;padding:56px 20px;text-align:center}
    .xl-empty i{width:64px;height:64px;border-radius:50%;background:var(--soft);color:var(--blue);display:grid;place-items:center;font-size:24px;margin:0 auto 16px}
    .xl-empty h3{margin:0 0 6px;font-size:17px;font-weight:600}
    .xl-empty p{margin:0 auto 18px;color:var(--muted);font-size:14px;max-width:520px;line-height:1.6}

    .xl-pager{margin-top:20px;display:flex;justify-content:center}
    .xl-pager svg{width:16px;height:16px}

    @media(max-width:640px){
        .xl-hero{padding:20px}
        .xl-hero h1{font-size:21px}
        .xl thead th,.xl tbody td{padding:12px 14px}
    }
</style>

<div class="xl">

    {{-- Header --}}
    <section class="xl-hero">
        <div class="xl-hero-l">
            <div class="xl-hero-ic">
                <i class="fa-solid {{ $icon }}"></i>
            </div>
            <div>
                <h1>{{ $title }}</h1>
                <p>{{ $sub }}</p>
            </div>
        </div>

        <a class="btn btn-ghost" href="{{ route('investor.explore.index') }}">
            <i class="fa-solid fa-compass"></i> Explore opportunities
        </a>
    </section>

    {{-- Empty State --}}
    @if($items->isEmpty())
        <div class="xl-empty">
            <i class="fa-solid {{ $icon }}"></i>

            <h3>{{ $emptyState['title'] }}</h3>

            <p>{{ $emptyState['message'] }}</p>

            <a class="btn" href="{{ route('investor.explore.index') }}">
                Explore opportunities
            </a>
        </div>
    @else

        {{-- Data Table --}}
        <div class="xl-card">

            <div class="xl-bar">
                <span>{{ $title }}</span>

                <span class="xl-count">
                    {{ $total }} {{ $total === 1 ? 'item' : 'items' }}
                </span>
            </div>

            <div class="xl-scroll">
                <table>
                    <thead>
                        @switch($tab)
                            @case('saved')
                                <tr>
                                    <th>Opportunity</th>
                                    <th>Funding</th>
                                    <th>Stage</th>
                                    <th></th>
                                </tr>
                                @break

                            @case('interests')
                                <tr>
                                    <th>Opportunity</th>
                                    <th>Sent</th>
                                    <th>Status</th>
                                    <th>Owner response</th>
                                </tr>
                                @break

                            @case('requests')
                                <tr>
                                    <th>Opportunity</th>
                                    <th>Request</th>
                                    <th>Status</th>
                                    <th>Owner response</th>
                                </tr>
                                @break

                            @case('connections')
                                <tr>
                                    <th>Opportunity</th>
                                    <th>Owner</th>
                                    <th>Contact</th>
                                    <th></th>
                                </tr>
                                @break

                            @case('meetings')
                                <tr>
                                    <th>Opportunity</th>
                                    <th>When</th>
                                    <th>Mode</th>
                                    <th>Status</th>
                                    <th>Details</th>
                                </tr>
                                @break
                        @endswitch
                    </thead>

                    <tbody>
                        @foreach($items as $row)
                            @php
                                $o = $row->opportunity;
                            @endphp

                            <tr>
                                <td>
                                    <div class="xl-opp">
                                        <div class="xl-opp-ic">
                                            <i class="fa-solid fa-lightbulb"></i>
                                        </div>

                                        <div>
                                            <a href="{{ $o && $o->status === 'approved' ? route('investor.explore.show', $o) : '#' }}">
                                                <strong>{{ $o->title ?? 'Removed opportunity' }}</strong>
                                            </a>

                                            @if($o)
                                                <div class="meta">{{ $o->owner_display }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                @switch($tab)

                                    @case('saved')
                                        <td class="xl-amt">
                                            {{ $o?->formatted_amount }}
                                        </td>

                                        <td>
                                            @if($o)
                                                <span class="xl-stage">
                                                    {{ $o->stage_label }}
                                                </span>
                                            @endif
                                        </td>

                                        <td style="text-align:right">
                                            @if($o)
                                                <form method="POST" action="{{ route('investor.explore.save', $o) }}">
                                                    @csrf
                                                    <button class="btn btn-danger btn-sm">
                                                        <i class="fa-regular fa-trash-can"></i> Remove
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                        @break

                                    @case('interests')
                                        <td>
                                            {{ $row->created_at->format('d M Y') }}
                                        </td>

                                        <td>
                                            <span class="badge b-{{ $row->status }}">
                                                {{ ucfirst($row->status) }}
                                            </span>
                                        </td>

                                        <td>
                                            {!! $row->owner_response ? e($row->owner_response) : '<span class="xl-dash">—</span>' !!}
                                        </td>
                                        @break

                                    @case('requests')
                                        <td>
                                            {{ $row->type_label }}

                                            @if($row->message)
                                                <div class="xl-sub">{{ $row->message }}</div>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="badge b-{{ $row->status }}">
                                                {{ ucfirst($row->status) }}
                                            </span>
                                        </td>

                                        <td>
                                            {!! $row->owner_response ? e($row->owner_response) : '<span class="xl-dash">—</span>' !!}

                                            @if($o && $row->status === 'approved' && $row->document_type !== 'more_info')
                                                <div>
                                                    <a class="xl-dl" href="{{ route('investor.documents.download', [$o, $row->document_type === 'pitch_deck' ? 'pitch_deck' : 'confidential']) }}">
                                                        <i class="fa-solid fa-download"></i> Download
                                                    </a>
                                                </div>
                                            @endif
                                        </td>
                                        @break

                                    @case('connections')
                                        @php
                                            $startup = $o?->startupProfile;
                                        @endphp

                                        <td>
                                            {{ $o->owner->name ?? '—' }}
                                        </td>

                                        <td>
                                            {{ $o->owner->email ?? '' }}

                                            @if($startup?->startup_phone)
                                                <div class="xl-sub">
                                                    <i class="fa-solid fa-phone"></i>
                                                    {{ $startup->startup_phone }}
                                                </div>
                                            @endif
                                        </td>

                                        <td style="text-align:right">
                                            @if($o)
                                                <a class="btn btn-ghost btn-sm" href="{{ route('investor.explore.show', $o) }}">
                                                    Open
                                                </a>
                                            @endif
                                        </td>
                                        @break

                                    @case('meetings')
                                        <td style="white-space:nowrap">
                                            {{ $row->proposed_at->format('d M Y, h:i A') }}
                                        </td>

                                        <td>
                                            {{ $row->mode === 'online' ? 'Online' : 'In person' }}
                                        </td>

                                        <td>
                                            <span class="badge b-{{ $row->status }}">
                                                {{ ucfirst($row->status) }}
                                            </span>
                                        </td>

                                        <td>
                                            @if($row->status === 'confirmed' && $row->meeting_link)
                                                {{ $row->meeting_link }}
                                            @endif

                                            {{ $row->owner_note }}
                                        </td>
                                        @break

                                @endswitch
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if(method_exists($items, 'links'))
            <div class="xl-pager">
                {{ $items->links() }}
            </div>
        @endif

    @endif

</div>
@endsection
