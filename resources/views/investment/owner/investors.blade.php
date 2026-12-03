@extends('investment.layout')

@section('title', 'Request an Investor')

@section('content')
@php
    $stageLabels = \App\Models\InvestmentOpportunity::STAGES;
    $money = fn ($v) => \App\Models\InvestmentOpportunity::formatInr((float) $v);
@endphp

<div class="inv-head">
    <div>
        <h1><i class="fa-solid fa-user-tie"></i> Find an Investor</h1>
        <p>Pick an investor and send them one of your approved projects. They can accept or decline.</p>
    </div>
    <a class="btn btn-ghost" href="{{ route($role . '.investments.index') }}"><i class="fa-solid fa-arrow-left"></i> My projects</a>
</div>

@if($projects->isEmpty())
    <div class="alert alert-info">
        You have no approved project yet. Create a project and submit it for review; once the team approves it you can send it to investors.
        <a href="{{ route($role . '.investments.create') }}"><strong>Create a project</strong></a>
    </div>
@endif

<form method="GET" class="filters">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search investor or organization">
    <select name="industry">
        <option value="">All industries</option>
        @foreach(config('investment.industries') as $i)
            <option value="{{ $i }}" @selected(request('industry') === $i)>{{ $i }}</option>
        @endforeach
    </select>
    <button class="btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
</form>

@if($profiles->isEmpty())
    <div class="card empty">No investors found. Try a different search.</div>
@else
    <div class="grid grid-3">
        @foreach($profiles as $p)
            @php $already = $sent[$p->user_id] ?? []; @endphp
            <div class="card opp">
                <div class="row" style="justify-content:space-between">
                    <strong>{{ $p->organization ?: $p->user->name }}</strong>
                    @if($p->best_match)
                        <span class="badge b-match" title="Best fit with: {{ $p->best_match['project'] }}">{{ $p->best_match['score'] }}% fit</span>
                    @endif
                </div>
                @if($p->organization)<div class="meta">{{ $p->user->name }}</div>@endif

                @if($p->bio)<p class="meta" style="margin:8px 0">{{ \Illuminate\Support\Str::limit($p->bio, 140) }}</p>@endif

                <dl class="kv" style="grid-template-columns:90px 1fr;font-size:.84rem;margin:10px 0">
                    <dt>Industries</dt><dd>{{ $p->industries ? implode(', ', $p->industries) : 'Any' }}</dd>
                    <dt>Stages</dt>
                    <dd>{{ $p->stages ? implode(', ', array_map(fn ($s) => $stageLabels[$s] ?? $s, $p->stages)) : 'Any' }}</dd>
                    <dt>Invests</dt>
                    <dd>
                        @if($p->min_amount !== null || $p->max_amount !== null)
                            {{ $p->min_amount !== null ? $money($p->min_amount) : '₹0' }}
                            – {{ $p->max_amount !== null ? $money($p->max_amount) : 'no limit' }}
                        @else Any amount @endif
                    </dd>
                </dl>

                @if($projects->isNotEmpty())
                    <details class="inline">
                        <summary><i class="fa-solid fa-paper-plane"></i> Send request</summary>
                        <form method="POST" action="{{ route($role . '.investors.request', $p) }}" style="margin-top:10px">
                            @csrf
                            <div class="field">
                                <label>Project</label>
                                <select name="opportunity_id" required>
                                    @foreach($projects as $o)
                                        <option value="{{ $o->id }}" @disabled(in_array($o->id, $already))>
                                            {{ $o->title }}{{ in_array($o->id, $already) ? ' (already sent)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label>Message (optional)</label>
                                <textarea name="message" maxlength="1000" placeholder="Why is this a good fit for you?"></textarea>
                            </div>
                            <button class="btn btn-sm" type="submit">Send to investor</button>
                        </form>
                    </details>
                @endif
            </div>
        @endforeach
    </div>

    <div style="margin-top:20px">{{ $profiles->links() }}</div>
@endif

<div class="card" style="margin-top:28px">
    <h2>My requests to investors</h2>
    @if($history->isEmpty())
        <div class="empty">You have not sent any request yet.</div>
    @else
        <div style="overflow-x:auto">
        <table>
            <thead><tr><th>Investor</th><th>Project</th><th>Sent</th><th>Status</th><th>Investor reply</th></tr></thead>
            <tbody>
            @foreach($history as $h)
                @php $ip = $investorProfiles[$h->investor_id] ?? null; @endphp
                <tr>
                    <td>{{ $ip?->organization ?: ($h->investor->name ?? 'Investor') }}</td>
                    <td>{{ $h->opportunity->title ?? '—' }}</td>
                    <td>{{ $h->created_at->format('d M Y') }}</td>
                    <td><span class="badge b-{{ $h->status }}">{{ ucfirst($h->status) }}</span></td>
                    <td>{{ $h->investor_response ?: '—' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    @endif
</div>

<p class="disclaimer">Sending a request is not a promise of investment. Investors decide whether to respond.</p>
@endsection
