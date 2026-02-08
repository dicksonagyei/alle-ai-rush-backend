<?php

namespace App\Mail;

use App\Models\Spin;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CashPayoutPendingMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Spin $spin)
    {
    }

    public function build(): self
    {
        return $this->subject('Your Cash Prize Is Pending')
            ->view('emails.cash-payout-pending')
            ->with([
                'spin' => $this->spin,
                'user' => $this->spin->user,
                'prize' => $this->spin->prize,
            ]);
    }
}
