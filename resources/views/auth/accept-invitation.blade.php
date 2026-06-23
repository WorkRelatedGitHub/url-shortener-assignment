@extends('layouts.app')

@section('title', 'Accept Invitation')

@section('content')
<div style="max-width:440px;margin:60px auto;">
    <div class="card">
        <h2>You're Invited!</h2>
        <p class="text-muted" style="margin-bottom:4px;">
            You've been invited to join <strong>{{ $invitation->company->name }}</strong>
            as a <span class="badge badge-{{ $invitation->role }}">{{ $invitation->role }}</span>.
        </p>
        <p style="margin-bottom:20px;font-size:0.9rem;color:#555;">Email: {{ $invitation->email }}</p>

        <form method="POST" action="{{ route('invitation.accept', $invitation->token) }}">
            @csrf

            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required minlength="8">

            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>

            <button type="submit" class="btn" style="width:100%;margin-top:4px;">Create Account</button>
        </form>
    </div>
</div>
@endsection
