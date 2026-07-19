@extends('admin.layout')

@section('title', 'Subscriptions')
@section('subtitle', 'Tenant billing state after subscribe/cancel flows.')

@section('content')
<div class="panel">
    <table>
        <thead>
            <tr>
                <th>Tenant</th>
                <th>Plan</th>
                <th>Status</th>
                <th>Provider</th>
                <th>Period ends</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($subscriptions as $subscription)
                <tr>
                    <td>{{ $subscription->tenant?->slug }}</td>
                    <td>{{ $subscription->plan?->name }}</td>
                    <td><span class="badge">{{ $subscription->status }}</span></td>
                    <td>{{ $subscription->provider }}</td>
                    <td>{{ optional($subscription->current_period_ends_at)->toDateString() ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5">No subscriptions yet. Hit <code>POST /api/v1/billing/subscribe</code>.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $subscriptions->links('pagination::simple-bootstrap-3') }}</div>
</div>
@endsection
