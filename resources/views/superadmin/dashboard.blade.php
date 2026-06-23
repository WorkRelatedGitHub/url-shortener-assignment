@extends('layouts.app')

@section('title', 'Super Admin Dashboard')

@section('content')
<div class="flex" style="justify-content:space-between;margin-bottom:16px;">
    <h1>Super Admin Dashboard</h1>
    <a href="{{ route('superadmin.companies.create') }}" class="btn">+ New Company</a>
</div>

<div class="card">
    <div class="flex" style="justify-content:space-between;margin-bottom:12px;">
        <h2>Clients</h2>
        <a href="{{ route('superadmin.short-urls') }}" class="btn btn-secondary btn-sm">View All Short URLs</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Company Name</th>
                <th>Slug</th>
                <th>Total Members</th>
                <th>Total URLs</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($companies as $company)
            <tr>
                <td>{{ $company->name }}</td>
                <td class="text-muted">{{ $company->slug }}</td>
                <td>{{ $company->users_count }}</td>
                <td>{{ $company->short_urls_count }}</td>
                <td>
                    <a href="{{ route('superadmin.invite.form', $company) }}" class="btn btn-sm">Invite</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-muted" style="text-align:center;padding:20px;">
                    No companies yet. <a href="{{ route('superadmin.companies.create') }}">Create one</a>.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-2">{{ $companies->links() }}</div>
</div>
@endsection
