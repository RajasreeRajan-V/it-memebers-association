<?php

namespace App\Observers;

use App\Models\LegalRequest;
use App\Models\LegalRequestMessage;
use App\Services\EmployeeNotifier as N;

class LegalRequestMessageObserver
{
    public function created(LegalRequestMessage $m): void
    {
        $requestId = $m->legal_request_id ?? $m->request_id ?? null;   // ADJUST if different
        $request   = $requestId ? LegalRequest::find($requestId) : null;
        if (!$request || !$request->employee_id) return;

        // Skip messages the employee sent themselves
        $senderId = $m->sender_id ?? $m->user_id ?? null;              // ADJUST if different
        if ($senderId !== null && (int) $senderId === (int) $request->employee_id) {
            return;
        }

        N::send(
            $request->employee_id,
            'support',
            'support_reply',
            'Workplace support update',
            'There is an update to your workplace support request.',
            N::url('employee.legal-help.show', ['legalRequest' => $request->id], '/legal-help/' . $request->id),
            "support:{$request->id}:reply:{$m->id}"
        );
    }
}