<?php

namespace App\Mail;

use App\Models\Enquiry;
use App\Models\ClientUser;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewEnquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public $enquiry;
    public $user;

    public function __construct(
        Enquiry $enquiry,
        ClientUser $user
    ) {
        $this->enquiry = $enquiry;
        $this->user = $user;
    }

    public function build()
    {
        return $this
            ->subject('New User Request - ' . $this->enquiry->type)
            ->view('emails.new-enquiry');
    }
}