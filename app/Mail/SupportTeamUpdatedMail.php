<?php

namespace App\Mail;

use App\Models\Pica;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SupportTeamUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pica;
    public $departmentName;
    public $roleName;
    public $evidencePath;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Pica $pica, $departmentName, $roleName, $evidencePath = null)
    {
        $this->pica = $pica;
        $this->departmentName = $departmentName;
        $this->roleName = $roleName;
        $this->evidencePath = $evidencePath;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $mail = $this->subject("Pemberitahuan Support Team Updated - PICA {$this->pica->nomor_pica}")
            ->view('emails.support_team_updated');

        if ($this->evidencePath && file_exists(public_path($this->evidencePath))) {
            $mail->attach(public_path($this->evidencePath));
        }

        return $mail;
    }
}
