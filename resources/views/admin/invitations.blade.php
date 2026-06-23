@extends('layouts.app')

@section('title', 'Invitations')

@section('content')
<div class="flex" style="justify-content:space-between;margin-bottom:16px;">
    <h1>Team Invitations</h1>
    <a href="{{ route('admin.invite.form') }}" class="btn">+ Invite Member</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Email</th>
                <th>Role</th>
                <th>Invited By</th>
                <th>Status</th>
                <th>Sent At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invitations as $invitation)
            <tr>
                <td>{{ $invitation->email }}</td>
                <td><span class="badge badge-{{ $invitation->role }}">{{ $invitation->role }}</span></td>
                <td>{{ $invitation->invitedBy->name }}</td>
                <td>
                    @if($invitation->accepted_at)
                        <span style="color:green;">✓ Accepted {{ $invitation->accepted_at->format('d M Y') }}</span>
                    @else
                        <span style="color:orange;">Pending</span>
                    @endif
                </td>
                <td class="text-muted">{{ $invitation->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-muted" style="text-align:center;padding:20px;">No invitations sent yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
