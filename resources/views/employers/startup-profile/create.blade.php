
@extends('layouts.app')

@include('employers.startup-profile._styles')

@section('content')

<style>
/* =========================================
   STARTUP PROFILE DROPDOWN UI
========================================= */

.sp-page .sp-profile-form select,
.sp-page .sp-form-field select {
    width: 100%;
    min-height: 48px;
    padding: 12px 44px 12px 15px;
    font-family: inherit;
    font-size: 14px;
    font-weight: 500;
    line-height: 1.5;
    color: #243247;
    background-color: #fff;
    border: 1px solid #d8e0eb;
    border-radius: 10px;

    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;

    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='%23647791' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 15px center;
    background-size: 17px;

    cursor: pointer;
    outline: none;

    transition:
        border-color .2s ease,
        box-shadow .2s ease,
        background-color .2s ease;
}

.sp-page .sp-profile-form select:hover,
.sp-page .sp-form-field select:hover {
    border-color: #aabbd3;
    background-color: #fcfdff;
}

.sp-page .sp-profile-form select:focus,
.sp-page .sp-form-field select:focus {
    border-color: #3376f2;
    box-shadow: 0 0 0 3px rgba(51, 118, 242, .12);
    background-color: #fff;
}

.sp-page .sp-profile-form select:required:invalid {
    color: #8491a5;
}

.sp-page .sp-profile-form select option {
    padding: 10px;
    color: #243247;
    background-color: #fff;
    font-size: 14px;
}

.sp-page .sp-profile-form select:disabled {
    background-color: #f3f6fa;
    color: #9aa6b7;
    cursor: not-allowed;
    opacity: .8;
}

.sp-page .sp-profile-form select.is-invalid {
    border-color: #dc3545;
    box-shadow: 0 0 0 3px rgba(220, 53, 69, .08);
}

@media (max-width: 576px) {
    .sp-page .sp-profile-form select,
    .sp-page .sp-form-field select {
        min-height: 46px;
        padding: 11px 40px 11px 12px;
        font-size: 16px;
        border-radius: 9px;
    }
}
</style>

<div class="sp-page">

    <div class="sp-form-wrapper">

        {{-- PAGE HEADER --}}
        <div class="sp-form-header">
            <h1>Create Startup Profile</h1>

            <p>
                Create a professional startup profile and showcase your company,
                products, opportunities and funding information.
            </p>
        </div>

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="sp-alert sp-alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="sp-alert sp-alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- MAIN LAYOUT --}}
        <div class="sp-form-layout">

            {{-- FORM --}}
            <div>
                <form
                    action="{{ route('employer.startup-profile.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="sp-profile-form"
                >
                    @csrf

                    <div class="sp-form-card">

                        <div class="sp-form-card-head">
                            <div class="sp-form-card-icon">
                                <i class="bi bi-building"></i>
                            </div>

                            <div>
                                <h2>Startup Details</h2>
                                <p>
                                    Tell investors who you are and what you're building.
                                </p>
                            </div>
                        </div>

                        {{-- ALL STARTUP FIELDS --}}
                        @include('employers.startup-profile._form')

                    </div>

                    {{-- ACTIONS --}}
                    <div class="sp-form-actions">
                        <a
                            href="{{ route('employer.startup-profile.index') }}"
                            class="sp-cancel"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="sp-submit-btn"
                        >
                            <i class="bi bi-send"></i>
                            Submit Profile
                        </button>
                    </div>

                </form>
            </div>

            {{-- SIDEBAR --}}
            <aside class="sp-sidebar">

                <div class="sp-side-card">

                    <div class="sp-side-card-head">
                        <div class="sp-side-card-head-icon">
                            <i class="bi bi-lightbulb"></i>
                        </div>

                        <h3>Profile Tips</h3>
                    </div>

                    <ul class="sp-tips-list">
                        <li>
                            <i class="bi bi-check2-circle"></i>
                            <span>
                                Use a clear and recognisable startup name.
                            </span>
                        </li>

                        <li>
                            <i class="bi bi-check2-circle"></i>
                            <span>
                                Add a concise tagline and short description.
                            </span>
                        </li>

                        <li>
                            <i class="bi bi-check2-circle"></i>
                            <span>
                                Explain your products, services and technologies clearly.
                            </span>
                        </li>

                        <li>
                            <i class="bi bi-check2-circle"></i>
                            <span>
                                Select the people and opportunities your startup is looking for.
                            </span>
                        </li>

                        <li>
                            <i class="bi bi-check2-circle"></i>
                            <span>
                                Keep your startup contact and funding information accurate.
                            </span>
                        </li>
                    </ul>

                </div>

                <div class="sp-side-notice">
                    <i class="bi bi-info-circle"></i>

                    <div>
                        <strong>Before publishing</strong>

                        <span>
                            Your startup profile will be reviewed by an admin before it appears publicly.
                        </span>
                    </div>
                </div>

            </aside>

        </div>

    </div>

</div>

@include('employers.startup-profile._scripts')

@endsection
