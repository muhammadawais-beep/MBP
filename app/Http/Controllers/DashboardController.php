<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use App\Models\GoodsReceivedNote;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SalesInvoice;
use App\Models\PurchaseInvoice;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalPurchaseOrders = PurchaseOrder::count();
        $pendingGrns = GoodsReceivedNote::where('status', 'draft')->count();
        $lowStockCount = Inventory::join('products', 'inventory.product_id', '=', 'products.id')
            ->whereColumn('inventory.quantity_on_hand', '<=', 'products.reorder_level')
            ->count();

        $totalCustomers = \App\Models\Customer::count();
        $totalSuppliers = \App\Models\Supplier::count();

        $pendingPurchaseOrders = PurchaseOrder::whereIn('status', ['draft', 'approved'])->count();
        $pendingDeliveries = DeliveryOrder::whereIn('status', ['draft', 'approved'])->count();

        $unpaidPurchaseInvoices = PurchaseInvoice::where('status', 'unpaid')->sum('total_amount');
        $unpaidSalesInvoices = SalesInvoice::where('status', 'unpaid')->sum('total_amount');

        $recentTransactions = InventoryTransaction::with('product')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $lowStockProducts = Inventory::with('product.category', 'product.unit')
            ->join('products', 'inventory.product_id', '=', 'products.id')
            ->whereColumn('inventory.quantity_on_hand', '<=', 'products.reorder_level')
            ->select('inventory.*')
            ->get();

        // Monthly purchase data for chart
        $monthlyPurchases = [];
        $monthlySales = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthlyPurchases[] = [
                'label' => $month->format('M Y'),
                'value' => PurchaseOrder::whereYear('order_date', $month->year)
                    ->whereMonth('order_date', $month->month)
                    ->count(),
            ];
            $monthlySales[] = [
                'label' => $month->format('M Y'),
                'value' => DeliveryOrder::whereYear('delivery_date', $month->year)
                    ->whereMonth('delivery_date', $month->month)
                    ->count(),
            ];
        }

        return view('dashboard.index', compact(
            'totalProducts', 'totalPurchaseOrders', 'pendingGrns', 'lowStockCount',
            'totalCustomers', 'totalSuppliers', 'pendingPurchaseOrders', 'pendingDeliveries',
            'unpaidPurchaseInvoices', 'unpaidSalesInvoices',
            'recentTransactions', 'lowStockProducts',
            'monthlyPurchases', 'monthlySales'
        ));
    }
}
