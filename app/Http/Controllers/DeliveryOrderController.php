<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DeliveryOrder;
use App\Models\DeliveryOrderItem;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Models\SalesInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeliveryOrderController extends Controller
{
    public function index()
    {
        $deliveryOrders = DeliveryOrder::with('customer', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('delivery-orders.index', compact('deliveryOrders'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::with('unit', 'inventory')->orderBy('name')->get();
        return view('delivery-orders.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'delivery_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $do = DeliveryOrder::create([
                'do_number' => DeliveryOrder::generateNumber(),
                'customer_id' => $request->customer_id,
                'user_id' => auth()->id(),
                'delivery_date' => $request->delivery_date,
                'status' => 'draft',
                'notes' => $request->notes,
            ]);

            foreach ($request->items as $item) {
                DeliveryOrderItem::create([
                    'delivery_order_id' => $do->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                ]);
            }
        });

        return redirect()->route('delivery-orders.index')
            ->with('success', 'Delivery Order created successfully.');
    }

    public function show(DeliveryOrder $deliveryOrder)
    {
        $deliveryOrder->load('customer', 'user', 'items.product.unit', 'salesInvoice');
        return view('delivery-orders.show', compact('deliveryOrder'));
    }

    public function edit(DeliveryOrder $deliveryOrder)
    {
        if ($deliveryOrder->status !== 'draft') {
            return back()->with('error', 'Only draft delivery orders can be edited.');
        }
        $customers = Customer::orderBy('name')->get();
        $products = Product::with('unit', 'inventory')->orderBy('name')->get();
        $deliveryOrder->load('items.product');
        return view('delivery-orders.edit', compact('deliveryOrder', 'customers', 'products'));
    }

    public function update(Request $request, DeliveryOrder $deliveryOrder)
    {
        if ($deliveryOrder->status !== 'draft') {
            return back()->with('error', 'Only draft delivery orders can be edited.');
        }

        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'delivery_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $deliveryOrder) {
            $deliveryOrder->update([
                'customer_id' => $request->customer_id,
                'delivery_date' => $request->delivery_date,
                'notes' => $request->notes,
            ]);

            $deliveryOrder->items()->delete();

            foreach ($request->items as $item) {
                DeliveryOrderItem::create([
                    'delivery_order_id' => $deliveryOrder->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                ]);
            }
        });

        return redirect()->route('delivery-orders.show', $deliveryOrder)
            ->with('success', 'Delivery Order updated successfully.');
    }

    public function destroy(DeliveryOrder $deliveryOrder)
    {
        if ($deliveryOrder->status !== 'draft') {
            return back()->with('error', 'Only draft delivery orders can be deleted.');
        }
        $deliveryOrder->items()->delete();
        $deliveryOrder->delete();
        return redirect()->route('delivery-orders.index')
            ->with('success', 'Delivery Order deleted successfully.');
    }

    public function approve(Request $request, $id)
    {
        $deliveryOrder = DeliveryOrder::findOrFail($id);

        if ($deliveryOrder->status !== 'draft') {
            return back()->with('error', 'Only draft delivery orders can be approved.');
        }

        $deliveryOrder->update(['status' => 'approved']);

        return back()->with('success', 'Delivery Order approved successfully.');
    }

    public function cancel(Request $request, $id)
    {
        $deliveryOrder = DeliveryOrder::findOrFail($id);

        if (in_array($deliveryOrder->status, ['delivered', 'cancelled'])) {
            return back()->with('error', 'This delivery order cannot be cancelled.');
        }

        $deliveryOrder->update(['status' => 'cancelled']);

        return back()->with('success', 'Delivery Order cancelled.');
    }

    public function deliver(Request $request, $id)
    {
        $deliveryOrder = DeliveryOrder::with('items.product.inventory')->findOrFail($id);

        if ($deliveryOrder->status !== 'approved') {
            return back()->with('error', 'Only approved delivery orders can be delivered.');
        }

        // Check inventory for all items
        foreach ($deliveryOrder->items as $item) {
            $inventory = $item->product->inventory;
            $available = $inventory ? $inventory->quantity_on_hand : 0;
            if ($available < $item->quantity) {
                return back()->with('error',
                    'Insufficient stock for ' . $item->product->name .
                    '. Available: ' . $available . ', Required: ' . $item->quantity
                );
            }
        }

        $lowStockAlerts = [];

        DB::transaction(function () use ($deliveryOrder, &$lowStockAlerts) {
            foreach ($deliveryOrder->items as $item) {
                $inventory = Inventory::where('product_id', $item->product_id)->first();
                $newBalance = $inventory->quantity_on_hand - $item->quantity;

                InventoryTransaction::create([
                    'product_id' => $item->product_id,
                    'transaction_type' => 'sale',
                    'reference_type' => 'DeliveryOrder',
                    'reference_id' => $deliveryOrder->id,
                    'quantity' => -$item->quantity,
                    'unit_cost' => $item->unit_price,
                    'balance_quantity' => $newBalance,
                    'transaction_date' => $deliveryOrder->delivery_date,
                    'notes' => 'DO: ' . $deliveryOrder->do_number,
                ]);

                $inventory->update([
                    'quantity_on_hand' => $newBalance,
                    'last_updated' => now(),
                ]);

                if ($newBalance <= $item->product->reorder_level) {
                    $lowStockAlerts[] = $item->product->name . ' (Stock: ' . $newBalance . ')';
                }
            }

            $deliveryOrder->update(['status' => 'delivered']);

            // Auto-create sales invoice
            if (!$deliveryOrder->salesInvoice) {
                $subtotal = $deliveryOrder->items->sum(fn($i) => $i->quantity * $i->unit_price);
                SalesInvoice::create([
                    'invoice_number' => SalesInvoice::generateNumber(),
                    'delivery_order_id' => $deliveryOrder->id,
                    'customer_id' => $deliveryOrder->customer_id,
                    'invoice_date' => $deliveryOrder->delivery_date,
                    'due_date' => now()->addDays(30)->toDateString(),
                    'subtotal' => $subtotal,
                    'tax_amount' => 0,
                    'total_amount' => $subtotal,
                    'status' => 'unpaid',
                ]);
            }
        });

        $message = 'Delivery Order marked as delivered and inventory updated.';
        if (!empty($lowStockAlerts)) {
            $message .= ' WARNING - Low stock: ' . implode(', ', $lowStockAlerts);
        }

        return redirect()->route('delivery-orders.show', $deliveryOrder)
            ->with('success', $message);
    }
}
