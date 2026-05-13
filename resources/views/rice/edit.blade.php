@extends('layouts.app')

@section('content')
<div class="card shadow w-50 mx-auto">
    <div class="card-header bg-warning">
        <h4 class="mb-0">Edit Rice Item</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('rice.update', $rice) }}">
            @csrf @method('PUT')
            @include('rice.form')
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('rice.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection