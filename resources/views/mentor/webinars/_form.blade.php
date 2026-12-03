{{--
  Shared 5-section webinar form (create + edit).
  Vars: $webinar (optional), $categories, $platforms, $languages, $audiences
--}}
@php
    $w = $webinar ?? null;
    $val = fn ($key, $default = null) => old($key, $w?->{$key} ?? $default);
    $outcomesText = old('learning_outcomes_raw', $w ? implode("\n", $w->learning_outcomes ?? []) : '');
    $selectedAudience = old('target_audience', $w?->target_audience ?? []);
    $flag = fn ($key) => (bool) old($key, $w?->{$key} ?? false);
    $mentor = auth()->user();

    // Values used when the logged-in mentor is the webinar speaker.
    $mentorSpeaker = [
        'name' => $mentor->name ?? '',
        'designation' => data_get($mentor, 'designation', ''),
        'company' => data_get($mentor, 'company', ''),
        'bio' => data_get($mentor, 'bio', ''),
    ];
@endphp

<link rel="stylesheet" href="{{ asset('css/webinar-wizard.css') }}">

@if ($errors->any())
    <div class="wz-alert">
        <strong>Please fix the highlighted fields.</strong>
        <ul>
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" enctype="multipart/form-data" id="webinarForm" novalidate
      action="{{ $w ? route('mentor.webinars.update', $w) : route('mentor.webinars.store') }}">
    @csrf
    @if ($w)
        @method('PUT')
    @endif

    <ol class="wz-stepper" id="wzStepper">
        @foreach (['Basic Info', 'Speaker', 'Schedule & Meeting', 'Audience & Learning', 'Settings'] as $i => $label)
            <li data-step="{{ $i + 1 }}" class="{{ $i === 0 ? 'active' : '' }}">
                <span class="wz-num">{{ $i + 1 }}</span>
                <span class="wz-label">{{ $label }}</span>
            </li>
        @endforeach
    </ol>

    {{-- 01 BASIC INFORMATION --}}
    <section class="wz-step active" data-step="1">
        <h3>Basic Information</h3>

        <div class="wz-field">
            <label>Webinar Title * <small>(max 255 characters)</small></label>
            <input type="text" name="title" value="{{ $val('title') }}" maxlength="255" required>
        </div>

        <div class="wz-row">
            <div class="wz-field">
                <label>Category *</label>
                <select name="category" required>
                    <option value="">Select category</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c }}" @selected($val('category') === $c)>{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <div class="wz-field">
                <label>Language</label>
                <select name="language">
                    <option value="">Select language</option>
                    @foreach ($languages as $l)
                        <option value="{{ $l }}" @selected($val('language') === $l)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="wz-field">
            <label>Description * <small>(max 2000 characters)</small></label>
            <textarea name="description" rows="5" maxlength="2000" required>{{ $val('description') }}</textarea>
        </div>

        <div class="wz-field">
            <label>Learning Outcomes * <small>(one per line, max 2000 characters in total)</small></label>
            <textarea name="learning_outcomes_raw" rows="4" maxlength="2000" required>{{ $outcomesText }}</textarea>
        </div>

        <div class="wz-field">
            <label>Banner Image <small>(JPG/PNG/WEBP, max 2MB)</small></label>
            @if ($w?->banner)
                <img class="wz-thumb" src="{{ tln_media_url($w->banner) }}" alt="Banner">
            @endif
            <input type="file" name="banner" accept="image/*">
        </div>
    </section>

    {{-- 02 SPEAKER --}}
    <section class="wz-step" data-step="2">
        <h3>Speaker Information</h3>

        <label class="wz-check">
            <input
                type="checkbox"
                name="speaker_is_mentor"
                value="1"
                id="speakerIsMentor"
                data-name="{{ $mentorSpeaker['name'] }}"
                data-designation="{{ $mentorSpeaker['designation'] }}"
                data-company="{{ $mentorSpeaker['company'] }}"
                data-bio="{{ $mentorSpeaker['bio'] }}"
                @checked($flag('speaker_is_mentor'))
            >
            I am the speaker (use my mentor profile)
        </label>

        <div class="wz-row">
            <div class="wz-field">
                <label>Speaker Name * <small>(max 255 characters)</small></label>
                <input
                    type="text"
                    name="speaker_name"
                    id="spName"
                    maxlength="255"
                    value="{{ $flag('speaker_is_mentor') ? $mentorSpeaker['name'] : $val('speaker_name') }}"
                    required
                >
            </div>

            <div class="wz-field">
                <label>Designation * <small>(max 255 characters)</small></label>
                <input
                    type="text"
                    name="speaker_designation"
                    id="spDesignation"
                    maxlength="255"
                    value="{{ $flag('speaker_is_mentor') ? ($mentorSpeaker['designation'] ?: $val('speaker_designation')) : $val('speaker_designation') }}"
                    required
                >
            </div>
        </div>

        <div class="wz-field">
            <label>Company / Organization <small>(max 255 characters)</small></label>
            <input
                type="text"
                name="speaker_company"
                id="spCompany"
                maxlength="255"
                value="{{ $flag('speaker_is_mentor') ? ($mentorSpeaker['company'] ?: $val('speaker_company')) : $val('speaker_company') }}"
            >
        </div>

        <div class="wz-field">
            <label>Speaker Photo</label>
            @if ($w?->speaker_photo)
                <img class="wz-thumb wz-thumb-round" src="{{ tln_media_url($w->speaker_photo) }}" alt="Speaker">
            @endif
            <input type="file" name="speaker_photo" accept="image/*">
        </div>

        <div class="wz-field">
            <label>Speaker Bio <small>(max 1500 characters)</small></label>
            <textarea name="speaker_bio" id="spBio" rows="4" maxlength="1500">{{ $flag('speaker_is_mentor') ? ($mentorSpeaker['bio'] ?: $val('speaker_bio')) : $val('speaker_bio') }}</textarea>
        </div>
    </section>

    {{-- 03 SCHEDULE & MEETING --}}
    <section class="wz-step" data-step="3">
        <h3>Schedule &amp; Meeting</h3>

        <div class="wz-row wz-row-3">
            <div class="wz-field">
                <label>Date *</label>
                <input
                    type="date"
                    name="scheduled_date"
                    min="{{ now()->toDateString() }}"
                    value="{{ old('scheduled_date', $w?->scheduled_date?->format('Y-m-d')) }}"
                    required
                >
            </div>

            <div class="wz-field">
                <label>Start Time *</label>
                <input
                    type="time"
                    name="scheduled_time"
                    id="startTime"
                    value="{{ old('scheduled_time', $w?->scheduled_time ? substr($w->scheduled_time, 0, 5) : '') }}"
                    required
                >
            </div>

            <div class="wz-field">
                <label>End Time *</label>
                <input
                    type="time"
                    name="end_time"
                    id="endTime"
                    value="{{ old('end_time', $w?->end_time ? substr($w->end_time, 0, 5) : '') }}"
                    required
                >
            </div>
        </div>

        <p class="wz-hint">
            Duration: <strong id="durationText">{{ $w?->duration ?? '—' }}</strong>
            (calculated automatically)
        </p>

        <div class="wz-row">
            <div class="wz-field">
                <label>Platform *</label>
                <select name="platform" required>
                    <option value="">Select platform</option>
                    @foreach ($platforms as $p)
                        <option value="{{ $p }}" @selected($val('platform') === $p)>{{ $p }}</option>
                    @endforeach
                </select>
            </div>

            <div class="wz-field">
                <label>Timezone *</label>
                <select name="timezone" required>
                    <option value="Asia/Kolkata" selected>India Standard Time (IST) — Asia/Kolkata</option>
                </select>
            </div>
        </div>

        <div class="wz-field">
            <label>Meeting Link <small>(private — shown only to registered participants; max 500 characters)</small></label>
            <input
                type="url"
                name="meeting_link"
                maxlength="500"
                placeholder="https://meet.google.com/…"
                value="{{ old('meeting_link', $w?->meeting_link) }}"
            >
        </div>

        <div class="wz-row">
            <div class="wz-field">
                <label>Registration Deadline</label>
                <input
                    type="date"
                    name="registration_deadline"
                    min="{{ ($w && ($w->status === 'completed' || $w->hasEnded())) ? '' : now()->toDateString() }}"
                    max="{{ old('scheduled_date', $w?->scheduled_date?->format('Y-m-d')) }}"
                    value="{{ old('registration_deadline', $w?->registration_deadline?->format('Y-m-d')) }}"
                >
            </div>

            <div class="wz-field">
                <label>Max Participants</label>
                <input
                    type="text"
                    name="capacity"
                    inputmode="numeric"
                    pattern="[0-9]{1,5}"
                    maxlength="5"
                    autocomplete="off"
                    placeholder="e.g. 100"
                    value="{{ $val('capacity') }}"
                >
            </div>
        </div>
    </section>

    {{-- 04 AUDIENCE & LEARNING --}}
    <section class="wz-step" data-step="4">
        <h3>Audience &amp; Learning</h3>

        <div class="wz-field">
            <label>Target Audience * <small>(the webinar is shown only to the groups you select)</small></label>
            <div class="wz-chips">
                @foreach ($audiences as $a)
                    <label class="wz-chip">
                        <input
                            type="checkbox"
                            name="target_audience[]"
                            value="{{ $a }}"
                            @checked(in_array($a, $selectedAudience))
                        >
                        <span>{{ $a }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="wz-field">
            <label>Prerequisites <small>(max 1000 characters)</small></label>
            <textarea name="prerequisites" rows="3" maxlength="1000">{{ $val('prerequisites') }}</textarea>
        </div>

        <div class="wz-field">
            <label>Materials Required <small>(max 1000 characters)</small></label>
            <textarea name="materials_required" rows="3" maxlength="1000">{{ $val('materials_required') }}</textarea>
        </div>
    </section>

    {{-- 05 ADDITIONAL SETTINGS --}}
    <section class="wz-step" data-step="5">
        <h3>Additional Settings</h3>

        @foreach ([
            'qa_enabled'          => ['Enable Q&A', 'Participants can submit questions; you answer or hide them.'],
            'recording_enabled'   => ['Provide recording', 'Registered participants can watch the recording afterwards.'],
            'certificate_enabled' => ['Provide certificate', 'Attendees can download a certificate after the webinar is completed.'],
        ] as $key => [$label, $help])
            <div class="wz-toggle-row">
                <div>
                    <strong>{{ $label }}</strong>
                    <small>{{ $help }}</small>
                </div>

                <div class="wz-yesno">
                    <label>
                        <input type="radio" name="{{ $key }}" value="1" @checked($flag($key))>
                        Yes
                    </label>
                    <label>
                        <input type="radio" name="{{ $key }}" value="0" @checked(! $flag($key))>
                        No
                    </label>
                </div>
            </div>
        @endforeach

        <div class="wz-field">
            <label>Additional Instructions <small>(max 1000 characters)</small></label>
            <textarea name="additional_instructions" rows="3" maxlength="1000">{{ $val('additional_instructions') }}</textarea>
        </div>
    </section>

    <div class="wz-actions">
        <button type="button" class="wz-btn" id="wzPrev">← Back</button>
        <span class="wz-spacer"></span>

        @if (! $w || $w->status === 'draft')
            <button type="submit" name="action" value="draft" formnovalidate class="wz-btn wz-btn-ghost">
                Save Draft
            </button>
        @endif

        <button type="button" class="wz-btn wz-btn-primary" id="wzNext">Next →</button>
        <button type="submit" name="action" value="submit" class="wz-btn wz-btn-primary" id="wzSubmit" hidden>
            Submit
        </button>
    </div>
</form>

<style>
    #wz-page .wz-readonly,
    #webinarForm .wz-readonly {
        background: #f3f4f6;
        color: #475569;
        cursor: not-allowed;
    }
</style>

<script>
(function () {
    const form = document.getElementById('webinarForm');

    if (!form) {
        return;
    }

    const steps = [...form.querySelectorAll('.wz-step')];
    const dots = [...document.querySelectorAll('#wzStepper li')];
    const prev = document.getElementById('wzPrev');
    const next = document.getElementById('wzNext');
    const submit = document.getElementById('wzSubmit');
    let cur = 0;

    // Mentor-as-speaker fields.
    const mentorCheckbox = document.getElementById('speakerIsMentor');

    const speakerFields = {
        spName: 'name',
        spDesignation: 'designation',
        spCompany: 'company',
        spBio: 'bio'
    };

    function syncMentorSpeaker() {
        if (!mentorCheckbox) {
            return;
        }

        const isMentorSpeaker = mentorCheckbox.checked;

        Object.entries(speakerFields).forEach(([id, key]) => {
            const field = document.getElementById(id);

            if (!field) {
                return;
            }

            if (isMentorSpeaker) {
                const profileValue = mentorCheckbox.dataset[key] || '';

                // Populate from the logged-in mentor profile.
                field.value = profileValue;

                // Only the mentor's name is locked.
                if (key === 'name') {
                    field.readOnly = true;
                    field.setAttribute('aria-readonly', 'true');
                    field.classList.add('wz-readonly');
                }
            } else if (key === 'name') {
                field.readOnly = false;
                field.removeAttribute('aria-readonly');
                field.classList.remove('wz-readonly');
            }

            field.classList.remove('wz-invalid');
        });
    }

    if (mentorCheckbox) {
        mentorCheckbox.addEventListener('change', syncMentorSpeaker);
        syncMentorSpeaker();
    }

    function show(i) {
        cur = i;

        steps.forEach((step, index) => {
            step.classList.toggle('active', index === i);
        });

        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === i);
            dot.classList.toggle('done', index < i);
        });

        prev.style.visibility = i === 0 ? 'hidden' : 'visible';
        next.hidden = i === steps.length - 1;
        submit.hidden = i !== steps.length - 1;

        window.scrollTo({
            top: form.offsetTop - 80,
            behavior: 'smooth'
        });
    }

    function validateStep(i) {
        let ok = true;

        steps[i].querySelectorAll('[required]').forEach(field => {
            // When the mentor is the speaker, their profile supplies these fields.
            if (
                mentorCheckbox &&
                mentorCheckbox.checked &&
                ['spName', 'spDesignation'].includes(field.id)
            ) {
                field.classList.remove('wz-invalid');
                return;
            }

            const bad = !field.value || !field.value.trim();

            field.classList.toggle('wz-invalid', bad);

            if (bad) {
                ok = false;
            }
        });

        if (i === 3 && !steps[i].querySelector('input[name="target_audience[]"]:checked')) {
            ok = false;
            steps[i].querySelector('.wz-chips').classList.add('wz-invalid');
        }

        if (i === 2) {
            const start = document.getElementById('startTime').value;
            const end = document.getElementById('endTime').value;

            if (start && end && end <= start) {
                document.getElementById('endTime').classList.add('wz-invalid');
                ok = false;
            }
        }

        if (!ok) {
            steps[i].querySelector('.wz-invalid')?.focus();
        }

        return ok;
    }

    next.addEventListener('click', () => {
        if (validateStep(cur)) {
            show(cur + 1);
        }
    });

    prev.addEventListener('click', () => {
        show(Math.max(0, cur - 1));
    });

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            if (index <= cur) {
                show(index);
                return;
            }

            for (let step = 0; step < index; step++) {
                if (!validateStep(step)) {
                    show(step);
                    return;
                }
            }

            show(index);
        });
    });

    // Final submit: validate every step. Draft button skips this validation.
    form.addEventListener('submit', event => {
        if (event.submitter && event.submitter.value === 'draft') {
            return;
        }

        for (let step = 0; step < steps.length; step++) {
            if (!validateStep(step)) {
                event.preventDefault();
                show(step);
                return;
            }
        }
    });

    // Automatically calculate duration.
    const startTime = document.getElementById('startTime');
    const endTime = document.getElementById('endTime');
    const durationText = document.getElementById('durationText');

    function updateDuration() {
        if (!startTime.value || !endTime.value) {
            durationText.textContent = '—';
            return;
        }

        const [startHour, startMinute] = startTime.value.split(':').map(Number);
        const [endHour, endMinute] = endTime.value.split(':').map(Number);

        let minutes = (endHour * 60 + endMinute) - (startHour * 60 + startMinute);

        if (minutes <= 0) {
            minutes += 1440;
        }

        const hours = Math.floor(minutes / 60);
        const remainingMinutes = minutes % 60;

        durationText.textContent = [
            hours ? hours + ' hr' : '',
            remainingMinutes ? remainingMinutes + ' min' : ''
        ].filter(Boolean).join(' ');
    }

    startTime.addEventListener('change', updateDuration);
    endTime.addEventListener('change', updateDuration);

    // Enforce numeric-only input and a maximum of five digits for capacity.
    const capacityInput = form.querySelector('[name="capacity"]');

    if (capacityInput) {
        capacityInput.addEventListener('input', () => {
            capacityInput.value = capacityInput.value.replace(/\D/g, '').slice(0, 5);
        });
    }

    // Keep registration deadline within the selected webinar date range.
    const deadlineInput = form.querySelector('[name="registration_deadline"]');
    const webinarDateInput = form.querySelector('[name="scheduled_date"]');

    if (deadlineInput && webinarDateInput) {
        webinarDateInput.addEventListener('change', () => {
            deadlineInput.max = webinarDateInput.value || '';

            if (deadlineInput.value && webinarDateInput.value > deadlineInput.value) {
                deadlineInput.setCustomValidity(
                    'Registration deadline must be on or before the webinar date.'
                );
            } else {
                deadlineInput.setCustomValidity('');
            }
        });

        deadlineInput.addEventListener('change', () => {
            deadlineInput.setCustomValidity('');
        });
    }

    form.addEventListener('input', event => {
        if (event.target.classList) {
            event.target.classList.remove('wz-invalid');
        }
    });

    show(0);
})();
</script>
