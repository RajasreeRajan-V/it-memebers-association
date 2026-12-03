<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkshopActivity extends Model
{
    protected $guarded = [];

    public function workshop()
    {
        return $this->belongsTo(Workshop::class);
    }
}