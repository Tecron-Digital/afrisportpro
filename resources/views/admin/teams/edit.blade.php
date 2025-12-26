@extends("layout.admin")
@section("content")

<div class="container-fluid">
    <div class="row">

        <div class="h3 py-4">
            Edit Team
        </div>

        <hr>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.teams.update', $team->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="name">Team Name</label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $team->name) }}">
                    </div>

                    <div class="form-group">
                        <label for="coach">Coach</label>
                        <input type="text" name="coach" id="coach" class="form-control" value="{{ old('coach', $team->coach) }}">
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
