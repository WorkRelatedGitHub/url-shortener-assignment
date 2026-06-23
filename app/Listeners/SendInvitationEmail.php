<?php

namespace App\Listeners;

use App\Events\InvitationCreated;
use App\Mail\InvitationMail;
use Illuminate\Support\Facades\Mail;

class SendInvitationEmail
{
    /**
     * Handle the event.
     */
    public function handle(InvitationCreated $event): void
    {
        $invitation = $event->invitation
            ->load([
                'company',
                'invitedBy'
            ]);
logger('Invitation Mail Triggered');
        Mail::to($invitation->email)
            ->send(new InvitationMail($invitation));
    }
}