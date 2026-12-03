<div class="session-block border rounded p-2 mb-2" data-si="{{ $si }}">

    <div class="d-flex justify-content-between align-items-center mb-2">
        <strong class="small">Session {{ $number }}</strong>
        <button type="button" class="btn btn-sm btn-outline-danger remove-session">&times;</button>
    </div>

    {{-- keeps the session's id so learners' completed sessions survive edits --}}
    @if (!empty($session?->id))
        <input type="hidden" name="modules[{{ $mi }}][sessions][{{ $si }}][id]" value="{{ $session->id }}">
    @endif

    <input type="text"
           name="modules[{{ $mi }}][sessions][{{ $si }}][title]"
           maxlength="150" data-char-limit maxlength="1000" data-char-limit class="form-control form-control-sm mb-2"
           placeholder="Session title"
           value="{{ $session->title ?? '' }}">

    <textarea name="modules[{{ $mi }}][sessions][{{ $si }}][description]"
              class="form-control form-control-sm mb-2"
              rows="2"
              placeholder="Description">{{ $session->description ?? '' }}</textarea>

    <div class="row g-2 mb-2">
        <div class="col-md-4">
            <label class="form-label small mb-1">Duration (minutes)</label>
            <input type="number" min="1" max="1440"
                   name="modules[{{ $mi }}][sessions][{{ $si }}][duration_minutes]"
                   class="form-control form-control-sm"
                   placeholder="e.g. 45"
                   value="{{ $session->duration_minutes ?? '' }}">
        </div>
        <div class="col-md-8 d-flex align-items-end">
            <div class="form-check">
                <input type="hidden" name="modules[{{ $mi }}][sessions][{{ $si }}][is_preview]" value="0">
                <input class="form-check-input" type="checkbox" value="1"
                       id="preview-{{ $mi }}-{{ $si }}"
                       name="modules[{{ $mi }}][sessions][{{ $si }}][is_preview]"
                       {{ !empty($session?->is_preview) ? 'checked' : '' }}>
                <label class="form-check-label small" for="preview-{{ $mi }}-{{ $si }}">
                    Free preview (visible before enrolling)
                </label>
            </div>
        </div>
    </div>

    {{-- shown only for Live / Hybrid trainings (toggled by JS) --}}
    <div class="row g-2 mb-2 session-live" style="display:none;">
        <div class="col-md-5">
            <label class="form-label small mb-1">Live date &amp; time</label>
            <input type="datetime-local"
                   name="modules[{{ $mi }}][sessions][{{ $si }}][scheduled_at]"
                   class="form-control form-control-sm"
                   value="{{ !empty($session?->scheduled_at) ? \Carbon\Carbon::parse($session->scheduled_at)->format('Y-m-d\TH:i') : '' }}">
        </div>
        <div class="col-md-7">
            <label class="form-label small mb-1">Meeting link (this session)</label>
            <input type="url"
                   name="modules[{{ $mi }}][sessions][{{ $si }}][meeting_link]"
                   class="form-control form-control-sm"
                   placeholder="https://... (optional, overrides default link)"
                   value="{{ $session->meeting_link ?? '' }}">
        </div>
    </div>

    <div class="row g-2">
        <div class="col-md-6 file-slot" data-type="video">
            <label class="form-label small mb-1">Video</label>
            <input type="file" class="form-control form-control-sm session-file-input" accept="video/mp4,video/webm,video/quicktime">
            <input type="hidden" class="path-input"
                   name="modules[{{ $mi }}][sessions][{{ $si }}][existing_video]"
                   value="{{ $session->video_path ?? '' }}">
            <small class="file-status {{ !empty($session->video_path) ? 'text-success' : 'text-muted' }}">
                {{ !empty($session->video_path) ? 'Current video kept unless you upload a new one' : 'No video uploaded' }}
            </small>
        </div>

        <div class="col-md-6 file-slot" data-type="pdf">
            <label class="form-label small mb-1">PDF</label>
            <input type="file" class="form-control form-control-sm session-file-input" accept="application/pdf">
            <input type="hidden" class="path-input"
                   name="modules[{{ $mi }}][sessions][{{ $si }}][existing_pdf]"
                   value="{{ $session->pdf_path ?? '' }}">
            <small class="file-status {{ !empty($session->pdf_path) ? 'text-success' : 'text-muted' }}">
                {{ !empty($session->pdf_path) ? 'Current PDF kept unless you upload a new one' : 'No PDF uploaded' }}
            </small>
        </div>
    </div>

</div>