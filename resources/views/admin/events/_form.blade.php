@php
    // If the form was submitted and failed validation, trust what the user
    // submitted (even if nothing was checked). Only use DB values on first load.
    $selected = session()->hasOldInput()
        ? (array) old('visibility', [])
        : (isset($event) ? (array) ($event->visibility ?? []) : []);

    $value = fn ($key, $default = '') => old(
        $key,
        isset($event) ? ($event->{$key} ?? $default) : $default
    );

    $startDateValue = old('start_date', isset($event) ? $event->start_date?->format('Y-m-d') : '');
    $endDateValue = old('end_date', isset($event) ? $event->end_date?->format('Y-m-d') : '');
    $deadlineValue = old('registration_deadline', isset($event) ? $event->registration_deadline?->format('Y-m-d') : '');
    $startTimeValue = old('start_time', isset($event) ? substr((string) $event->start_time, 0, 5) : '');
    $endTimeValue = old('end_time', isset($event) ? substr((string) $event->end_time, 0, 5) : '');
@endphp

<style>
.ev-form{max-width:100%;color:#0f172a}
.ev-form *{box-sizing:border-box}
.ev-form .ev-card{background:#fff;border:1px solid #e5eaf2;border-radius:14px;padding:22px;margin-bottom:18px;box-shadow:0 3px 14px rgba(15,23,42,.025)}
.ev-form .ev-card-title{font-size:15px;font-weight:750;margin:0 0 5px;color:#0f172a}
.ev-form .ev-card-subtitle{font-size:12.5px;color:#64748b;margin:0 0 20px}
.ev-form .ev-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.ev-form .ev-field{margin-bottom:16px;min-width:0}
.ev-form .ev-field:last-child{margin-bottom:0}
.ev-form .ev-label{display:block;font-size:12.5px;font-weight:650;color:#334155;margin-bottom:7px}
.ev-form .ev-input{width:100%;min-height:43px;padding:10px 12px;font-size:14px;color:#0f172a;background:#fff;border:1px solid #d7dfeb;border-radius:8px;outline:none}
.ev-form textarea.ev-input{min-height:92px;resize:vertical}
.ev-form .ev-input:focus{border-color:#3376f2;box-shadow:0 0 0 3px rgba(51,118,242,.12)}
.ev-form .ev-hint{font-size:11.5px;color:#64748b;margin-top:5px}
.ev-form .ev-error{font-size:12px;color:#dc2626;margin-top:5px}
.ev-form .ev-options{display:grid;grid-template-columns:repeat(auto-fit,minmax(155px,1fr));gap:9px}
.ev-form .ev-option{display:flex;align-items:center;gap:9px;border:1px solid #dbe3ee;border-radius:9px;padding:11px 12px;font-size:13px;color:#475569;cursor:pointer}
.ev-form .ev-option:has(input:checked){border-color:#3376f2;background:#eff6ff;color:#1d4ed8}
.ev-form .ev-option input{accent-color:#3376f2}
.ev-form .ev-banner-preview{display:block;margin-top:12px;max-width:100%;width:360px;max-height:190px;object-fit:cover;border:1px solid #e2e8f0;border-radius:10px}
.ev-form .ev-banner-preview[hidden]{display:none}
.ev-form .ev-actions{display:flex;justify-content:flex-end;gap:10px;padding:4px 0 24px}
.ev-form .ev-btn{display:inline-flex;align-items:center;justify-content:center;gap:7px;padding:10px 17px;border-radius:8px;font-size:13px;font-weight:650;text-decoration:none;border:1px solid transparent;cursor:pointer}
.ev-form .ev-btn-primary{background:#3376f2;color:#fff}
.ev-form .ev-btn-primary:hover{background:#2563eb}
.ev-form .ev-btn-light{background:#fff;color:#475569;border-color:#d7dfeb}
.ev-form .ev-error-summary{background:#fff1f2;color:#be123c;border:1px solid #fecdd3;padding:12px 15px;border-radius:9px;margin-bottom:16px;font-size:13px}
.ev-form .ev-free-notice{display:flex;align-items:center;gap:12px;padding:14px 16px;border:1px solid #bbf7d0;background:#f0fdf4;border-radius:10px;color:#166534}
.ev-form .ev-free-notice strong{display:block;font-size:14px}
.ev-form .ev-free-notice span{display:block;font-size:12px;margin-top:3px;color:#15803d}
@media(max-width:650px){
    .ev-form .ev-grid{grid-template-columns:1fr}
    .ev-form .ev-card{padding:16px}
    .ev-form .ev-actions{flex-direction:column-reverse}
    .ev-form .ev-btn{width:100%}
}
</style>

<div class="ev-form">

    @if($errors->any())
        <div class="ev-error-summary">
            <strong>Please correct the following:</strong>
            <ul style="margin:6px 0 0;padding-left:18px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 01. BASIC INFORMATION --}}
    <section class="ev-card">
        <h3 class="ev-card-title">01. Basic Information</h3>
        <p class="ev-card-subtitle">The main details members see when browsing events.</p>

        <div class="ev-field">
            <label class="ev-label" for="name">Event Title *</label>
            <input class="ev-input" id="name" name="name"
                   value="{{ $value('name') }}" maxlength="255"
                   required placeholder="e.g. Future of Technology 2026">
            @error('name')<div class="ev-error">{{ $message }}</div>@enderror
        </div>

        <div class="ev-grid">
            <div class="ev-field">
                <label class="ev-label" for="category">Event Category *</label>
                <select class="ev-input" id="category" name="category" required>
                    <option value="">Select category</option>
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}" @selected($value('category', 'other') === $key)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('category')<div class="ev-error">{{ $message }}</div>@enderror
            </div>

            <div class="ev-field">
                <label class="ev-label" for="banner">
                    Event Banner {{ isset($event) ? '' : '*' }}
                </label>
                <input class="ev-input" type="file" id="banner" name="banner"
                       accept=".jpg,.jpeg,.png,.webp" {{ isset($event) ? '' : 'required' }}>
                <div class="ev-hint">JPG, PNG or WEBP. Maximum 4 MB.</div>
                @error('banner')<div class="ev-error">{{ $message }}</div>@enderror

                <img id="bannerPreview" class="ev-banner-preview"
                     src="{{ isset($event) && $event->banner ? $event->banner_url : '' }}"
                     alt="Event banner preview"
                     @if(!isset($event) || !$event->banner) hidden @endif>
            </div>
        </div>

        <div class="ev-field">
            <label class="ev-label" for="short_description">Short Description *</label>
            <textarea class="ev-input" id="short_description" name="short_description"
                      maxlength="500" required
                      placeholder="A short summary displayed on the event card">{{ $value('short_description') }}</textarea>
            @error('short_description')<div class="ev-error">{{ $message }}</div>@enderror
        </div>

        <div class="ev-field">
            <label class="ev-label" for="description">Full Description</label>
            <textarea class="ev-input" id="description" name="description"
                      placeholder="Describe the event, agenda, benefits, and what participants can expect">{{ $value('description') }}</textarea>
            @error('description')<div class="ev-error">{{ $message }}</div>@enderror
        </div>
    </section>

    {{-- 02. DATE AND TIME --}}
    <section class="ev-card">
        <h3 class="ev-card-title">02. Date &amp; Time</h3>
        <p class="ev-card-subtitle">Set the event schedule and registration closing date.</p>

        <div class="ev-grid">
            <div class="ev-field">
                <label class="ev-label" for="start_date">Start Date *</label>
                <input class="ev-input" type="date" id="start_date" name="start_date"
                       value="{{ $startDateValue }}" required>
                @error('start_date')<div class="ev-error">{{ $message }}</div>@enderror
            </div>

            <div class="ev-field">
                <label class="ev-label" for="end_date">End Date *</label>
                <input class="ev-input" type="date" id="end_date" name="end_date"
                       value="{{ $endDateValue }}" required>
                @error('end_date')<div class="ev-error">{{ $message }}</div>@enderror
            </div>

            <div class="ev-field">
                <label class="ev-label" for="start_time">Start Time *</label>
                <input class="ev-input" type="time" id="start_time" name="start_time"
                       value="{{ $startTimeValue }}" required>
                @error('start_time')<div class="ev-error">{{ $message }}</div>@enderror
            </div>

            <div class="ev-field">
                <label class="ev-label" for="end_time">End Time *</label>
                <input class="ev-input" type="time" id="end_time" name="end_time"
                       value="{{ $endTimeValue }}" required>
                @error('end_time')<div class="ev-error">{{ $message }}</div>@enderror
            </div>

            <div class="ev-field">
                <label class="ev-label" for="registration_deadline">Registration Deadline</label>
                <input class="ev-input" type="date" id="registration_deadline"
                       name="registration_deadline" value="{{ $deadlineValue }}">
                @error('registration_deadline')<div class="ev-error">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>

    {{-- 03. VENUE AND FORMAT --}}
    <section class="ev-card">
        <h3 class="ev-card-title">03. Venue &amp; Format</h3>
        <p class="ev-card-subtitle">Choose where the event takes place. Fields change based on the format.</p>

        <div class="ev-field">
            <label class="ev-label" for="format">Event Format *</label>
            <select class="ev-input" id="format" name="format" required>
                @foreach($formats as $key => $label)
                    <option value="{{ $key }}" @selected($value('format', 'offline') === $key)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('format')<div class="ev-error">{{ $message }}</div>@enderror
        </div>

        <div id="venueFields" class="ev-field">
            <label class="ev-label" for="location">
                Venue / City <span class="venue-required">*</span>
            </label>
            <input class="ev-input" id="location" name="location"
                   value="{{ $value('location') }}" maxlength="255"
                   placeholder="e.g. Kochi, Kerala">
            @error('location')<div class="ev-error">{{ $message }}</div>@enderror
        </div>

        <div id="addressField" class="ev-field">
            <label class="ev-label" for="venue_address">Full Venue Address</label>
            <textarea class="ev-input" id="venue_address" name="venue_address"
                      placeholder="Building, street, city, and directions">{{ $value('venue_address') }}</textarea>
            @error('venue_address')<div class="ev-error">{{ $message }}</div>@enderror
        </div>

        <div id="onlineFields">
            <div class="ev-field">
                <label class="ev-label" for="online_platform">
                    Online Platform <span class="platform-required">*</span>
                </label>
                <select class="ev-input" id="online_platform" name="online_platform">
                    <option value="">Select platform</option>
                    @foreach(['Zoom', 'Google Meet', 'Microsoft Teams', 'Other'] as $platform)
                        <option value="{{ $platform }}" @selected($value('online_platform') === $platform)>
                            {{ $platform }}
                        </option>
                    @endforeach
                </select>
                @error('online_platform')<div class="ev-error">{{ $message }}</div>@enderror
            </div>

            <div class="ev-field">
                <label class="ev-label" for="meeting_link">Meeting Link</label>
                <input class="ev-input" type="url" id="meeting_link" name="meeting_link"
                       value="{{ $value('meeting_link') }}" placeholder="https://...">
                <div class="ev-hint">You can share the meeting link with registered attendees later.</div>
                @error('meeting_link')<div class="ev-error">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>

    {{-- 04. FREE REGISTRATION --}}
    <section class="ev-card">
        <h3 class="ev-card-title">04. Registration Settings</h3>
        <p class="ev-card-subtitle">All Tech Leaders Network events are free to attend.</p>

        <input type="hidden" name="registration_type" value="free">
        <input type="hidden" name="fee" value="0">

        <div class="ev-free-notice">
            <div style="font-size:25px;line-height:1">✓</div>
            <div>
                <strong>Free Registration</strong>
                <span>No participation fee or event payment is required.</span>
            </div>
        </div>

        <div class="ev-field" style="margin-top:18px">
            <label class="ev-label" for="max_participants">Maximum Participants</label>
            <input class="ev-input" type="number" id="max_participants"
                   name="max_participants" min="1"
                   value="{{ $value('max_participants') }}"
                   placeholder="Leave blank for no limit">
            @error('max_participants')<div class="ev-error">{{ $message }}</div>@enderror
        </div>
    </section>

    {{-- 05. AUDIENCE AND ORGANIZER --}}
    <section class="ev-card">
        <h3 class="ev-card-title">05. Audience &amp; Organizer</h3>
        <p class="ev-card-subtitle">Choose which member portals can attend the event and enter organizer details.</p>

        <div class="ev-field">
            <label class="ev-label">Who Can Attend? *</label>

            <div class="ev-options">
                @foreach($audiences as $key => $label)
                    <label class="ev-option">
                        <input type="checkbox" name="visibility[]" value="{{ $key }}"
                               @checked(in_array($key, $selected, true))>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>

            @error('visibility')<div class="ev-error">{{ $message }}</div>@enderror
            @error('visibility.*')<div class="ev-error">{{ $message }}</div>@enderror

            <div class="ev-hint">
                Select one or more member types. Select all six to target every portal.
            </div>
        </div>

        <div class="ev-grid">
            <div class="ev-field">
                <label class="ev-label" for="organizer_type">Organizer Type *</label>
                <select class="ev-input" id="organizer_type" name="organizer_type" required>
                    @foreach($organizerTypes as $key => $label)
                        <option value="{{ $key }}" @selected($value('organizer_type', 'tln') === $key)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('organizer_type')<div class="ev-error">{{ $message }}</div>@enderror
            </div>

            <div class="ev-field">
                <label class="ev-label" for="organizer_name">Organizer Name *</label>
                <input class="ev-input" id="organizer_name" name="organizer_name"
                       value="{{ $value('organizer_name', 'Tech Leaders Network') }}"
                       maxlength="255" required>
                @error('organizer_name')<div class="ev-error">{{ $message }}</div>@enderror
            </div>

            <div class="ev-field">
                <label class="ev-label" for="organizer_email">Contact Email</label>
                <input class="ev-input" type="email" id="organizer_email"
                       name="organizer_email" value="{{ $value('organizer_email') }}"
                       maxlength="255" placeholder="events@example.com">
                @error('organizer_email')<div class="ev-error">{{ $message }}</div>@enderror
            </div>

            <div class="ev-field">
                <label class="ev-label" for="speakers">Speaker Details</label>
                <textarea class="ev-input" id="speakers" name="speakers"
                          placeholder="Speaker name, designation, company, and topic">{{ $value('speakers') }}</textarea>
                @error('speakers')<div class="ev-error">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>

    {{-- 06. PUBLISHING --}}
    <section class="ev-card">
        <h3 class="ev-card-title">06. Publishing</h3>
        <p class="ev-card-subtitle">Set certificate availability and event publishing status.</p>

        <div class="ev-grid">
            <div class="ev-field">
                <label class="ev-label" for="certificate_available">Certificate Available?</label>
                <select class="ev-input" id="certificate_available"
                        name="certificate_available" required>
                    <option value="0" @selected((string) $value('certificate_available', '0') === '0')>No</option>
                    <option value="1" @selected((string) $value('certificate_available') === '1')>Yes</option>
                </select>
                @error('certificate_available')<div class="ev-error">{{ $message }}</div>@enderror
            </div>

            <div class="ev-field">
                <label class="ev-label" for="status">Event Status *</label>
                <select class="ev-input" id="status" name="status" required>
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" @selected($value('status', 'draft') === $key)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('status')<div class="ev-error">{{ $message }}</div>@enderror
            </div>
        </div>
    </section>

    <div class="ev-actions">
        <a href="{{ route('admin.events.index') }}" class="ev-btn ev-btn-light">Cancel</a>
        <button type="submit" class="ev-btn ev-btn-primary">
            {{ $submitLabel ?? 'Save Event' }}
        </button>
    </div>
</div>

<script>
(function () {
    const form = document.querySelector('.ev-form');
    if (!form) return;

    const format = form.querySelector('#format');
    const venueFields = form.querySelector('#venueFields');
    const addressField = form.querySelector('#addressField');
    const onlineFields = form.querySelector('#onlineFields');
    const locationInput = form.querySelector('#location');
    const platformInput = form.querySelector('#online_platform');
    const startDate = form.querySelector('#start_date');
    const endDate = form.querySelector('#end_date');
    const deadline = form.querySelector('#registration_deadline');
    const bannerInput = form.querySelector('#banner');
    const bannerPreview = form.querySelector('#bannerPreview');

    function updateFormatFields() {
        const currentFormat = format.value;
        const needsVenue = currentFormat === 'offline' || currentFormat === 'hybrid';
        const needsOnline = currentFormat === 'online' || currentFormat === 'hybrid';

        venueFields.hidden = !needsVenue;
        addressField.hidden = !needsVenue;
        onlineFields.hidden = !needsOnline;

        locationInput.required = needsVenue;
        platformInput.required = needsOnline;
    }

    function updateDates() {
        if (startDate.value) {
            endDate.min = startDate.value;
            deadline.max = startDate.value;

            if (endDate.value && endDate.value < startDate.value) {
                endDate.value = startDate.value;
            }

            if (deadline.value && deadline.value > startDate.value) {
                deadline.value = startDate.value;
            }
        } else {
            endDate.removeAttribute('min');
            deadline.removeAttribute('max');
        }
    }

    format.addEventListener('change', updateFormatFields);
    startDate.addEventListener('change', updateDates);

    endDate.addEventListener('change', function () {
        if (startDate.value && endDate.value < startDate.value) {
            endDate.value = startDate.value;
        }
    });

    if (bannerInput && bannerPreview) {
        bannerInput.addEventListener('change', function () {
            const file = bannerInput.files && bannerInput.files[0];
            if (!file) return;

            bannerPreview.src = URL.createObjectURL(file);
            bannerPreview.hidden = false;
        });
    }

    // Require at least one audience before the form is submitted.
    const audienceBoxes = form.querySelectorAll('input[name="visibility[]"]');
    const parentForm = form.closest('form');

    if (parentForm && audienceBoxes.length) {
        parentForm.addEventListener('submit', function (e) {
            const anyChecked = Array.from(audienceBoxes).some(function (box) {
                return box.checked;
            });

            if (!anyChecked) {
                e.preventDefault();
                alert('Please select at least one audience (Who Can Attend?).');
                audienceBoxes[0].focus();
            }
        });
    }

    updateFormatFields();
    updateDates();
})();
</script>