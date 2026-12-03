<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvestmentInterest extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['responded_at' => 'datetime'];

    public function opportunity()
    {
        return $this->belongsTo(InvestmentOpportunity::class, 'opportunity_id');
    }

    public function investor()
    {
        return $this->belongsTo(User::class, 'investor_id');
    }

    public function investorProfile()
    {
        return $this->hasOne(InvestorProfile::class, 'user_id', 'investor_id');
    }
}
