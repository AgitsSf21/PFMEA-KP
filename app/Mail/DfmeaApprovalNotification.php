<?php

namespace App\Mail;

use App\Models\DfmeaHeader;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class DfmeaApprovalNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $dfmea;
    public $approver;
    public $directLink;

    public function __construct(DfmeaHeader $dfmea, User $approver)
    {
        $this->dfmea    = $dfmea;
        $this->approver = $approver;
        $this->directLink = route('dfmea.show', $dfmea->id);
    }

    public function build()
    {
        return $this->subject('Approval Required: DFMEA Document ' . $this->dfmea->document_number)
                    ->view('emails.dfmea_approval');
    }
}
