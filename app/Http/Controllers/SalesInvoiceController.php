<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\SalesInvoice;
use Illuminate\Http\Request;

class SalesInvoiceController extends Controller
{
    public function index()
    {
        $invoices = SalesInvoice::with('customer', 'deliveryOrder')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('sales-invoices.index', compact('invoices'));
    }

    public function create()
    {
        return redirect()->route('sales-invoices.index')
            ->with('info', 'Sales invoices are created automatically when a Delivery Order is delivered.');
    }

    public function store(Request $request)
    {
        return redirect()->route('sales-invoices.index');
    }

    public function show(SalesInvoice $salesInvoice)
    {
        $salesInvoice->load('customer', 'deliveryOrder.items.product.unit');
        $payments = Payment::where('payment_type', 'sale')
            ->where('invoice_id', $salesInvoice->id)
            ->orderBy('payment_date', 'desc')
            ->get();
        return view('sales-invoices.show', compact('salesInvoice', 'payments'));
    }

    public function edit(SalesInvoice $salesInvoice)
    {
        return redirect()->route('sales-invoices.show', $salesInvoice);
    }

    public function update(Request $request, SalesInvoice $salesInvoice)
    {
        return redirect()->route('sales-invoices.show', $salesInvoice);
    }

    public function destroy(SalesInvoice $salesInvoice)
    {
        return back()->with('error', 'Sales invoices cannot be deleted.');
    }

    public function pay(Request $request, SalesInvoice $salesInvoice)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,cheque',
            'reference_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $totalPaid = Payment::where('payment_type', 'sale')
            ->where('invoice_id', $salesInvoice->id)
            ->sum('amount');
        $remaining = $salesInvoice->total_amount - $totalPaid;

        if ($request->amount > $remaining) {
            return back()->with('error', 'Payment amount exceeds remaining balance of RM ' . number_format($remaining, 2));
        }

        Payment::create([
            'payment_type' => 'sale',
            'invoice_id' => $salesInvoice->id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'reference_number' => $request->reference_number,
            'notes' => $request->notes,
        ]);

        $newTotalPaid = $totalPaid + $request->amount;
        if ($newTotalPaid >= $salesInvoice->total_amount) {
            $salesInvoice->update(['status' => 'paid']);
        } else {
            $salesInvoice->update(['status' => 'partial']);
        }

        return back()->with('success', 'Payment recorded successfully.');
    }
}
