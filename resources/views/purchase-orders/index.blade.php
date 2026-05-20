@extends('layouts.app')
@section('title', 'Purchase Orders')
@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('purchase-orders.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>New Purchase Order</a>
</div>
<div class="card">
    <div class="card-header">All Purchase Orders</div>
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0">
            <thead><tr><th>PO Number</th><th>Supplier</th><th>Order Date</th><th>Expected Delivery</th><th>Status</th><th>Created By</th><th></th></tr></thead>
            <tbody>
                @forelse($purchaseOrders as $po)
                <tr>
                    <td class="fw-medium">{{ $po->po_number }}</td>
                    <td>{{ $po->supplier->name }}</td>
                    <td>{{ $po->order_date->format('d M Y') }}</td>
                    <td>{{ $po->expected_delivery_date ? $po->expected_delivery_date->format('d M Y') : '-' }}</td>
                    <td>
                        <span class="badge bg-{{ $po->status === 'approved' ? 'success' : ($po->status === 'received' ? 'primary' : ($po->status === 'cancelled' ? 'danger' : 'secondary')) }}">
                            {{ ucfirst($po->status) }}
                        </span>
                    </td>
                    <td class="small text-muted">{{ $po->user->name }}</td>
                    <td class="text-end">
                        <a href="{{ route('purchase-orders.show', $po) }}" class="btn btn-sm btn-outline-info py-0 px-2">View</a>
                        @if($po->status === 'draft')
                        <a href="{{ route('purchase-orders.edit', $po) }}" class="btn btn-sm btn-outline-primary py-0 px-2">Edit</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No purchase orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($purchaseOrders->hasPages())
    <div class="card-footer">{{ $purchaseOrders->links() }}</div>
    @endif
</div>
@endsection
