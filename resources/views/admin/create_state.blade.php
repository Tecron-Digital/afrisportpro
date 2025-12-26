@extends('layout.admin')
@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Add State</h2>
    <form action="{{ route('admin.states.store') }}" method="POST" class="card card-body shadow-sm" style="max-width: 500px;">
        @csrf
        <div class="mb-3">
            <label class="form-label">State Name</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Capital</label>
            <input type="text" name="capital" class="form-control" required value="{{ old('capital') }}">
        </div>
        <button type="submit" class="btn btn-success">Add State</button>
        <a href="{{ route('admin.states') }}" class="btn btn-link">Cancel</a>
    </form>
</div>
@endsection
