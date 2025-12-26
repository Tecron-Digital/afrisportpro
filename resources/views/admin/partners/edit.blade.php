@extends('layout.admin')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="h3 py-4">Edit Partner</div>
        <hr>
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.partners.update', $partner->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ $partner->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="logo" class="form-label">Logo</label>
                        @if($partner->logo)
                            <img src="{{ asset('storage/' . $partner->logo) }}" alt="Logo" width="64" class="mb-2 d-block rounded">
                        @endif
                        <input type="file" name="logo" id="logo" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="website" class="form-label">Website</label>
                        <input type="url" name="website" id="website" class="form-control" value="{{ $partner->website }}">
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="3">{{ $partner->description }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Partner</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
