<?php

namespace App\Mail;

use App\Models\Pica;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PicaApprovedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $pica;
    public $documentType;
    public $pdfContent;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Pica $pica, $documentType = 'PICA Approved', $pdfContent = null)
    {
        $this->pica = $pica;
        $this->documentType = $documentType;
        $this->pdfContent = $pdfContent;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $mail = $this->subject('Permintaan Update ' . $this->documentType . ' dari PICA No: ' . $this->pica->nomor_pica)
                    ->view('emails.pica_approved', [
                        'pica' => $this->pica,
                        'documentType' => $this->documentType,
                        'pdfContent' => $this->pdfContent,
                    ]);

        if ($this->pdfContent) {
            $mail = $mail->attachData($this->pdfContent, 'PICA_' . $this->pica->nomor_pica . '.pdf', [
                'mime' => 'application/pdf',
            ]);
        }

        return $mail;
    }
}
