<h2>Company Invitation</h2>

<p>Hello,</p>

<p>
    You have been invited to join
    <strong>{{ $invitation->company->name }}</strong>
    as a
    <strong>{{ ucfirst($invitation->role) }}</strong>.
</p>

<p>
    Invitation sent by:
    <strong>{{ $invitation->invitedBy->name }}</strong>
    ({{ $invitation->invitedBy->email }})
</p>

<p>
    Click the link below to accept the invitation:
</p>

<p>
    <a href="{{ route('invitation.show', $invitation->token) }}">
        Accept Invitation
    </a>
</p>