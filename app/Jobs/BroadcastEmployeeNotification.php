<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\EmployeeNotifier;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class BroadcastEmployeeNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public array $roles,
        public string $category,
        public string $type,
        public string $title,
        public string $message,
        public string $linkKey,
        public array $linkParams,
        public string $dedupeKey,
        public array $data = []
    ) {}

    public function handle(): void
    {
        User::whereIn('role', $this->roles)->chunkById(500, function ($users) {
            foreach ($users as $user) {
                EmployeeNotifier::send(
                    $user->id,
                    $this->category,
                    $this->type,
                    $this->title,
                    $this->message,
                    EmployeeNotifier::linkForRole($user->role, $this->linkKey, $this->linkParams),
                    $this->dedupeKey,
                    $this->data
                );
            }
        });
    }
}
