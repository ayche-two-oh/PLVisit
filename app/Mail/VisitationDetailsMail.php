<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VisitationDetailsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $details;

    /**
     * Create a new message instance.
     *
     * @param array $details
     */
    public function __construct($details)
    {
        $this->details = $details;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $email = $this->subject('Visitation Details')
                      ->view('emails.visitation-details')
                      ->with('details', $this->details);

        // Attach file if available
        if (!empty($this->details['attachment'])) {
            $attachmentPath = storage_path('app/public/' . $this->details['attachment']);

            if (file_exists($attachmentPath)) {
                $email->attach($attachmentPath, [
                    'as' => 'visitor_document.' . pathinfo($attachmentPath, PATHINFO_EXTENSION),
                    'mime' => mime_content_type($attachmentPath),
                ]);
            }
        }

        return $email;
    }
}
