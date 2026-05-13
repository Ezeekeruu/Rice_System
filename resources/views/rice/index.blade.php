@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"> Rice Menu</h4>
        <a href="{{ route('rice.create') }}" class="btn btn-light btn-sm">+ Add Rice</a>
    </div>
    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Price/kg</th>
                    <th>Stock (kg)</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riceItems as $rice)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $rice->name }}</td>
                    <td>₱{{ number_format($rice->price_per_kg, 2) }}</td>
                    <td>{{ $rice->stock_qty }}</td>
                    <td>{{ $rice->description ?? '—' }}</td>
                    <td>
                        <a href="{{ route('rice.edit', $rice) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('rice.destroy', $rice) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this item?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No rice items found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>
@endsection