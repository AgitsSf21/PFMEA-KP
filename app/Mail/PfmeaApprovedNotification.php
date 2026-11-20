<?php

namespace App\Mail;

use App\Models\PfmeaHeader;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class PfmeaApprovedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $pfmea;
    public $recipient;
    public $approvedBy;
    public $directLink;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(PfmeaHeader $pfmea, User $recipient, User $approvedBy)
    {
        $this->pfmea = $pfmea;
        $this->recipient = $recipient;
        $this->approvedBy = $approvedBy;

        // Direct link to PFMEA Document Detail page (requires standard login)
        $this->directLink = route('pfmea.show', $pfmea->id);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Dokumen PFMEA Telah Disetujui: ' . $this->pfmea->pfmea_number . ' (Final Approved)')
                    ->view('emails.pfmea_approved');
    }
}
