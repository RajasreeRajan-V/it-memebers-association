@csrf
@if($training->exists)
    @method('PUT')
@endif

@push('styles')
<style>
:root{--wz-primary:#315FE8;--wz-primary-dark:#2449C7;--wz-primary-light:#EEF3FF;--wz-green:#059669;--wz-border:#E7EAF0;--wz-radius:10px;--wz-shadow:0 1px 2px rgba(16,24,40,.05),0 3px 8px rgba(16,24,40,.03)}
.training-page{width:100%;padding:0 12px 25px;overflow-x:hidden}
.training-container{width:100%;max-width:1180px;margin:0 auto}
.wizard-shell{display:grid;grid-template-columns:minmax(0,1fr) 270px;gap:18px;align-items:start}
.wizard-main{min-width:0}
.wizard-sidebar{position:sticky;top:15px;min-width:0}
.wizard-steps-nav{display:flex;align-items:flex-start;margin-bottom:18px;overflow-x:auto;padding:0 2px 8px;scrollbar-width:thin;-webkit-overflow-scrolling:touch}
.wizard-step-pill{display:flex;flex-direction:column;align-items:center;gap:4px;flex:1;min-width:72px;position:relative;cursor:pointer;background:none;border:none;padding:0 3px}
.wizard-step-pill:not(:last-child)::after{content:'';position:absolute;top:15px;left:55%;width:100%;height:1px;background:#E5E7EB;z-index:0}
.wizard-step-pill.completed:not(:last-child)::after{background:var(--wz-primary)}
.wizard-step-circle{width:30px;height:30px;border-radius:50%;background:#F3F4F6;color:#9CA3AF;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;z-index:1;border:2px solid #F3F4F6;transition:all .2s ease;flex-shrink:0}
.wizard-step-pill.completed .wizard-step-circle{background:var(--wz-green);border-color:var(--wz-green);color:#fff}
.wizard-step-pill.active .wizard-step-circle{background:var(--wz-primary);border-color:var(--wz-primary);color:#fff}
.wizard-step-label{font-size:9.5px;font-weight:700;color:#9CA3AF;text-align:center;white-space:nowrap}
.wizard-step-pill.completed .wizard-step-label{color:var(--wz-green)}
.wizard-step-pill.active .wizard-step-label{color:var(--wz-primary)}
.wizard-step{display:none;min-width:0}
.wizard-step.active{display:block;animation:wizardFade .2s ease}
@keyframes wizardFade{from{opacity:0;transform:translateY(4px)}to{opacity:1;transform:none}}
.wizard-main .card{border:1px solid var(--wz-border);border-radius:var(--wz-radius);box-shadow:var(--wz-shadow);margin-bottom:14px;overflow:hidden}
.wizard-main .card-header{padding:10px 14px;font-size:13px;background:#fff;border-bottom:1px solid var(--wz-border)}
.wizard-main .card-header i{margin-right:5px;color:var(--wz-primary)}
.wizard-main .card-body{padding:14px}
.wizard-main .row{--bs-gutter-x:12px;--bs-gutter-y:10px}
.form-label{font-size:12px;font-weight:600;margin-bottom:5px;color:#374151}
.wizard-main .form-control,.wizard-main .form-select{min-height:36px;font-size:12px;border-color:#DDE2EA;border-radius:7px;padding:6px 10px;max-width:100%}
.wizard-main textarea.form-control{min-height:70px}
.wizard-main .form-control:focus,.wizard-main .form-select:focus{border-color:var(--wz-primary);box-shadow:0 0 0 2px rgba(49,95,232,.10)}
.form-check-label{font-size:12px}
.wizard-nav-buttons{display:flex;align-items:center;justify-content:space-between;gap:8px;margin:3px 0 18px;flex-wrap:wrap}
.wizard-nav-buttons>div{display:flex;gap:8px;flex-wrap:wrap}
.wizard-nav-buttons .btn{font-size:12px;padding:7px 13px;border-radius:7px}
.sidebar-card{background:#fff;border:1px solid var(--wz-border);border-radius:var(--wz-radius);box-shadow:var(--wz-shadow);padding:12px;margin-bottom:12px}
.sidebar-card h6{display:flex;align-items:center;gap:6px;font-size:11px;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:.03em;margin-bottom:9px}
.sidebar-card h6 i{color:var(--wz-primary)}
.progress-item{display:flex;align-items:center;gap:7px;padding:5px 0;font-size:11px;color:#6B7280}
.progress-check{width:18px;height:18px;border-radius:50%;border:1.5px solid #E5E7EB;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:9px;color:transparent}
.progress-item.done{color:var(--wz-green);font-weight:600}
.progress-item.done .progress-check{background:var(--wz-green);border-color:var(--wz-green);color:#fff}
.progress-item.current{color:var(--wz-primary);font-weight:700}
.progress-item.current .progress-check{border-color:var(--wz-primary);color:var(--wz-primary)}
.approval-score{display:flex;align-items:center;justify-content:space-between;background:var(--wz-primary-light);border-radius:7px;padding:8px 9px;margin-bottom:9px;font-size:10.5px;font-weight:700;color:var(--wz-primary)}
.tip-item{display:flex;gap:7px;align-items:flex-start;padding:6px 0;border-bottom:1px dashed #F0F2F5}
.tip-item:last-child{border-bottom:0}
.tip-checkbox{width:15px;height:15px;margin-top:1px;accent-color:var(--wz-primary);flex-shrink:0;cursor:pointer}
.tip-text{font-size:10.5px;color:#4B5563;line-height:1.4}
.tip-text.checked{text-decoration:line-through;color:#9CA3AF}
.sidebar-note{font-size:10.5px;color:#6B7280;background:#F8FAFF;border-radius:7px;padding:8px 9px;line-height:1.45}
.module-block{border-radius:8px!important;margin-bottom:10px!important;min-width:0}
.module-block .card-body{padding:11px}
.sessions-wrapper{padding-left:10px!important;min-width:0}
.session-block{padding:8px!important;margin-bottom:7px!important;border-color:#E5E7EB!important;border-radius:7px!important;min-width:0}
.session-block .form-label{font-size:10px}
.session-block strong{font-size:11px}
.module-block .btn,.session-block .btn{font-size:10.5px;padding:5px 8px}
.wizard-main .list-group-item{padding:8px 10px;font-size:11px;min-width:0}
.wizard-main .list-group-item>span:first-child{min-width:0;overflow-wrap:anywhere}
.wizard-main input[type="file"]{max-width:100%;overflow:hidden}
.wizard-main img{max-width:100%;height:auto}
.wizard-main .input-group{min-width:0}
.wizard-main .input-group .form-control{min-width:0}
#modules-wrapper,#outcomes-wrapper,#requirements-wrapper{min-width:0}
.wizard-main .btn{white-space:normal}
@media(max-width:991px){
  .wizard-shell{grid-template-columns:1fr;gap:12px}
  .wizard-sidebar{position:static;order:-1}
}
@media(max-width:767px){
  .training-page{padding:0 8px 20px}
  .wizard-main .card{margin-bottom:10px}
  .wizard-main .card-header{padding:10px 11px;font-size:12px}
  .wizard-main .card-body{padding:11px}
  .wizard-main .row{--bs-gutter-x:8px;--bs-gutter-y:8px}
  .wizard-steps-nav{margin-bottom:12px;padding-bottom:6px}
  .wizard-step-pill{min-width:68px}
  .wizard-step-label{font-size:8px}
  .wizard-step-circle{width:28px;height:28px;font-size:11px}
  .wizard-step-pill:not(:last-child)::after{top:14px}
  .sessions-wrapper{padding-left:5px!important}
  .wizard-nav-buttons{align-items:stretch}
  .wizard-nav-buttons>div{width:100%;display:grid;grid-template-columns:1fr 1fr;gap:7px}
  .wizard-nav-buttons .wizard-prev{flex:0 0 auto}
  .wizard-nav-buttons>div .btn{width:100%;margin:0!important}
  .wizard-main .d-flex.justify-content-end{flex-wrap:wrap}
  .wizard-main .d-flex.justify-content-end .btn{flex:1 1 150px}
  .sidebar-card{padding:10px}
}
@media(max-width:575px){
  .training-page{padding:0 6px 18px}
  .wizard-step-pill{min-width:64px}
  .wizard-step-label{font-size:7.5px}
  .wizard-main .card-header{font-size:11.5px}
  .wizard-main .card-body{padding:10px}
  .wizard-main .form-label{font-size:12px}
  .wizard-main .form-control,
  .wizard-main .form-select,
  .wizard-main textarea.form-control,
  .wizard-main input[type="file"]{
    font-size:16px!important;
    line-height:1.35;
    min-height:44px;
    padding:9px 11px;
  }
  .wizard-main textarea.form-control{min-height:100px}
  .wizard-main .form-check-input{width:1.25em;height:1.25em}
  .wizard-main .form-check-label{font-size:13px}
  .wizard-main .input-group{display:flex;align-items:stretch}
  .wizard-main .input-group .form-control{min-width:0;width:100%}
  .wizard-main .input-group .btn{flex:0 0 46px}
  .wizard-main .list-group-item{display:flex!important;align-items:flex-start!important;gap:8px;padding:9px}
  .wizard-main .list-group-item>span:last-child{flex-wrap:wrap;justify-content:flex-end}
  .wizard-nav-buttons{margin-top:8px}
  .wizard-nav-buttons .wizard-prev,
  .wizard-nav-buttons>div .btn{min-height:42px;font-size:13px}
  .wizard-main .btn{font-size:13px}
  .approval-score{font-size:11px}
  .progress-item{font-size:11px}
  .tip-text{font-size:11px}
  .module-block .btn,.session-block .btn{font-size:12px;padding:7px 9px}
}
@media(max-width:380px){
  .wizard-step-pill{min-width:58px}
  .wizard-step-label{font-size:7px}
  .wizard-step-circle{width:26px;height:26px;font-size:10px}
  .wizard-step-pill:not(:last-child)::after{top:13px}
  .wizard-nav-buttons>div{grid-template-columns:1fr}
}
@media(pointer:coarse){
  .wizard-main button,.wizard-main a,.wizard-step-pill{min-height:40px}
  .wizard-step-pill{min-height:48px}
}
/* iOS Safari: prevent automatic page zoom when form controls receive focus. */
@supports (-webkit-touch-callout:none){
  .wizard-main input,
  .wizard-main select,
  .wizard-main textarea,
  .wizard-main button{
    font-size:16px;
  }
  .wizard-main input[type="checkbox"],
  .wizard-main input[type="radio"]{font-size:initial}
}
</style>
@endpush

@if ($errors->any())
    <div class="alert alert-danger small">
        <strong>Please fix the following:</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="wizard-shell">

    <div class="wizard-main">

        {{-- STEP NAV --}}
        <div class="wizard-steps-nav">
            @foreach ([
                1 => ['bi-info-circle', 'Basic Info'],
                2 => ['bi-sliders', 'Details'],
                3 => ['bi-lightbulb', 'Outcomes'],
                4 => ['bi-list-check', 'Requirements'],
                5 => ['bi-diagram-3', 'Curriculum'],
                6 => ['bi-folder2-open', 'Resources'],
                7 => ['bi-camera-video', 'Live Details'],
                8 => ['bi-patch-check', 'Certificate'],
            ] as $n => [$icon, $label])
                <button type="button" class="wizard-step-pill {{ $n === 1 ? 'active' : '' }}" data-step="{{ $n }}">
                    <span class="wizard-step-circle"><i class="bi {{ $icon }}"></i></span>
                    <span class="wizard-step-label">{{ $label }}</span>
                </button>
            @endforeach
        </div>

        {{-- STEP 1 --}}
        <div class="wizard-step active" data-step-content="1">
            <div class="card">
                <div class="card-header fw-bold"><i class="bi bi-info-circle"></i> 1. Basic Information</div>
                <div class="card-body row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Training Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" maxlength="150" data-char-limit class="form-control" value="{{ old('title', $training->title) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Category <span class="text-danger">*</span></label>
                        @php $catList = array_values(array_unique(array_filter(array_merge($categories ?? ['Web Development', 'Programming', 'Data Analytics', 'Artificial Intelligence', 'Cloud Computing', 'Cybersecurity', 'UI/UX Design', 'Software Engineering', 'Career Development', 'Business and Entrepreneurship'], [old('category', $training->category)])))); @endphp
                        <select name="category" class="form-select" required>
                            <option value="">Select category</option>
                            @foreach($catList as $cat)
                                <option value="{{ $cat }}" @selected(old('category', $training->category) === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Short Description <span class="text-danger">*</span></label>
                        <input type="text" name="short_description" id="short_description" maxlength="250" data-char-limit class="form-control"
                               value="{{ old('short_description', $training->short_description) }}" required>
                        <small class="text-muted"><span id="short-count">0</span> characters. Aim for 160 or fewer.</small>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Full Description <span class="text-danger">*</span></label>
                        <textarea name="full_description" maxlength="5000" data-char-limit rows="4" class="form-control" required>{{ old('full_description', $training->full_description) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Technology / Skill <span class="text-danger">*</span></label>
                        <input type="text" name="technology" maxlength="150" data-char-limit class="form-control" value="{{ old('technology', $training->technology) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Skill Tags <small class="text-muted">(optional, comma separated)</small></label>
                        <input type="text" name="skill_tags" maxlength="500" data-char-limit class="form-control" placeholder="laravel, mysql, api"
                               value="{{ old('skill_tags', $training->skill_tags) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Level <span class="text-danger">*</span></label>
                        <select name="level" class="form-select" required>
                            @foreach(['beginner' => 'Beginner', 'intermediate' => 'Intermediate', 'advanced' => 'Advanced'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('level', $training->level) === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Delivery Format <span class="text-danger">*</span></label>
                        <select name="training_type" id="training_type" class="form-select" required>
                            @foreach(['recorded' => 'Recorded', 'live' => 'Live', 'hybrid' => 'Hybrid'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('training_type', $training->training_type) === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Target Audience</label>
                        <select name="target_audience" class="form-select">
                            @foreach(['both' => 'Students & Employees', 'student' => 'Students only', 'employee' => 'Employees only'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('target_audience', $training->target_audience ?? 'both') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Thumbnail <span class="text-danger">*</span> <small class="text-muted">(16:9 recommended, max 2 MB)</small></label>
                        <input type="file" name="thumbnail" accept="image/*" class="form-control" {{ $training->exists ? '' : 'required' }}>
                        @if($training->thumbnail)
                            <div class="mt-2">
                                <img src="{{ $training->thumbnail_url }}" class="rounded border" height="65" alt="Current thumbnail">
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>

        {{-- STEP 2 --}}
        <div class="wizard-step" data-step-content="2">
            <div class="card">
                <div class="card-header fw-bold"><i class="bi bi-sliders"></i> 2. Training Details</div>
                <div class="card-body row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Training Mode <span class="text-danger">*</span> <small class="text-muted">(where it happens)</small></label>
                        <select name="mode" class="form-select" required>
                            @foreach(['online' => 'Online', 'offline' => 'Offline', 'hybrid' => 'Online + Offline'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('mode', $training->mode ?? 'online') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Duration <span class="text-danger">*</span></label>
                        <input type="text" name="duration" maxlength="100" data-char-limit class="form-control" placeholder="e.g. 6 Weeks"
                               value="{{ old('duration', $training->duration) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Language <span class="text-danger">*</span></label>
                        @php $langList = array_values(array_unique(array_filter(array_merge($languages ?? ['English', 'Malayalam', 'Hindi', 'Tamil', 'Kannada', 'Telugu', 'Arabic'], [old('language', $training->language)])))); @endphp
                        <select name="language" class="form-select" required>
                            <option value="">Select language</option>
                            @foreach($langList as $lang)
                                <option value="{{ $lang }}" @selected(old('language', $training->language) === $lang)>{{ $lang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Session Duration <small class="text-muted">(optional, set per session in the curriculum)</small></label>
                        <input type="text" name="session_duration" maxlength="100" data-char-limit class="form-control" placeholder="e.g. 1.5 hrs"
                               value="{{ old('session_duration', $training->session_duration) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Total Sessions</label>
                        <input type="text" class="form-control" id="total-sessions-display" value="{{ $training->total_sessions ?? 0 }}" readonly>
                        <small class="text-muted">Calculated automatically from your curriculum.</small>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" id="start_date" class="form-control"
                               value="{{ old('start_date', optional($training->start_date)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" id="end_date" class="form-control"
                               value="{{ old('end_date', optional($training->end_date)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Registration Deadline</label>
                        <input type="date" name="registration_deadline" id="registration_deadline" class="form-control"
                               value="{{ old('registration_deadline', optional($training->registration_deadline)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Time Zone</label>
                        <select name="timezone" class="form-select">
                            @foreach(['Asia/Kolkata' => 'IST (India)', 'Asia/Dubai' => 'GST (Dubai)', 'UTC' => 'UTC', 'Europe/London' => 'London', 'America/New_York' => 'New York'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('timezone', $training->timezone ?? 'Asia/Kolkata') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Maximum Participants</label>
                        <input type="number" min="1" name="max_participants" id="max_participants" class="form-control"
                               placeholder="Leave empty for unlimited"
                               value="{{ old('max_participants', $training->max_participants) }}">
                        <div class="form-check mt-1">
                            <input class="form-check-input" type="checkbox" id="unlimited_seats"
                                   {{ old('max_participants', $training->max_participants) ? '' : 'checked' }}>
                            <label class="form-check-label" for="unlimited_seats">Unlimited seats</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- STEP 3 --}}
        <div class="wizard-step" data-step-content="3">
            <div class="card">
                <div class="card-header fw-bold"><i class="bi bi-lightbulb"></i> 3. What You'll Learn</div>
                <div class="card-body">
                    <p class="small text-muted mb-2">Add at least <strong>3</strong> concrete outcomes, e.g. "Build REST APIs using Laravel". Learners see these on the training page.</p>
                    <div id="outcomes-wrapper">
                        @php
                            $oldOutcomes = old('outcomes', $training->outcomes->pluck('outcome')->toArray() ?: ['']);
                        @endphp
                        @foreach($oldOutcomes as $outcome)
                            <div class="input-group mb-2 outcome-row">
                                <input type="text" name="outcomes[]" maxlength="300" data-char-limit class="form-control" placeholder="Learning outcome" value="{{ $outcome }}">
                                <button type="button" class="btn btn-outline-danger remove-row"><i class="bi bi-trash"></i></button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-outcome">
                        <i class="bi bi-plus-circle"></i> Add Outcome
                    </button>
                </div>
            </div>
        </div>

        {{-- STEP 4 --}}
        <div class="wizard-step" data-step-content="4">
            <div class="card">
                <div class="card-header fw-bold"><i class="bi bi-list-check"></i> 4. Prerequisites &amp; Requirements</div>
                <div class="card-body">
                    <label class="form-label">General requirements</label>
                    <div id="requirements-wrapper">
                        @php
                            $oldReqs = old('requirements', $training->requirements->pluck('requirement')->toArray() ?: ['']);
                        @endphp
                        @foreach($oldReqs as $req)
                            <div class="input-group mb-2 requirement-row">
                                <input type="text" name="requirements[]" maxlength="300" data-char-limit class="form-control" placeholder="e.g. Basic PHP knowledge" value="{{ $req }}">
                                <button type="button" class="btn btn-outline-danger remove-row"><i class="bi bi-trash"></i></button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary mb-3" id="add-requirement">
                        <i class="bi bi-plus-circle"></i> Add Requirement
                    </button>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Required software <small class="text-muted">(optional)</small></label>
                            <input type="text" name="required_software" maxlength="150" data-char-limit class="form-control" placeholder="VS Code, XAMPP"
                                   value="{{ old('required_software', $training->required_software) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Required tools <small class="text-muted">(optional)</small></label>
                            <input type="text" name="required_tools" maxlength="150" data-char-limit class="form-control" placeholder="Postman, Git"
                                   value="{{ old('required_tools', $training->required_tools) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Prior knowledge <small class="text-muted">(optional)</small></label>
                            <input type="text" name="prior_knowledge" maxlength="300" data-char-limit class="form-control" placeholder="Basic PHP and HTML"
                                   value="{{ old('prior_knowledge', $training->prior_knowledge) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Equipment needed <small class="text-muted">(optional)</small></label>
                            <input type="text" name="equipment_needed" maxlength="150" data-char-limit class="form-control" placeholder="Laptop, stable internet"
                                   value="{{ old('equipment_needed', $training->equipment_needed) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Preparation instructions <small class="text-muted">(optional)</small></label>
                            <textarea name="preparation_instructions" maxlength="2000" data-char-limit rows="2" class="form-control">{{ old('preparation_instructions', $training->preparation_instructions) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- STEP 5 --}}
        <div class="wizard-step" data-step-content="5">
            <div class="card">
                <div class="card-header fw-bold"><i class="bi bi-diagram-3"></i> 5. Curriculum</div>
                <div class="card-body">
                    <p class="small text-muted mb-2">Modules and sessions appear to learners in this order. Mark a few sessions as <strong>Free preview</strong> so visitors can sample the content.</p>
                    <div id="modules-wrapper">
                        @forelse($training->modules as $mi => $module)
                            @include('mentor.trainings._module-row', ['mi' => $mi, 'module' => $module])
                        @empty
                            @include('mentor.trainings._module-row', ['mi' => 0, 'module' => null])
                        @endforelse
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-module">
                        <i class="bi bi-plus-circle"></i> Add Module
                    </button>
                </div>
            </div>
        </div>

        {{-- STEP 6 --}}
        <div class="wizard-step" data-step-content="6">
            <div class="card">
                <div class="card-header fw-bold"><i class="bi bi-folder2-open"></i> 6. Training Resources</div>
                <div class="card-body">
                    @if($training->exists && $training->resources->count())
                        <label class="form-label">Existing resources</label>
                        <ul class="list-group mb-3">
                            @foreach($training->resources as $resource)
                                <li class="list-group-item">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-md-5">
                                            <input type="text" class="form-control form-control-sm"
                                                   name="existing_resources[{{ $resource->id }}][title]" maxlength="150" data-char-limit value="{{ $resource->title }}">
                                        </div>
                                        <div class="col-md-3">
                                            <select class="form-select form-select-sm" name="existing_resources[{{ $resource->id }}][visibility]">
                                                <option value="enrolled" @selected(($resource->visibility ?? 'enrolled') === 'enrolled')>Enrolled learners</option>
                                                <option value="all" @selected(($resource->visibility ?? 'enrolled') === 'all')>Everyone</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 d-flex align-items-center justify-content-between gap-2">
                                            <span class="small text-muted">{{ ucfirst(str_replace('_', ' ', $resource->type)) }}</span>
                                            @if($resource->file_path)
                                                <a href="{{ asset('storage/'.$resource->file_path) }}" target="_blank">View</a>
                                            @elseif($resource->external_url)
                                                <a href="{{ $resource->external_url }}" target="_blank" rel="noopener">Open</a>
                                            @endif
                                            <label class="text-danger mb-0" style="cursor:pointer;">
                                                <input type="checkbox" name="remove_resources[]" value="{{ $resource->id }}"> Remove
                                            </label>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                    <label class="form-label">Add resources</label>
                    <div id="resources-wrapper"></div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-resource">
                        <i class="bi bi-plus-circle"></i> Add Resource
                    </button>
                    <div class="small text-muted mt-2">
                        PDF, Word or ZIP (source code) up to 20 MB, or an external link. After publishing you can also add
                        resources from the training's <strong>Manage</strong> page without editing the whole training.
                    </div>
                </div>
            </div>
        </div>

        {{-- STEP 7 --}}
        <div class="wizard-step" data-step-content="7">
            <div class="card">
                <div class="card-header fw-bold"><i class="bi bi-camera-video"></i> 7. Live Training Details</div>
                <div class="card-body">
                    <div id="live-details-note" class="sidebar-note mb-2" style="display:none;">
                        <i class="bi bi-info-circle me-1"></i>
                        <strong>Recorded</strong> trainings do not need a meeting link. Nothing to fill in here.
                    </div>
                    <div id="live-details-fields" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Platform</label>
                            <input type="text" name="platform" maxlength="100" data-char-limit class="form-control" placeholder="Zoom / Google Meet / MS Teams"
                                   value="{{ old('platform', $training->platform) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Default Meeting Link</label>
                            <input type="url" name="meeting_link" maxlength="500" data-char-limit class="form-control" placeholder="https://..."
                                   value="{{ old('meeting_link', $training->meeting_link) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Schedule</label>
                            <input type="text" name="schedule" maxlength="255" data-char-limit class="form-control" placeholder="e.g. Mon/Wed 7 PM IST"
                                   value="{{ old('schedule', $training->schedule) }}">
                        </div>
                        <div class="col-12">
                            <div class="sidebar-note">
                                <i class="bi bi-lock me-1"></i>
                                Meeting links are shown only to enrolled learners. If sessions use different links or times,
                                set a <strong>date/time and link per session</strong> in Step 5 (Curriculum). Those override the default.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- STEP 8 --}}
        <div class="wizard-step" data-step-content="8">
            <div class="card">
                <div class="card-header fw-bold"><i class="bi bi-patch-check"></i> 8. Certificate</div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="certificate_enabled" value="1"
                               id="certificate_enabled"
                               {{ old('certificate_enabled', $training->certificate_enabled) ? 'checked' : '' }}>
                        <label class="form-check-label" for="certificate_enabled">Certificate available for this training</label>
                    </div>
                    <div id="certificate-rules" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Minimum completion (%)</label>
                            <input type="number" min="1" max="100" name="certificate_min_progress" class="form-control"
                                   value="{{ old('certificate_min_progress', $training->certificate_min_progress ?? 100) }}">
                            <small class="text-muted">e.g. 80 = learner must finish 80% of sessions.</small>
                        </div>
                        <div class="col-md-8">
                            @foreach([
                                'certificate_requires_attendance'   => 'Require attendance of live sessions',
                                'certificate_requires_assessment'   => 'Require a passed assessment',
                                'certificate_requires_verification' => 'Mentor must verify before the certificate is issued',
                            ] as $field => $label)
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" name="{{ $field }}" value="1" id="{{ $field }}"
                                           {{ old($field, $training->{$field}) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="{{ $field }}">{{ $label }}</label>
                                </div>
                            @endforeach
                            <small class="text-muted d-block mt-1">A certificate is never issued just because the last session was opened.</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card border-0" style="background:#F8FAFF;">
                <div class="card-body d-flex align-items-start gap-2">
                    <i class="bi bi-check-circle-fill text-success"></i>
                    <div class="small text-muted">
                        You're on the last step. Double-check the tips in the sidebar, then save as a draft
                        or submit.
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end bg-white py-2 border-top">
                <button type="submit" name="action" value="draft" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-save"></i> Save as Draft
                </button>
                <button type="submit" name="action" value="submit" class="btn btn-sm btn-success">
                    <i class="bi bi-send-check"></i> Submit
                </button>
            </div>
        </div>

        {{-- SHARED WIZARD BUTTONS --}}
        <div class="wizard-nav-buttons">
            <button type="button" class="btn btn-outline-secondary wizard-prev">
                <i class="bi bi-arrow-left"></i> Previous
            </button>
            <div>
                <a href="{{ route('mentor.trainings.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
                <button type="button" class="btn btn-primary wizard-next">
                    Next <i class="bi bi-arrow-right"></i>
                </button>
            </div>
        </div>

    </div>

    {{-- SIDEBAR --}}
    <div class="wizard-sidebar">

        <div class="sidebar-card">
            <h6><i class="bi bi-list-ol"></i> Your Progress</h6>

            <div class="approval-score">
                <span>Step <span id="progress-current">1</span> of 8</span>
                <span id="progress-percent">13%</span>
            </div>

            @foreach ([
                1 => 'Basic Information', 2 => 'Training Details', 3 => "What You'll Learn",
                4 => 'Prerequisites', 5 => 'Curriculum', 6 => 'Training Resources',
                7 => 'Live Training Details', 8 => 'Certificate & Review',
            ] as $n => $label)
                <div class="progress-item {{ $n === 1 ? 'current' : '' }}" data-step="{{ $n }}">
                    <span class="progress-check"><i class="bi bi-check-lg"></i></span>
                    <span>{{ $label }}</span>
                </div>
            @endforeach
        </div>

        <div class="sidebar-card">
            <h6><i class="bi bi-shield-check"></i> Before you publish</h6>
            <div class="sidebar-note">
                <div>&#10003; Clear title and short description</div>
                <div>&#10003; 16:9 thumbnail</div>
                <div>&#10003; At least 3 learning outcomes</div>
                <div>&#10003; Curriculum with sessions</div>
            </div>
        </div>

       

    </div>
</div>

{{-- DYNAMIC TEMPLATES (re-use the same partials, with placeholders) --}}
<template id="module-template">
    @include('mentor.trainings._module-row', ['mi' => '__MI__', 'module' => null, 'number' => '__NUMBER__'])
</template>

<template id="resource-template">
    <div class="border rounded p-2 mb-2 resource-row">
        <div class="row g-2">
            <div class="col-md-4"><input type="text" name="new_resources[__RI__][title]" maxlength="150" data-char-limit class="form-control form-control-sm" placeholder="Resource title"></div>
            <div class="col-md-2">
                <select name="new_resources[__RI__][type]" class="form-select form-select-sm res-type">
                    <option value="pdf">PDF</option><option value="document">Document</option>
                    <option value="source_code">Source code</option><option value="link">Link</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="new_resources[__RI__][visibility]" class="form-select form-select-sm">
                    <option value="enrolled">Enrolled learners</option><option value="all">Everyone</option>
                </select>
            </div>
            <div class="col-md-3 text-end"><button type="button" class="btn btn-sm btn-outline-danger remove-resource">&times; Remove</button></div>
            <div class="col-md-12 res-file"><input type="file" name="new_resources[__RI__][file]" class="form-control form-control-sm" accept=".pdf,.doc,.docx,.zip"></div>
            <div class="col-md-12 res-url" style="display:none;"><input type="url" name="new_resources[__RI__][external_url]" maxlength="500" data-char-limit class="form-control form-control-sm" placeholder="https://..."></div>
        </div>
    </div>
</template>
<template id="session-template">
    @include('mentor.trainings._session-row', ['mi' => '__MI__', 'si' => '__SI__', 'session' => null, 'number' => '__NUMBER__'])
</template>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const isEdit = @json($training->exists);

    /* ---------------- MOBILE / IOS UX ---------------- */
    // Keep the viewport at normal scale on iPhone and prevent browser zoom caused
    // by small form controls. CSS above handles the visual size; this also avoids
    // accidental zoom restoration when moving between wizard steps.
    function normalizeMobileViewport() {
        const viewport = document.querySelector('meta[name="viewport"]');
        if (viewport && /iPhone|iPad|iPod/i.test(navigator.userAgent)) {
            viewport.setAttribute(
                'content',
                'width=device-width, initial-scale=1, maximum-scale=1, viewport-fit=cover'
            );
        }
    }
    normalizeMobileViewport();

    // Automatically submit/change dependent filters and selectors where a form
    // exposes data-auto-filter. Existing fields are unaffected unless marked.
    document.addEventListener('change', function (e) {
        const control = e.target.closest('[data-auto-filter]');
        if (!control) return;

        const targetSelector = control.dataset.autoFilter;
        const target = targetSelector ? document.querySelector(targetSelector) : null;

        if (target) {
            target.value = control.value;
            target.dispatchEvent(new Event('change', { bubbles: true }));
        }

        const form = control.closest('form');
        if (form && form.dataset.autoFilterSubmit === 'true') {
            if (typeof form.requestSubmit === 'function') form.requestSubmit();
            else form.submit();
        }
    });

    // For native select/filter controls marked with data-auto-submit, apply
    // immediately after the user changes the value.
    document.addEventListener('change', function (e) {
        const control = e.target.closest('select[data-auto-submit], input[data-auto-submit]');
        if (!control) return;
        const form = control.closest('form');
        if (!form) return;
        if (typeof form.requestSubmit === 'function') form.requestSubmit();
        else form.submit();
    });

    /* ---------------- WIZARD ---------------- */
    const steps         = Array.from(document.querySelectorAll('.wizard-step'));
    const pills         = Array.from(document.querySelectorAll('.wizard-step-pill'));
    const progressItems = Array.from(document.querySelectorAll('.progress-item'));
    const prevBtn       = document.querySelector('.wizard-prev');
    const nextBtn       = document.querySelector('.wizard-next');
    const total         = steps.length;

    let current = 1;
    const completed = new Set();
    if (isEdit) { for (let i = 1; i <= total; i++) completed.add(i); }

    function validateStep(n) {
        const stepEl = document.querySelector('.wizard-step[data-step-content="' + n + '"]');
        if (!stepEl) return true;

        for (const field of stepEl.querySelectorAll('input, select, textarea')) {
            if (field.offsetParent === null) continue; // hidden (e.g. live fields)
            if (!field.checkValidity()) { field.reportValidity(); return false; }
        }
        return true;
    }

    function showStep(n, scroll = true) {
        current = n;

        steps.forEach(el => el.classList.toggle('active', parseInt(el.dataset.stepContent) === n));

        pills.forEach(p => {
            const s = parseInt(p.dataset.step);
            p.classList.toggle('active', s === n);
            p.classList.toggle('completed', completed.has(s) && s !== n);
        });

        const activePill = document.querySelector('.wizard-step-pill[data-step="' + n + '"]');
        if (activePill && window.matchMedia('(max-width: 767px)').matches) {
            activePill.scrollIntoView({behavior: 'smooth', block: 'nearest', inline: 'center'});
        }

        progressItems.forEach(item => {
            const s = parseInt(item.dataset.step);
            item.classList.remove('current', 'done');
            if (s === n) item.classList.add('current');
            else if (completed.has(s)) item.classList.add('done');
        });

        document.getElementById('progress-current').textContent = n;
        document.getElementById('progress-percent').textContent = Math.round((n / total) * 100) + '%';

        prevBtn.style.visibility = n === 1 ? 'hidden' : 'visible';
        nextBtn.style.display    = n === total ? 'none' : '';

        if (scroll) {
            const main = document.querySelector('.wizard-main');
            window.scrollTo({ top: main.getBoundingClientRect().top + window.scrollY - 15, behavior: 'smooth' });
        }
    }

    nextBtn.addEventListener('click', function () {
        if (!validateStep(current)) return;
        completed.add(current);
        if (current < total) showStep(current + 1);
    });

    prevBtn.addEventListener('click', function () {
        if (current > 1) showStep(current - 1);
    });

    pills.forEach(pill => pill.addEventListener('click', function () {
        const target = parseInt(pill.dataset.step);
        if (target < current) { showStep(target); return; }
        // moving forward: every step in between must be valid
        for (let s = current; s < target; s++) {
            if (!completed.has(s)) {
                if (s !== current || !validateStep(s)) { return; }
                completed.add(s);
            }
        }
        showStep(target);
    }));

    showStep(1, false);

    /* ---------------- LIVE DETAILS TOGGLE ---------------- */
    const trainingType = document.getElementById('training_type');
    const liveFields   = document.getElementById('live-details-fields');
    const liveNote     = document.getElementById('live-details-note');

    function updateLiveDetails() {
        if (!trainingType || !liveFields || !liveNote) return;
        const isLive = ['live', 'hybrid'].includes(trainingType.value);
        liveFields.style.display = isLive ? '' : 'none';
        liveNote.style.display   = isLive ? 'none' : 'block';
    }
    if (trainingType) trainingType.addEventListener('change', updateLiveDetails);
    updateLiveDetails();

    /* ---------------- OUTCOMES / REQUIREMENTS ---------------- */
    function addSimpleRow(wrapperId, rowClass, name, placeholder) {
        const row = document.createElement('div');
        row.className = 'input-group mb-2 ' + rowClass;
        row.innerHTML =
            '<input type="text" name="' + name + '" maxlength="300" data-char-limit class="form-control" placeholder="' + placeholder + '">' +
            '<button type="button" class="btn btn-outline-danger remove-row"><i class="bi bi-trash"></i></button>';
        document.getElementById(wrapperId).appendChild(row);
    }

    document.getElementById('add-outcome').addEventListener('click', () =>
        addSimpleRow('outcomes-wrapper', 'outcome-row', 'outcomes[]', 'Learning outcome'));

    document.getElementById('add-requirement').addEventListener('click', () =>
        addSimpleRow('requirements-wrapper', 'requirement-row', 'requirements[]', 'Prerequisite'));

    /* ---------------- MODULES / SESSIONS ---------------- */
    const modulesWrapper  = document.getElementById('modules-wrapper');
    const moduleTemplate  = document.getElementById('module-template');
    const sessionTemplate = document.getElementById('session-template');

    function nextIndex(container, selector, attr) {
        let highest = -1;
        container.querySelectorAll(selector).forEach(el => {
            const v = parseInt(el.dataset[attr]);
            if (!isNaN(v) && v > highest) highest = v;
        });
        return highest + 1;
    }

    function htmlToElement(html) {
        const tmp = document.createElement('div');
        tmp.innerHTML = html.trim();
        return tmp.firstElementChild;
    }

    function refreshModuleNumbers() {
        modulesWrapper.querySelectorAll('.module-block').forEach((m, i) => {
            const n = m.querySelector('.module-number');
            if (n) n.textContent = i + 1;
        });
    }

    function refreshSessionNumbers(sessionsWrapper) {
        sessionsWrapper.querySelectorAll('.session-block').forEach((s, i) => {
            const t = s.querySelector('strong');
            if (t) t.textContent = 'Session ' + (i + 1);
        });
    }

    document.getElementById('add-module').addEventListener('click', function () {
        const mi = nextIndex(modulesWrapper, '.module-block', 'mi');
        const html = moduleTemplate.innerHTML
            .replaceAll('__MI__', mi)
            .replaceAll('__NUMBER__', modulesWrapper.querySelectorAll('.module-block').length + 1);
        modulesWrapper.appendChild(htmlToElement(html));
        refreshModuleNumbers();
    });

    document.addEventListener('click', function (e) {

        // add session
        let btn = e.target.closest('.add-session');
        if (btn) {
            const moduleBlock     = btn.closest('.module-block');
            const sessionsWrapper = moduleBlock.querySelector('.sessions-wrapper');
            const si = nextIndex(sessionsWrapper, '.session-block', 'si');
            const html = sessionTemplate.innerHTML
                .replaceAll('__MI__', moduleBlock.dataset.mi)
                .replaceAll('__SI__', si)
                .replaceAll('__NUMBER__', sessionsWrapper.querySelectorAll('.session-block').length + 1);
            sessionsWrapper.appendChild(htmlToElement(html));
            return;
        }

        // remove module
        btn = e.target.closest('.remove-module');
        if (btn) {
            if (modulesWrapper.querySelectorAll('.module-block').length <= 1) {
                alert('At least one module is required.');
                return;
            }
            btn.closest('.module-block').remove();
            refreshModuleNumbers();
            return;
        }

        // remove session
        btn = e.target.closest('.remove-session');
        if (btn) {
            const sessionsWrapper = btn.closest('.sessions-wrapper');
            if (sessionsWrapper.querySelectorAll('.session-block').length <= 1) {
                alert('At least one session is required.');
                return;
            }
            btn.closest('.session-block').remove();
            refreshSessionNumbers(sessionsWrapper);
            return;
        }

        // remove outcome / requirement row
        btn = e.target.closest('.remove-row');
        if (btn) {
            const row  = btn.closest('.input-group');
            const rows = row.parentElement.querySelectorAll('.input-group');
            if (rows.length <= 1) {
                const input = row.querySelector('input');
                if (input) input.value = '';
                return;
            }
            row.remove();
        }
    });

    /* ---------------- TIPS CHECKLIST (localStorage, safe) ---------------- */
    document.querySelectorAll('.tip-checkbox').forEach(function (cb) {
        const key    = 'training_tip_' + cb.dataset.tipIndex;
        const textEl = cb.closest('.tip-item').querySelector('.tip-text');

        try { cb.checked = window.localStorage.getItem(key) === '1'; } catch (e) {}
        textEl.classList.toggle('checked', cb.checked);

        cb.addEventListener('change', function () {
            try { window.localStorage.setItem(key, cb.checked ? '1' : '0'); } catch (e) {}
            textEl.classList.toggle('checked', cb.checked);
        });
    });

    refreshModuleNumbers();

    /* ---------------- helpers added in the upgrade ---------------- */
    const sd = document.getElementById('short_description');
    const sc = document.getElementById('short-count');
    if (sd && sc) { const upd = () => sc.textContent = sd.value.length; sd.addEventListener('input', upd); upd(); }

    const maxP = document.getElementById('max_participants');
    const unl  = document.getElementById('unlimited_seats');
    if (maxP && unl) {
        unl.addEventListener('change', () => { if (unl.checked) maxP.value = ''; });
        maxP.addEventListener('input', () => { unl.checked = !maxP.value; });
    }

    const sdt = document.getElementById('start_date'), edt = document.getElementById('end_date'), rdl = document.getElementById('registration_deadline');
    function syncDates() {
        if (sdt && edt) edt.min = sdt.value || '';
        if (sdt && rdl) rdl.max = sdt.value || '';
    }
    [sdt, edt, rdl].forEach(el => el && el.addEventListener('change', syncDates));
    syncDates();

    const certOn  = document.getElementById('certificate_enabled');
    const certBox = document.getElementById('certificate-rules');
    function updCert() { if (certBox && certOn) certBox.querySelectorAll('input').forEach(i => i.disabled = !certOn.checked); }
    if (certOn) { certOn.addEventListener('change', updCert); updCert(); }

    function updSessionLive() {
        const live = trainingType && ['live', 'hybrid'].includes(trainingType.value);
        document.querySelectorAll('.session-live').forEach(el => el.style.display = live ? '' : 'none');
    }
    if (trainingType) trainingType.addEventListener('change', updSessionLive);
    updSessionLive();

    function countSessions() {
        const el = document.getElementById('total-sessions-display');
        if (el) el.value = document.querySelectorAll('#modules-wrapper .session-block').length;
    }
    document.addEventListener('click', e => {
        if (e.target.closest('.add-session, .remove-session, .remove-module, #add-module')) {
            setTimeout(() => { countSessions(); updSessionLive(); }, 0);
        }
    });
    countSessions();

    const resWrap = document.getElementById('resources-wrapper');
    const resTpl  = document.getElementById('resource-template');
    let resIdx = 0;
    document.getElementById('add-resource').addEventListener('click', () => {
        resWrap.insertAdjacentHTML('beforeend', resTpl.innerHTML.replaceAll('__RI__', resIdx++));
    });
    document.addEventListener('click', e => {
        const b = e.target.closest('.remove-resource'); if (b) b.closest('.resource-row').remove();
    });
    document.addEventListener('change', e => {
        const sel = e.target.closest('.res-type'); if (!sel) return;
        const row = sel.closest('.resource-row'), isLink = sel.value === 'link';
        row.querySelector('.res-file').style.display = isLink ? 'none' : '';
        row.querySelector('.res-url').style.display  = isLink ? '' : 'none';
    });

    document.addEventListener('change', async function (e) {
    const input = e.target.closest('.session-file-input');
    if (!input || !input.files.length) return;

    const slot   = input.closest('.file-slot');
    const hidden = slot.querySelector('.path-input');
    const status = slot.querySelector('.file-status');

    const fd = new FormData();
    fd.append('type', slot.dataset.type);
    fd.append('file', input.files[0]);

    status.className = 'file-status text-muted';
    status.textContent = 'Uploading...';

    try {
        const res = await fetch("{{ route('mentor.trainings.upload-file') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: fd
        });
        if (!res.ok) throw new Error('Upload failed');
        const data = await res.json();
        hidden.value = data.path;
        status.className = 'file-status text-success';
        status.textContent = 'Uploaded: ' + data.name;
    } catch (err) {
        status.className = 'file-status text-danger';
        status.textContent = 'Upload failed (check size/type)';
    }
});

    /* ---------------- FIELD CHARACTER LIMITS + LIVE COUNTERS ---------------- */
    function attachCharacterCounter(field) {
        if (!field || field.id === 'short_description' || field.dataset.charCounterReady === '1') return;
        const max = Number(field.getAttribute('maxlength'));
        if (!Number.isFinite(max) || max <= 0) return;

        field.dataset.charCounterReady = '1';
        field.maxLength = max;

        const counter = document.createElement('small');
        counter.className = 'text-muted d-block text-end mt-1 character-counter';
        counter.setAttribute('aria-live', 'polite');
        field.insertAdjacentElement('afterend', counter);

        const updateCounter = () => {
            if (field.value.length > max) field.value = field.value.slice(0, max);
            counter.textContent = field.value.length + ' / ' + max + ' characters';
            counter.classList.toggle('text-danger', field.value.length >= max);
            counter.classList.toggle('text-muted', field.value.length < max);
        };

        field.addEventListener('input', updateCounter);
        updateCounter();
    }

    document.querySelectorAll('input[maxlength], textarea[maxlength]').forEach(attachCharacterCounter);

    // Supports outcomes, requirements, modules, sessions and resources added after page load.
    const characterLimitObserver = new MutationObserver(records => {
        records.forEach(record => {
            record.addedNodes.forEach(node => {
                if (node.nodeType !== 1) return;
                if (node.matches?.('input[maxlength], textarea[maxlength]')) attachCharacterCounter(node);
                node.querySelectorAll?.('input[maxlength], textarea[maxlength]').forEach(attachCharacterCounter);
            });
        });
    });
    characterLimitObserver.observe(document.querySelector('form') || document.body, {
        childList: true,
        subtree: true
    });

});
</script>
@endpush