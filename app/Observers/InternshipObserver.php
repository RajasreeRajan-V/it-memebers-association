<?php

namespace App\Observers;

use App\Models\Internship;
use App\Services\EmployeeNotifier as N;


class InternshipObserver
{
    public function created(Internship $i): void
    {
        $this->notifyStudents($i);
    }

    public function updated(Internship $i): void
    {
        
        if ($i->wasChanged('status') && $i->status === 'active') {
            $this->notifyStudents($i);
        }
    }

    private function notifyStudents(Internship $i): void
    {
        if ($i->status !== 'active') {
            return;
        }

        $company = $i->startupProfile->startup_name
            ?? $i->employer->name
            ?? 'a company';

        $kind = $i->internship_type === 'paid' ? 'Paid' : 'Unpaid';

        N::broadcast(
            ['student'],
            'internships',
            'internship_published',
            'New internship',
            "New internship: {$i->title} at {$company} ({$kind}, {$i->duration}).",
            'internships.show',
            ['internship' => $i->id],
            "internship:{$i->id}:published",
            ['internship_id' => $i->id]
        );
    }
}
