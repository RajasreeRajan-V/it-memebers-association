@extends('layouts.app')

@php($portal = 'mentor')

@section('title', 'Schedule Session')

@section('content')

@include('mentor.sessions._schedule-styles')

<div class="schedule-page">

    <div class="schedule-card">

        {{-- HEADER --}}
        <div class="schedule-header">
            <div class="schedule-header-content">
                <div class="schedule-icon">
                    <i class="fa-regular fa-calendar-plus"></i>
                </div>
                <div>
                    <h1 class="schedule-title">Schedule Session</h1>
                    <div class="schedule-subtitle">
                        Create a mentorship session with {{ $mentorship->student->name }}
                    </div>
                </div>
            </div>
        </div>


        {{-- FORM --}}
        <form method="POST"
              action="{{ route('mentor.sessions.store', $mentorship) }}"
              class="schedule-form">

            @csrf

            <div class="schedule-section-title">
                <i class="fa-solid fa-calendar-days"></i>
                Session Details
            </div>


            {{-- DOUBLE BOOKING ERROR --}}
            @error('slot')
                <div class="slot-error-banner">
                    <div class="slot-error-icon">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <div class="slot-error-title">This time isn't available</div>
                        <div class="slot-error-text">{{ $message }}</div>
                    </div>
                </div>
            @enderror


            {{-- TOPIC --}}
            <div class="form-group">
                <label>Session Topic <span class="required">*</span></label>
                <input type="text"
                       name="topic"
                       class="form-control"
                       placeholder="e.g. Resume review & backend roadmap"
                       value="{{ old('topic') }}"
                       required>
                @error('topic')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>


            {{-- DATE + TIME --}}
            <div class="schedule-row">

                <div class="form-group">
                    <label>Date <span class="required">*</span></label>
                    <input type="date"
                           name="session_date"
                           class="form-control"
                           value="{{ old('session_date') }}"
                           min="{{ date('Y-m-d') }}"
                           required>
                    @error('session_date')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Time <span class="required">*</span></label>
                    <input type="time"
                           name="start_time"
                           class="form-control"
                           value="{{ old('start_time') }}"
                           required>
                    @error('start_time')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>


            {{-- DURATION + MEETING MODE --}}
            <div class="schedule-row">

                <div class="form-group">
                    <label>Duration <span class="required">*</span></label>
                    <select name="duration_minutes" class="form-control" required>
                        <option value="30" {{ old('duration_minutes') == '30' ? 'selected' : '' }}>30 minutes</option>
                        <option value="60" {{ old('duration_minutes', '60') == '60' ? 'selected' : '' }}>60 minutes</option>
                        <option value="90" {{ old('duration_minutes') == '90' ? 'selected' : '' }}>90 minutes</option>
                    </select>
                    @error('duration_minutes')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Meeting Mode <span class="required">*</span></label>
                    <select name="meeting_type" id="meeting_type" class="form-control" required>
                        <option value="online" {{ old('meeting_type', 'online') == 'online' ? 'selected' : '' }}>Online</option>
                        <option value="offline" {{ old('meeting_type') == 'offline' ? 'selected' : '' }}>Offline (in person)</option>
                    </select>
                    @error('meeting_type')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>


            {{-- MEETING LINK (online only) --}}
            <div class="form-group meeting-link-field" id="meeting-link-group">
                <label>
                    Meeting Link
                    <span class="required" id="meeting-link-required">*</span>
                </label>

                <i class="fa-solid fa-video meeting-link-icon"></i>

                <input type="url"
                       name="meeting_link"
                       id="meeting_link"
                       class="form-control"
                       placeholder="https://meet.google.com/xxx-xxxx-xxx"
                       value="{{ old('meeting_link') }}">

                <div class="meeting-link-hint">
                    Add the meeting link created by you using Google Meet, Zoom, or
                    Microsoft Teams. This link will be shared with the mentee.
                </div>

                @error('meeting_link')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>


            {{-- LOCATION (offline only) --}}
            <div class="form-group meeting-link-field" id="location-group">
                <label>
                    Location
                    <span class="required">*</span>
                </label>

                <i class="fa-solid fa-location-dot meeting-link-icon"></i>

                <input type="text"
                       name="location"
                       id="location"
                       class="form-control"
                       placeholder="e.g. Room 204, Tech Park, Kochi"
                       maxlength="500"
                       value="{{ old('location') }}">

                <div class="meeting-link-hint">
                    Add the address or room where the in-person session will take place.
                    This will be shared with the mentee.
                </div>

                @error('location')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>


            {{-- INFO --}}
            <div class="schedule-info">
                <div class="schedule-info-icon">
                    <i class="fa-solid fa-circle-info"></i>
                </div>
                <div>
                    <div class="schedule-info-title">Session scheduling</div>
                    <div class="schedule-info-text">
                        Choose a convenient date and time for your mentee.
                        The system will automatically check whether you
                        already have another session during this time.
                    </div>
                </div>
            </div>


            {{-- AGENDA --}}
            <div class="form-group">
                <label>Agenda <span class="optional">(Optional)</span></label>
                <textarea name="agenda"
                          class="form-control"
                          placeholder="What will you cover in this session?">{{ old('agenda') }}</textarea>
                @error('agenda')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>


            {{-- ACTIONS --}}
            <div class="schedule-actions">

                <button type="submit" class="schedule-btn schedule-btn-primary">
                    <i class="fa-solid fa-calendar-check"></i>
                    Confirm Session
                </button>

                <a href="{{ route('mentor.mentees.show', $mentorship) }}"
                   class="schedule-btn schedule-btn-outline">
                    <i class="fa-solid fa-arrow-left"></i>
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>


<script>
(function () {

    var typeSelect = document.getElementById('meeting_type');

    var linkGroup  = document.getElementById('meeting-link-group');
    var linkInput  = document.getElementById('meeting_link');
    var linkMark   = document.getElementById('meeting-link-required');

    var locGroup   = document.getElementById('location-group');
    var locInput   = document.getElementById('location');

    function toggleMode() {
        var isOnline = typeSelect.value === 'online';

        // Online: show link, hide location
        linkGroup.style.display = isOnline ? 'block' : 'none';
        linkInput.required = isOnline;
        linkMark.style.display = isOnline ? 'inline' : 'none';
        if (!isOnline) { linkInput.value = ''; }

        // Offline: show location, hide link
        locGroup.style.display = isOnline ? 'none' : 'block';
        locInput.required = !isOnline;
        if (isOnline) { locInput.value = ''; }
    }

    typeSelect.addEventListener('change', toggleMode);
    toggleMode();

})();
</script>

@endsection