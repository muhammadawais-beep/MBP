<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::with('product.category', 'product.unit')
            ->join('products', 'inventory.product_id', '=', 'products.id')
            ->select('inventory.*')
            ->orderBy('products.name')
            ->paginate(20);

        $lowStockCount = Inventory::join('products', 'inventory.product_id', '=', 'products.id')
            ->whereColumn('inventory.quantity_on_hand', '<=', 'products.reorder_level')
            ->count();

        return view('inventory.index', compact('inventories', 'lowStockCount'));
    }

    public function transactions(Product $product)
    {
        $product->load('inventory', 'category', 'unit');
        $transactions = InventoryTransaction::where('product_id', $product->id)
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('inventory.transactions', compact('product', 'transactions'));
    }
}
