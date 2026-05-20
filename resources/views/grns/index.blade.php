@extends('layouts.app')
@section('title', 'Goods Received Notes')
@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('grns.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>New GRN</a>
</div>
<div class="card">
    <div class="card-header">Goods Received Notes</div>
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0">
            <thead><tr><th>GRN No</th><th>PO Number</th><th>Supplier</th><th>Received Date</th><th>Status</th><th>Created By</th><th></th></tr></thead>
            <tbody>
                @forelse($grns as $grn)
                <tr>
                    <td class="fw-medium">{{ $grn->grn_number }}</td>
                    <td>{{ $grn->purchaseOrder->po_number }}</td>
                    <td>{{ $grn->supplier->name }}</td>
                    <td>{{ $grn->received_date->format('d M Y') }}</td>
                    <td><span class="badge bg-{{ $grn->status === 'confirmed' ? 'success' : 'secondary' }}">{{ ucfirst($grn->status) }}</span></td>
                    <td class="small text-muted">{{ $grn->user->name }}</td>
                    <td class="text-end">
                        <a href="{{ route('grns.show', $grn) }}" class="btn btn-sm btn-outline-info py-0 px-2">View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No GRNs yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($grns->hasPages())
    <div class="card-footer">{{ $grns->links() }}</div>
    @endif
</div>
@endsection
