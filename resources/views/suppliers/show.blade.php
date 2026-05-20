@extends('layouts.app')
@section('title', 'Supplier - ' . $supplier->name)
@section('content')
<div class="row g-3">
<div class="col-md-8">
<div class="card">
    <div class="card-header d-flex justify-content-between">
        {{ $supplier->name }}
        <div>
            <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-outline-primary">Edit</a>
            <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-outline-secondary ms-1">Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-md-4"><div class="small text-muted">Contact Person</div><div>{{ $supplier->contact_person ?? '-' }}</div></div>
            <div class="col-md-4"><div class="small text-muted">Phone</div><div>{{ $supplier->phone ?? '-' }}</div></div>
            <div class="col-md-4"><div class="small text-muted">Email</div><div>{{ $supplier->email ?? '-' }}</div></div>
            <div class="col-md-12"><div class="small text-muted">Address</div><div>{{ $supplier->address ?? '-' }}</div></div>
        </div>
        <h6 class="fw-semibold">Recent Purchase Orders</h6>
        <div class="table-responsive">
            <table class="table table-sm">
                <thead><tr><th>PO Number</th><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($supplier->purchaseOrders->take(10) as $po)
                    <tr>
                        <td><a href="{{ route('purchase-orders.show', $po) }}">{{ $po->po_number }}</a></td>
                        <td>{{ $po->order_date->format('d M Y') }}</td>
                        <td><span class="badge bg-secondary">{{ ucfirst($po->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-muted text-center">No purchase orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</div>
@endsection
