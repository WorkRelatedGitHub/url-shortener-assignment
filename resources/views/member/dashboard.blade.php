@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 style="margin-bottom:4px;">Dashboard</h1>
<p class="text-muted" style="margin-bottom:16px;">
    Company: <strong>{{ Auth::user()->company->name }}</strong>
</p>

<div class="card">
    <h2>Generate Short URL</h2>
    <form method="POST" action="{{ route('urls.store') }}">
        @csrf
        <label for="original_url">Long URL</label>
        <input type="url" id="original_url" name="original_url"
            placeholder="e.g. https://example.com/some/very/long/path"
            value="{{ old('original_url') }}" required>
        <button type="submit" class="btn">Generate</button>
    </form>
</div>


<div class="card">
    <h2>My Short URLs</h2>

    <table>
        <thead>
            <tr>
                <th>Short URL</th>
                <th>Original URL</th>
                <th>Clicks</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @forelse($shortUrls as $url)
            <tr>
                <td>
                    <a href="{{ route('short-url.resolve', $url->short_code) }}" target="_blank">
                        /s/{{ $url->short_code }}
                    </a>
                </td>
                <td style="max-width:260px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $url->original_url }}">
                    {{ $url->original_url }}
                </td>
                <td>{{ $url->clicks }}</td>
                <td class="text-muted">{{ $url->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-muted" style="text-align:center;padding:20px;">
                    You haven't created any short URLs yet.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-2">{{ $shortUrls->links() }}</div>
</div>
@endsection
