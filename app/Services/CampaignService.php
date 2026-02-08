<?php

namespace App\Services;

use App\Models\CampaignSetting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class CampaignService
{
    public function current(): CampaignSetting
    {
        return Cache::remember('campaign_settings', 30, function () {
            return CampaignSetting::query()->latest('id')->firstOrFail();
        });
    }

    public function ensureActive(): CampaignSetting
    {
        $campaign = $this->current();
        $now = Carbon::now();

        if ($campaign->is_paused) {
            throw new \RuntimeException('Campaign is paused.');
        }

        if ($now->lt($campaign->start_at) || $now->gt($campaign->end_at)) {
            throw new \RuntimeException('Campaign is not active.');
        }

        if ($campaign->spins_count >= $campaign->max_spins) {
            throw new \RuntimeException('Campaign spin limit reached.');
        }

        return $campaign;
    }
}
