<?php

namespace Database\Seeders;

use App\Models\CampaignSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        CampaignSetting::query()->create([
            'start_at' => Carbon::parse(env('CAMPAIGN_START_AT', '2026-02-01T00:00:00Z')),
            'end_at' => Carbon::parse(env('CAMPAIGN_END_AT', '2026-02-29T23:59:59Z')),
            'max_spins' => (int) env('CAMPAIGN_MAX_SPINS', 1000000),
            'spins_count' => 0,
            'is_paused' => false,
            'terms_url' => env('TERMS_URL'),
            'odds_url' => env('ODDS_URL'),
            'no_purchase_info' => env('NO_PURCHASE_INFO_URL'),
        ]);
    }
}
