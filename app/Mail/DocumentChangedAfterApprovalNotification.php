<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DocumentChangedAfterApprovalNotification extends Mailable
{
    use Queueable, SerializesModels;

    public string $portalType;
    public $doc;
    public $editor;
    public string $changeType;
    public ?string $notes;
    public User $recipient;
    public string $directLink;
    public string $docNumber;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(
        string $portalType,
        $doc,
        $editor,
        string $changeType,
        ?string $notes,
        User $recipient,
        string $directLink
    ) {
        $this->portalType = $portalType;
        $this->doc        = $doc;
        $this->editor     = $editor;
        $this->changeType = $changeType;
        $this->notes      = $notes;
        $this->recipient  = $recipient;
        $this->directLink = $directLink;
        $this->docNumber  = $doc->document_number ?? $doc->pfmea_number ?? ('DOC-' . $doc->id);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("[PEMBERITAHUAN PERUBAHAN] Dokumen {$this->portalType} {$this->docNumber} Telah Diperbarui")
                    ->view('emails.document_changed_after_approval');
    }
}
