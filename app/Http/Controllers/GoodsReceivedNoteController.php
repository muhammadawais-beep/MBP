<?php

namespace App\Http\Controllers;

use App\Models\GoodsReceivedNote;
use App\Models\GrnItem;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Models\PurchaseInvoice;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GoodsReceivedNoteController extends Controller
{
    public function index()
    {
        $grns = GoodsReceivedNote::with('supplier', 'purchaseOrder', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('grns.index', compact('grns'));
    }

    public function create()
    {
        $purchaseOrders = PurchaseOrder::where('status', 'approved')
            ->with('supplier')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('grns.create', compact('purchaseOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'purchase_order_id' => 'required|exists:purchase_orders,id',
            'received_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.received_quantity' => 'required|numeric|min:0',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $po = PurchaseOrder::with('supplier')->findOrFail($request->purchase_order_id);

        DB::transaction(function () use ($request, $po) {
            $grn = GoodsReceivedNote::create([
                'grn_number' => GoodsReceivedNote::generateNumber(),
                'purchase_order_id' => $po->id,
                'supplier_id' => $po->supplier_id,
                'user_id' => auth()->id(),
                'received_date' => $request->received_date,
                'status' => 'draft',
                'notes' => $request->notes,
            ]);

            foreach ($request->items as $item) {
                $poItem = $po->items()->where('product_id', $item['product_id'])->first();
                GrnItem::create([
                    'goods_received_note_id' => $grn->id,
                    'product_id' => $item['product_id'],
                    'ordered_quantity' => $poItem ? $poItem->quantity : 0,
                    'received_quantity' => $item['received_quantity'],
                    'unit_price' => $item['unit_price'],
                ]);
            }
        });

        return redirect()->route('grns.index')
            ->with('success', 'GRN created successfully.');
    }

    public function show(GoodsReceivedNote $grn)
    {
        $grn->load('purchaseOrder.supplier', 'supplier', 'user', 'items.product.unit', 'purchaseInvoice');
        return view('grns.show', compact('grn'));
    }

    public function edit(GoodsReceivedNote $grn)
    {
        return back()->with('error', 'GRNs cannot be edited after creation.');
    }

    public function update(Request $request, GoodsReceivedNote $grn)
    {
        return back()->with('error', 'GRNs cannot be edited after creation.');
    }

    public function destroy(GoodsReceivedNote $grn)
    {
        if ($grn->status !== 'draft') {
            return back()->with('error', 'Only draft GRNs can be deleted.');
        }
        $grn->items()->delete();
        $grn->delete();
        return redirect()->route('grns.index')
            ->with('success', 'GRN deleted successfully.');
    }

    public function confirm(Request $request, $id)
    {
        $grn = GoodsReceivedNote::with('items.product')->findOrFail($id);

        if ($grn->status !== 'draft') {
            return back()->with('error', 'GRN is already confirmed.');
        }

        $lowStockAlerts = [];

        DB::transaction(function () use ($grn, &$lowStockAlerts) {
            foreach ($grn->items as $item) {
                // Add inventory transaction
                $inventory = Inventory::where('product_id', $item->product_id)->first();
                $currentBalance = $inventory ? $inventory->quantity_on_hand : 0;
                $newBalance = $currentBalance + $item->received_quantity;

                InventoryTransaction::create([
                    'product_id' => $item->product_id,
                    'transaction_type' => 'purchase',
                    'reference_type' => 'GoodsReceivedNote',
                    'reference_id' => $grn->id,
                    'quantity' => $item->received_quantity,
                    'unit_cost' => $item->unit_price,
                    'balance_quantity' => $newBalance,
                    'transaction_date' => $grn->received_date,
                    'notes' => 'GRN: ' . $grn->grn_number,
                ]);

                // Update inventory
                if ($inventory) {
                    $inventory->update([
                        'quantity_on_hand' => $newBalance,
                        'last_updated' => now(),
                    ]);
                } else {
                    Inventory::create([
                        'product_id' => $item->product_id,
                        'quantity_on_hand' => $newBalance,
                        'quantity_reserved' => 0,
                        'last_updated' => now(),
                    ]);
                }

                // Check reorder level
                $product = $item->product;
                if ($newBalance <= $product->reorder_level) {
                    $lowStockAlerts[] = $product->name . ' (Stock: ' . $newBalance . ', Reorder Level: ' . $product->reorder_level . ')';
                }
            }

            $grn->update(['status' => 'confirmed']);

            // Update PO status
            $grn->purchaseOrder->update(['status' => 'received']);

            // Auto-create purchase invoice
            if (!$grn->purchaseInvoice) {
                $subtotal = $grn->items->sum(fn($i) => $i->received_quantity * $i->unit_price);
                PurchaseInvoice::create([
                    'invoice_number' => PurchaseInvoice::generateNumber(),
                    'goods_received_note_id' => $grn->id,
                    'supplier_id' => $grn->supplier_id,
                    'invoice_date' => $grn->received_date,
                    'due_date' => now()->addDays(30)->toDateString(),
                    'subtotal' => $subtotal,
                    'tax_amount' => 0,
                    'total_amount' => $subtotal,
                    'status' => 'unpaid',
                ]);
            }
        });

        $message = 'GRN confirmed and inventory updated successfully.';
        if (!empty($lowStockAlerts)) {
            $message .= ' WARNING - Low stock: ' . implode(', ', $lowStockAlerts);
        }

        return redirect()->route('grns.show', $grn)
            ->with('success', $message);
    }
}
