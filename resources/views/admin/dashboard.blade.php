@extends('admin.layout')

@section('title', 'Dashboard')
@section('subtitle', 'Landlord view across tenants, users, and billing.')

@section('content')
<div class="grid">
    <div class="panel stat"><span class="muted">Tenants</span><strong>{{ $tenantCount }}</strong></div>
    <div class="panel stat"><span class="muted">Users</span><strong>{{ $userCount }}</strong></div>
    <div class="panel stat"><span class="muted">Active plans</span><strong>{{ $planCount }}</strong></div>
    <div class="panel stat"><span class="muted">Live subscriptions</span><strong>{{ $activeSubscriptions }}</strong></div>
</div>

<div class="panel" style="margin-top: 1rem;">
    <h2 style="margin: 0 0 .75rem; font-size: 1.05rem;">Recent tenants</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Slug</th>
                <th>Domain</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recentTenants as $tenant)
                <tr>
                    <td>{{ $tenant->name }}</td>
                    <td><code>{{ $tenant->slug }}</code></td>
                    <td>{{ $tenant->domain ?: '—' }}</td>
                    <td><span class="badge {{ $tenant->status }}">{{ $tenant->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="4">No tenants yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
