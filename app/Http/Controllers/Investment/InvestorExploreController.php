<?php

namespace App\Http\Controllers\Investment;

use App\Http\Controllers\Controller;
use App\Models\InvestmentDocumentRequest;
use App\Models\InvestmentInterest;
use App\Models\InvestmentMeeting;
use App\Models\InvestmentOpportunity;
use App\Models\InvestmentSave;
use App\Models\InvestorProfile;
use App\Services\InvestmentMatcher;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class InvestorExploreController extends Controller
{
    public function __construct(private InvestmentMatcher $matcher)
    {
    }

    public function index(Request $request)
    {
        $profile = InvestorProfile::where('user_id', Auth::id())->first();

        $q = InvestmentOpportunity::approved()->with('startupProfile:id,startup_name,industry');

        if ($type = $request->query('type')) {
            if (array_key_exists($type, config('investment.owner_roles'))) {
                $q->where('owner_role', $type);
            }
        }
        if ($industry = $request->query('industry')) {
            $q->where('industry', $industry);
        }
        if ($stage = $request->query('stage')) {
            $q->where('stage', $stage);
        }
        if ($search = trim((string) $request->query('q'))) {
            $q->where(function ($w) use ($search) {
                $like = '%' . $search . '%';
                $w->where('title', 'like', $like)
                    ->orWhere('summary', 'like', $like)
                    ->orWhere('industry', 'like', $like)
                    ->orWhereHas('startupProfile', fn ($s) => $s->where('startup_name', 'like', $like));
            });
        }

        $items = $q->orderByDesc('published_at')->get();

        foreach ($items as $o) {
            $o->match = $this->matcher->score($o, $profile);
        }

        $sort = $request->query('sort', $profile ? 'match' : 'latest');
        if ($sort === 'match' && $profile) {
            $items = $items->sortByDesc(fn ($o) => $o->match['score'] ?? 0)->values();
        } elseif ($sort === 'amount_low') {
            $items = $items->sortBy('funding_amount')->values();
        } elseif ($sort === 'amount_high') {
            $items = $items->sortByDesc('funding_amount')->values();
        }

        $page = max(1, (int) $request->query('page', 1));
        $perPage = 6;
        $paginator = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $savedIds = InvestmentSave::where('investor_id', Auth::id())->pluck('opportunity_id')->all();

        return view('investment.investor.explore', [
            'opportunities' => $paginator,
            'profile'       => $profile,
            'savedIds'      => $savedIds,
            'sort'          => $sort,
            'headerRole'    => 'investor',
        ]);
    }

    public function show(InvestmentOpportunity $opportunity)
    {
        abort_unless($opportunity->status === 'approved', 404);

        $opportunity->load('startupProfile:id,startup_name,industry,website,location,logo');

        $profile = InvestorProfile::where('user_id', Auth::id())->first();
        $match = $this->matcher->score($opportunity, $profile);

        $interest = InvestmentInterest::where('opportunity_id', $opportunity->id)
            ->where('investor_id', Auth::id())->first();
        $docRequests = InvestmentDocumentRequest::where('opportunity_id', $opportunity->id)
            ->where('investor_id', Auth::id())->get()->keyBy('document_type');
        $meetings = InvestmentMeeting::where('opportunity_id', $opportunity->id)
            ->where('investor_id', Auth::id())->latest()->get();
        $saved = InvestmentSave::where('opportunity_id', $opportunity->id)
            ->where('investor_id', Auth::id())->exists();

        return view('investment.investor.show', [
            'opportunity' => $opportunity,
            'match'       => $match,
            'interest'    => $interest,
            'docRequests' => $docRequests,
            'meetings'    => $meetings,
            'saved'       => $saved,
            'headerRole'  => 'investor',
        ]);
    }

    public function toggleSave(InvestmentOpportunity $opportunity)
    {
        abort_unless($opportunity->status === 'approved', 404);

        $existing = InvestmentSave::where('opportunity_id', $opportunity->id)
            ->where('investor_id', Auth::id())->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Removed from saved opportunities.');
        }

        InvestmentSave::create(['opportunity_id' => $opportunity->id, 'investor_id' => Auth::id()]);

        return back()->with('success', 'Saved to your list.');
    }

    public function expressInterest(Request $request, InvestmentOpportunity $opportunity)
    {
        abort_unless($opportunity->status === 'approved', 404);

        $data = $request->validate(['message' => ['nullable', 'string', 'max:1000']]);

        $interest = InvestmentInterest::firstOrCreate(
            ['opportunity_id' => $opportunity->id, 'investor_id' => Auth::id()],
            ['message' => $data['message'] ?? null, 'status' => 'interested']
        );

        return back()->with(
            $interest->wasRecentlyCreated ? 'success' : 'error',
            $interest->wasRecentlyCreated
                ? 'Your interest has been sent to the project owner.'
                : 'You have already expressed interest in this opportunity.'
        );
    }

    public function requestDocument(Request $request, InvestmentOpportunity $opportunity)
    {
        abort_unless($opportunity->status === 'approved', 404);

        $data = $request->validate([
            'document_type' => ['required', Rule::in(array_keys(InvestmentDocumentRequest::TYPES))],
            'message'       => ['nullable', 'string', 'max:1000'],
        ]);

        $req = InvestmentDocumentRequest::firstOrCreate(
            [
                'opportunity_id' => $opportunity->id,
                'investor_id'    => Auth::id(),
                'document_type'  => $data['document_type'],
            ],
            ['message' => $data['message'] ?? null, 'status' => 'pending']
        );

        return back()->with(
            $req->wasRecentlyCreated ? 'success' : 'error',
            $req->wasRecentlyCreated
                ? 'Request sent to the project owner.'
                : 'You have already made this request.'
        );
    }

    public function requestMeeting(Request $request, InvestmentOpportunity $opportunity)
    {
        abort_unless($opportunity->status === 'approved', 404);

        $hasInterest = InvestmentInterest::where('opportunity_id', $opportunity->id)
            ->where('investor_id', Auth::id())
            ->where('status', '!=', 'declined')
            ->exists();

        if (! $hasInterest) {
            return back()->with('error', 'Please express interest first (and have it not declined) before requesting a meeting.');
        }

        $data = $request->validate([
            'proposed_at' => ['required', 'date', 'after:now'],
            'mode'        => ['required', Rule::in(['online', 'in_person'])],
            'note'        => ['nullable', 'string', 'max:1000'],
        ]);

        InvestmentMeeting::create($data + [
            'opportunity_id' => $opportunity->id,
            'investor_id'    => Auth::id(),
            'status'         => 'requested',
        ]);

        return back()->with('success', 'Meeting request sent.');
    }
}
