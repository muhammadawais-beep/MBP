@extends('layouts.app')
@section('title', 'Purchase Report')
@section('content')
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.purchases') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-medium">Date From</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-medium">Date To</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ $dateTo }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('reports.purchases.pdf') }}?date_from={{ $dateFrom }}&date_to={{ $dateTo }}" class="btn btn-danger btn-sm">
                    <i class="bi bi-file-pdf me-1"></i>Export PDF
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body d-flex justify-content-between">
        <div><div class="text-muted small">Total Purchase Orders</div><div class="fs-4 fw-bold">{{ $purchaseOrders->count() }}</div></div>
        <div><div class="text-muted small">Total Value</div><div class="fs-4 fw-bold">RM {{ number_format($totalValue, 2) }}</div></div>
    </div>
</div>

<div class="card">
    <div class="card-header">Purchase Orders — {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }} to {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}</div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light">
                <tr><th>PO Number</th><th>Supplier</th><th>Order Date</th><th>Status</th><th class="text-end">Value</th></tr>
            </thead>
            <tbody>
                @forelse($purchaseOrders as $po)
                <tr>
                    <td><a href="{{ route('purchase-orders.show', $po) }}">{{ $po->po_number }}</a></td>
                    <td>{{ $po->supplier->name }}</td>
                    <td>{{ $po->order_date->format('d M Y') }}</td>
                    <td><span class="badge bg-{{ $po->status === 'received' ? 'success' : ($po->status === 'approved' ? 'primary' : 'secondary') }}">{{ ucfirst($po->status) }}</span></td>
                    <td class="text-end">RM {{ number_format($po->items->sum(fn($i) => $i->quantity * $i->unit_price), 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No purchase orders in this period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
