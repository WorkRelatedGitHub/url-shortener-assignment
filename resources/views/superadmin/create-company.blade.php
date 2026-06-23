@extends('layouts.app')

@section('title', 'Create Company')

@section('content')
<div style="max-width:500px;">
    <h1 style="margin-bottom:16px;">Create New Company</h1>
    <div class="card">
        <form method="POST" action="{{ route('superadmin.companies.store') }}">
            @csrf
            <label for="name">Company Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>

            <button type="submit" class="btn">Create Company</button>
            <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary" style="margin-left:8px;">Cancel</a>
        </form>
    </div>
</div>
@endsection
