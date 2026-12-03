@php $number = $number ?? ($mi + 1); @endphp

<div class="module-block card mb-3" data-mi="{{ $mi }}">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label fw-bold mb-0">
                Module <span class="module-number">{{ $number }}</span>
            </label>

            <button type="button" class="btn btn-sm btn-outline-danger remove-module">
                <i class="bi bi-trash"></i> Remove Module
            </button>
        </div>

        {{-- keeps the module's id so learner progress survives edits --}}
        @if (!empty($module?->id))
            <input type="hidden" name="modules[{{ $mi }}][id]" value="{{ $module->id }}">
        @endif

        <input type="text"
               name="modules[{{ $mi }}][title]"
               maxlength="150" data-char-limit class="form-control mb-2"
               placeholder="Module title (e.g. Laravel Fundamentals)"
               value="{{ $module->title ?? '' }}">

        <textarea name="modules[{{ $mi }}][objectives]"
                  maxlength="1000" data-char-limit class="form-control form-control-sm mb-3"
                  rows="2"
                  placeholder="What this module covers (learning objectives)">{{ $module->objectives ?? '' }}</textarea>

        <div class="sessions-wrapper ps-3 border-start">
            @forelse (($module->sessions ?? collect()) as $si => $session)
                @include('mentor.trainings._session-row', [
                    'mi' => $mi, 'si' => $si, 'session' => $session, 'number' => $si + 1,
                ])
            @empty
                @include('mentor.trainings._session-row', [
                    'mi' => $mi, 'si' => 0, 'session' => null, 'number' => 1,
                ])
            @endforelse
        </div>

        <button type="button" class="btn btn-sm btn-outline-primary mt-2 add-session">
            <i class="bi bi-plus-circle"></i> Add Session
        </button>

    </div>
</div>