@extends('admin.layout')

@section('title', 'Tenants')
@section('subtitle', 'Shared-database tenancy with slug/domain resolution and status controls.')

@section('content')
<div class="panel">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Slug</th>
                <th>Domain</th>
                <th>Users</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($tenants as $tenant)
                <tr>
                    <td>{{ $tenant->name }}</td>
                    <td><code>{{ $tenant->slug }}</code></td>
                    <td>{{ $tenant->domain ?: '—' }}</td>
                    <td>{{ $tenant->users_count }}</td>
                    <td><span class="badge {{ $tenant->status }}">{{ $tenant->status }}</span></td>
                    <td>
                        <form method="POST" action="{{ route('admin.tenants.status', $tenant) }}">
                            @csrf
                            @method('PATCH')
                            @if ($tenant->status === 'active')
                                <input type="hidden" name="status" value="suspended">
                                <button class="btn warn" type="submit">Suspend</button>
                            @else
                                <input type="hidden" name="status" value="active">
                                <button class="btn secondary" type="submit">Activate</button>
                            @endif
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="pagination">{{ $tenants->links('pagination::simple-bootstrap-3') }}</div>
</div>
@endsection
