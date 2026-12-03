<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvestmentDocumentRequest extends Model
{
    public const TYPES = [
        'pitch_deck'             => 'Pitch deck',
        'confidential_documents' => 'Confidential documents',
        'more_info'              => 'More information',
    ];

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

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->document_type] ?? $this->document_type;
    }
}
