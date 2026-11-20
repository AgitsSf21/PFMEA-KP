<?php

namespace App\Mail;

use App\Models\Pica;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class NeedSupportTeamNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $pica;
    public $actionType;
    public $userName;
    public $userRole;
    public $magicLink;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Pica $pica, $actionType, $userId, $userRole)
    {
        $this->pica = $pica;
        $this->actionType = $actionType;
        $this->userName = null;
        $this->userRole = $userRole;

        // Get user name
        $user = \App\Models\User::find($userId);
        if ($user) {
            $this->userName = $user->name;
        }

        // Direct link to Claim PICA Document Detail page (requires standard login)
        $this->magicLink = route('claim.pica.show', $pica->id);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $actionTypeLabel = $this->actionType === 'temporary' ? 'Temporary' : 'Permanent';
        $roleLabel = $this->userRole === 'dept_head' ? 'Department Head' : 'Supervisor';

        return $this->subject("Upload Evidence Required - PICA {$this->pica->nomor_pica} ({$actionTypeLabel} Action)")
                    ->view('emails.need_support_team_notification');
    }
}
