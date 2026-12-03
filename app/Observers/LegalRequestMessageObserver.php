<?php

namespace App\Observers;

use App\Models\LegalRequest;
use App\Models\LegalRequestMessage;
use App\Services\EmployeeNotifier as N;

class LegalRequestMessageObserver
{
    public function created(LegalRequestMessage $m): void
    {
        $request = LegalRequest::find($m->legal_request_id);
        if (!$request || !$request->employee_id) {
            return;
        }

        // Do not notify the employee about their own messages
        $type = strtolower((string) $m->sender_type);
        if (str_contains($type, 'employee') || str_contains($type, 'user')) {
            return;
        }
        if ($type === '' && (int) $m->sender_id === (int) $request->employee_id) {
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