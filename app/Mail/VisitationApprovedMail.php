<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\Visitor;

class VisitationApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $visitor;
    public $qrCodeEmbed; 

    public function __construct($visitor)
    {
        $this->visitor = $visitor;

        // Generate QR code as Base64 string (Correctly done here)
        $qrData = [
            'id' => $visitor->id,
            'reference_id' => $visitor->reference_id ?? 'N/A', 
            'name' => $visitor->first_name . ' ' . $visitor->last_name,
            'building' => $visitor->building ?? 'N/A',
            'office' => $visitor->office ?? 'N/A',
            'date' => $visitor->visit_date,
            'purpose' => $visitor->purpose
        ];

        $this->qrCodeEmbed = 'data:image/png;base64,' . base64_encode(
            QrCode::format('png')->size(300)->generate(json_encode($qrData))
        );
        // Note: Because $qrCodeEmbed is a public property, it's automatically passed to the view.
    }

    public function build()
    {
        $mail = $this->subject('Your Visitation Request Has Been Approved')
            // The view automatically gets $this->visitor and $this->qrCodeEmbed
            ->view('emails.visitation-approved');
        
        // This is not strictly necessary since $qrCodeEmbed is  public, 
        // but it doesn't hurt. We removed the redundant 'visitor' passing.
        $mail->with(['qrCodeEmbed' => $this->qrCodeEmbed]); 

        // Attach visitor document if non-image (This logic is fine)
        if ($this->visitor->attachment) {
            $attachmentPath = storage_path('app/public/' . $this->visitor->attachment);
            $ext = strtolower(pathinfo($attachmentPath, PATHINFO_EXTENSION));

            if (file_exists($attachmentPath) && !in_array($ext, ['jpg','jpeg','png','gif'])) {
                $mail->attach($attachmentPath, [
                    'as' => 'document.' . $ext,
                    // Use Laravel's File facade for mime type detection for better compatibility
                    'mime' => \Illuminate\Support\Facades\File::mimeType($attachmentPath),
                ]);
            }
        }

        return $mail;
    }
}