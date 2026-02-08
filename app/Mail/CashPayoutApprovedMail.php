<?php

namespace App\Mail;

use App\Models\Spin;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CashPayoutApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Spin $spin)
    {
    }

    public function build(): self
    {
        return $this->subject('Your Cash Prize Has Been Paid')
            ->view('emails.cash-payout-approved')
            ->with([
                'spin' => $this->spin,
                'user' => $this->spin->user,
                'prize' => $this->spin->prize,
            ]);
    }
}
