@extends('layout.admin')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="h3 py-4">{{ $league->name }} - League Overview</div>
            <hr>
            <div class="mb-4">
                <ul class="nav nav-tabs" id="leagueTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="fixtures-tab" data-bs-toggle="tab" data-bs-target="#fixtures"
                            type="button" role="tab">Fixtures</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="table-tab" data-bs-toggle="tab" data-bs-target="#table" type="button"
                            role="tab">League Table</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="stats-tab" data-bs-toggle="tab" data-bs-target="#stats" type="button"
                            role="tab">Top Stats</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="teams-tab" data-bs-toggle="tab" data-bs-target="#teams" type="button"
                            role="tab">Competing Teams</button>
                    </li>
                </ul>
                <div class="tab-content py-4" id="leagueTabsContent">
                    <div class="tab-pane fade show active" id="fixtures" role="tabpanel">
                        @include('partials.league_fixtures', ['fixtures' => $fixtures])
                    </div>
                    <div class="tab-pane fade" id="table" role="tabpanel">
                        @include('partials.league_table', ['standings' => $standings])
                    </div>
                    <div class="tab-pane fade" id="stats" role="tabpanel">
                        @include('partials.league_stats', [
                            'topScorer' => $topScorer,
                            'topAssist' => $topAssist,
                            'topPasser' => $topPasser,
                            'topCleanSheet' => $topCleanSheet,
                            'topTackler' => $topTackler,
                            'topDribbler' => $topDribbler,
                            'topRating' => $topRating
                        ])
                    </div>
                    <div class="tab-pane fade" id="teams" role="tabpanel">
                        @include('partials.league_teams', ['teams' => $teams])
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
