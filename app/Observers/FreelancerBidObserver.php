<?php

namespace App\Observers;

use App\Models\FreelancerBid;
use App\Services\EmployerProjectNotifier as E;

/**
 * Freelancer proposal events -> notify the EMPLOYER who owns the project.
 *  - new proposal submitted
 *  - proposal edited
 *  - signed contract uploaded
 *  - proposal withdrawn
 */
class FreelancerBidObserver
{
    private function employerId(FreelancerBid $bid): ?int
    {
        return $bid->employer_id ?? $bid->project?->employer_id;
    }

    private function who(FreelancerBid $bid): string
    {
        return E::freelancerName($bid->freelancer);
    }

    private function project(FreelancerBid $bid): string
    {
        return $bid->project->title ?? 'your project';
    }

    public function created(FreelancerBid $bid): void
    {
        $days = $bid->estimated_days ? ", {$bid->estimated_days} days" : '';

        E::send(
            $this->employerId($bid),
            'proposal',
            'New proposal received',
            "{$this->who($bid)} submitted a proposal for \"{$this->project($bid)}\" (₹" . number_format((float) $bid->bid_amount) . "{$days}).",
            'proposals',
            $bid->id,
            'bid_new'
        );
    }

    public function updated(FreelancerBid $bid): void
    {
        // Signed contract uploaded by the freelancer
        if ($bid->wasChanged('signed_contract_document') && !empty($bid->signed_contract_document)) {
            $start = $bid->work_started_at ? ' Work starts on ' . \Carbon\Carbon::parse($bid->work_started_at)->format('d M Y') . '.' : '';

            E::send(
                $this->employerId($bid),
                'contract',
                'Signed contract received',
                "{$this->who($bid)} uploaded the signed contract for \"{$this->project($bid)}\".{$start}",
                'contracts',
                $bid->id,
                'contract_signed'
            );
            return;
        }

        // Freelancer withdrew the proposal
        if ($bid->wasChanged('status') && $bid->status === 'withdrawn') {
            E::send(
                $this->employerId($bid),
                'proposal',
                'Proposal withdrawn',
                "{$this->who($bid)} withdrew their proposal for \"{$this->project($bid)}\".",
                'proposals',
                $bid->id,
                'bid_withdrawn'
            );
            return;
        }

        // Freelancer edited an existing proposal (status unchanged)
        if (!$bid->wasChanged('status') && $bid->wasChanged([
            'bid_amount', 'estimated_days', 'cover_letter', 'availability', 'github', 'linkedin',
        ])) {
            E::send(
                $this->employerId($bid),
                'proposal',
                'Proposal updated',
                "{$this->who($bid)} updated their proposal for \"{$this->project($bid)}\".",
                'proposals',
                $bid->id,
                'bid_updated',
                10      // at most one "updated" notice per 10 minutes
            );
        }
    }
}
