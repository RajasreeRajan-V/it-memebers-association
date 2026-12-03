<?php

namespace App\Observers;

use App\Models\LegalRequest;
use App\Services\EmployeeNotifier as N;

class LegalRequestObserver
{
    public function updated(LegalRequest $r): void
    {
        if (!$r->wasChanged('status') || !$r->employee_id) {
            return;
        }

        N::send(
            $r->employee_id,
            'support',
            'support_status',
            'Workplace support update',
            'There is an update to your workplace support request.',
            N::url('employee.legal-help.show', ['legalRequest' => $r->id], '/legal-help/' . $r->id),
            "support:{$r->id}:status:{$r->status}"
        );
    }
}