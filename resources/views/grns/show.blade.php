@extends('layouts.app')
@section('title', 'GRN - ' . $grn->grn_number)
@section('content')
<div class="row g-3">
<div class="col-md-8">
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>GRN: <strong>{{ $grn->grn_number }}</strong></span>
        <div>
            @if($grn->status === 'draft')
            <form action="{{ route('grns.confirm', $grn) }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-success btn-sm" onclick="return confirm('Confirm this GRN? This will update inventory.')">
                    <i class="bi bi-check-circle me-1"></i>Confirm & Update Inventory
                </button>
            </form>
            @endif
            <a href="{{ route('grns.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="small text-muted">Purchase Order</div>
                <div class="fw-semibold">{{ $grn->purchaseOrder->po_number }}</div>
            </div>
            <div class="col-md-4">
                <div class="small text-muted">Supplier</div>
                <div class="fw-semibold">{{ $grn->supplier->name }}</div>
            </div>
            <div class="col-md-4">
                <div class="small text-muted">Received Date</div>
                <div class="fw-semibold">{{ $grn->received_date->format('d M Y') }}</div>
            </div>
        </div>
        @if($grn->notes)
        <div class="alert alert-light border-start border-primary border-3 py-2 mb-3">
            <small>{{ $grn->notes }}</small>
        </div>
        @endif

        <table class="table table-sm table-bordered">
            <thead class="table-light">
                <tr><th>Product</th><th class="text-end">Ordered</th><th class="text-end">Received</th><th class="text-end">Unit Price</th><th class="text-end">Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach($grn->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td class="text-end">{{ $item->ordered_quantity }} {{ $item->product->unit->abbreviation }}</td>
                    <td class="text-end">{{ $item->received_quantity }} {{ $item->product->unit->abbreviation }}</td>
                    <td class="text-end">RM {{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-end">RM {{ number_format($item->received_quantity * $item->unit_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total</th>
                    <th class="text-end">RM {{ number_format($grn->items->sum(fn($i) => $i->received_quantity * $i->unit_price), 2) }}</th>
                </tr>
            </tfoot>
        </table>

        @if($grn->purchaseInvoice)
        <div class="alert alert-info mt-3">
            <i class="bi bi-receipt me-2"></i>
            Purchase Invoice: <a href="{{ route('purchase-invoices.show', $grn->purchaseInvoice) }}">{{ $grn->purchaseInvoice->invoice_number }}</a>
            <span class="badge bg-{{ $grn->purchaseInvoice->status === 'paid' ? 'success' : ($grn->purchaseInvoice->status === 'partial' ? 'warning' : 'danger') }} ms-2">{{ ucfirst($grn->purchaseInvoice->status) }}</span>
        </div>
        @endif
    </div>
</div>
</div>
<div class="col-md-4">
<div class="card">
    <div class="card-header">Status</div>
    <div class="card-body">
        <span class="badge fs-6 bg-{{ $grn->status === 'confirmed' ? 'success' : 'secondary' }}">{{ strtoupper($grn->status) }}</span>
        <div class="mt-2 small text-muted">Created by: {{ $grn->user->name }}</div>
        <div class="small text-muted">{{ $grn->created_at->format('d M Y H:i') }}</div>
    </div>
</div>
</div>
</div>
@endsection
