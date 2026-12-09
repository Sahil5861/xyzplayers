<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegistrationSuccessfulMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $password;
    public $plan;
    public $planPrice;
    public $userPlan;

    public function __construct($user, $password, $plan, $planPrice, $userPlan)
    {
        $this->user = $user;
        $this->password = $password;
        $this->plan = $plan;
        $this->planPrice = $planPrice;
        $this->userPlan = $userPlan;
    }

    public function build()
    {
        return $this->subject('Registration Successful - ' . config('app.name'))
            ->view('emails.registration-success');
    }
}