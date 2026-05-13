@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"> Orders</h4>
        <a href="{{ route('orders.create') }}" class="btn btn-light btn-sm">+ New Order</a>
    </div>
    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th>#</th>
                    <th>Rice</th>
                    <th>Qty (kg)</th>
                    <th>Total Cost</th>
                    <th>Payment Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order->riceItem->name }}</td>
                    <td>{{ $order->quantity_kg }}</td>
                    <td>₱{{ number_format($order->total_cost, 2) }}</td>
                    <td>
                        <span class="badge {{ $order->payment?->status === 'Paid' ? 'bg-success' : 'bg-danger' }}">
                            {{ $order->payment?->status ?? 'Unpaid' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('orders.destroy', $order) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this order?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No orders yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection