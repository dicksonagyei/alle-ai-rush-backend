<?php

namespace App\Http\Controllers;

use App\Models\CampaignSetting;
use App\Models\Payment;
use App\Models\PrizeInventory;
use App\Models\Referral;
use App\Models\Spin;
use App\Services\PrizeDeliveryService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function overview()
    {
        $totalSpins = Spin::query()->count();
        $revenue = Payment::query()->where('status', 'succeeded')->sum('amount');
        $inventory = PrizeInventory::query()->with('prize')->get();
        $referrals = Referral::query()->count();

        return response()->json([
            'total_spins' => $totalSpins,
            'revenue_cents' => $revenue,
            'inventory' => $inventory,
            'referrals' => $referrals,
        ]);
    }

    public function spins()
    {
        $spins = Spin::query()->with(['user:id,email', 'prize'])->orderByDesc('id')->paginate(50);
        return response()->json($spins);
    }

    public function suspicious()
    {
        $logs = \App\Models\AuditLog::query()->orderByDesc('id')->paginate(50);
        return response()->json($logs);
    }

    public function pauseCampaign(Request $request)
    {
        $data = $request->validate(['paused' => 'required|boolean']);
        $campaign = CampaignSetting::query()->latest('id')->firstOrFail();
        $campaign->is_paused = $data['paused'];
        $campaign->save();

        return response()->json(['campaign' => $campaign]);
    }

    public function approvePayout(Spin $spin, PrizeDeliveryService $delivery)
    {
        $spin->load('prize');
        if ($spin->prize->type !== 'cash') {
            return response()->json(['message' => 'Not a cash prize.'], 400);
        }

        if ($spin->payout_status !== 'pending') {
            return response()->json(['message' => 'Payout is not pending.'], 400);
        }

        $delivery->markPaid($spin);
        return response()->json(['spin' => $spin]);
    }
}
