<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Pica;
use App\Models\PicaApproval;
use Illuminate\Support\Facades\URL;

class PicaApprovalNotificationAuth extends Mailable
{
    use Queueable, SerializesModels;

    public $pica;
    public $approval;
    public $directLink;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Pica $pica, PicaApproval $approval)
    {
        $this->pica = $pica;
        $this->approval = $approval;
        $this->directLink = route('claim.pica.show', $pica->id);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Approval Diperlukan: Claim PICA ' . $this->pica->pfmea_number)
                    ->view('emails.pica_approval_auth');
    }
}
