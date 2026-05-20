@extends('layouts.app')
@section('title', 'Customer - ' . $customer->name)
@section('content')
<div class="row g-3">
<div class="col-md-8">
<div class="card">
    <div class="card-header d-flex justify-content-between">
        {{ $customer->name }}
        <div>
            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-primary">Edit</a>
            <a href="{{ route('customers.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-md-4"><div class="small text-muted">Contact Person</div><div>{{ $customer->contact_person ?? '-' }}</div></div>
            <div class="col-md-4"><div class="small text-muted">Phone</div><div>{{ $customer->phone ?? '-' }}</div></div>
            <div class="col-md-4"><div class="small text-muted">Email</div><div>{{ $customer->email ?? '-' }}</div></div>
            <div class="col-md-12"><div class="small text-muted">Address</div><div>{{ $customer->address ?? '-' }}</div></div>
        </div>
        <h6 class="fw-semibold">Recent Delivery Orders</h6>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead><tr><th>DO Number</th><th>Delivery Date</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($customer->deliveryOrders->take(10) as $do)
                    <tr>
                        <td><a href="{{ route('delivery-orders.show', $do) }}">{{ $do->do_number }}</a></td>
                        <td>{{ $do->delivery_date->format('d M Y') }}</td>
                        <td><span class="badge bg-{{ $do->status === 'delivered' ? 'success' : 'secondary' }}">{{ ucfirst($do->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-muted text-center">No delivery orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</div>
@endsection
