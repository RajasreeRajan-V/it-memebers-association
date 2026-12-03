{{--
  Join button for a webinar card (student + employee lists).
  Vars: $event (Webinar), $myRegistrations (webinar_id => 'approved'|'completed'|'pending')

  - Not registered / not approved ...... nothing is shown
  - Webinar already ended .............. nothing is shown
  - Before the join window ............. locked button + a short note
  - From N minutes before the start .... green "Join Now" button (unlocks by itself, no refresh)
  - No meeting link yet ................ note: the mentor will add it soon
--}}
@php
    $reg     = $myRegistrations[$event->id] ?? null;
    $minutes = \App\Models\Webinar::JOIN_MINUTES_BEFORE;
    $opens   = $event->joinOpensAt();
    $ends    = $event->endsAt();
    $link    = $reg === 'approved' ? $event->meeting_link : null;
@endphp

@if ($reg === 'approved' && ! $event->hasEnded())

    @if (! filled($event->meeting_link))

        <p class="wbj-note">&#128276; The mentor will add the meeting link soon. It will appear here.</p>

    @elseif ($opens && $ends)

        <div class="wbj" data-opens="{{ $opens->toIso8601String() }}" data-ends="{{ $ends->toIso8601String() }}">

            {{-- shown once the join window is open --}}
            <a href="{{ $link }}" target="_blank" rel="noopener noreferrer"
               class="wbj-btn wbj-btn--open" style="display:{{ $event->canJoin() ? 'flex' : 'none' }}">
                &#127909; Join Now
            </a>

            {{-- shown until the join window opens --}}
            <div class="wbj-locked" style="display:{{ $event->canJoin() ? 'none' : 'block' }}">
                <button type="button" class="wbj-btn wbj-btn--locked" disabled>&#128274; Join Now</button>
                <p class="wbj-note">
                    The Join button opens at <strong>{{ $opens->format('h:i A') }}</strong>,
                    {{ $minutes }} minutes before the session starts.
                </p>
            </div>

        </div>

    @endif

@endif

@once
<style>
    .wbj { margin-top: 10px; }
    .wbj-btn { display: flex; align-items: center; justify-content: center; gap: 6px; width: 100%; padding: 10px 14px; border: 0; border-radius: 10px; font-size: 13.5px; font-weight: 700; text-decoration: none; font-family: inherit; }
    .wbj-btn--open { background: #16a34a; color: #fff !important; cursor: pointer; box-shadow: 0 8px 18px rgba(22, 163, 74, .22); }
    .wbj-btn--open:hover { background: #15803d; }
    .wbj-btn--locked { background: #e5e7eb; color: #6b7280; cursor: not-allowed; }
    .wbj-note { margin: 6px 0 0; color: #6b7280; font-size: 12px; line-height: 1.5; }
    .wbj-note strong { color: #374151; }
</style>
<script>
    // Unlocks / hides the Join button by itself as time passes (no page refresh needed).
    (function () {
        function tick() {
            var now = Date.now();
            document.querySelectorAll('.wbj').forEach(function (box) {
                var opens = Date.parse(box.dataset.opens), ends = Date.parse(box.dataset.ends);
                var open = now >= opens && now < ends;
                var over = now >= ends;
                box.querySelector('.wbj-btn--open').style.display   = open ? 'flex'  : 'none';
                box.querySelector('.wbj-locked').style.display      = (open || over) ? 'none' : 'block';
            });
        }
        tick();
        setInterval(tick, 15000);
    })();
</script>
@endonce