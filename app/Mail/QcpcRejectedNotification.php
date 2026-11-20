<?php

namespace App\Mail;

use App\Models\QcpcHeader;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class QcpcRejectedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $qcpc;
    public $recipient;
    public $rejectedBy;
    public $notes;
    public $directLink;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(QcpcHeader $qcpc, User $recipient, User $rejectedBy, string $notes)
    {
        $this->qcpc = $qcpc;
        $this->recipient = $recipient;
        $this->rejectedBy = $rejectedBy;
        $this->notes = $notes;

        // Direct link to QCPC Document Detail page (requires standard login)
        $this->directLink = route('qcpc.show', $qcpc->id);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Revisi Diperlukan: Dokumen QCPC ' . $this->qcpc->document_number . ' Ditolak')
                    ->view('emails.qcpc_rejected');
    }
}
