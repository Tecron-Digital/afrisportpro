@extends('layout.admin')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">States</h2>
        <a href="{{ route('admin.states.create') }}" class="btn btn-success">Add State</a>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card px-0">
        <div class="card-body px-0">
<div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Capital</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($states as $i => $state)
                <tr>
                    <td>{{ $states->firstItem() + $i }}</td>
                    <td>{{ $state->name }}</td>
                    <td>{{ $state->capital }}</td>
                    <td>
                        <a href="{{ route('admin.states.edit', $state) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('admin.states.destroy', $state) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this state?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-3">
            {{ $states->links() }}
        </div>
    </div>
        </div>
    </div>

</div>
@endsection
