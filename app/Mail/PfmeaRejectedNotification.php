<?php

namespace App\Mail;

use App\Models\PfmeaHeader;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class PfmeaRejectedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $pfmea;
    public $recipient;
    public $rejectedBy;
    public $notes;
    public $stepLabel;
    public $directLink;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(PfmeaHeader $pfmea, User $recipient, User $rejectedBy, string $notes, string $stepLabel = '')
    {
        $this->pfmea = $pfmea;
        $this->recipient = $recipient;
        $this->rejectedBy = $rejectedBy;
        $this->notes = $notes;
        $this->stepLabel = $stepLabel;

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
        return $this->subject('Revisi Diperlukan: Dokumen PFMEA ' . $this->pfmea->pfmea_number . ' Ditolak')
                    ->view('emails.pfmea_rejected');
    }
}
