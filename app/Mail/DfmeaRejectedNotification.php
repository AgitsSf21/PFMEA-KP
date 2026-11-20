<?php

namespace App\Mail;

use App\Models\DfmeaHeader;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class DfmeaRejectedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $dfmea;
    public $recipient;
    public $rejectedBy;
    public $notes;
    public $directLink;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(DfmeaHeader $dfmea, User $recipient, User $rejectedBy, string $notes)
    {
        $this->dfmea = $dfmea;
        $this->recipient = $recipient;
        $this->rejectedBy = $rejectedBy;
        $this->notes = $notes;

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
        return $this->subject('Revisi Diperlukan: Dokumen DFMEA ' . $this->dfmea->document_number . ' Ditolak')
                    ->view('emails.dfmea_rejected');
    }
}
