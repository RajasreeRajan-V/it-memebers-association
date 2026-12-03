<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%' . trim($request->search) . '%';

                $query->where(function ($subQuery) use ($term) {
                    $subQuery->where('name', 'like', $term)
                        ->orWhere('location', 'like', $term)
                        ->orWhere('organizer_name', 'like', $term);
                });
            })
            ->when($request->filled('status'), fn ($q) =>
                $q->where('status', $request->status)
            )
            ->when($request->filled('category'), fn ($q) =>
                $q->where('category', $request->category)
            )
            ->orderByDesc('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', [
            'events' => $events,
            'audiences' => Event::AUDIENCES,
            'categories' => Event::CATEGORIES,
            'statuses' => Event::STATUSES,
        ]);
    }

    public function create()
    {
        return view('admin.events.create', $this->formOptions());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('banner')) {
            $data['banner'] = \App\Services\ImageOptimizer::storeOptimized(
                $request->file('banner'),
                'events/banners',
                'public'
            );
        }

        Event::create($data);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event created successfully.');
    }

    public function show(Event $event)
    {
        return view('admin.events.show', array_merge(
            ['event' => $event],
            $this->formOptions()
        ));
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', array_merge(
            ['event' => $event],
            $this->formOptions()
        ));
    }

    public function update(Request $request, Event $event)
    {
        $data = $this->validated($request, true);

        if ($request->hasFile('banner')) {
            if ($event->banner) {
                \App\Services\ImageOptimizer::deletePublicFile($event->banner);
            }

            $data['banner'] = \App\Services\ImageOptimizer::storeOptimized(
                $request->file('banner'),
                'events/banners',
                'public'
            );
        }

        $event->update($data);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        if ($event->banner) {
            \App\Services\ImageOptimizer::deletePublicFile($event->banner);
        }

        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event deleted successfully.');
    }

    private function formOptions(): array
    {
        return [
            'audiences' => Event::AUDIENCES,
            'categories' => Event::CATEGORIES,
            'formats' => Event::FORMATS,
            'statuses' => Event::STATUSES,
            'organizerTypes' => Event::ORGANIZER_TYPES,
        ];
    }

    private function validated(Request $request, bool $isUpdate = false): array
    {
        // Default for the public/members setting if the form did not send it.
        if (!$request->filled('event_visibility')) {
            $request->merge(['event_visibility' => 'members']);
        }

        $data = $request->validate([
            'banner' => [
                $isUpdate ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'name' => ['required', 'string', 'max:255'],

            'category' => [
                'required',
                Rule::in(array_keys(Event::CATEGORIES)),
            ],

            'short_description' => ['required', 'string', 'max:500'],

            'description' => ['nullable', 'string', 'max:10000'],

            'format' => [
                'required',
                Rule::in(array_keys(Event::FORMATS)),
            ],

            'location' => ['nullable', 'string', 'max:255'],

            'venue_address' => ['nullable', 'string', 'max:1000'],

            'online_platform' => ['nullable', 'string', 'max:100'],

            'meeting_link' => ['nullable', 'url', 'max:2048'],

            'start_date' => ['required', 'date'],

            'end_date' => ['required', 'date', 'after_or_equal:start_date'],

            'start_time' => ['required', 'date_format:H:i'],

            'end_time' => ['required', 'date_format:H:i'],

            'registration_deadline' => [
                'nullable',
                'date',
                'before_or_equal:start_date',
            ],

            'registration_type' => [
                'required',
                Rule::in(['free', 'paid']),
            ],

            'fee' => [
                'required_if:registration_type,paid',
                'nullable',
                'numeric',
                'min:0',
                'max:99999999.99',
            ],

            'max_participants' => [
                'nullable',
                'integer',
                'min:1',
                'max:1000000',
            ],

            // Any combination of audiences (for example, all except Employees).
            'visibility' => ['required', 'array', 'min:1'],

            'visibility.*' => [
                'string',
                Rule::in(array_keys(Event::AUDIENCES)),
            ],

            'event_visibility' => [
                'required',
                Rule::in(['public', 'members']),
            ],

            'organizer_type' => [
                'required',
                Rule::in(array_keys(Event::ORGANIZER_TYPES)),
            ],

            'organizer_name' => ['required', 'string', 'max:255'],

            'organizer_email' => ['nullable', 'email', 'max:255'],

            'speakers' => ['nullable', 'string', 'max:5000'],

            'certificate_available' => [
                'required',
                Rule::in(['0', '1', 0, 1, 'yes', 'no']),
            ],

            'status' => [
                'required',
                Rule::in(array_keys(Event::STATUSES)),
            ],
        ], [
            'banner.required' => 'Please upload an event banner image.',
            'visibility.required' => 'Select at least one audience for this event.',
            'event_visibility.required' => 'Choose whether the event is public or members only.',
            'end_date.after_or_equal' => 'End date must be on or after the start date.',
            'registration_deadline.before_or_equal' => 'Registration deadline must be on or before the event start date.',
            'meeting_link.url' => 'Enter a valid online meeting URL, including https://.',
        ]);

        if (
            in_array($data['format'], ['offline', 'hybrid'], true)
            && empty(trim($data['location'] ?? ''))
        ) {
            throw ValidationException::withMessages([
                'location' => 'Enter the venue or location for offline and hybrid events.',
            ]);
        }

        if (
            in_array($data['format'], ['online', 'hybrid'], true)
            && empty(trim($data['online_platform'] ?? ''))
        ) {
            throw ValidationException::withMessages([
                'online_platform' => 'Select or enter an online platform for online and hybrid events.',
            ]);
        }

        if (
            $data['start_date'] === $data['end_date']
            && $data['end_time'] <= $data['start_time']
        ) {
            throw ValidationException::withMessages([
                'end_time' => 'End time must be after start time for a single-day event.',
            ]);
        }

        // Save exactly the audiences that were ticked.
        $data['visibility'] = array_values(array_unique($data['visibility']));

        $data['fee'] = $data['registration_type'] === 'paid'
            ? (float) ($data['fee'] ?? 0)
            : 0;

        $data['certificate_available'] = in_array(
            (string) $data['certificate_available'],
            ['1', 'yes'],
            true
        );

        if ($data['format'] === 'online') {
            $data['location'] = 'Online Event';
            $data['venue_address'] = null;
        }

        if ($data['format'] === 'offline') {
            $data['online_platform'] = null;
            $data['meeting_link'] = null;
        }

        unset($data['banner']);

        return $data;
    }
}