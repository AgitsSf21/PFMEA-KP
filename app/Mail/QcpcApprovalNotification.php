<?php

namespace App\Mail;

use App\Models\QcpcHeader;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class QcpcApprovalNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $qcpc;
    public $approver;
    public $directLink;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(QcpcHeader $qcpc, User $approver)
    {
        $this->qcpc = $qcpc;
        $this->approver = $approver;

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
        return $this->subject('Approval Required: QCPC Document ' . $this->qcpc->document_number)
                    ->view('emails.qcpc_approval');
    }
}
