@extends('layouts.app')

@section('title', 'Invite Team Member')

@section('content')
<div style="max-width:500px;">
    <h1 style="margin-bottom:4px;">Invite Team Member</h1>
    <p class="text-muted" style="margin-bottom:16px;">Company: <strong>{{ Auth::user()->company->name }}</strong></p>

    <div class="card">
        <form method="POST" action="{{ route('admin.invite.send') }}">
            @csrf

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>

            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="">-- Select Role --</option>
                <option value="member" {{ old('role') === 'member' ? 'selected' : '' }}>Member</option>
                <option value="sales" {{ old('role') === 'sales' ? 'selected' : '' }}>Sales</option>
                <option value="manager" {{ old('role') === 'manager' ? 'selected' : '' }}>Manager</option>
            </select>

            <button type="submit" class="btn">Send Invitation</button>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary" style="margin-left:8px;">Cancel</a>
        </form>
    </div>
</div>
@endsection
