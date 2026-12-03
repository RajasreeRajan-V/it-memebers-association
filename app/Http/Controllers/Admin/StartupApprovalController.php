<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\StartupProfileApproved;
use App\Mail\StartupProfileRejected;
use App\Models\StartupProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class StartupApprovalController extends Controller
{
    public function index()
    {
        $startups = StartupProfile::with('employer')
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->latest()
            ->paginate(15);

        return view('admin.startups.index', compact('startups'));
    }

    public function approve(StartupProfile $startup)
    {
        // Approve AND publish at the same time.
        $startup->update([
            'status'           => 'approved',
            'is_published'     => true,
            'rejection_reason' => null,
        ]);

        $mailSent = $this->notify($startup, new StartupProfileApproved($startup));

        return back()->with(
            'success',
            $mailSent
                ? 'Startup profile approved and published.'
                : 'Startup profile approved and published, but the email could not be delivered.'
        );
    }

    public function reject(Request $request, StartupProfile $startup)
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        // Rejected profiles must never stay live.
        $startup->update([
            'status'           => 'rejected',
            'is_published'     => false,
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        $mailSent = $this->notify($startup, new StartupProfileRejected($startup));

        return back()->with(
            'success',
            $mailSent
                ? 'Startup profile rejected.'
                : 'Startup profile rejected, but the email could not be delivered.'
        );
    }

    /**
     * Send an email to the startup without ever breaking the admin action.
     * Returns true only if the mail was sent.
     */
    private function notify(StartupProfile $startup, $mailable): bool
    {
        // The employer form only saves startup_email; contact_email is a fallback.
        $email = $startup->startup_email ?: ($startup->contact_email ?? null);

        if (!$email) {
            return false;
        }

        try {
            Mail::to($email)->send($mailable);

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}