<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'start_at',
        'end_at',
        'max_spins',
        'spins_count',
        'is_paused',
        'terms_url',
        'odds_url',
        'no_purchase_info',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_paused' => 'boolean',
    ];
}
