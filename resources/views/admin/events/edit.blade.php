@extends('admin.layout.app')

@section('title', 'Edit Event')

@section('content')
<div class="ev-page">
    <div class="ev-page-head">
        <div>
            <div class="ev-eyebrow">TECH LEADERS NETWORK / ADMIN</div>
            <h2>Edit Event</h2>
            <p>Update the event details, registration settings, or visibility.</p>
        </div>
        <a href="{{ route('admin.events.index') }}" class="ev-btn ev-btn-light">← Back to Events</a>
    </div>

    <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.events._form', ['submitLabel' => 'Update Event'])
    </form>
</div>
@endsection
