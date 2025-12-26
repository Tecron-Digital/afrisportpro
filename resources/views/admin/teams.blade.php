@extends("layout.admin")
@section("content")

<div class="container-fluid">
    <div class="row">

        <div class="h3 py-4">
            Teams
        </div>

        <hr>

        <div class="mb-3">
            <form method="GET" action="{{ route('admin.teams') }}">
                <div class="row">
                    <div class="col-md-4">
                        <select name="league_id" class="form-select" onchange="this.form.submit()">
                            <option value="">All Leagues</option>
                            @foreach ($leagues as $league)
                                <option value="{{ $league->id }}" {{ request('league_id') == $league->id ? 'selected' : '' }}>
                                    {{ $league->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.teams.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row align-items-end">
                        <div class="col-md-3 mb-2">
                            <label class="form-label mb-1">Team Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Team name" required>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label mb-1">League</label>
                            <select name="league_id" class="form-select" required>
                                <option value="">Select League</option>
                                @foreach($leagues as $league)
                                    <option value="{{ $league->id }}">{{ $league->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label mb-1">Coach</label>
                            <input type="text" name="coach" class="form-control" placeholder="Coach">
                        </div>
                        <div class="col-md-2 mb-2">
                            <label class="form-label mb-1">Home Ground</label>
                            <input type="text" name="home_ground" class="form-control" placeholder="Home Ground">
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label mb-1">Team Logo</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                        </div>
                    </div>
                    <div class="d-block mb-2" style="width:max-content">
                        <button type="submit" class="btn btn-success w-100">Add Team</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card px-0">
            <div class="card-body px-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th class="fw-bold">Name</th>
                                <th class="text-primary">State</th>
                                <th class="text-success">Players</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($teams as $team)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <img src="{{ $team->logo_small ? asset('storage/' . $team->logo_small) : 'https://via.placeholder.com/24' }}" width="24" class="rounded-circle me-2">
                                        {{ $team->name }}
                                    </td>
                                    <td class="text-primary">{{ $team->league->name }}</td>
                                    <td class="text-success">{{ sizeOf($team->players) }}</td>

                                    <td>
                                        <a href="{{ route('admin.teams.show', $team->id) }}" class="btn btn-primary btn-sm">
                                            <i class="bx bx-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $teams->links() }}
            </div>
        </div>

    </div>
</div>

@endsection
