@extends('layouts.app')
@section('title', 'Create GRN')
@push('styles')
<style>.item-row{background:#f8fafc;border-radius:6px;padding:10px;margin-bottom:8px;border:1px solid #e2e8f0;}</style>
@endpush
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        New Goods Received Note
        <a href="{{ route('grns.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
    </div>
    <div class="card-body">
        <form action="{{ route('grns.store') }}" method="POST" id="grnForm">
            @csrf
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-medium">Purchase Order <span class="text-danger">*</span></label>
                    <select name="purchase_order_id" class="form-select @error('purchase_order_id') is-invalid @enderror" id="poSelect" onchange="loadPOItems()" required>
                        <option value="">Select approved PO...</option>
                        @foreach($purchaseOrders as $po)
                        <option value="{{ $po->id }}" data-items="{{ json_encode($po->items->map(fn($i) => ['product_id' => $i->product_id, 'product_name' => $i->product->name, 'unit' => $i->product->unit->abbreviation, 'quantity' => $i->quantity, 'unit_price' => $i->unit_price])) }}" {{ old('purchase_order_id') == $po->id || request('po') == $po->id ? 'selected' : '' }}>
                            {{ $po->po_number }} - {{ $po->supplier->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('purchase_order_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Received Date <span class="text-danger">*</span></label>
                    <input type="date" name="received_date" class="form-control" value="{{ old('received_date', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-medium">Notes</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                </div>
            </div>

            <h6 class="fw-semibold mb-3">Items Received</h6>
            <div id="items-container">
                <div class="text-muted small py-3 text-center" id="placeholder">Select a Purchase Order to load items...</div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Create GRN</button>
                <a href="{{ route('grns.index') }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
function loadPOItems() {
    const sel = document.getElementById('poSelect');
    const opt = sel.options[sel.selectedIndex];
    const container = document.getElementById('items-container');
    if (!opt.dataset.items) {
        container.innerHTML = '<div class="text-muted small py-3 text-center">Select a Purchase Order...</div>';
        return;
    }
    const items = JSON.parse(opt.dataset.items);
    let html = '';
    items.forEach((item, idx) => {
        html += `<div class="item-row">
            <input type="hidden" name="items[${idx}][product_id]" value="${item.product_id}">
            <div class="row g-2 align-items-end">
                <div class="col-md-4"><label class="form-label small fw-medium">Product</label>
                <input type="text" class="form-control form-control-sm" value="${item.product_name}" readonly></div>
                <div class="col-md-2"><label class="form-label small fw-medium">Ordered Qty (${item.unit})</label>
                <input type="text" class="form-control form-control-sm" value="${item.quantity}" readonly></div>
                <div class="col-md-2"><label class="form-label small fw-medium">Received Qty <span class="text-danger">*</span></label>
                <input type="number" name="items[${idx}][received_quantity]" class="form-control form-control-sm" step="0.01" min="0" value="${item.quantity}" required></div>
                <div class="col-md-2"><label class="form-label small fw-medium">Unit Price (RM)</label>
                <input type="number" name="items[${idx}][unit_price]" class="form-control form-control-sm" step="0.01" min="0" value="${item.unit_price}" required></div>
            </div>
        </div>`;
    });
    container.innerHTML = html || '<p class="text-muted">No items in this PO.</p>';
}
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('poSelect').value) loadPOItems();
});
</script>
@endpush
@endsection
