<?php

namespace App\Http\Controllers\Investment;

use App\Http\Controllers\Controller;
use App\Models\InvestmentInterest;
use App\Models\InvestmentPitch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/** Investor side: requests that project owners sent to this investor. */
class InvestorPitchController extends Controller
{
    public function index()
    {
        $pitches = InvestmentPitch::where('investor_id', Auth::id())
            ->with(['opportunity.startupProfile:id,startup_name', 'owner:id,name'])
            ->latest()->get();

        return view('investment.investor.pitches', [
            'pitches'    => $pitches,
            'headerRole' => 'investor',
        ]);
    }

    public function respond(Request $request, InvestmentPitch $pitch)
    {
        abort_unless((int) $pitch->investor_id === (int) Auth::id(), 403);

        if ($pitch->status !== 'pending') {
            return back()->with('error', 'You already responded to this request.');
        }

        $data = $request->validate([
            'decision'          => ['required', Rule::in(['accept', 'decline'])],
            'investor_response' => ['nullable', 'string', 'max:1000'],
        ]);

        $accept = $data['decision'] === 'accept';

        if ($accept && optional($pitch->opportunity)->status !== 'approved') {
            return back()->with('error', 'This project is no longer open for investment.');
        }

        $pitch->update([
            'status'            => $accept ? 'accepted' : 'declined',
            'investor_response' => $data['investor_response'] ?? null,
            'responded_at'      => now(),
        ]);

        // Accepting = the introduction is approved on both sides, so the owner's
        // contact details appear under Investor > Connections.
        if ($accept) {
            InvestmentInterest::updateOrCreate(
                ['opportunity_id' => $pitch->opportunity_id, 'investor_id' => Auth::id()],
                ['status' => 'accepted', 'responded_at' => now()]
            );
        }

        return back()->with('success', $accept
            ? 'Accepted. The owner is now in your Connections.'
            : 'Request declined.');
    }
}
