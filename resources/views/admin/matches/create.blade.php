@extends('layout.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="h3 py-4 text-center">Create Match</div>
            <hr class="mb-4">

            <div class="card shadow-sm border-0">
                <div class="card-header text-white" style="background: url('/images/match-header-bg.jpg') no-repeat center center; background-size: cover;">
                    <h5 class="mb-0">Match Details</h5>
                </div>
                <div class="card-body" style="box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('admin.match-games.store') }}" method="POST">
                        @csrf

                        <!-- Season Selection -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label for="season" class="form-label">
                                    <i class="bi bi-calendar3"></i> Season
                                </label>
                                @php
                                    $currentSeason = \App\Models\Season::where('is_active', true)->first();
                                @endphp
                                @if($currentSeason)
                                    <input type="hidden" name="season_id" value="{{ $currentSeason->id }}">
                                    <div class="form-control bg-light" style="pointer-events: none;">
                                        <strong>{{ $currentSeason->name }}</strong> <span class="badge bg-success">Current Season</span>
                                    </div>
                                    <small class="text-muted d-block mt-2">
                                        <i class="fa fa-lock"></i> Current season is automatically assigned to all new matches.
                                    </small>
                                @else
                                    <select id="season" name="season_id" class="form-select" required>
                                        <option value="">Select Season</option>
                                        @foreach (\App\Models\Season::orderBy('year', 'desc')->get() as $season)
                                            <option value="{{ $season->id }}">{{ $season->name }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-warning d-block mt-1">
                                        <i class="fa fa-exclamation-triangle"></i> No current season set. Please create and set a season first.
                                    </small>
                                @endif
                            </div>
                        </div>

                        <!-- League Selection -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label for="league" class="form-label">
                                    <i class="bi bi-trophy-fill"></i> League
                                </label>
                                <select id="league" name="league_id" class="form-select" required>
                                    <option value="">Select a League</option>
                                    @foreach ($leagues as $league)
                                        <option value="{{ $league->id }}">{{ $league->name }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Select league to load its teams</small>
                            </div>
                        </div>

                        <!-- Team Selection -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="home_team" class="form-label">
                                    <i class="bi bi-house-door-fill"></i> Home Team
                                </label>
                                <select id="home_team" name="home_team_id" class="form-select" required>
                                    <option value="">Select Home Team</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="away_team" class="form-label">
                                    <i class="bi bi-people-fill"></i> Away Team
                                </label>
                                <select id="away_team" name="away_team_id" class="form-select" required>
                                    <option value="">Select Away Team</option>
                                </select>
                            </div>
                        </div>

                        <!-- Match Date -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label for="match_date" class="form-label">
                                    <i class="bi bi-calendar-event-fill"></i> Match Date
                                </label>
                                <input type="datetime-local" id="match_date" name="start_date_time" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <i class="bi bi-plus-circle-fill"></i> Create Match
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const leagueSelect = document.getElementById('league');
    const homeTeamSelect = document.getElementById('home_team');
    const awayTeamSelect = document.getElementById('away_team');

    // Load teams when league is selected
    leagueSelect.addEventListener('change', function() {
        const leagueId = this.value;

        // Reset team selections
        homeTeamSelect.innerHTML = '<option value="">Select Home Team</option>';
        awayTeamSelect.innerHTML = '<option value="">Select Away Team</option>';

        if (!leagueId) return;

        // Define API URL using route helper
        const apiUrl = `{{ route('api.getTeamsByLeague', '') }}/${leagueId}`;
        fetch(apiUrl)
            .then(response => response.json())
            .then(teams => {
                teams.forEach(team => {
                    const option1 = document.createElement('option');
                    option1.value = team.id;
                    option1.textContent = team.name;
                    homeTeamSelect.appendChild(option1);

                    const option2 = document.createElement('option');
                    option2.value = team.id;
                    option2.textContent = team.name;
                    awayTeamSelect.appendChild(option2);
                });
            })
            .catch(error => console.error('Error loading teams:', error));
    });
});
</script>
@endsection
