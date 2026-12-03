<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A request sent BY a project owner TO a chosen investor. */
class InvestmentPitch extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['responded_at' => 'datetime'];

    public function opportunity()
    {
        return $this->belongsTo(InvestmentOpportunity::class, 'opportunity_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function investor()
    {
        return $this->belongsTo(User::class, 'investor_id');
    }
}
