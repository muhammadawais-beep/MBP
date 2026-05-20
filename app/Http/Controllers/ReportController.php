<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use App\Models\Inventory;
use App\Models\PurchaseOrder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function stock(Request $request)
    {
        $inventories = Inventory::with('product.category', 'product.unit')
            ->join('products', 'inventory.product_id', '=', 'products.id')
            ->select('inventory.*')
            ->orderBy('products.name')
            ->get();

        $lowStockCount = $inventories->filter(fn($inv) => $inv->quantity_on_hand <= $inv->product->reorder_level)->count();

        return view('reports.stock', compact('inventories', 'lowStockCount'));
    }

    public function stockPdf(Request $request)
    {
        $inventories = Inventory::with('product.category', 'product.unit')
            ->join('products', 'inventory.product_id', '=', 'products.id')
            ->select('inventory.*')
            ->orderBy('products.name')
            ->get();

        $lowStockCount = $inventories->filter(fn($inv) => $inv->quantity_on_hand <= $inv->product->reorder_level)->count();

        $pdf = Pdf::loadView('reports.stock-pdf', compact('inventories', 'lowStockCount'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('stock-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function purchases(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', now()->toDateString());

        $purchaseOrders = PurchaseOrder::with('supplier', 'user', 'items')
            ->whereBetween('order_date', [$dateFrom, $dateTo])
            ->orderBy('order_date', 'desc')
            ->get();

        $totalValue = $purchaseOrders->sum(fn($po) => $po->items->sum(fn($item) => $item->quantity * $item->unit_price));

        return view('reports.purchases', compact('purchaseOrders', 'totalValue', 'dateFrom', 'dateTo'));
    }

    public function purchasesPdf(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', now()->toDateString());

        $purchaseOrders = PurchaseOrder::with('supplier', 'user', 'items')
            ->whereBetween('order_date', [$dateFrom, $dateTo])
            ->orderBy('order_date', 'desc')
            ->get();

        $totalValue = $purchaseOrders->sum(fn($po) => $po->items->sum(fn($item) => $item->quantity * $item->unit_price));

        $pdf = Pdf::loadView('reports.purchases-pdf', compact('purchaseOrders', 'totalValue', 'dateFrom', 'dateTo'));
        return $pdf->download('purchase-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function sales(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', now()->toDateString());

        $deliveryOrders = DeliveryOrder::with('customer', 'user', 'items')
            ->whereBetween('delivery_date', [$dateFrom, $dateTo])
            ->where('status', 'delivered')
            ->orderBy('delivery_date', 'desc')
            ->get();

        $totalValue = $deliveryOrders->sum(fn($do) => $do->items->sum(fn($item) => $item->quantity * $item->unit_price));

        return view('reports.sales', compact('deliveryOrders', 'totalValue', 'dateFrom', 'dateTo'));
    }

    public function salesPdf(Request $request)
    {
        $dateFrom = $request->get('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->get('date_to', now()->toDateString());

        $deliveryOrders = DeliveryOrder::with('customer', 'user', 'items')
            ->whereBetween('delivery_date', [$dateFrom, $dateTo])
            ->where('status', 'delivered')
            ->orderBy('delivery_date', 'desc')
            ->get();

        $totalValue = $deliveryOrders->sum(fn($do) => $do->items->sum(fn($item) => $item->quantity * $item->unit_price));

        $pdf = Pdf::loadView('reports.sales-pdf', compact('deliveryOrders', 'totalValue', 'dateFrom', 'dateTo'));
        return $pdf->download('sales-report-' . now()->format('Y-m-d') . '.pdf');
    }
}
