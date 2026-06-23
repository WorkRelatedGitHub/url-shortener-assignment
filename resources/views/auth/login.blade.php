@extends('layouts.app')

@section('title', 'Login — URL Shortener')

@section('content')
<div style="max-width:420px;margin:60px auto;">
    <div class="card">
        <h2>Sembark URL Shortener</h2>
        <p class="text-muted" style="margin-bottom:20px;">Sign in to your account</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                placeholder="e.g. john@example.com" required autofocus>
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>

            <button type="submit" class="btn" style="width:100%;margin-top:4px;">Login</button>
        </form>
    </div>
    <p class="text-muted" style="text-align:center;margin-top:12px;">
        Have an invitation? Check your email for the invite link.
    </p>
</div>
@endsection
