@extends('layout.admin')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="h3 py-4">
                Leagues
            </div>
            <hr>

            <div class="card mb-4">
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.leagues.store') }}">
                        @csrf
                        <div class="row align-items-end">
                            <div class="col-md-4 mb-2">
                                <label class="form-label mb-1">League Name</label>
                                <input type="text" name="name" class="form-control" placeholder="League name" required>
                            </div>
                            <div class="col-md-5 mb-2">
                                <label class="form-label mb-1">Description</label>
                                <input type="text" name="description" class="form-control" placeholder="Description">
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="form-label mb-1">State</label>
                                <select name="state_id" class="form-select" required>
                                    <option value="">Select State</option>
                                    @foreach($states as $state)
                                        <option value="{{ $state->id }}">{{ $state->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                                                         <div class="d-block mb-2"style="width:max-content">
                                <button type="submit" class="btn btn-success w-100">Add League</button>
                            </div>
                    </form>
                </div>
            </div>

            <div class="card px-0 mb-4">
                <div class="card-body px-0">

                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th class="fw-bold">Name</th>
                                    <th class="text-primary">State</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($leagues as $league)

                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="fw-bold">{{ $league->name }}</td>
                                        <td class="text-primary">{{ $league->state->name }}</td>
                                        <td>
                                            <a href="{{ route('admin.leagues.show', $league->id) }}" class="btn btn-primary btn-sm">
                                                <i class="bx bx-eye"></i> View
                                            </a>
                                            <a href="{{ route('admin.leagues.edit', $league->id) }}"
                                                class="btn btn-warning btn-sm">
                                                <i class="bx bx-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('admin.leagues.destroy', $league->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure?')">
                                                    <i class="bx bx-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $leagues->links() }}
                </div>
            </div>
            </br>

        </div>
    </div>
@endsection
