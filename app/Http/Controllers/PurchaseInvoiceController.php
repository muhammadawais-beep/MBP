<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PurchaseInvoice;
use Illuminate\Http\Request;

class PurchaseInvoiceController extends Controller
{
    public function index()
    {
        $invoices = PurchaseInvoice::with('supplier', 'goodsReceivedNote')
            ->orderByDesc('invoice_date')
            ->paginate(20);
        return view('purchase-invoices.index', compact('invoices'));
    }

    public function show(PurchaseInvoice $purchaseInvoice)
    {
        $purchaseInvoice->load('supplier', 'goodsReceivedNote.items.product.unit', 'payments');
        return view('purchase-invoices.show', compact('purchaseInvoice'));
    }

    public function pay(Request $request, PurchaseInvoice $purchaseInvoice)
    {
        $request->validate([
            'amount'         => 'required|numeric|min:0.01',
            'payment_date'   => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,cheque',
            'reference_number' => 'nullable|string|max:100',
        ]);

        $paid = $purchaseInvoice->payments()->sum('amount');
        $remaining = $purchaseInvoice->total_amount - $paid;

        if ($request->amount > $remaining) {
            return back()->with('error', 'Payment amount exceeds the outstanding balance of RM ' . number_format($remaining, 2));
        }

        Payment::create([
            'payment_type'     => 'purchase',
            'invoice_id'       => $purchaseInvoice->id,
            'amount'           => $request->amount,
            'payment_date'     => $request->payment_date,
            'payment_method'   => $request->payment_method,
            'reference_number' => $request->reference_number,
            'notes'            => $request->notes,
        ]);

        $totalPaid = $purchaseInvoice->payments()->sum('amount');
        if ($totalPaid >= $purchaseInvoice->total_amount) {
            $purchaseInvoice->update(['status' => 'paid']);
        } elseif ($totalPaid > 0) {
            $purchaseInvoice->update(['status' => 'partial']);
        }

        return back()->with('success', 'Payment of RM ' . number_format($request->amount, 2) . ' recorded successfully.');
    }

    public function create() { abort(404); }
    public function store(Request $request) { abort(404); }
    public function edit(PurchaseInvoice $purchaseInvoice) { abort(404); }
    public function update(Request $request, PurchaseInvoice $purchaseInvoice) { abort(404); }
    public function destroy(PurchaseInvoice $purchaseInvoice) { abort(404); }
}
