<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvestorProfile extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'industries'      => 'array',
        'stages'          => 'array',
        'business_models' => 'array',
        'min_amount'      => 'decimal:2',
        'max_amount'      => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
