<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Pica;
use App\Models\PfmeaHeader;

class PfmeaUpdatedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $pica;
    public $pfmea;
    public $excelPath;
    public $fileName;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Pica $pica, PfmeaHeader $pfmea, $excelPath, $fileName)
    {
        $this->pica = $pica;
        $this->pfmea = $pfmea;
        $this->excelPath = $excelPath;
        $this->fileName = $fileName;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $mail = $this->subject('Pemberitahuan Update PFMEA - Claim ' . $this->pica->nomor_pica)
                    ->view('emails.pfmea_updated');

        if ($this->excelPath && file_exists($this->excelPath)) {
            $mail->attach($this->excelPath, [
                'as' => $this->fileName,
                'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }

        return $mail;
    }
}
