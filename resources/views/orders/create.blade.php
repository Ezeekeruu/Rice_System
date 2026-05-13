@extends('layouts.app')

@section('content')
<div class="card shadow w-50 mx-auto">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Create Order</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('orders.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Rice Item</label>
                <select name="rice_item_id" id="riceSelect" class="form-control" required>
                    <option value="">-- Select Rice --</option>
                    @foreach($riceItems as $rice)
                        <option value="{{ $rice->id }}" data-price="{{ $rice->price_per_kg }}">
                            {{ $rice->name }} (₱{{ $rice->price_per_kg }}/kg)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Quantity (kg)</label>
                <input type="number" step="0.01" name="quantity_kg"
                       id="qty" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Total Cost</label>
                <input type="text" id="total" class="form-control" readonly value="₱0.00">
            </div>
            <button type="submit" class="btn btn-success">Place Order</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<script>
    const select = document.getElementById('riceSelect');
    const qty    = document.getElementById('qty');
    const total  = document.getElementById('total');
    function compute() {
        const price = parseFloat(select.selectedOptions[0]?.dataset.price || 0);
        const q     = parseFloat(qty.value || 0);
        total.value = '₱' + (price * q).toFixed(2);
    }
    select.addEventListener('change', compute);
    qty.addEventListener('input', compute);
</script>
@endsection