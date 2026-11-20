<?php

namespace App\Mail;

use App\Models\QcpcHeader;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class QcpcApprovedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $qcpc;
    public $recipient;
    public $approvedBy;
    public $directLink;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(QcpcHeader $qcpc, User $recipient, User $approvedBy)
    {
        $this->qcpc = $qcpc;
        $this->recipient = $recipient;
        $this->approvedBy = $approvedBy;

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
        return $this->subject('Dokumen QCPC Telah Disetujui: ' . $this->qcpc->document_number . ' (Final Approved)')
                    ->view('emails.qcpc_approved');
    }
}
