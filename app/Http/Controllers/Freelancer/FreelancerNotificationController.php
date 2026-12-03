<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\FreelancerNotification;
use Illuminate\Support\Facades\Auth;

class FreelancerNotificationController extends Controller
{
    public function index()
    {
        $notifications = FreelancerNotification::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('freelancer.notifications', compact('notifications'));
    }

    public function read(FreelancerNotification $notification)
    {
        abort_unless($notification->user_id === Auth::id(), 403);

        $notification->update(['read_at' => now()]);

        return redirect($notification->url ?: route('freelancer.notifications.index'));
    }

    public function readAll()
    {
        FreelancerNotification::where('user_id', Auth::id())->unread()->update(['read_at' => now()]);

        return back();
    }
    public function markRead(FreelancerNotification $notification)
{
    abort_unless($notification->user_id === Auth::id(), 403);

    $notification->update(['read_at' => now()]);

    return back();
}

public function destroy(FreelancerNotification $notification)
{
    abort_unless($notification->user_id === Auth::id(), 403);

    $notification->delete();

    return back();
}
}