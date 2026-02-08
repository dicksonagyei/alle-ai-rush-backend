<?php

namespace App\Services;

use App\Mail\CashPayoutApprovedMail;
use App\Mail\CashPayoutPendingMail;
use App\Mail\PrizeWonMail;
use App\Models\AuditLog;
use App\Models\Spin;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class PrizeDeliveryService
{
    public function __construct(private PrizeFulfillmentService $fulfillment)
    {
    }

    public function deliver(Spin $spin): void
    {
        $spin->load(['user', 'prize']);
        $user = $spin->user;
        $prize = $spin->prize;

        if ($prize->type === 'extra_spin') {
            $user->extra_spin_credits += 1;
            $user->save();
        }

        if ($prize->type === 'cash') {
            $spin->payout_status = 'pending';
            $spin->save();
            Mail::to($user->email)->send(new CashPayoutPendingMail($spin));
        }

        $this->fulfillment->fulfill($spin);

        AuditLog::query()->create([
            'user_id' => $user->id,
            'action' => 'prize_delivered',
            'context' => ['prize' => $prize->code, 'spin_id' => $spin->id],
            'ip_address' => $spin->ip_address,
        ]);

        Mail::to($user->email)->send(new PrizeWonMail($spin));
    }

    public function markPaid(Spin $spin): void
    {
        $spin->load(['user', 'prize']);
        $spin->payout_status = 'paid';
        $spin->payout_paid_at = Carbon::now();
        $spin->save();

        Mail::to($spin->user->email)->send(new CashPayoutApprovedMail($spin));
    }
}
