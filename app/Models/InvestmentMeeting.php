<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvestmentMeeting extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'proposed_at'  => 'datetime',
        'responded_at' => 'datetime',
    ];

    public function opportunity()
    {
        return $this->belongsTo(InvestmentOpportunity::class, 'opportunity_id');
    }

    public function investor()
    {
        return $this->belongsTo(User::class, 'investor_id');
    }
}
