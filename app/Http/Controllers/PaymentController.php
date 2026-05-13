<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order.riceItem')->latest()->get();
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $orders = Order::with('riceItem')->doesntHave('payment')->get();
        return view('payments.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id'    => 'required|exists:orders,id',
            'amount_paid' => 'required|numeric|min:0',
        ]);

        Payment::create([
            'order_id'    => $request->order_id,
            'amount_paid' => $request->amount_paid,
            'status'      => 'Paid',
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment recorded!');
    }

    public function show(Payment $payment)
    {
        $payment->load('order.riceItem');
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $payment->update(['status' => $request->status]);
        return redirect()->route('payments.index')->with('success', 'Status updated!');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('payments.index')->with('success', 'Payment deleted!');
    }
}