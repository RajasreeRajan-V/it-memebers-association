<?php

namespace App\Http\Controllers\Investment;

use App\Http\Controllers\Controller;
use App\Models\EmployeeNotification;
use Illuminate\Http\Request;

class InvestorNotificationController extends Controller
{
    /** Notification centre with category + read filters. */
    public function index(Request $request)
    {
        $category = $request->query('category');
        $status   = $request->query('status'); // unread | read | null

        $query = EmployeeNotification::where('user_id', auth()->id())->latest();

        if ($category) {
            $query->where('category', $category);
        }
        if ($status === 'unread') {
            $query->whereNull('read_at');
        } elseif ($status === 'read') {
            $query->whereNotNull('read_at');
        }

        $categories = [
            'opportunities' => 'New opportunities',
            'interests'     => 'Interest',
            'documents'     => 'Documents',
            'meetings'      => 'Meetings',
        ];

        return view('investment.investor.notifications', [
            'notifications' => $query->paginate(10)->withQueryString(),
            'categories'    => $categories,
            'category'      => $category,
            'status'        => $status,
            'unreadCount'   => EmployeeNotification::where('user_id', auth()->id())->whereNull('read_at')->count(),
            'headerRole'    => 'investor',
        ]);
    }

    /** Mark one as read, then go to its link. */
    public function open(EmployeeNotification $notification)
    {
        abort_unless($notification->user_id === auth()->id(), 403);

        if (!$notification->read_at) {
            $notification->update(['read_at' => now()]);
        }

        $raw = trim((string) ($notification->url ?? ''));
        $raw = preg_replace('#^/it-memebers-association(?:/public)?#i', '', $raw);
        $raw = preg_replace('#^/investor/investor/#i', '/investor/', $raw);

        if ($raw !== '') {
            try {
                app('router')->getRoutes()->match(\Illuminate\Http\Request::create($raw, 'GET'));
                return redirect($raw);
            } catch (\Throwable $e) {
                // Fall back to notifications index if stored URL no longer resolves
            }
        }

        return redirect()->route('investor.notifications.index');
    }

    public function markRead(EmployeeNotification $notification)
    {
        abort_unless($notification->user_id === auth()->id(), 403);
        $notification->update(['read_at' => $notification->read_at ?? now()]);

        return back();
    }

    public function markAllRead()
    {
        EmployeeNotification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    /** Lightweight JSON for live bell refresh. */
    public function count()
    {
        return response()->json([
            'count' => EmployeeNotification::where('user_id', auth()->id())->whereNull('read_at')->count(),
        ]);
    }
}
