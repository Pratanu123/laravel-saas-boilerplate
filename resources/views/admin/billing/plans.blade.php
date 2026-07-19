@extends('admin.layout')

@section('title', 'Plans')
@section('subtitle', 'Catalog consumed by the billing API and Fake/Stripe gateways.')

@section('content')
<div class="panel">
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Slug</th>
                <th>Price</th>
                <th>Active</th>
                <th>Features</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($plans as $plan)
                <tr>
                    <td>{{ $plan->name }}</td>
                    <td><code>{{ $plan->slug }}</code></td>
                    <td>{{ $plan->priceLabel() }}</td>
                    <td>{{ $plan->is_active ? 'yes' : 'no' }}</td>
                    <td>{{ implode(', ', $plan->features ?? []) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
