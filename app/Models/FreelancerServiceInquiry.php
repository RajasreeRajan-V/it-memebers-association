<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FreelancerServiceInquiry extends Model
{
    protected $fillable = [
        'service_id',
        'user_id',
        'message',
    ];

    protected static function booted(): void
    {
        static::created(function ($inquiry) {
            $service = $inquiry->service;

            // skip if the freelancer enquires on their own service
            if (!$service || $service->user_id === $inquiry->user_id) {
                return;
            }

            FreelancerNotification::send(
                $service->user_id,
                'inquiry',
                'New service inquiry',
                ($inquiry->user?->name ?? 'Someone') . " sent an inquiry on \"{$service->title}\".",
                route('freelancer.inquiries.index')
            );
        });
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(FreelancerService::class, 'service_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}