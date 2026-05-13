@extends('layouts.app')

@section('content')
<div class="card shadow w-50 mx-auto">
    <div class="card-header bg-info text-white">
        <h4 class="mb-0">Order Details</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th>Rice</th><td>{{ $order->riceItem->name }}</td></tr>
            <tr><th>Quantity</th><td>{{ $order->quantity_kg }} kg</td></tr>
            <tr><th>Price/kg</th><td>₱{{ number_format($order->riceItem->price_per_kg, 2) }}</td></tr>
            <tr><th>Total Cost</th><td>₱{{ number_format($order->total_cost, 2) }}</td></tr>
            <tr>
                <th>Payment Status</th>
                <td>
                    <span class="badge {{ $order->payment?->status === 'Paid' ? 'bg-success' : 'bg-danger' }}">
                        {{ $order->payment?->status ?? 'Unpaid' }}
                    </span>
                </td>
            </tr>
        </table>

        @if(!$order->payment)
            <a href="{{ route('payments.create') }}" class="btn btn-success">Pay Now</a>
        @endif
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection