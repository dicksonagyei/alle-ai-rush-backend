<?php

namespace App\Services;

use App\Models\Referral;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReferralService
{
    public function createReferral(User $newUser, ?string $referralCode): void
    {
        if (!$referralCode) {
            return;
        }

        $referrer = User::query()->where('referral_code', $referralCode)->first();
        if (!$referrer || $referrer->id === $newUser->id) {
            return;
        }

        Referral::query()->firstOrCreate([
            'referrer_user_id' => $referrer->id,
            'referred_user_id' => $newUser->id,
        ], [
            'status' => 'signed_up',
        ]);
    }

    public function handlePaidSpin(User $referredUser): void
    {
        $referral = Referral::query()
            ->where('referred_user_id', $referredUser->id)
            ->where('status', 'signed_up')
            ->first();

        if (!$referral) {
            return;
        }

        $referral->update(['status' => 'paid_spin_completed']);

        $referrer = User::query()->find($referral->referrer_user_id);
        if (!$referrer) {
            return;
        }

        DB::transaction(function () use ($referrer) {
            $completed = Referral::query()
                ->where('referrer_user_id', $referrer->id)
                ->where('status', 'paid_spin_completed')
                ->count();

            $earnedGroups = intdiv($completed, 5);
            $delta = $earnedGroups - $referrer->referral_rewarded_groups;
            if ($delta > 0) {
                $referrer->extra_spin_credits += $delta;
                $referrer->referral_rewarded_groups = $earnedGroups;
                $referrer->save();
            }
        });
    }
}
