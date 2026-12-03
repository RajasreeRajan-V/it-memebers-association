<?php

namespace App\Observers;

use App\Models\InvestmentDocumentRequest;
use App\Services\EmployeeNotifier as N;

/** Owner approves / denies a document request -> notify the INVESTOR. */
class InvestmentDocumentRequestObserver
{
    public function updated(InvestmentDocumentRequest $r): void
    {
        if (!$r->wasChanged('status') || !in_array($r->status, ['approved', 'denied'], true) || !$r->investor_id) {
            return;
        }

        $title = $r->opportunity->title ?? 'the project';
        $doc   = InvestmentDocumentRequest::TYPES[$r->document_type] ?? str_replace('_', ' ', (string) $r->document_type);
        if (is_array($doc)) {
            $doc = $doc['label'] ?? reset($doc);
        }
        $url = N::link((int) $r->investor_id, 'investor.requests');

        if ($r->status === 'approved') {
            N::send(
                (int) $r->investor_id, 'documents', 'document_approved',
                'Document request approved',
                "Your request for {$doc} of \"{$title}\" was approved. You can now download it.",
                $url, "doc_request:{$r->id}:approved"
            );
            return;
        }

        N::send(
            (int) $r->investor_id, 'documents', 'document_denied',
            'Document request denied',
            "Your request for {$doc} of \"{$title}\" was denied." . ($r->owner_response ? " Note: {$r->owner_response}" : ''),
            $url, "doc_request:{$r->id}:denied"
        );
    }
}
