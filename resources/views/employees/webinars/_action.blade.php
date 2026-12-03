@php
    // 'completed' only when the mentor marked this employee as attended
    $status = $myRegistrations[$event->id] ?? null;
    $isPast = \Illuminate\Support\Carbon::parse($event->scheduled_date)->lt(\Illuminate\Support\Carbon::today());
@endphp

@if($status === null && !$isPast && !$event->hasAvailableSeats())
    <span class="status-badge status-pending" style="background:#fef2f2;color:#b91c1c;border-color:#ef4444;">🚫 Seats Full</span>
@elseif($status === null)
    <form method="POST" action="{{ route('employee.webinars.register', $event) }}">
        @csrf
        <button type="submit" class="btn btn-primary" style="padding:7px 18px;font-size:0.8rem;">Register</button>
    </form>
@elseif($status === 'completed')
    <a href="{{ route('employee.webinars.show', $event) }}" class="status-badge status-completed">✓ Completed</a>
@elseif($status === 'pending')
    <a href="{{ route('employee.webinars.show', $event) }}" class="status-badge status-pending">⏳ Waitlisted</a>
@elseif($isPast)
    <a href="{{ route('employee.webinars.show', $event) }}" class="status-badge status-pending">⏳ Attendance pending</a>
@else
    <a href="{{ route('employee.webinars.show', $event) }}" class="status-badge status-registered">✓ Registered</a>
@endif