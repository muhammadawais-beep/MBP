@extends('layouts.app')
@section('title', 'Edit Delivery Order')
@push('styles')
<style>.item-row{background:#f8fafc;border-radius:6px;padding:10px;margin-bottom:8px;border:1px solid #e2e8f0;}</style>
@endpush
@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        Edit DO: {{ $deliveryOrder->do_number }}
        <a href="{{ route('delivery-orders.show', $deliveryOrder) }}" class="btn btn-sm btn-outline-secondary">Back</a>
    </div>
    <div class="card-body">
        <form action="{{ route('delivery-orders.update', $deliveryOrder) }}" method="POST">
            @csrf @method('PUT')
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-medium">Customer</label>
                    <select name="customer_id" class="form-select" required>
                        @foreach($customers as $c)
                        <option value="{{ $c->id }}" {{ $deliveryOrder->customer_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-medium">Delivery Date</label>
                    <input type="date" name="delivery_date" class="form-control" value="{{ $deliveryOrder->delivery_date->format('Y-m-d') }}" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-medium">Notes</label>
                    <textarea name="notes" class="form-control" rows="2">{{ $deliveryOrder->notes }}</textarea>
                </div>
            </div>
            <h6 class="fw-semibold mb-3">Delivery Items</h6>
            <div id="items-container">
                @foreach($deliveryOrder->items as $idx => $item)
                <div class="item-row" id="item-{{ $idx }}">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5"><label class="form-label small fw-medium">Product</label>
                        <select name="items[{{ $idx }}][product_id]" class="form-select form-select-sm" required>
                            @foreach($products as $p)
                            <option value="{{ $p->id }}" data-price="{{ $p->unit_price }}" {{ $item->product_id == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                            @endforeach
                        </select></div>
                        <div class="col-md-2"><label class="form-label small fw-medium">Quantity</label>
                        <input type="number" name="items[{{ $idx }}][quantity]" class="form-control form-control-sm" step="0.01" min="0.01" value="{{ $item->quantity }}" required></div>
                        <div class="col-md-3"><label class="form-label small fw-medium">Unit Price (RM)</label>
                        <input type="number" name="items[{{ $idx }}][unit_price]" class="form-control form-control-sm" step="0.01" min="0" value="{{ $item->unit_price }}" required></div>
                        <div class="col-md-2"><button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="document.getElementById('item-{{ $idx }}').remove()"><i class="bi bi-trash"></i></button></div>
                    </div>
                </div>
                @endforeach
            </div>
            <button type="button" class="btn btn-outline-primary btn-sm mb-3" onclick="addItem()">
                <i class="bi bi-plus-lg me-1"></i>Add Item
            </button>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update DO</button>
                <a href="{{ route('delivery-orders.show', $deliveryOrder) }}" class="btn btn-outline-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
const products = @json($products);
let itemCount = {{ $deliveryOrder->items->count() }};
function addItem() {
    const idx = itemCount++;
    const opts = products.map(p => `<option value="${p.id}" data-price="${p.unit_price}">${p.name}</option>`).join('');
    const html = `<div class="item-row" id="item-${idx}"><div class="row g-2 align-items-end">
        <div class="col-md-5"><select name="items[${idx}][product_id]" class="form-select form-select-sm" onchange="fillPrice(this,${idx})" required><option value="">Select...</option>${opts}</select></div>
        <div class="col-md-2"><input type="number" name="items[${idx}][quantity]" class="form-control form-control-sm" step="0.01" min="0.01" required></div>
        <div class="col-md-3"><input type="number" name="items[${idx}][unit_price]" id="price-${idx}" class="form-control form-control-sm" step="0.01" min="0" required></div>
        <div class="col-md-2"><button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="document.getElementById('item-${idx}').remove()"><i class="bi bi-trash"></i></button></div>
    </div></div>`;
    document.getElementById('items-container').insertAdjacentHTML('beforeend', html);
}
function fillPrice(select, idx) {
    document.getElementById(`price-${idx}`).value = select.options[select.selectedIndex].dataset.price || '';
}
</script>
@endpush
@endsection
