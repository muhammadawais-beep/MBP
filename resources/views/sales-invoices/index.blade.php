@extends('layouts.app')
@section('title', 'Sales Invoices')
@section('content')
<div class="card">
    <div class="card-header">Sales Invoices</div>
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0">
            <thead><tr><th>Invoice No</th><th>Customer</th><th>DO Number</th><th>Invoice Date</th><th>Due Date</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($invoices as $inv)
                <tr>
                    <td class="fw-medium">{{ $inv->invoice_number }}</td>
                    <td>{{ $inv->customer->name }}</td>
                    <td class="small">{{ $inv->deliveryOrder->do_number }}</td>
                    <td>{{ $inv->invoice_date->format('d M Y') }}</td>
                    <td>{{ $inv->due_date ? $inv->due_date->format('d M Y') : '-' }}</td>
                    <td class="text-end">RM {{ number_format($inv->total_amount, 2) }}</td>
                    <td><span class="badge bg-{{ $inv->status === 'paid' ? 'success' : ($inv->status === 'partial' ? 'warning' : 'danger') }}">{{ ucfirst($inv->status) }}</span></td>
                    <td><a href="{{ route('sales-invoices.show', $inv) }}" class="btn btn-sm btn-outline-info py-0 px-2">View</a></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">No sales invoices yet. They are auto-created when Delivery Orders are delivered.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($invoices->hasPages())
    <div class="card-footer">{{ $invoices->links() }}</div>
    @endif
</div>
@endsection
