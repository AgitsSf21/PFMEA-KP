<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\PfmeaHeader;
use App\Models\PfmeaApproval;
use Illuminate\Support\Facades\URL;

class PfmeaApprovalNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $pfmea;
    public $approval;
    public $directLink;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(PfmeaHeader $pfmea, PfmeaApproval $approval)
    {
        $this->pfmea = $pfmea;
        $this->approval = $approval;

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
        return $this->subject('Approval Diperlukan: PFMEA Document ' . $this->pfmea->pfmea_number)
                    ->view('emails.pfmea_approval');
    }
}
