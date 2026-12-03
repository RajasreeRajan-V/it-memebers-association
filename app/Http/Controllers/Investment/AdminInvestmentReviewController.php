<?php

namespace App\Http\Controllers\Investment;

use App\Http\Controllers\Controller;
use App\Models\InvestmentOpportunity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Tech Leaders Network review step: check eligibility, then publish or reject. */
class AdminInvestmentReviewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        abort_unless(array_key_exists($status, InvestmentOpportunity::STATUS_LABELS), 404);

        $opportunities = InvestmentOpportunity::where('status', $status)
            ->with(['owner:id,name,email', 'startupProfile:id,startup_name'])
            ->latest('submitted_at')
            ->paginate(5)->withQueryString();

        $counts = InvestmentOpportunity::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');

        return view('investment.admin.index', [
            'opportunities' => $opportunities,
            'status'        => $status,
            'counts'        => $counts,
            'headerRole'    => 'admin',
        ]);
    }

    public function approve(InvestmentOpportunity $opportunity)
    {
        if ($opportunity->status !== 'pending') {
            return back()->with('error', 'Only pending projects can be approved.');
        }

        $opportunity->update([
            'status'           => 'approved',
            'rejection_reason' => null,
            'reviewed_by'      => Auth::id(),
            'reviewed_at'      => now(),
            'published_at'     => now(),
        ]);

        return back()->with('success', '"' . $opportunity->title . '" approved and published to investors.');
    }

    public function reject(Request $request, InvestmentOpportunity $opportunity)
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:1000']]);

        if (! in_array($opportunity->status, ['pending', 'approved'], true)) {
            return back()->with('error', 'This project cannot be rejected in its current state.');
        }

        $opportunity->update([
            'status'           => 'rejected',
            'rejection_reason' => $data['rejection_reason'],
            'reviewed_by'      => Auth::id(),
            'reviewed_at'      => now(),
            'published_at'     => null,
        ]);

        return back()->with('success', 'Project rejected and the owner can see your reason.');
    }
}
