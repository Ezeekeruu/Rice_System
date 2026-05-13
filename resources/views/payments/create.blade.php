@extends('layouts.app')

@section('content')
<div class="card shadow w-50 mx-auto">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Process Payment</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('payments.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Select Order</label>
                <select name="order_id" id="orderSelect" class="form-control" required>
                    <option value="">-- Select Order --</option>
                    @foreach($orders as $order)
                        <option value="{{ $order->id }}" data-total="{{ $order->total_cost }}">
                            Order #{{ $order->id }} — {{ $order->riceItem->name }}
                            (₱{{ number_format($order->total_cost, 2) }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Amount to Pay</label>
                <input type="number" step="0.01" name="amount_paid"
                       id="amountPaid" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Confirm Payment</button>
            <a href="{{ route('payments.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
<script>
    const orderSelect = document.getElementById('orderSelect');
    const amountPaid  = document.getElementById('amountPaid');
    orderSelect.addEventListener('change', function() {
        amountPaid.value = this.selectedOptions[0]?.dataset.total || '';
    });
</script>
@endsection