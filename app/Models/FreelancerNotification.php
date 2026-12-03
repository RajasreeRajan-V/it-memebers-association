<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FreelancerNotification extends Model
{
    protected $fillable = ['user_id', 'type', 'title', 'message', 'url', 'read_at'];

    protected $casts = ['read_at' => 'datetime'];

    // One-line helper used everywhere
    public static function send(int $userId, string $type, string $title, string $message, ?string $url = null): self
    {
        return self::create([
            'user_id' => $userId,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'url'     => $url,
        ]);
    }

    public function scopeUnread($q)
    {
        return $q->whereNull('read_at');
    }
}