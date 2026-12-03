@extends('layouts.app')
@section('title', 'Edit Training')

@section('content')
<div class="training-page">
    <div class="training-container">

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Training</h4>
            <div class="d-flex align-items-center gap-2">
                @if ($training->exists)
                    <a href="{{ route('mentor.trainings.manage', $training) }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-people"></i> Manage learners
                    </a>
                @endif
                @include('partials.status-badge', ['status' => $training->status])
            </div>
        </div>

        @if ($training->status === \App\Models\Training::STATUS_REJECTED && $training->rejection_reason)
            <div class="alert alert-danger">
                <strong>Admin feedback:</strong> {{ $training->rejection_reason }}
            </div>
        @endif

        <form action="{{ route('mentor.trainings.update', $training) }}" method="POST"
              enctype="multipart/form-data" id="training-form">
            @include('mentor.trainings._form', ['training' => $training])
        </form>

    </div>
</div>
@endsection