@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<h1 style="margin-bottom:16px;">Client Admin Dashboard</h1>
<p class="text-muted" style="margin-bottom:16px;">Company: <strong>{{ Auth::user()->company->name }}</strong></p>


<div class="card">
    <h2>Generate Short URL</h2>
    <form method="POST" action="{{ route('urls.store') }}">
        @csrf
        <label for="original_url">Long URL</label>
        <input type="url" id="original_url" name="original_url"
            placeholder="e.g. https://example.com/some/very/long/path" value="{{ old('original_url') }}" required>
        <button type="submit" class="btn">Generate</button>
    </form>
</div>


<div class="card">
    <div class="flex" style="justify-content:space-between;margin-bottom:12px;">
        <h2>Generated Short URLs</h2>
        <a href="{{ route('admin.invite.form') }}" class="btn btn-sm">+ Invite Member</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Short URL</th>
                <th>Original URL</th>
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
                <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="{{ $url->original_url }}">
                    {{ $url->original_url }}
                </td>
                <td>{{ $url->user->name }}</td>
                <td>{{ $url->clicks }}</td>
                <td class="text-muted">{{ $url->created_at->format('d M Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-muted" style="text-align:center;padding:20px;">No short URLs yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-2">{{ $shortUrls->links() }}</div>
</div>


<div class="card">
    <div class="flex" style="justify-content:space-between;margin-bottom:12px;">
        <h2>Team Members</h2>
        <a href="{{ route('admin.invitations') }}" class="btn btn-secondary btn-sm">View Invitations</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Total URLs</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $member)
            <tr>
                <td>{{ $member->name }}</td>
                <td>{{ $member->email }}</td>
                <td><span class="badge badge-{{ $member->role }}">{{ $member->role }}</span></td>
                <td>{{ $member->shortUrls()->count() }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
