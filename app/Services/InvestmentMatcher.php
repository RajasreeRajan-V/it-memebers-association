<?php

namespace App\Services;

use App\Models\InvestmentOpportunity;
use App\Models\InvestorProfile;

/**
 * Scores an opportunity against an investor's stated preferences (0-100).
 * A high score is only a suggestion, never a promise of investment.
 */
class InvestmentMatcher
{
    public const WEIGHTS = [
        'industry' => 35,
        'amount'   => 30,
        'stage'    => 20,
        'model'    => 15,
    ];

    public function score(InvestmentOpportunity $o, ?InvestorProfile $p): ?array
    {
        if (! $p) {
            return null;
        }

        $score = 0;
        $reasons = [];
        $considered = 0;

        // Industry
        $industries = array_filter((array) $p->industries);
        if ($industries) {
            $considered += self::WEIGHTS['industry'];
            if ($this->matchesAny($o->industry, $industries)) {
                $score += self::WEIGHTS['industry'];
                $reasons[] = 'Industry matches your preferences';
            }
        }

        // Amount
        if ($p->min_amount !== null || $p->max_amount !== null) {
            $considered += self::WEIGHTS['amount'];
            $amt = (float) $o->funding_amount;
            $min = $p->min_amount !== null ? (float) $p->min_amount : 0;
            $max = $p->max_amount !== null ? (float) $p->max_amount : PHP_FLOAT_MAX;
            if ($amt >= $min && $amt <= $max) {
                $score += self::WEIGHTS['amount'];
                $reasons[] = 'Funding request fits your investment range';
            }
        }

        // Stage
        $stages = array_filter((array) $p->stages);
        if ($stages) {
            $considered += self::WEIGHTS['stage'];
            if (in_array($o->stage, $stages, true)) {
                $score += self::WEIGHTS['stage'];
                $reasons[] = 'Project stage matches (' . $o->stage_label . ')';
            }
        }

        // Business model
        $models = array_filter((array) $p->business_models);
        if ($models && $o->business_model) {
            $considered += self::WEIGHTS['model'];
            if ($this->matchesAny($o->business_model, $models)) {
                $score += self::WEIGHTS['model'];
                $reasons[] = 'Business model matches';
            }
        } elseif ($models) {
            $considered += self::WEIGHTS['model'];
        }

        $percent = $considered > 0 ? (int) round($score / $considered * 100) : 0;

        return ['score' => $percent, 'reasons' => $reasons, 'considered' => $considered > 0];
    }

    private function matchesAny(?string $value, array $options): bool
    {
        $v = mb_strtolower(trim((string) $value));
        if ($v === '') {
            return false;
        }
        foreach ($options as $opt) {
            $o = mb_strtolower(trim((string) $opt));
            if ($o === '') {
                continue;
            }
            if ($o === $v || str_contains($v, $o) || str_contains($o, $v)) {
                return true;
            }
        }

        return false;
    }
}
