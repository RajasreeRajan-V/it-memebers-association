<?php

namespace App\Jobs;

use App\Mail\NewJobAlertMail;
use App\Models\JobAlertSubscription;
use App\Models\JobPost;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendJobAlerts implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public JobPost $job) {}

    public function handle(): void
    {
        $emails = JobAlertSubscription::query()
            ->distinct()
            ->pluck('email');

        foreach ($emails as $email) {
            try {
                Mail::to($email)->send(new NewJobAlertMail($this->job));
            } catch (\Throwable $e) {
                Log::warning('Job alert failed for ' . $email . ': ' . $e->getMessage());
            }
        }
    }
}