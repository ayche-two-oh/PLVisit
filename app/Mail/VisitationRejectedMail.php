<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VisitationRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $visitor;
    public $messageText; 

    public function __construct($visitor, $messageText)
    {
        $this->visitor = $visitor;
        $this->messageText = $messageText; 
    }

    public function build()
    {
        return $this->subject('Visitation Request Status Update')
                    ->view('emails.visitation-rejected');
    }
}
