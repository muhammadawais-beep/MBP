@extends('layouts.app')
@section('title', 'Delivery Orders')
@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('delivery-orders.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>New Delivery Order</a>
</div>
<div class="card">
    <div class="card-header">All Delivery Orders</div>
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0">
            <thead><tr><th>DO Number</th><th>Customer</th><th>Delivery Date</th><th>Status</th><th>Created By</th><th></th></tr></thead>
            <tbody>
                @forelse($deliveryOrders as $do)
                <tr>
                    <td class="fw-medium">{{ $do->do_number }}</td>
                    <td>{{ $do->customer->name }}</td>
                    <td>{{ $do->delivery_date->format('d M Y') }}</td>
                    <td>
                        <span class="badge bg-{{ $do->status === 'delivered' ? 'success' : ($do->status === 'approved' ? 'primary' : ($do->status === 'cancelled' ? 'danger' : 'secondary')) }}">
                            {{ ucfirst($do->status) }}
                        </span>
                    </td>
                    <td class="small text-muted">{{ $do->user->name }}</td>
                    <td class="text-end">
                        <a href="{{ route('delivery-orders.show', $do) }}" class="btn btn-sm btn-outline-info py-0 px-2">View</a>
                        @if($do->status === 'draft')
                        <a href="{{ route('delivery-orders.edit', $do) }}" class="btn btn-sm btn-outline-primary py-0 px-2">Edit</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No delivery orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($deliveryOrders->hasPages())
    <div class="card-footer">{{ $deliveryOrders->links() }}</div>
    @endif
</div>
@endsection
