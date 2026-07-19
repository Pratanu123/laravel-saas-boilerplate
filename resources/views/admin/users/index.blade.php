@extends('admin.layout')

@section('title', 'Users')
@section('subtitle', 'Cross-tenant directory (tenant scope bypassed for admins).')

@section('content')
<div class="panel">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Tenant</th>
                <th>Roles</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->tenant?->slug }}</td>
                    <td>{{ $user->roles->pluck('name')->join(', ') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="pagination">{{ $users->links('pagination::simple-bootstrap-3') }}</div>
</div>
@endsection
