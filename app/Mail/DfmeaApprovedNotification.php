<?php

namespace App\Mail;

use App\Models\DfmeaHeader;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class DfmeaApprovedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $dfmea;
    public $recipient;
    public $approvedBy;
    public $directLink;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(DfmeaHeader $dfmea, User $recipient, User $approvedBy)
    {
        $this->dfmea = $dfmea;
        $this->recipient = $recipient;
        $this->approvedBy = $approvedBy;

        // Direct link to DFMEA Document Detail page (requires standard login)
        $this->directLink = route('dfmea.show', $dfmea->id);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Dokumen DFMEA Telah Disetujui: ' . $this->dfmea->document_number . ' (Final Approved)')
                    ->view('emails.dfmea_approved');
    }
}
