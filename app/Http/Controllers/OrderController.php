<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['riceItem', 'payment'])->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $riceItems = RiceItem::all();
        return view('orders.create', compact('riceItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rice_item_id' => 'required|exists:rice_items,id',
            'quantity_kg'  => 'required|numeric|min:0.1',
        ]);

        $rice = RiceItem::findOrFail($request->rice_item_id);

        // Check if enough stock
        if ($request->quantity_kg > $rice->stock_qty) {
            return back()->withErrors([
                'quantity_kg' => 'Not enough stock. Available: ' . $rice->stock_qty . ' kg'
            ]);
        }

        $total = $rice->price_per_kg * $request->quantity_kg;

        Order::create([
            'user_id'      => Auth::id(),
            'rice_item_id' => $request->rice_item_id,
            'quantity_kg'  => $request->quantity_kg,
            'total_cost'   => $total,
        ]);

        // Subtract stock when order is placed
        $rice->stock_qty -= $request->quantity_kg;
        $rice->save();

        return redirect()->route('orders.index')->with('success', 'Order created!');
    }

    public function show(Order $order)
    {
        $order->load(['riceItem', 'payment']);
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        $riceItems = RiceItem::all();
        return view('orders.edit', compact('order', 'riceItems'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'rice_item_id' => 'required|exists:rice_items,id',
            'quantity_kg'  => 'required|numeric|min:0.1',
        ]);

        $rice = RiceItem::findOrFail($request->rice_item_id);
        $total = $rice->price_per_kg * $request->quantity_kg;

        // Restore old stock first then subtract new quantity
        $oldRice = RiceItem::findOrFail($order->rice_item_id);
        $oldRice->stock_qty += $order->quantity_kg;
        $oldRice->save();

        // Check if enough stock for new quantity
        if ($request->quantity_kg > $rice->stock_qty) {
            return back()->withErrors([
                'quantity_kg' => 'Not enough stock. Available: ' . $rice->stock_qty . ' kg'
            ]);
        }

        $order->update([
            'rice_item_id' => $request->rice_item_id,
            'quantity_kg'  => $request->quantity_kg,
            'total_cost'   => $total,
        ]);

        // Subtract new stock
        $rice->stock_qty -= $request->quantity_kg;
        $rice->save();

        return redirect()->route('orders.index')->with('success', 'Order updated!');
    }

    public function destroy(Order $order)
    {
        // Restore stock when order is deleted
        $rice = RiceItem::findOrFail($order->rice_item_id);
        $rice->stock_qty += $order->quantity_kg;
        $rice->save();

        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted!');
    }
}