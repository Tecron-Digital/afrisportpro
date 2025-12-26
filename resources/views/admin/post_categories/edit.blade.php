@extends('layout.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="h3 py-4">
                Edit Category
            </div>

            <hr class="mb-4">

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="{{ route('admin.post-categories.update', $postCategory->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Category Name</label>
                            <input type="text" id="name" name="name" class="form-control" value="{{ $postCategory->name }}" placeholder="Enter category name" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="4" placeholder="Enter category description (optional)">{{ $postCategory->description }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update Category</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
