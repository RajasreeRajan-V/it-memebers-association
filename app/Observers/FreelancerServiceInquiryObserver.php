<?php

namespace App\Observers;

use App\Models\FreelancerServiceInquiry;
use App\Notifications\FreelancerActivityNotification;

class FreelancerServiceInquiryObserver
{
    public function created(FreelancerServiceInquiry $inquiry): void
    {
        $service = $inquiry->service()->with('user')->first();

        if (!$service || !$service->user) {
            return;
        }

        // Don't notify if the freelancer inquires on their own service
        if ($service->user_id === $inquiry->user_id) {
            return;
        }

        $sender = $inquiry->user?->name ?? 'Someone';

        $service->user->notify(new FreelancerActivityNotification(
            'inquiry',
            'New service inquiry',
            "{$sender} sent an inquiry on your service \"{$service->title}\".",
            route('freelancer.inquiries.index')
        ));
    }
}