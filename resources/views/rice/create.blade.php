@extends('layouts.app')

@section('content')
<div class="card shadow w-50 mx-auto">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Add Rice Item</h4>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('rice.store') }}">
            @csrf
            @include('rice.form')
            <button type="submit" class="btn btn-success">Save</button>
            <a href="{{ route('rice.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection