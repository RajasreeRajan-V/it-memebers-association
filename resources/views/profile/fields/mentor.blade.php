<div class="form-group">
    <label class="form-label" for="company">Company <span class="text-danger">*</span></label>
    <input type="text" class="form-control @error('company') is-invalid @enderror"
           id="company" name="company"
           value="{{ $val('company') }}"
           maxlength="100" required
           pattern="[A-Za-z0-9&.,'()\- ]{2,100}"
           title="2-100 characters: letters, numbers, spaces and & . , ' ( ) -">
    @error('company') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label class="form-label" for="designation">Designation <span class="text-danger">*</span></label>
    <input type="text" class="form-control @error('designation') is-invalid @enderror"
           id="designation" name="designation"
           value="{{ $val('designation') }}"
           maxlength="100" required
           pattern="[A-Za-z0-9&.,'()/\- ]{2,100}"
           title="2-100 characters: letters, numbers, spaces and & . , ' ( ) / -">
    @error('designation') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label class="form-label" for="years_of_experience">Years of Experience <span class="text-danger">*</span></label>
    <input type="number" class="form-control @error('years_of_experience') is-invalid @enderror"
           id="years_of_experience" name="years_of_experience"
           value="{{ $val('years_of_experience') }}"
           min="0" max="60" step="1" required
           oninput="if(this.value.length>2)this.value=this.value.slice(0,2)">
    @error('years_of_experience') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label class="form-label" for="availability">Availability <span class="text-danger">*</span></label>
    <select class="form-control @error('availability') is-invalid @enderror"
            id="availability" name="availability" required>
        <option value="">Select availability</option>
        @foreach (['weekdays' => 'Weekdays', 'weekends' => 'Weekends', 'flexible' => 'Flexible', 'not-available' => 'Not Available'] as $key => $label)
            <option value="{{ $key }}" {{ $val('availability') === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
    @error('availability') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
</div>

<div class="form-group form-group-full">
    <label class="form-label" for="expertise">Expertise <span class="text-danger">*</span></label>
    <textarea class="form-control @error('expertise') is-invalid @enderror"
              id="expertise" name="expertise" rows="3"
              maxlength="500" minlength="3" required
              data-counter="expertise-count">{{ $val('expertise') }}</textarea>
    <small class="form-text text-muted"><span id="expertise-count">0</span>/500</small>
    @error('expertise') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label class="form-label" for="linkedin">LinkedIn</label>
    <input type="url" class="form-control @error('linkedin') is-invalid @enderror"
           id="linkedin" name="linkedin"
           value="{{ $val('linkedin') }}"
           maxlength="255"
           pattern="https?://([a-z]{2,3}\.)?linkedin\.com/.*"
           title="Must be a LinkedIn URL, e.g. https://linkedin.com/in/username"
           placeholder="https://linkedin.com/in/username">
    @error('linkedin') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label class="form-label" for="resume">Resume</label>
    <input type="file" class="form-control form-file @error('resume') is-invalid @enderror"
           id="resume" name="resume"
           accept=".pdf,.doc,.docx"
           data-max-mb="2">
    <small class="form-text text-muted">PDF, DOC or DOCX. Max 2 MB.</small>
    @if ($registration && $registration->resume)
        <span class="existing-file"><i class="fa-solid fa-circle-check"></i> Current file on record</span>
    @endif
    @error('resume') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
</div>

<div class="form-group form-group-full">
    <label class="form-label" for="bio">Bio</label>
    <textarea class="form-control @error('bio') is-invalid @enderror"
              id="bio" name="bio" rows="4"
              maxlength="1000"
              data-counter="bio-count">{{ $val('bio') }}</textarea>
    <small class="form-text text-muted"><span id="bio-count">0</span>/1000</small>
    @error('bio') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Live character counters
    document.querySelectorAll('[data-counter]').forEach(function (el) {
        var out = document.getElementById(el.dataset.counter);
        var update = function () { out.textContent = el.value.length; };
        el.addEventListener('input', update);
        update();
    });

    // Resume size/type check
    var resume = document.getElementById('resume');
    if (resume) {
        resume.addEventListener('change', function () {
            var f = this.files[0];
            if (!f) return;
            var okExt = /\.(pdf|doc|docx)$/i.test(f.name);
            var maxBytes = (parseInt(this.dataset.maxMb, 10) || 2) * 1024 * 1024;
            if (!okExt) { alert('Only PDF, DOC or DOCX files are allowed.'); this.value = ''; }
            else if (f.size > maxBytes) { alert('Resume must be under ' + this.dataset.maxMb + ' MB.'); this.value = ''; }
        });
    }
});
</script>