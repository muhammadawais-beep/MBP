@extends('layouts.app')
@section('title', 'Purchase Invoice - ' . $purchaseInvoice->invoice_number)
@section('content')
@php $payments = $purchaseInvoice->payments; @endphp
<div class="row g-3">
<div class="col-md-8">
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between">
        <span>Invoice: <strong>{{ $purchaseInvoice->invoice_number }}</strong></span>
        <a href="{{ route('purchase-invoices.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="small text-muted">Supplier</div>
                <div class="fw-semibold">{{ $purchaseInvoice->supplier->name }}</div>
            </div>
            <div class="col-md-3">
                <div class="small text-muted">Invoice Date</div>
                <div class="fw-semibold">{{ $purchaseInvoice->invoice_date->format('d M Y') }}</div>
            </div>
            <div class="col-md-3">
                <div class="small text-muted">Due Date</div>
                <div class="fw-semibold">{{ $purchaseInvoice->due_date ? $purchaseInvoice->due_date->format('d M Y') : 'N/A' }}</div>
            </div>
        </div>

        <table class="table table-sm table-bordered">
            <thead class="table-light">
                <tr><th>Product</th><th class="text-end">Received Qty</th><th class="text-end">Unit Price</th><th class="text-end">Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach($purchaseInvoice->goodsReceivedNote->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td class="text-end">{{ $item->received_quantity }} {{ $item->product->unit->abbreviation }}</td>
                    <td class="text-end">RM {{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-end">RM {{ number_format($item->received_quantity * $item->unit_price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><th colspan="3" class="text-end">Subtotal</th><th class="text-end">RM {{ number_format($purchaseInvoice->subtotal, 2) }}</th></tr>
                <tr><th colspan="3" class="text-end">Tax</th><th class="text-end">RM {{ number_format($purchaseInvoice->tax_amount, 2) }}</th></tr>
                <tr><th colspan="3" class="text-end fw-bold">Total</th><th class="text-end fw-bold">RM {{ number_format($purchaseInvoice->total_amount, 2) }}</th></tr>
            </tfoot>
        </table>

        @if($payments->count())
        <h6 class="fw-semibold mt-4">Payment History</h6>
        <table class="table table-sm">
            <thead><tr><th>Date</th><th>Method</th><th>Reference</th><th class="text-end">Amount</th></tr></thead>
            <tbody>
                @foreach($payments as $pay)
                <tr>
                    <td>{{ $pay->payment_date->format('d M Y') }}</td>
                    <td>{{ ucwords(str_replace('_', ' ', $pay->payment_method)) }}</td>
                    <td>{{ $pay->reference_number ?? '-' }}</td>
                    <td class="text-end">RM {{ number_format($pay->amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
</div>
<div class="col-md-4">
<div class="card mb-3">
    <div class="card-header">Payment Status</div>
    <div class="card-body">
        @php $totalPaid = $payments->sum('amount'); $remaining = $purchaseInvoice->total_amount - $totalPaid; @endphp
        <div class="mb-2">
            <span class="badge fs-6 bg-{{ $purchaseInvoice->status === 'paid' ? 'success' : ($purchaseInvoice->status === 'partial' ? 'warning' : 'danger') }}">
                {{ strtoupper($purchaseInvoice->status) }}
            </span>
        </div>
        <div class="small text-muted">Total: RM {{ number_format($purchaseInvoice->total_amount, 2) }}</div>
        <div class="small text-success">Paid: RM {{ number_format($totalPaid, 2) }}</div>
        <div class="small text-danger">Remaining: RM {{ number_format($remaining, 2) }}</div>
    </div>
</div>

@if($purchaseInvoice->status !== 'paid')
<div class="card">
    <div class="card-header">Record Payment</div>
    <div class="card-body">
        <form action="{{ route('purchase-invoices.pay', $purchaseInvoice) }}" method="POST">
            @csrf
            <div class="mb-2">
                <label class="form-label small fw-medium">Amount (RM)</label>
                <input type="number" name="amount" class="form-control form-control-sm" step="0.01" min="0.01" value="{{ number_format($remaining, 2) }}" required>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-medium">Payment Date</label>
                <input type="date" name="payment_date" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-medium">Method</label>
                <select name="payment_method" class="form-select form-select-sm" required>
                    <option value="cash">Cash</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="cheque">Cheque</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-medium">Reference No</label>
                <input type="text" name="reference_number" class="form-control form-control-sm">
            </div>
            <button type="submit" class="btn btn-primary btn-sm w-100">Record Payment</button>
        </form>
    </div>
</div>
@endif
</div>
</div>
@endsection
