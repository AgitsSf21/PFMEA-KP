<?php

namespace App\Mail;

use App\Models\PfmeaHeader;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class PfmeaReadyForQcpcNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $pfmea;
    public $recipient;
    public $directLink;
    public $createQcpcLink;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(PfmeaHeader $pfmea, User $recipient)
    {
        $this->pfmea     = $pfmea;
        $this->recipient = $recipient;

        // Direct link to the approved PFMEA Document page (requires standard login)
        $this->directLink = route('pfmea.show', $pfmea->id);
        $this->createQcpcLink = route('qcpc.create');
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('[Pemberitahuan] Dokumen PFMEA ' . $this->pfmea->pfmea_number . ' Telah Full Approved')
                    ->view('emails.pfmea_ready_for_qcpc');
    }
}
