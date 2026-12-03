<?php

namespace App\Http\Controllers\Investment;

use App\Http\Controllers\Controller;
use App\Models\InvestmentOpportunity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Protected download of pitch decks / confidential documents.
 * Allowed: the owner, admins, and investors whose request was approved by the owner.
 */
class InvestmentDocumentController extends Controller
{
    public function download(Request $request, InvestmentOpportunity $opportunity, string $kind)
    {
        abort_unless(in_array($kind, ['pitch_deck', 'confidential'], true), 404);

        $column = $kind === 'pitch_deck' ? 'pitch_deck_path' : 'confidential_document_path';
        $path = $opportunity->$column;
        abort_unless($path && Storage::disk('local')->exists($path), 404, 'Document not available.');

        $user = Auth::user();
        $allowed = (int) $user->id === (int) $opportunity->owner_id
            || \App\Support\InvestmentRole::isAdmin($user);

        if (! $allowed && $opportunity->status === 'approved') {
            $type = $kind === 'pitch_deck' ? 'pitch_deck' : 'confidential_documents';
            $allowed = $opportunity->documentRequests()
                ->where('investor_id', $user->id)
                ->where('document_type', $type)
                ->where('status', 'approved')
                ->exists();
        }

        abort_unless($allowed, 403, 'You need the owner\'s approval to view this document.');

        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $name = \Illuminate\Support\Str::slug($opportunity->title) . '-' . $kind . '.' . $ext;

        return Storage::disk('local')->download($path, $name);
    }
}
