@extends('layouts.app')
@section('title', 'Delivery Order - ' . $deliveryOrder->do_number)
@section('content')
<div class="row g-3">
<div class="col-md-8">
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>DO: <strong>{{ $deliveryOrder->do_number }}</strong></span>
        <div>
            @if($deliveryOrder->status === 'draft')
            <form action="{{ route('delivery-orders.approve', $deliveryOrder) }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-success btn-sm" onclick="return confirm('Approve this delivery order?')">
                    <i class="bi bi-check-circle me-1"></i>Approve
                </button>
            </form>
            @endif
            @if($deliveryOrder->status === 'approved')
            <form action="{{ route('delivery-orders.deliver', $deliveryOrder) }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn-primary btn-sm" onclick="return confirm('Mark as delivered? This will deduct inventory.')">
                    <i class="bi bi-truck me-1"></i>Mark Delivered
                </button>
            </form>
            @endif
            <a href="{{ route('delivery-orders.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Back</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <div class="small text-muted">Customer</div>
                <div class="fw-semibold">{{ $deliveryOrder->customer->name }}</div>
                <div class="small text-muted">{{ $deliveryOrder->customer->contact_person }} | {{ $deliveryOrder->customer->phone }}</div>
            </div>
            <div class="col-md-4">
                <div class="small text-muted">Delivery Date</div>
                <div class="fw-semibold">{{ $deliveryOrder->delivery_date->format('d M Y') }}</div>
            </div>
            <div class="col-md-4">
                <div class="small text-muted">Created By</div>
                <div class="fw-semibold">{{ $deliveryOrder->user->name }}</div>
            </div>
        </div>
        @if($deliveryOrder->notes)
        <div class="alert alert-light border-start border-primary border-3 py-2 mb-3">
            <small>{{ $deliveryOrder->notes }}</small>
        </div>
        @endif

        <table class="table table-sm table-bordered">
            <thead class="table-light">
                <tr><th>Product</th><th class="text-end">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach($deliveryOrder->items as $item)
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
                    <th class="text-end">RM {{ number_format($deliveryOrder->items->sum(fn($i) => $i->quantity * $i->unit_price), 2) }}</th>
                </tr>
            </tfoot>
        </table>

        @if($deliveryOrder->salesInvoice)
        <div class="alert alert-info">
            <i class="bi bi-receipt me-2"></i>
            Sales Invoice: <a href="{{ route('sales-invoices.show', $deliveryOrder->salesInvoice) }}">{{ $deliveryOrder->salesInvoice->invoice_number }}</a>
            <span class="badge bg-{{ $deliveryOrder->salesInvoice->status === 'paid' ? 'success' : ($deliveryOrder->salesInvoice->status === 'partial' ? 'warning' : 'danger') }} ms-2">{{ ucfirst($deliveryOrder->salesInvoice->status) }}</span>
        </div>
        @endif
    </div>
</div>
</div>
<div class="col-md-4">
<div class="card">
    <div class="card-header">Status</div>
    <div class="card-body">
        <span class="badge fs-6 bg-{{ $deliveryOrder->status === 'delivered' ? 'success' : ($deliveryOrder->status === 'approved' ? 'primary' : ($deliveryOrder->status === 'cancelled' ? 'danger' : 'secondary')) }}">
            {{ strtoupper($deliveryOrder->status) }}
        </span>
        <div class="mt-2 small text-muted">{{ $deliveryOrder->created_at->format('d M Y H:i') }}</div>
    </div>
</div>
</div>
</div>
@endsection
