<?php

namespace App\Services;

use App\Models\Spin;
use Illuminate\Support\Facades\Log;

class PrizeFulfillmentService
{
    public function fulfill(Spin $spin): void
    {
        $spin->load(['user', 'prize']);
        $prize = $spin->prize;

        // Placeholder hooks. Replace with real integrations.
        switch ($prize->code) {
            case 'AZURE_50':
            case 'AZURE_100':
                $this->logFulfillment($spin, 'azure_credits');
                break;
            case 'EMAIL_10K_A':
            case 'EMAIL_10K_B':
            case 'EMAIL_1M':
                $this->logFulfillment($spin, 'email_credits');
                break;
            case 'PREMIUM_1M':
            case 'PREMIUM_3M':
            case 'PREMIUM_LIFE':
                $this->logFulfillment($spin, 'subscription');
                break;
            case 'API_BONUS':
                $this->logFulfillment($spin, 'api_bonus_pack');
                break;
            case 'EXTRA_SPIN':
                $this->logFulfillment($spin, 'extra_spin');
                break;
            case 'CASH_10':
            case 'CASH_100':
                $this->logFulfillment($spin, 'cash_payout_pending');
                break;
            default:
                $this->logFulfillment($spin, 'unknown_prize');
                break;
        }
    }

    private function logFulfillment(Spin $spin, string $type): void
    {
        Log::info('Prize fulfillment hook executed', [
            'type' => $type,
            'spin_id' => $spin->id,
            'user_id' => $spin->user_id,
            'prize_code' => $spin->prize->code,
        ]);
    }
}
