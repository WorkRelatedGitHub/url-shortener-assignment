@extends('layouts.app')

@section('title', 'Create Short URL')

@section('content')
<div style="max-width:600px;">
    <h1 style="margin-bottom:16px;">Create Short URL</h1>
    <div class="card">
        <form method="POST" action="{{ route('urls.store') }}">
            @csrf
            <label for="original_url">Long URL</label>
            <input type="url" id="original_url" name="original_url"
                placeholder="https://example.com/very/long/url"
                value="{{ old('original_url') }}" required>
            <button type="submit" class="btn">Generate Short URL</button>
        </form>
    </div>
    <a href="{{ route('dashboard') }}">← Back to Dashboard</a>
</div>
@endsection
