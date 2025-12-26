@extends("layout.admin")
@section("content")

<div class="container-fluid">
    <div class="row">

        <div class="h3 py-4">
            Create Team
        </div>

        <hr>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.teams.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Team Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}">
                    </div>
                    <div class="form-group">
                        <label for="coach">Coach</label>
                        <input type="text" name="coach" id="coach" class="form-control" value="{{ old('coach') }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Create</button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
