@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"> Payment History</h4>
        <a href="{{ route('payments.create') }}" class="btn btn-light btn-sm">+ New Payment</a>
    </div>
    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th>#</th>
                    <th>Order #</th>
                    <th>Rice</th>
                    <th>Amount Paid</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $payment->order_id }}</td>
                    <td>{{ $payment->order->riceItem->name }}</td>
                    <td>₱{{ number_format($payment->amount_paid, 2) }}</td>
                    <td>
                        <span class="badge {{ $payment->status === 'Paid' ? 'bg-success' : 'bg-danger' }}">
                            {{ $payment->status }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('payments.edit', $payment) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('payments.destroy', $payment) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this payment?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No payments yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection