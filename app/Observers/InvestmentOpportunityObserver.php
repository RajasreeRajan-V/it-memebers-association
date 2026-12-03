<?php

namespace App\Observers;

use App\Models\InvestmentInterest;
use App\Models\InvestmentOpportunity;
use App\Models\InvestmentSave;
use App\Services\EmployeeNotifier as N;

/**
 * Admin publishes a project            -> notify ALL investors.
 * Project closed / pulled by admin     -> notify investors who saved it or showed interest.
 */
class InvestmentOpportunityObserver
{
    public function updated(InvestmentOpportunity $o): void
    {
        if (!$o->wasChanged('status')) {
            return;
        }

        if ($o->status === 'approved') {
            $this->announce($o);
            return;
        }

        if (in_array($o->status, ['closed', 'rejected'], true)) {
            $this->tellFollowers($o);
        }
    }

    private function announce(InvestmentOpportunity $o): void
    {
        $stage  = InvestmentOpportunity::STAGES[$o->stage] ?? $o->stage;
        $amount = '₹' . number_format((float) $o->funding_amount);

        N::broadcast(
            ['investor'],
            'opportunities',
            'opportunity_published',
            'New investment opportunity',
            "{$o->title} ({$o->industry}, {$stage}) is seeking {$amount}.",
            'investments.show',
            ['opportunity' => $o->id],
            // permanent key: re-approval after a small edit does not notify everyone again
            "opportunity:{$o->id}:published",
            ['opportunity_id' => $o->id]
        );
    }

    private function tellFollowers(InvestmentOpportunity $o): void
    {
        $investorIds = InvestmentInterest::where('opportunity_id', $o->id)->pluck('investor_id')
            ->merge(InvestmentSave::where('opportunity_id', $o->id)->pluck('investor_id'))
            ->unique();

        foreach ($investorIds as $investorId) {
            N::send(
                (int) $investorId,
                'opportunities',
                'opportunity_closed',
                'Opportunity no longer available',
                "\"{$o->title}\" has been closed and is no longer open to investors.",
                N::link((int) $investorId, 'investor.interests'),
                "opportunity:{$o->id}:closed:{$investorId}"
            );
        }
    }
}
