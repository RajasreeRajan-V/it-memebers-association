@extends('layouts.app')

@section('content')
@php $editing = $service->exists; @endphp

<div class="tln-form-page">
    <x-form.page-header
        :title="$editing ? 'Edit Service' : 'Post a New Service'"
        :subtitle="$editing ? 'Update the details of your existing service offering.' : 'Fill out the details below to publish your service to the network.'"
        :back-url="route('freelancer.services.index')"
        back-label="Back to Services"
    />

    <form
        method="POST"
        enctype="multipart/form-data"
        action="{{ $editing ? route('freelancer.services.update', $service) : route('freelancer.services.store') }}"
    >
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <x-form.section title="Service Details" description="Describe what you offer, pricing in INR, and delivery timeline.">
            <x-form.input
                name="title"
                label="Service Title"
                :value="$service->title"
                placeholder="e.g. Custom Laravel Web Application"
                required
                full
            />

            <x-form.select
                name="category"
                label="Category"
                :options="\App\Models\FreelancerService::CATEGORIES"
                :value="$service->category"
                placeholder="Select a category"
                required
            />

            <x-form.input
                name="skills"
                label="Skills"
                :value="$service->skills"
                placeholder="e.g. Laravel, Tailwind CSS, MySQL"
            />

            <x-form.textarea
                name="description"
                label="Description"
                :value="$service->description"
                rows="4"
                placeholder="Describe what you offer, your process, and what the client will receive..."
                required
            />

            <x-form.input
                name="price"
                label="Price (INR)"
                :value="$service->price"
                placeholder="500.00"
                required
            />

            <x-form.input
                name="delivery_days"
                label="Delivery (Days)"
                type="number"
                min="1"
                :value="$service->delivery_days"
                placeholder="3"
                required
            />

            <x-form.input
                name="revision_policy"
                label="Revision Policy & Terms"
                :value="$service->revision_policy"
                placeholder="e.g. 2 free revisions included"
                required
                full
            />

            <x-form.input
                name="portfolio_url"
                label="Portfolio Link (Optional)"
                type="url"
                :value="$service->portfolio_url"
                placeholder="https://yourportfolio.com/project"
                full
            />

            <x-form.file
                name="portfolio_image"
                label="Sample Image"
                accept="image/*"
                hint="PNG, JPG, GIF up to 2MB"
                full
            />
        </x-form.section>

        <x-form.actions
            :cancel-url="route('freelancer.services.index')"
            :submit-label="$editing ? 'Update Service' : 'Submit for Review'"
            :loading-label="$editing ? 'Updating...' : 'Submitting...'"
        />
    </form>
</div>
@endsection
