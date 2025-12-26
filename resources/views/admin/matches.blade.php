@extends("layout.admin")
@section("content")

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12 col-md-8 mx-auto">
            <form method="GET" action="" class="d-flex flex-wrap gap-2 align-items-center justify-content-center mb-3">
                <input type="text" name="search" class="form-control w-auto" placeholder="Search team or league..." value="{{ request('search') }}">
                <select name="season" class="form-select w-auto">
                    <option value="">All Seasons</option>
                    @foreach($seasons ?? [] as $season)
                        <option value="{{ $season->id }}" {{ request('season') == $season->id ? 'selected' : '' }}>
                            {{ $season->name }}
                            @if($season->is_active) (Current) @endif
                        </option>
                    @endforeach
                </select>
                <select name="league" class="form-select w-auto">
                    <option value="">All Leagues</option>
                    @foreach($leagues ?? [] as $league)
                        <option value="{{ $league->id }}" {{ request('league') == $league->id ? 'selected' : '' }}>{{ $league->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select w-auto">
                    <option value="">All Status</option>
                    <option value="upcoming" {{ request('status') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
                <button type="submit" class="btn btn-primary px-4">Filter</button>
            </form>
        </div>
    </div>

    <div class="row">

        <div class="h3 py-4 d-flex justify-content-between align-items-center">
            Matches
            <a href="{{ route('admin.match-games.create') }}" class="btn btn-success btn-sm">Add Match</a>
        </div>

        <hr>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Home Team</th>
                                <th>Away Team</th>
                                <th>Score</th>
                                <th>Status</th>
                                <th>Start Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($matches as $match)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $match->home->name }}</td>
                                    <td>{{ $match->away->name }}</td>
                                    <td>{{ $match->home_team_score }} - {{ $match->away_team_score }}</td>
                                    <td>
                                        <span class="badge
                                            @if($match->status == 'scheduled') bg-secondary
                                            @elseif($match->status == 'ongoing') bg-info
                                            @elseif($match->status == 'completed') bg-success
                                            @elseif($match->status == 'postponed') bg-warning
                                            @endif">
                                            {{ ucfirst($match->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $match->start_date_time }}</td>
                                    <td>
                                        <a href="{{ route('admin.match-games.show', $match->id) }}" class="btn btn-primary btn-sm">View</a>
                                        <form action="{{ route('admin.match-games.destroy', $match->id) }}" method="POST" class="d-inline">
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
                {{ $matches->links() }}
            </div>
        </div>

    </div>
</div>

@endsection
