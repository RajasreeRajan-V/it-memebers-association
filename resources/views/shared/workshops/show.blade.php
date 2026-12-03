@extends('layouts.app')
@section('content')
<style>
.wsx{--primary:#2f5bd2;--primary-soft:#eef3ff;--text:#0f172a;--muted:#64748b;--line:#e5e9f2;--bg:#f6f8fc;
     --ok:#15803d;--ok-soft:#e8f7ee;--warn:#b45309;--warn-soft:#fff4e0;--bad:#b91c1c;--bad-soft:#fdecec;
     max-width:1120px;margin:0 auto;padding:28px 20px 64px;color:var(--text);font-size:15px;line-height:1.55}
.wsx *{box-sizing:border-box}
.wsx a{color:var(--primary);text-decoration:none}
.wsx a:hover{text-decoration:underline}

/* header */
.wsx-back{display:inline-block;color:var(--muted)!important;font-size:.88rem;margin-bottom:14px}
.wsx-head{display:flex;justify-content:space-between;align-items:flex-start;gap:20px;flex-wrap:wrap;margin-bottom:22px}
.wsx-title{font-size:1.65rem;font-weight:700;letter-spacing:-.01em;margin:6px 0 10px;line-height:1.25}
.wsx-meta{display:flex;flex-wrap:wrap;gap:8px}
.wsx-chip{display:inline-flex;align-items:center;gap:6px;background:#fff;border:1px solid var(--line);border-radius:999px;padding:4px 12px;font-size:.82rem;color:var(--muted)}
.wsx-actions{display:flex;gap:10px;flex-wrap:wrap;align-items:center}

/* layout */
.wsx-grid{display:grid;grid-template-columns:minmax(0,1fr) 330px;gap:22px;align-items:start}
.wsx-side{position:sticky;top:16px}
@media(max-width:900px){.wsx-grid{grid-template-columns:1fr}.wsx-side{position:static}}

/* cards */
.wsx-card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:22px;margin-bottom:20px}
.wsx-card>h3{font-size:1rem;font-weight:650;margin:0 0 14px}
.wsx-card h4{font-size:.78rem;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);margin:20px 0 6px;font-weight:600}
.wsx-sub{color:var(--muted);font-size:.88rem;margin:-8px 0 14px}
.wsx-text{white-space:pre-line}
.wsx-empty{color:var(--muted);font-size:.9rem;padding:6px 0}

/* key / value */
.wsx-label{font-size:.74rem;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);font-weight:600;margin-top:14px}
.wsx-label:first-child{margin-top:0}
.wsx-value{margin-top:2px;white-space:pre-line}

/* stats */
.wsx-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:20px}
.wsx-stat{background:#fff;border:1px solid var(--line);border-radius:14px;padding:14px 16px}
.wsx-stat b{display:block;font-size:1.3rem;font-weight:700}
.wsx-stat span{font-size:.8rem;color:var(--muted)}

/* list rows */
.wsx-row{display:flex;gap:14px;padding:14px 0;border-top:1px solid var(--line)}
.wsx-row:first-of-type{border-top:0;padding-top:0}
.wsx-num{flex:none;width:28px;height:28px;border-radius:50%;background:var(--primary-soft);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700}
.wsx-row-title{font-weight:600}
.wsx-row-hint{color:var(--muted);font-size:.84rem}
.wsx-link-row{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:10px 0;border-top:1px solid var(--line)}
.wsx-link-row:first-of-type{border-top:0}

/* badges */
.wsx-badge{display:inline-block;border-radius:999px;padding:3px 11px;font-size:.76rem;font-weight:600;background:var(--primary-soft);color:var(--primary)}
.wsx-badge.ok{background:var(--ok-soft);color:var(--ok)}
.wsx-badge.warn{background:var(--warn-soft);color:var(--warn)}
.wsx-badge.bad{background:var(--bad-soft);color:var(--bad)}
.wsx-badge.gray{background:#eef1f6;color:var(--muted)}

/* buttons */
.wsx-btn{display:inline-flex;align-items:center;justify-content:center;border:1px solid var(--primary);background:var(--primary);color:#fff!important;border-radius:10px;padding:9px 18px;font-size:.9rem;font-weight:600;cursor:pointer;text-decoration:none!important;line-height:1.2;font-family:inherit}
.wsx-btn:hover{filter:brightness(.94)}
.wsx-btn.ghost{background:#fff;color:var(--text)!important;border-color:var(--line)}
.wsx-btn.ghost:hover{background:var(--bg)}
.wsx-btn.danger{background:#fff;color:var(--bad)!important;border-color:#f3c8c8}
.wsx-btn.sm{padding:6px 12px;font-size:.82rem}

/* forms */
.wsx-field{margin-bottom:14px}
.wsx-field label{display:block;font-size:.84rem;font-weight:600;margin-bottom:5px}
.wsx input[type=text],.wsx input[type=url],.wsx input[type=file],.wsx select,.wsx textarea{width:100%;border:1px solid var(--line);border-radius:10px;padding:9px 12px;font-size:.92rem;background:#fff;color:var(--text);font-family:inherit}
.wsx textarea{min-height:80px;resize:vertical}
.wsx input:focus,.wsx select:focus,.wsx textarea:focus{outline:2px solid var(--primary-soft);border-color:var(--primary)}
.wsx-two{display:grid;grid-template-columns:1fr 1fr;gap:14px}
@media(max-width:600px){.wsx-two{grid-template-columns:1fr}.wsx-stats{grid-template-columns:1fr}}

/* alerts */
.wsx-alert{border-radius:12px;padding:11px 16px;margin-bottom:16px;font-size:.9rem}
.wsx-alert.ok{background:var(--ok-soft);color:var(--ok)}
.wsx-alert.err{background:var(--bad-soft);color:var(--bad)}
.wsx-note{background:var(--bg);border-radius:12px;padding:12px 14px;margin-top:10px;font-size:.9rem}

/* Q&A */
.wsx-q{padding:16px 0;border-top:1px solid var(--line);display:flex;gap:12px}
.wsx-q:first-of-type{border-top:0;padding-top:4px}
.wsx-avatar{flex:none;width:34px;height:34px;border-radius:50%;background:var(--primary-soft);color:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem}
.wsx-q-body{flex:1;min-width:0}
.wsx-q-top{display:flex;justify-content:space-between;gap:10px;align-items:center;flex-wrap:wrap}
.wsx-q-name{font-weight:600}
.wsx-q-time{color:var(--muted);font-size:.8rem;margin-left:6px;font-weight:400}
.wsx-answer{margin-top:10px;padding:10px 14px;background:var(--bg);border-left:3px solid var(--primary);border-radius:0 10px 10px 0}
.wsx-answer small{display:block;color:var(--primary);font-weight:700;font-size:.74rem;text-transform:uppercase;letter-spacing:.05em;margin-bottom:2px}
</style>
@php
    $registered = (bool) $registration;
    $finished   = $workshop->isFinished();
@endphp
<div class="wsx">
    <a href="{{ route($routePrefix.'.index') }}" class="wsx-back">&larr; All workshops</a>

    <div class="wsx-head">
        <div>
            <span class="wsx-badge">{{ $workshop->category }}</span>
            <h1 class="wsx-title">{{ $workshop->title }}</h1>
            <div class="wsx-meta">
                <span class="wsx-chip">By {{ $workshop->mentor->name ?? 'Mentor' }}</span>
                <span class="wsx-chip">{{ $workshop->workshop_date->format('D, d M Y') }}</span>
                <span class="wsx-chip">{{ substr($workshop->start_time,0,5) }} - {{ substr($workshop->end_time,0,5) }}</span>
                <span class="wsx-chip">{{ ucfirst($workshop->mode) }}</span>
            </div>
        </div>
        <div class="wsx-actions">
            @if($registered)
                <span class="wsx-badge ok" style="padding:8px 14px">You are registered</span>
                @unless(now()->gte($workshop->starts_at))
                <form method="POST" action="{{ route($routePrefix.'.cancel', $workshop) }}">@csrf @method('DELETE')
                    <button class="wsx-btn danger" onclick="return confirm('Cancel your registration?')">Cancel registration</button></form>
                @endunless
            @elseif($workshop->registrationOpen())
                <form method="POST" action="{{ route($routePrefix.'.register', $workshop) }}">@csrf<button class="wsx-btn">Register now</button></form>
            @else
                <span class="wsx-badge gray" style="padding:8px 14px">{{ $workshop->isFull() ? 'Workshop full' : 'Registration closed' }}</span>
            @endif
        </div>
    </div>

    @if(session('success'))<div class="wsx-alert ok">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="wsx-alert err">{{ $errors->first() }}</div>@endif

    <div class="wsx-grid">
        {{-- MAIN COLUMN --}}
        <div>
            @if($workshop->banner_image)
                <img src="{{ tln_media_url($workshop->banner_image) }}" alt="" style="width:100%;max-height:320px;object-fit:cover;border-radius:16px;margin-bottom:20px;border:1px solid var(--line)">
            @endif

            <div class="wsx-card">
                <h3>About this workshop</h3>
                <div class="wsx-text">{{ $workshop->description }}</div>
                <h4>What you will learn</h4>
                <div class="wsx-text">{{ $workshop->learning_outcomes }}</div>
            </div>

            <div class="wsx-card">
                <h3>Practical activities</h3>
                @foreach($workshop->activities as $a)
                    <div class="wsx-row">
                        <div class="wsx-num">{{ $loop->iteration }}</div>
                        <div style="flex:1;min-width:0">
                            <div class="wsx-row-title">{{ $a->title }}</div>
                            <div class="wsx-row-hint">{{ $a->duration_minutes ? $a->duration_minutes.' min' : '' }}@if($a->required_tools) &middot; Tools: {{ $a->required_tools }}@endif</div>
                            @if($a->description)<div style="margin-top:4px;font-size:.92rem">{{ $a->description }}</div>@endif
                            @if($registered && ($finished || now()->gte($workshop->starts_at)))
                                <details style="margin-top:8px">
                                    <summary style="cursor:pointer;color:var(--primary);font-size:.88rem">View instructions</summary>
                                    <div class="wsx-text" style="font-size:.9rem;margin-top:6px">{{ $a->instructions }}</div>
                                    @if($a->expected_output)<div class="wsx-row-hint" style="margin-top:6px">Expected output: {{ $a->expected_output }}</div>@endif
                                    @if($a->reference_materials)<div class="wsx-row-hint">References: {{ $a->reference_materials }}</div>@endif
                                </details>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if($registered && $workshop->submission_required)
            <div class="wsx-card">
                <h3>Your practical submission</h3>
                <p class="wsx-sub">Type: {{ strtoupper(str_replace('_',' ',$workshop->submission_type)) }} &middot; Deadline: {{ $workshop->submission_deadline?->format('d M Y') ?? 'None' }}</p>

                @if($submission)
                    <div class="wsx-alert ok">Submitted {{ $submission->updated_at->diffForHumans() }}. Status: <strong>{{ ucfirst(str_replace('_',' ',$submission->status)) }}</strong>
                        @if(! is_null($submission->score)) &middot; Score {{ $submission->score }}/100 @endif</div>
                    @if($submission->mentor_remarks)
                        <div class="wsx-answer" style="margin-bottom:14px"><small>Mentor feedback</small><div class="wsx-text">{{ $submission->mentor_remarks }}</div></div>
                    @endif
                @endif

                @if(! $workshop->submission_deadline || now()->lte($workshop->submission_deadline->endOfDay()))
                <form method="POST" enctype="multipart/form-data" action="{{ route($routePrefix.'.submit', $workshop) }}">
                    @csrf
                    @if($workshop->submission_type === 'github_url')
                        <div class="wsx-field"><label>GitHub repository URL</label><input type="url" name="github_url" value="{{ old('github_url', $submission->github_url ?? '') }}" placeholder="https://github.com/you/project" required></div>
                    @else
                        <div class="wsx-field"><label>Upload {{ strtoupper($workshop->submission_type) }}</label><input type="file" name="file" required></div>
                    @endif
                    <div class="wsx-field"><label>Note to mentor (optional)</label><textarea name="notes" style="min-height:64px">{{ old('notes', $submission->notes ?? '') }}</textarea></div>
                    <button class="wsx-btn">{{ $submission ? 'Resubmit' : 'Submit work' }}</button>
                </form>
                @else
                    <div class="wsx-empty">The submission deadline has passed.</div>
                @endif
            </div>
            @endif

            @if($registered && $resources->count())
            <div class="wsx-card">
                <h3>Resources</h3>
                @foreach($resources as $r)
                    <div class="wsx-link-row">
                        <a href="{{ $r->type === 'file' ? asset('storage/'.$r->file_path) : $r->url }}" target="_blank" rel="noopener">{{ $r->title }}</a>
                    </div>
                @endforeach
            </div>
            @endif

            @if($registered && $workshop->allow_qa)
                @include('shared.workshops._qa', ['mode' => 'participant'])
            @endif

            @if($registered && $finished)
            <div class="wsx-card">
                <h3>Your feedback</h3>
                <form method="POST" action="{{ route($routePrefix.'.feedback', $workshop) }}">
                    @csrf
                    <div class="wsx-field"><label>Rating</label>
                        <select name="rating">
                            @for($i = 5; $i >= 1; $i--)<option value="{{ $i }}" {{ (($feedback->rating ?? 5) == $i) ? 'selected' : '' }}>{{ $i }} / 5</option>@endfor
                        </select></div>
                    <div class="wsx-field"><label>Comments</label><textarea name="comments">{{ old('comments', $feedback->comments ?? '') }}</textarea></div>
                    <button class="wsx-btn">{{ $feedback ? 'Update feedback' : 'Send feedback' }}</button>
                </form>
            </div>
            @endif
        </div>

        {{-- SIDEBAR --}}
        <div class="wsx-side">
            <div class="wsx-card">
                <h3>Session details</h3>
                <div class="wsx-label">Seats</div><div class="wsx-value">{{ $workshop->seats_left }} left of {{ $workshop->max_participants }}</div>
                @if($workshop->registration_deadline)<div class="wsx-label">Register by</div><div class="wsx-value">{{ $workshop->registration_deadline->format('d M Y') }}</div>@endif
                @if($workshop->language)<div class="wsx-label">Language</div><div class="wsx-value">{{ $workshop->language }}</div>@endif
                @if($workshop->showsVenue())<div class="wsx-label">Venue</div><div class="wsx-value">{{ $workshop->venue }}</div>@endif
                @if($workshop->showsOnlineDetails())
                    <div class="wsx-label">Platform</div><div class="wsx-value">{{ $workshop->platform }}</div>
                    @if($registered)
                        <div class="wsx-label">Meeting link</div>
                        <div class="wsx-value">
                            @if($workshop->meeting_link)<a href="{{ $workshop->meeting_link }}" target="_blank" rel="noopener">Join workshop</a>@else The mentor will add the link soon.@endif
                        </div>
                    @else
                        <div class="wsx-note">The meeting link is shown after you register.</div>
                    @endif
                @endif
                @if($registered && $workshop->recording_available && $workshop->recording_url)
                    <div class="wsx-label">Recording</div><div class="wsx-value"><a href="{{ $workshop->recording_url }}" target="_blank" rel="noopener">Watch recording</a></div>
                @endif
                @if($registered && $workshop->certificate_available)
                    <div style="margin-top:16px">
                    @if($registration->certificate_issued_at)<a class="wsx-btn sm" href="{{ route($routePrefix.'.certificate', $workshop) }}" target="_blank">View certificate</a>
                    @else<div class="wsx-note">Certificate is issued after the mentor marks you present.</div>@endif
                    </div>
                @endif
            </div>

            <div class="wsx-card">
                <h3>Before you join</h3>
                @php $any = false; @endphp
                @foreach(['prerequisites'=>'Prerequisites','required_skills'=>'Required skills','required_software'=>'Required software','equipment'=>'Equipment','preparation_instructions'=>'Preparation','additional_instructions'=>'Additional instructions'] as $f => $label)
                    @if($workshop->$f)@php $any = true; @endphp<div class="wsx-label">{{ $label }}</div><div class="wsx-value" style="font-size:.9rem">{{ $workshop->$f }}</div>@endif
                @endforeach
                @unless($any)<div class="wsx-empty">Nothing special to prepare.</div>@endunless
            </div>
        </div>
    </div>
</div>
@endsection
