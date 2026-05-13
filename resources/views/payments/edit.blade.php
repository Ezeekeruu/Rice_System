@extends('layouts.app')

@section('content')
<div class="card shadow w-50 mx-auto">
    <div class="card-header bg-warning">
        <h4 class="mb-0">Update Payment Status</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('payments.update', $payment) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="Paid"   @selected($payment->status === 'Paid')>Paid</option>
                    <option value="Unpaid" @selected($payment->status === 'Unpaid')>Unpaid</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('payments.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection