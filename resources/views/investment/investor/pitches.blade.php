@extends('investment.layout')

@section('title', 'Requests from Project Owners')

@section('content')
<div class="inv-head">
    <div>
        <h1><i class="fa-solid fa-inbox"></i> Requests from Project Owners</h1>
        <p>Students, employees, employers and freelancers who sent you their projects.</p>
    </div>
    <a class="btn btn-ghost" href="{{ route('investor.explore.index') }}"><i class="fa-solid fa-compass"></i> Explore opportunities</a>
</div>

@if($pitches->isEmpty())
    <div class="card empty">No requests yet. Keep your <a href="{{ route('investor.profile') }}">investment preferences</a> up to date so owners can find you.</div>
@else
    <div class="grid">
        @foreach($pitches as $p)
            @php $o = $p->opportunity; @endphp
            <div class="card">
                <div class="row" style="justify-content:space-between">
                    <div>
                        <h2 style="margin:0">{{ $o->title ?? 'Project' }}</h2>
                        <div class="meta">
                            {{ $o?->owner_type_label }} · by {{ $o?->owner_display ?? $p->owner->name }}
                            · {{ $p->created_at->diffForHumans() }}
                        </div>
                    </div>
                    <span class="badge b-{{ $p->status }}">{{ ucfirst($p->status) }}</span>
                </div>

                @if($o)
                    <p style="margin:10px 0 4px">{{ $o->summary }}</p>
                    <div class="meta">{{ $o->industry }} · {{ $o->stage_label }} · Seeking <strong>{{ $o->formatted_amount }}</strong></div>
                @endif

                @if($p->message)
                    <p style="margin:12px 0 0"><strong>Message:</strong> {{ $p->message }}</p>
                @endif

                <div class="row" style="margin-top:12px">
                    @if($o && $o->status === 'approved')
                        <a class="btn btn-ghost btn-sm" href="{{ route('investor.explore.show', $o) }}">View full project</a>
                    @endif
                </div>

                @if($p->status === 'pending')
                    <form method="POST" action="{{ route('investor.pitches.respond', $p) }}" style="margin-top:12px">
                        @csrf
                        <div class="field">
                            <label>Your reply (optional)</label>
                            <textarea name="investor_response" maxlength="1000"></textarea>
                        </div>
                        <div class="row">
                            <button class="btn btn-ok btn-sm" name="decision" value="accept" type="submit">Accept &amp; connect</button>
                            <button class="btn btn-danger btn-sm" name="decision" value="decline" type="submit">Decline</button>
                        </div>
                    </form>
                @elseif($p->investor_response)
                    <p class="meta" style="margin-top:10px">Your reply: {{ $p->investor_response }}</p>
                @endif
            </div>
        @endforeach
    </div>
@endif
@endsection
