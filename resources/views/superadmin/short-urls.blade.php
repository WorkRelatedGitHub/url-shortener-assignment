@extends('layouts.app')

@section('title', 'All Short URLs — SuperAdmin')

@section('content')
<div class="flex" style="justify-content:space-between;margin-bottom:16px;">
    <h1>All Short URLs</h1>
    <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary btn-sm">← Back</a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Short URL</th>
                <th>Original URL</th>
                <th>Company</th>
                <th>Created By</th>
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
                <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    <span title="{{ $url->original_url }}">{{ $url->original_url }}</span>
                </td>
                <td>{{ $url->company->name }}</td>
                <td>{{ $url->user->name }}</td>
                <td>{{ $url->clicks }}</td>
                <td class="text-muted">{{ $url->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-muted" style="text-align:center;padding:20px;">No short URLs created yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-2">{{ $shortUrls->links() }}</div>
</div>
@endsection
