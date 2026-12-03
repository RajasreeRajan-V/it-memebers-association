<?php

namespace App\Http\Controllers\Investment;

use App\Http\Controllers\Controller;
use App\Models\InvestmentDocumentRequest;
use App\Models\InvestmentInterest;
use App\Models\InvestmentMeeting;
use App\Models\InvestmentSave;
use App\Models\InvestorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class InvestorHubController extends Controller
{
    private function render(string $tab, $items)
    {
        return view('investment.investor.hub', [
            'tab'        => $tab,
            'items'      => $items,
            'headerRole' => 'investor',
        ]);
    }

    public function saved()
    {
        $items = InvestmentSave::where('investor_id', Auth::id())
            ->with('opportunity.startupProfile:id,startup_name')
            ->latest()->get()
            ->filter(fn ($s) => $s->opportunity && $s->opportunity->status === 'approved');

        return $this->render('saved', $items);
    }

    public function interests()
    {
        $items = InvestmentInterest::where('investor_id', Auth::id())
            ->with('opportunity.startupProfile:id,startup_name')->latest()->get();

        return $this->render('interests', $items);
    }

    public function requests()
    {
        $items = InvestmentDocumentRequest::where('investor_id', Auth::id())
            ->with('opportunity')->latest()->get();

        return $this->render('requests', $items);
    }

    public function connections()
    {
        $items = InvestmentInterest::where('investor_id', Auth::id())
            ->where('status', 'accepted')
            ->with(['opportunity.owner:id,name,email', 'opportunity.startupProfile:id,startup_name,startup_email,startup_phone'])
            ->latest()->get();

        return $this->render('connections', $items);
    }

    public function meetings()
    {
        $items = InvestmentMeeting::where('investor_id', Auth::id())
            ->with('opportunity')->orderByDesc('proposed_at')->get();

        return $this->render('meetings', $items);
    }

    public function profile()
    {
        $profile = InvestorProfile::firstOrNew(['user_id' => Auth::id()]);

        return view('investment.investor.profile', ['profile' => $profile, 'headerRole' => 'investor']);
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'organization'      => ['nullable', 'string', 'max:255'],
            'bio'               => ['nullable', 'string', 'max:2000'],
            'industries'        => ['nullable', 'array'],
            'industries.*'      => [Rule::in(config('investment.industries'))],
            'stages'            => ['nullable', 'array'],
            'stages.*'          => [Rule::in(array_keys(\App\Models\InvestmentOpportunity::STAGES))],
            'business_models'   => ['nullable', 'array'],
            'business_models.*' => [Rule::in(config('investment.business_models'))],
            'min_amount'        => ['nullable', 'numeric', 'min:0'],
            'max_amount'        => ['nullable', 'numeric', 'min:0', 'gte:min_amount'],
        ]);

        $data['industries'] = $data['industries'] ?? [];
        $data['stages'] = $data['stages'] ?? [];
        $data['business_models'] = $data['business_models'] ?? [];

        InvestorProfile::updateOrCreate(['user_id' => Auth::id()], $data);

        return redirect()->route('investor.profile')->with('success', 'Investment preferences saved. Opportunities are now ranked for you.');
    }
}
