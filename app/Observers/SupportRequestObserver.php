<?php

namespace App\Observers;

use App\Models\SupportReply;   // ADJUST: your support reply model
use App\Models\SupportRequest; // ADJUST: your support request model
use App\Services\EmployeeNotifier as N;

class SupportRequestObserver
{
    public function updated(SupportRequest $r): void
    {
        if ($r->wasChanged('status')) {
            $this->notify($r, "support:{$r->id}:status:{$r->status}");
        }
    }

    public static function reply(SupportReply $reply): void
    {
        // register: SupportReply::created(fn ($rep) => SupportRequestObserver::reply($rep));
        $req = $reply->request; // ADJUST relation
        if ($req && $reply->user_id !== $req->user_id) { // only staff replies
            (new self)->notify($req, "support:{$req->id}:reply:{$reply->id}");
        }
    }

    private function notify(SupportRequest $r, string $key): void
    {
        // PRIVATE preview: no subject, no body, no details
        N::send($r->user_id, 'support', 'support_update', 'Workplace support update',
            'There is an update to your workplace support request.',
            N::url('employee.support.show', ['support' => $r->id], '/employee/workplace-support/' . $r->id), // ADJUST
            $key);
    }
}