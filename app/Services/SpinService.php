<?php

namespace App\Services;

use App\Models\CampaignSetting;
use App\Models\Prize;
use App\Models\PrizeInventory;
use App\Models\Spin;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SpinService
{
    public function __construct(
        private CampaignService $campaignService,
        private PrizeService $prizeService,
        private PrizeDeliveryService $deliveryService
    ) {
    }

    public function startSpin(User $user, string $ipAddress, bool $useExtraSpin): Spin
    {
        if ($useExtraSpin && $user->extra_spin_credits < 1) {
            throw new \RuntimeException('No extra spins available.');
        }

        return DB::transaction(function () use ($user, $ipAddress, $useExtraSpin) {
            $campaign = CampaignSetting::query()->lockForUpdate()->latest('id')->firstOrFail();

            $now = Carbon::now();
            if ($campaign->is_paused || $now->lt($campaign->start_at) || $now->gt($campaign->end_at)) {
                throw new \RuntimeException('Campaign is not active.');
            }

            if ($campaign->spins_count >= $campaign->max_spins) {
                throw new \RuntimeException('Campaign spin limit reached.');
            }

            $prize = $this->prizeService->pickPrize();
            $inventory = PrizeInventory::query()->where('prize_id', $prize->id)->lockForUpdate()->first();

            if ($inventory) {
                if ($inventory->remaining < 1) {
                    $prize = Prize::query()->where('code', 'PREMIUM_3M')->firstOrFail();
                } else {
                    $inventory->remaining -= 1;
                    $inventory->save();
                }
            }

            $spin = Spin::query()->create([
                'user_id' => $user->id,
                'prize_id' => $prize->id,
                'status' => 'pending_payment',
                'ip_address' => $ipAddress,
                'expires_at' => Carbon::now()->addDay(),
            ]);

            $campaign->spins_count += 1;
            $campaign->save();

            if ($useExtraSpin) {
                $user->extra_spin_credits -= 1;
                $user->save();
            }

            return $spin->load('prize');
        });
    }

    public function claimSpin(Spin $spin): Spin
    {
        if ($spin->status !== 'paid_unclaimed') {
            throw new \RuntimeException('Spin is not ready for claim.');
        }

        $spin->status = 'claimed';
        $spin->save();

        $this->deliveryService->deliver($spin);

        return $spin;
    }
}
