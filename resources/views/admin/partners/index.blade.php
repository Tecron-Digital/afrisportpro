@extends('layout.admin')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="h3 py-4 d-flex justify-content-between align-items-center">
            Partners
            <a href="{{ route('admin.partners.create') }}" class="btn btn-success btn-sm">Add Partner</a>
        </div>
        <hr>
        <div class="card px-0">
            <div class="card-body px-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Logo</th>
                                <th>Website</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($partners as $partner)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $partner->name }}</td>
                                    <td>
                                        @if($partner->logo)
                                            <img src="{{ asset('storage/' . $partner->logo) }}" alt="Logo" width="48" class="rounded">
                                        @endif
                                    </td>
                                    <td><a href="{{ $partner->website }}" target="_blank">{{ $partner->website }}</a></td>
                                    <td>{{ Str::limit($partner->description, 40) }}</td>
                                    <td>
                                        <a href="{{ route('admin.partners.edit', $partner->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $partners->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
