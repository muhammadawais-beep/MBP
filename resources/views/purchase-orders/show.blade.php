@extends('layouts.app')
@section('title', 'Purchase Order - ' . $purchaseOrder->po_number)
@section('content')
<div class="row g-3">
<div class="col-md-8">
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Purchase Order: <strong>{{ $purchaseOrder->po_number }}</strong></span>
        <div>
            @if($purchaseOrder->status === 'draft')
            <form action="{{ route('purchase-orders.approve', $purchaseOrder) }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-success btn-sm" onclick="return confirm('Approve this PO?')">
                    <i class="bi bi-check-circle me-1"></i>Approve
                </button>
            </form>
            <a href="{{ route('purchase-orders.edit', $purchaseOrder) }}" class="btn btn-outline-primary btn-sm ms-1">Edit</a>
            @endif
            @if($purchaseOrder->status === 'approved')
            <a href="{{ route('grns.create') }}?po={{ $purchaseOrder->id }}" class="btn btn-info btn-sm">Create GRN</a>
            @endif
            <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="small text-muted">Supplier</div>
                <div class="fw-semibold">{{ $purchaseOrder->supplier->name }}</div>
                <div class="small text-muted">{{ $purchaseOrder->supplier->contact_person }} | {{ $purchaseOrder->supplier->phone }}</div>
            </div>
            <div class="col-md-3">
                <div class="small text-muted">Order Date</div>
                <div class="fw-semibold">{{ $purchaseOrder->order_date->format('d M Y') }}</div>
            </div>
            <div class="col-md-3">
                <div class="small text-muted">Expected Delivery</div>
                <div class="fw-semibold">{{ $purchaseOrder->expected_delivery_date ? $purchaseOrder->expected_delivery_date->format('d M Y') : 'N/A' }}</div>
            </div>
        </div>
        @if($purchaseOrder->notes)
        <div class="alert alert-light border-start border-primary border-3 py-2 mb-3">
            <small>{{ $purchaseOrder->notes }}</small>
        </div>
        @endif

        <table class="table table-sm table-bordered mb-0">
            <thead class="table-light">
                <tr><th>Product</th><th class="text-end">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach($purchaseOrder->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td class="text-end">{{ $item->quantity }} {{ $item->product->unit->abbreviation }}</td>
                    <td class="text-end">RM {{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-end">RM {{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total</th>
                    <th class="text-end">RM {{ number_format($purchaseOrder->items->sum(fn($i) => $i->quantity * $i->unit_price), 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

@if($purchaseOrder->goodsReceivedNotes->count())
<div class="card">
    <div class="card-header">Associated GRNs</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>GRN No</th><th>Received Date</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @foreach($purchaseOrder->goodsReceivedNotes as $grn)
                <tr>
                    <td>{{ $grn->grn_number }}</td>
                    <td>{{ $grn->received_date->format('d M Y') }}</td>
                    <td><span class="badge bg-{{ $grn->status === 'confirmed' ? 'success' : 'secondary' }}">{{ ucfirst($grn->status) }}</span></td>
                    <td><a href="{{ route('grns.show', $grn) }}" class="btn btn-xs btn-outline-info btn-sm py-0">View</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
</div>

<div class="col-md-4">
<div class="card">
    <div class="card-header">Status</div>
    <div class="card-body">
        <div class="mb-2">
            <span class="badge fs-6 bg-{{ $purchaseOrder->status === 'approved' ? 'success' : ($purchaseOrder->status === 'received' ? 'primary' : ($purchaseOrder->status === 'cancelled' ? 'danger' : 'secondary')) }}">
                {{ strtoupper($purchaseOrder->status) }}
            </span>
        </div>
        <div class="small text-muted">Created by: {{ $purchaseOrder->user->name }}</div>
        <div class="small text-muted">Created: {{ $purchaseOrder->created_at->format('d M Y H:i') }}</div>
    </div>
</div>
</div>
</div>
@endsection
