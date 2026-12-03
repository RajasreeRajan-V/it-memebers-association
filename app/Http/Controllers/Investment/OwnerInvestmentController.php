<?php

namespace App\Http\Controllers\Investment;

use App\Http\Controllers\Controller;
use App\Models\InvestmentDocumentRequest;
use App\Models\InvestmentInterest;
use App\Models\InvestmentMeeting;
use App\Models\InvestmentOpportunity;
use App\Models\StartupProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * One controller shared by the Student, Employee, Employer and Freelancer portals.
 * The portal role is injected by EnsureInvestmentRole middleware.
 */
class OwnerInvestmentController extends Controller
{
    protected function role(Request $request): string
    {
        return $request->attributes->get('investment_role');
    }

    protected function own(Request $request, InvestmentOpportunity $opportunity): void
    {
        abort_unless(
            (int) $opportunity->owner_id === (int) Auth::id()
                && $opportunity->owner_role === $this->role($request),
            403,
            'You do not have access to this investment project.'
        );
    }

    protected function viewData(Request $request, array $extra = []): array
    {
        $role = $this->role($request);

        return array_merge([
            'role'    => $role,
            'cfg'     => config("investment.owner_roles.$role"),
            'headerRole' => $role,
        ], $extra);
    }

    /* ------------------------------------------------------------------ */

    public function index(Request $request)
    {
        $role = $this->role($request);

        $base = InvestmentOpportunity::where('owner_id', Auth::id())
            ->where('owner_role', $role);

        // Sidebar totals cover the WHOLE list, not just the current page.
        $statusCounts = (clone $base)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $ownIds = (clone $base)->select('id');

        $stats = [
            'total'     => (int) $statusCounts->sum(),
            'interests' => InvestmentInterest::whereIn('opportunity_id', $ownIds)->count(),
            'meetings'  => InvestmentMeeting::whereIn('opportunity_id', $ownIds)->count(),
        ];

        $statusFilters = $statusCounts->map(function ($count, $status) {
            $m = new InvestmentOpportunity();
            $m->status = $status;

            return [
                'key'   => $status,
                'label' => $m->status_label ?: \Illuminate\Support\Str::headline($status),
                'count' => (int) $count,
            ];
        })->values();

        $activeStatus = $request->query('status');
        if (! $activeStatus || ! $statusCounts->has($activeStatus)) {
            $activeStatus = null;
        }

        $opportunities = (clone $base)
            ->when($activeStatus, fn ($q) => $q->where('status', $activeStatus))
            ->withCount(['interests', 'documentRequests', 'meetings'])
            ->with('startupProfile:id,startup_name')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('investment.owner.index', $this->viewData(
            $request,
            compact('opportunities', 'stats', 'statusFilters', 'activeStatus')
        ));
    }

    public function create(Request $request)
    {
        return view('investment.owner.form', $this->viewData($request, [
            'opportunity' => new InvestmentOpportunity(),
            'startups'    => $this->startupsFor($request),
        ]));
    }

    public function store(Request $request)
    {
        $role = $this->role($request);
        $data = $request->validate($this->rules($request, $role));

        $data = $this->prepare($request, $data, null);
        $data['owner_id'] = Auth::id();
        $data['owner_role'] = $role;
        $data['ownership_confirmed'] = true;

        if ($request->input('action') === 'submit') {
            $data['status'] = 'pending';
            $data['submitted_at'] = now();
        } else {
            $data['status'] = 'draft';
        }

        $opportunity = InvestmentOpportunity::create($data);

        return redirect()
            ->route("$role.investments.show", $opportunity)
            ->with('success', $data['status'] === 'pending'
                ? 'Submitted! The Tech Leaders Network team will review your project before it is shown to investors.'
                : 'Draft saved. Submit it for review when you are ready.');
    }

    public function show(Request $request, InvestmentOpportunity $opportunity)
    {
        $this->own($request, $opportunity);

        $opportunity->load([
            'startupProfile:id,startup_name',
            'interests.investor:id,name,email',
            'interests.investorProfile',
            'documentRequests.investor:id,name',
            'meetings.investor:id,name',
        ]);

        return view('investment.owner.show', $this->viewData($request, compact('opportunity')));
    }

    public function edit(Request $request, InvestmentOpportunity $opportunity)
    {
        $this->own($request, $opportunity);
        abort_if($opportunity->status === 'closed', 403, 'Closed projects cannot be edited.');

        return view('investment.owner.form', $this->viewData($request, [
            'opportunity' => $opportunity,
            'startups'    => $this->startupsFor($request),
        ]));
    }

    public function update(Request $request, InvestmentOpportunity $opportunity)
    {
        $this->own($request, $opportunity);
        abort_if($opportunity->status === 'closed', 403, 'Closed projects cannot be edited.');

        $role = $this->role($request);
        $data = $request->validate($this->rules($request, $role));
        $data = $this->prepare($request, $data, $opportunity);
        $data['ownership_confirmed'] = true;

        // Any edit to a pending/approved listing sends it back for re-review.
        if ($request->input('action') === 'submit' || in_array($opportunity->status, ['pending', 'approved'], true)) {
            $data['status'] = 'pending';
            $data['submitted_at'] = now();
            $data['published_at'] = null;
            $data['rejection_reason'] = null;
        } else {
            $data['status'] = 'draft';
            $data['rejection_reason'] = null;
        }

        $opportunity->update($data);

        return redirect()
            ->route("$role.investments.show", $opportunity)
            ->with('success', $data['status'] === 'pending'
                ? 'Saved and sent for review. It will be visible to investors once approved.'
                : 'Draft saved.');
    }

    public function submit(Request $request, InvestmentOpportunity $opportunity)
    {
        $this->own($request, $opportunity);

        if (! in_array($opportunity->status, ['draft', 'rejected'], true)) {
            return back()->with('error', 'Only drafts or rejected projects can be submitted.');
        }

        $opportunity->update([
            'status'           => 'pending',
            'submitted_at'     => now(),
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'Submitted for review.');
    }

    public function close(Request $request, InvestmentOpportunity $opportunity)
    {
        $this->own($request, $opportunity);

        $opportunity->update(['status' => 'closed', 'published_at' => null]);

        return back()->with('success', 'This project is now closed and hidden from investors.');
    }

    public function destroy(Request $request, InvestmentOpportunity $opportunity)
    {
        $this->own($request, $opportunity);

        if (! in_array($opportunity->status, ['draft', 'rejected', 'closed'], true)) {
            return back()->with('error', 'Close the project before deleting it.');
        }

        foreach (['pitch_deck_path', 'confidential_document_path'] as $col) {
            if ($opportunity->$col) {
                Storage::disk('local')->delete($opportunity->$col);
            }
        }

        $opportunity->delete();

        return redirect()
            ->route($this->role($request) . '.investments.index')
            ->with('success', 'Project deleted.');
    }

    /* ------------------------- Owner responses ------------------------ */

    public function respondInterest(Request $request, InvestmentOpportunity $opportunity, InvestmentInterest $interest)
    {
        $this->own($request, $opportunity);
        abort_unless((int) $interest->opportunity_id === (int) $opportunity->id, 404);

        $data = $request->validate([
            'decision' => ['required', Rule::in(['accept', 'decline'])],
            'owner_response' => ['nullable', 'string', 'max:1000'],
        ]);

        $interest->update([
            'status'         => $data['decision'] === 'accept' ? 'accepted' : 'declined',
            'owner_response' => $data['owner_response'] ?? null,
            'responded_at'   => now(),
        ]);

        return back()->with('success', $data['decision'] === 'accept'
            ? 'Introduction approved. The investor can now see your contact details.'
            : 'Interest declined.');
    }

    public function respondDocument(Request $request, InvestmentOpportunity $opportunity, InvestmentDocumentRequest $documentRequest)
    {
        $this->own($request, $opportunity);
        abort_unless((int) $documentRequest->opportunity_id === (int) $opportunity->id, 404);

        $data = $request->validate([
            'decision' => ['required', Rule::in(['approve', 'deny'])],
            'owner_response' => ['nullable', 'string', 'max:1000'],
        ]);

        $documentRequest->update([
            'status'         => $data['decision'] === 'approve' ? 'approved' : 'denied',
            'owner_response' => $data['owner_response'] ?? null,
            'responded_at'   => now(),
        ]);

        return back()->with('success', 'Request ' . ($data['decision'] === 'approve' ? 'approved.' : 'denied.'));
    }

    public function respondMeeting(Request $request, InvestmentOpportunity $opportunity, InvestmentMeeting $meeting)
    {
        $this->own($request, $opportunity);
        abort_unless((int) $meeting->opportunity_id === (int) $opportunity->id, 404);

        $data = $request->validate([
            'decision'     => ['required', Rule::in(['confirm', 'decline'])],
            'meeting_link' => ['nullable', 'string', 'max:255'],
            'owner_note'   => ['nullable', 'string', 'max:1000'],
        ]);

        $meeting->update([
            'status'       => $data['decision'] === 'confirm' ? 'confirmed' : 'declined',
            'meeting_link' => $data['meeting_link'] ?? null,
            'owner_note'   => $data['owner_note'] ?? null,
            'responded_at' => now(),
        ]);

        return back()->with('success', 'Meeting ' . ($data['decision'] === 'confirm' ? 'confirmed.' : 'declined.'));
    }

    /* ----------------------------- helpers ---------------------------- */

   protected function startupsFor(Request $request)
{
    if ($this->role($request) !== 'employer') {
        return collect();
    }

    return StartupProfile::where('employer_id', Auth::id())
        ->where('status', 'approved')
        ->orderBy('startup_name')
        ->get(['id', 'startup_name', 'funding_requirement', 'industry']);
}

    protected function rules(Request $request, string $role): array
    {
        $rules = [
            'title'                 => ['required', 'string', 'max:150'],
            'industry'              => ['required', 'string', Rule::in(config('investment.industries'))],
            'summary'               => ['required', 'string', 'max:1000'],
            'problem'               => ['nullable', 'string', 'max:3000'],
            'stage'                 => ['required', Rule::in(array_keys(InvestmentOpportunity::STAGES))],
            'business_model'        => ['nullable', 'string', 'max:255'],
            'target_customers'      => ['nullable', 'string', 'max:1000'],
            'funding_amount'        => ['required', 'numeric', 'min:1000', 'max:1000000000'],
            'funds_purpose'         => ['required', 'string', 'max:3000'],
            'traction'              => ['nullable', 'string', 'max:3000'],
            'website'               => ['nullable', 'url', 'max:255'],
            'pitch_deck'            => ['nullable', 'file', 'mimes:pdf,ppt,pptx', 'max:10240'],
            'confidential_document' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],
            'ownership_confirmed'   => ['accepted'],
        ];

        if ($role === 'employer') {
            $rules['startup_profile_id'] = [
                'required',
                Rule::exists('startup_profiles', 'id')
                    ->where('employer_id', Auth::id())
                    ->where('status', 'approved'),
            ];
        }

        return $rules;
    }

    protected function prepare(Request $request, array $data, ?InvestmentOpportunity $existing): array
    {
        unset($data['pitch_deck'], $data['confidential_document'], $data['ownership_confirmed']);

        $map = [
            'pitch_deck'            => 'pitch_deck_path',
            'confidential_document' => 'confidential_document_path',
        ];

        foreach ($map as $input => $column) {
            if ($request->hasFile($input)) {
                if ($existing && $existing->$column) {
                    Storage::disk('local')->delete($existing->$column);
                }
                $data[$column] = $request->file($input)->store('investment-documents/' . Auth::id(), 'local');
            }
        }

        return $data;
    }
}