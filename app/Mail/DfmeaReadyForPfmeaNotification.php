<?php

namespace App\Mail;

use App\Models\DfmeaHeader;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class DfmeaReadyForPfmeaNotification extends Mailable
{
    use Queueable, SerializesModels;

    public DfmeaHeader $dfmea;
    public User $recipient;
    public string $directLink;
    public string $createPfmeaLink;

    /**
     * Create a new message instance.
     *
     * @param DfmeaHeader $dfmea
     * @param User $recipient
     */
    public function __construct(DfmeaHeader $dfmea, User $recipient)
    {
        $this->dfmea     = $dfmea;
        $this->recipient = $recipient;

        // Direct link to the approved DFMEA Document page (requires standard login)
        $this->directLink = route('dfmea.show', $dfmea->id);
        $this->createPfmeaLink = route('pfmea.create');
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('[Pemberitahuan] Dokumen DFMEA ' . $this->dfmea->document_number . ' Telah Full Approved - Siap Dibuat PFMEA')
                    ->view('emails.dfmea_ready_for_pfmea');
    }
}
