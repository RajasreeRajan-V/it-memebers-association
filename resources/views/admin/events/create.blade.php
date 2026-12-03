@extends('admin.layout.app')

@section('title', 'Create Event')

@section('content')
<div class="ev-page">
    <div class="ev-page-head">
        <div>
            <div class="ev-eyebrow">TECH LEADERS NETWORK / ADMIN</div>
            <h2>Create New Event</h2>
            <p>Create an event and choose which members can view and register.</p>
        </div>
        <a href="{{ route('admin.events.index') }}" class="ev-btn ev-btn-light">← Back to Events</a>
    </div>

    <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.events._form', ['submitLabel' => 'Create Event'])
    </form>
</div>
@endsection
