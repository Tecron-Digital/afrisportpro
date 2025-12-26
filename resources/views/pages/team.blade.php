@extends('layouts.main')

@section('title', 'Team Profile')

@section('content')
    <section class="page-hero-section position-relative" style="height: 50vh; min-height: 300px;">
        <img src="{{ asset('page-hero.jpg') }}" class="w-100" style="object-fit: cover; height: 100%;" alt="Hero Background">
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(0,0,0,0.45);">
            <div class="container-fluid px-5">
                <div class="row">
                    <div class="col-md-6 text-white">
                        <h1 class="display-5 fw-bold wow animate__animated animate__fadeInUp brand-heading" data-wow-delay="0.2s">{{ $team->name }}</h1>
                        <div class="mb-2 small text-brand-secondary">{{ $team->league->name ?? '' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container-fluid py-5">
        <div class="mt-4">
            <ul class="nav nav-tabs justify-content-center brand-tabs rounded-pill overflow-hidden mb-4" style="background: #f8f9fa;">
                <li class="nav-item">
                    <a class="nav-link active brand-tab-link" data-bs-toggle="tab" href="#overview">Overview</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link brand-tab-link" data-bs-toggle="tab" href="#matches">Matches</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link brand-tab-link" data-bs-toggle="tab" href="#table">Table</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link brand-tab-link" data-bs-toggle="tab" href="#squad">Squad</a>
                </li>
            </ul>

            <div class="tab-content py-4">
                <!-- Overview -->
                <div id="overview" class="tab-pane fade show active">
                    <div class="row g-4 justify-content-center">
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card border-0 shadow-sm rounded-4 text-center bg-brand-light">
                                <div class="card-body py-4">
                                    <h6 class="text-muted">Matches Played</h6>
                                    <div class="display-6 fw-bold text-brand-primary">{{ $team->matches_played }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card border-0 shadow-sm rounded-4 text-center bg-brand-light">
                                <div class="card-body py-4">
                                    <h6 class="text-muted">Wins</h6>
                                    <div class="display-6 fw-bold text-success">{{ $team->won }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card border-0 shadow-sm rounded-4 text-center bg-brand-light">
                                <div class="card-body py-4">
                                    <h6 class="text-muted">Losses</h6>
                                    <div class="display-6 fw-bold text-danger">{{ $team->lost }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card border-0 shadow-sm rounded-4 text-center bg-brand-light">
                                <div class="card-body py-4">
                                    <h6 class="text-muted">Drawn</h6>
                                    <div class="display-6 fw-bold text-warning">{{ $team->drawn }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card border-0 shadow-sm rounded-4 text-center bg-brand-light">
                                <div class="card-body py-4">
                                    <h6 class="text-muted">Goals For</h6>
                                    <div class="display-6 fw-bold text-brand-primary">{{ $team->goals_for }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card border-0 shadow-sm rounded-4 text-center bg-brand-light">
                                <div class="card-body py-4">
                                    <h6 class="text-muted">Goals Against</h6>
                                    <div class="display-6 fw-bold text-brand-secondary">{{ $team->goals_against }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card border-0 shadow-sm rounded-4 text-center bg-brand-light">
                                <div class="card-body py-4">
                                    <h6 class="text-muted">Goal Difference</h6>
                                    <div class="display-6 fw-bold">{{ $team->goal_difference }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card border-0 shadow-sm rounded-4 text-center bg-brand-light">
                                <div class="card-body py-4">
                                    <h6 class="text-muted">Points</h6>
                                    <div class="display-6 fw-bold text-brand-accent">{{ $team->points }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card border-0 shadow-sm rounded-4 text-center bg-brand-light">
                                <div class="card-body py-4">
                                    <h6 class="text-muted">Coach</h6>
                                    <div class="fw-bold">{{ $team->coach }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Matches -->
                <div id="matches" class="tab-pane fade">
                    <ul class="list-group list-group-flush bg-transparent">
                        @forelse($matches as $match)
                            <li class="list-group-item d-flex justify-content-between align-items-center bg-white border-0 shadow-sm mb-2 rounded-3">
                                <span class="d-flex align-items-center gap-2">
                                    <img src="{{ $match->home->logo_small ? asset('storage/' . $match->home->logo_small) : 'https://via.placeholder.com/24' }}" width="28" class="rounded-circle border">
                                    <span class="fw-semibold">{{ $match->home->name }}</span>
                                    <span class="mx-2 text-brand-accent">vs</span>
                                    <img src="{{ $match->away->logo_small ? asset('storage/' . $match->away->logo_small) : 'https://via.placeholder.com/24' }}" width="28" class="rounded-circle border">
                                    <span class="fw-semibold">{{ $match->away->name }}</span>
                                </span>
                                <span class="text-end">
                                    @if($match->start_date_time)
                                        <span class="small text-muted">{{ \Carbon\Carbon::parse($match->start_date_time)->format('l, d M, Y H:i') }}</span>
                                    @endif
                                    <span class="badge ms-2 px-3 py-2 rounded-pill
                                        @if($match->status=='completed') bg-success
                                        @elseif($match->status=='ongoing') bg-info
                                        @elseif($match->status=='scheduled') bg-secondary
                                        @else bg-warning
                                        @endif">
                                        {{ ucfirst($match->status) }}
                                    </span>
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item bg-white border-0 shadow-sm rounded-3">No matches found.</li>
                        @endforelse
                    </ul>
                </div>

                <!-- Table -->
                <div id="table" class="tab-pane fade">
                    <div class="table-responsive rounded-4 shadow-sm">
                        <table class="table table-hover align-middle mb-0 brand-table">
                            <thead class="bg-brand-primary text-white">
                                <tr>
                                    <th>Position</th><th>Club</th><th>PL</th><th>GD</th><th>PTS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($standings as $i => $row)
                                    <tr @if($row['team']['id'] == $team->id) class="table-success" @endif>
                                        <td>{{ $i+1 }}</td>
                                        <td><img src="{{ $row['team']->logo_small ? asset('storage/' . $row['team']->logo_small) : 'https://via.placeholder.com/20' }}" width="20" class="me-2"> {{ $row['team']->name }}</td>
                                        <td>{{ $row['played'] }}</td>
                                        <td>{{ $row['gd'] }}</td>
                                        <td>{{ $row['points'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Squad -->
                <div id="squad" class="tab-pane fade">
                    @php
                        $grouped = $team->players->groupBy('position');
                    @endphp
                    @foreach(['Goalkeeper', 'Defender', 'Midfielder', 'Forward'] as $pos)
                        @if(isset($grouped[$pos]) && $grouped[$pos]->count())
                            <h5 class="mt-4 brand-heading">{{ $pos }}{{ $grouped[$pos]->count() > 1 ? 's' : '' }}</h5>
                            <div class="row row-cols-2 row-cols-md-4 g-3">
                                @foreach($grouped[$pos] as $player)
                                    <div class="col">
                                        <div class="card text-center border-0 shadow-sm rounded-4 bg-brand-light h-100">
                                            <img src="https://via.placeholder.com/150" class="card-img-top rounded-top-4" alt="Player">
                                            <div class="card-body">
                                                <h6 class="card-title brand-heading">{{ $player->name }}</h6>
                                                <p class="card-text text-muted">{{ $player->number ? '#' . $player->number . ' | ' : '' }}{{ $player->position }} | {{ $player->age }} yrs</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
