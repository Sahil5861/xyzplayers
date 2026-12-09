<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentCompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $payment;
    public $subscription;
    public $planPrice;

    public function __construct($user, $payment, $subscription, $planPrice)
    {
        $this->user = $user;
        $this->payment = $payment;
        $this->subscription = $subscription;
        $this->planPrice = $planPrice;
    }

    public function build()
    {
        return $this->subject('Payment Successful')
                    ->view('emails.payment-completed');
    }
}