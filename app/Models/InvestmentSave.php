<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvestmentSave extends Model
{
    protected $guarded = ['id'];

    public function opportunity()
    {
        return $this->belongsTo(InvestmentOpportunity::class, 'opportunity_id');
    }
}
