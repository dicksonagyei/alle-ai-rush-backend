<?php

namespace App\Mail;

use App\Models\Spin;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PrizeWonMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Spin $spin)
    {
    }

    public function build(): self
    {
        return $this->subject('Your Alle-AI February Spin Prize')
            ->view('emails.prize-won')
            ->with([
                'spin' => $this->spin,
                'user' => $this->spin->user,
                'prize' => $this->spin->prize,
            ]);
    }
}
