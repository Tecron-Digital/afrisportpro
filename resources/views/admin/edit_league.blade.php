@extends('layout.admin')
@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Edit League</h2>
    <form action="{{ route('admin.leagues.update', $league->id) }}" method="POST" class="card card-body shadow-sm" style="max-width: 600px;">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">League Name</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $league->name) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $league->description) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update League</button>
        <a href="{{ route('admin.leagues') }}" class="btn btn-link">Cancel</a>
    </form>
</div>
@endsection
