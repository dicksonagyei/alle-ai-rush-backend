<?php

namespace App\Http\Controllers;

use App\Models\CampaignSetting;

class CampaignController extends Controller
{
    public function status()
    {
        $campaign = CampaignSetting::query()->latest('id')->first();
        return response()->json(['campaign' => $campaign]);
    }
}
