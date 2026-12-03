{{--
  Shared participant detail body (employee + student).
  Vars: $webinar, $routePrefix ('student'|'employee'), $registration (nullable WebinarRegistration for this user)
  Usage in show.blade.php:  @include('shared.webinars._show', ['routePrefix' => 'student'])
--}}
@php
    $uid          = auth()->id();
    $isApproved   = $registration && $registration->status === 'approved';
    $attended     = $registration && $registration->attendance_status === 'attended';
    $completed    = $webinar->status === 'completed' || $webinar->hasEnded();
    $meetingLink  = $webinar->meetingLinkFor($uid);               // null unless approved registrant
    $recording    = ($webinar->recording_enabled && $isApproved && $completed) ? $webinar->recording() : null;
    $canCertificate = $webinar->certificate_enabled && $attended && $completed;
    $canFeedback  = $attended && $completed;
    $regState     = $webinar->registrationState();                // open | closed | full
    $myFeedback   = $canFeedback ? $webinar->feedback()->where('student_id', $uid)->first() : null;
@endphp

<link rel="stylesheet" href="{{ asset('css/webinar-wizard.css') }}">

<div class="wz-page">
    @if ($webinar->banner)
        <img src="{{ tln_media_url($webinar->banner) }}" alt="" style="width:100%;border-radius:14px;margin-bottom:16px">
    @endif

    <header class="wz-head">
        <h1>{{ $webinar->title }}</h1>
        <p>
            {{ $webinar->category }} · {{ $webinar->language }}
            @if ($webinar->scheduled_date)
                · {{ $webinar->scheduled_date->format('D, d M Y') }},
                {{ substr($webinar->scheduled_time, 0, 5) }}–{{ substr((string) $webinar->end_time, 0, 5) }} IST
            @endif
            @if ($webinar->duration) · {{ $webinar->duration }} @endif
            · {{ $webinar->platform }}
        </p>
    </header>

    @foreach (['success', 'error'] as $flash)
        @if (session($flash))<div class="wz-alert" style="{{ $flash === 'success' ? 'background:#ecfdf5;border-color:#a7f3d0;color:#065f46' : '' }}">{{ session($flash) }}</div>@endif
    @endforeach

    {{-- Registration / meeting access --}}
    <div class="wz-step active" style="margin-bottom:16px">
        @if ($isApproved)
            <strong>You are registered.</strong>
            @if ($meetingLink && ! $webinar->hasEnded())
                <p><a class="wz-btn wz-btn-primary" href="{{ $meetingLink }}" target="_blank" rel="noopener">Join Meeting</a></p>
            @elseif (! $meetingLink)
                <p>The meeting link will appear here once the mentor adds it.</p>
            @endif
        @elseif ($registration)
            <strong>Registration status: {{ ucfirst($registration->status) }}</strong>
        @elseif ($regState === 'open')
            <form method="POST" action="{{ route($routePrefix . '.webinars.register', $webinar) }}">
                @csrf
                <button class="wz-btn wz-btn-primary">Register Now</button>
                @if ($webinar->registration_deadline)
                    <small> Register before {{ $webinar->registration_deadline->format('d M Y') }}</small>
                @endif
            </form>
        @else
            <strong>Registration {{ $regState === 'full' ? 'full' : 'closed' }}</strong>
        @endif
    </div>

    <div class="wz-step active" style="margin-bottom:16px">
        <h3>About this webinar</h3>
        <p>{!! nl2br(e($webinar->description)) !!}</p>

        @if (! empty($webinar->learning_outcomes))
            <h4>What you will learn</h4>
            <ul>@foreach ($webinar->learning_outcomes as $o)<li>{{ $o }}</li>@endforeach</ul>
        @endif

        @if (! empty($webinar->target_audience))
            <h4>Who it is for</h4>
            <p>{{ implode(', ', $webinar->target_audience) }}</p>
        @endif

        @if ($webinar->prerequisites)<h4>Prerequisites</h4><p>{{ $webinar->prerequisites }}</p>@endif
        @if ($webinar->materials_required)<h4>Materials required</h4><p>{{ $webinar->materials_required }}</p>@endif
        @if ($isApproved && $webinar->additional_instructions)<h4>Instructions</h4><p>{{ $webinar->additional_instructions }}</p>@endif
    </div>

    {{-- Speaker --}}
    <div class="wz-step active" style="margin-bottom:16px">
        <h3>Speaker</h3>
        <div style="display:flex;gap:14px;align-items:flex-start">
            @if ($webinar->speaker_photo)
                <img class="wz-thumb wz-thumb-round" src="{{ tln_media_url($webinar->speaker_photo) }}" alt="">
            @endif
            <div>
                <strong>{{ $webinar->speaker_name ?? $webinar->mentor?->name }}</strong><br>
                <small>{{ $webinar->speaker_designation }}{{ $webinar->speaker_company ? ', ' . $webinar->speaker_company : '' }}</small>
                @if ($webinar->speaker_bio)<p>{{ $webinar->speaker_bio }}</p>@endif
            </div>
        </div>
    </div>

    {{-- Recording: only if enabled by mentor --}}
    @if ($webinar->recording_enabled && $isApproved && $completed)
        <div class="wz-step active" style="margin-bottom:16px">
            <h3>Recording</h3>
            @if ($recording)
                <a class="wz-btn" href="{{ $recording->url ?? Storage::url($recording->file_path ?? '') }}" target="_blank" rel="noopener">Watch recording</a>
            @else
                <p>The recording will be available soon.</p>
            @endif
        </div>
    @endif

    {{-- Certificate: only if enabled + attended + completed --}}
    @if ($canCertificate)
        <div class="wz-step active" style="margin-bottom:16px">
            <h3>Certificate</h3>
            <a class="wz-btn wz-btn-primary" href="{{ route($routePrefix . '.webinars.certificate', $webinar) }}">Download certificate</a>
        </div>
    @endif

    {{-- Q&A: only if enabled --}}
    @if ($webinar->qa_enabled)
        <div class="wz-step active" style="margin-bottom:16px">
            <h3>Questions &amp; Answers</h3>

            @if ($isApproved)
                <form method="POST" action="{{ route($routePrefix . '.webinars.questions.store', $webinar) }}">
                    @csrf
                    <div class="wz-field">
                        <textarea name="question" rows="2" maxlength="500" placeholder="Ask the speaker a question…" required>{{ old('question') }}</textarea>
                        @error('question')<small style="color:#dc2626">{{ $message }}</small>@enderror
                    </div>
                    <button class="wz-btn wz-btn-primary">Submit question</button>
                </form>
            @else
                <p><small>Register to ask questions.</small></p>
            @endif

            @foreach ($webinar->questionsVisibleTo($uid) as $q)
                <div style="border-top:1px solid #f3f4f6;margin-top:12px;padding-top:10px">
                    <strong>{{ $q->user_id === $uid ? 'You' : ($q->user?->name ?? 'Participant') }}:</strong> {{ $q->question }}
                    @if ($q->answered_at)
                        <p style="margin:6px 0 0 14px;color:#065f46"><strong>Answer:</strong> {{ $q->answer }}</p>
                    @else
                        <p style="margin:6px 0 0 14px;color:#6b7280"><em>Awaiting answer</em></p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    {{-- Feedback: attendees only, after completion --}}
    @if ($canFeedback)
        <div class="wz-step active">
            <h3>Feedback</h3>
            @if ($myFeedback)
                <p>Thanks! You rated this webinar {{ $myFeedback->rating }}/5.</p>
            @else
                <form method="POST" action="{{ route($routePrefix . '.webinars.feedback', $webinar) }}">
                    @csrf
                    <div class="wz-field">
                        <label>Rating</label>
                        <select name="rating" required>
                            <option value="">Select</option>
                            @for ($i = 5; $i >= 1; $i--)<option value="{{ $i }}">{{ $i }} ★</option>@endfor
                        </select>
                    </div>
                    <div class="wz-field">
                        <label>Comments</label>
                        <textarea name="comment" rows="3" maxlength="1000"></textarea>
                    </div>
                    <button class="wz-btn wz-btn-primary">Submit feedback</button>
                </form>
            @endif
        </div>
    @endif
</div>
