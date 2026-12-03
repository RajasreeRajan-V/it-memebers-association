<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class PortalEventController extends Controller
{
    private const LAYOUTS = [
        'employee'   => 'layouts.employee',
        'employer'   => 'layouts.employer',
        'student'    => 'layouts.student',
        'freelancer' => 'layouts.freelancer',
        'mentor'     => 'layouts.mentor',
        'investor'   => 'layouts.investor',
        'website'    => 'layouts.guest',
    ];

    public function index(Request $request)
    {
        // Audience is configured in the event route.
        $audience = $request->route('audience');

        if (
            !$audience ||
            !array_key_exists($audience, Event::AUDIENCES)
        ) {
            abort(404);
        }

        $tab = $request->query('tab') === 'past'
            ? 'past'
            : 'upcoming';

        $today = now()->toDateString();

        $category = $request->query(
            'category',
            $request->query('type')
        );

        $dateFilter = $request->query('date');

        $query = Event::visibleTo($audience);

        /*
         * Search by event name, category, short description,
         * description, and location.
         */
        if ($request->filled('q')) {
            $search = trim($request->query('q'));

            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        /*
         * Filter by the new category field.
         */
        if (
            $category &&
            array_key_exists($category, Event::CATEGORIES)
        ) {
            $query->where('category', $category);
        }

        /*
         * Upcoming events include events ending today or later.
         * Past events are events that ended before today.
         */
        if ($tab === 'past') {
            $query->whereDate('end_date', '<', $today)
                ->orderByDesc('start_date')
                ->orderByDesc('start_time');
        } else {
            $query->whereDate('end_date', '>=', $today)
                ->orderBy('start_date')
                ->orderBy('start_time');
        }

        /*
         * Date filters apply to the event start date.
         */
        if ($dateFilter === 'today') {
            $query->whereDate('start_date', $today);
        } elseif ($dateFilter === 'week') {
            $startOfWeek = now()->startOfWeek()->toDateString();
            $endOfWeek = now()->endOfWeek()->toDateString();

            $query->whereDate('start_date', '>=', $startOfWeek)
                ->whereDate('start_date', '<=', $endOfWeek);
        } elseif ($dateFilter === 'month') {
            $query->whereYear('start_date', now()->year)
                ->whereMonth('start_date', now()->month);
        }

        $events = $query
            ->paginate(2)
            ->withQueryString();

        return view('events.portal', [
            'events'     => $events,
            'tab'        => $tab,
            'audience'   => $audience,
            'layout'     => self::LAYOUTS[$audience],
            'categories' => Event::CATEGORIES,
        ]);
    }
}
