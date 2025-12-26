@extends('layouts.main')

@section('title', 'Players')

@section('content')
    <section class="page-hero-section position-relative" style="height: 50vh; min-height: 300px;">
        <img src="{{ asset('img/hero_tackle.jpg') }}" class="w-100" style="object-fit: cover; height: 100%;" alt="Hero Background">
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
            <div class="container-fluid px-3 px-md-5">
                <div class="row">
                    <div class="col-md-6 text-white">
                        <h1 class="display-5 fw-bold wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">Browse Players</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container-fluid py-5">
        <!-- FILTERS -->
        <form method="GET" class="mb-5">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-2">
                    <label class="form-label">League</label>
                    <select name="league_id" class="form-select">
                        <option value="">All</option>
                        @foreach($leagues as $league)
                            <option value="{{ $league->id }}" @if(request('league_id') == $league->id) selected @endif>{{ $league->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label">Team</label>
                    <select name="team_id" class="form-select">
                        <option value="">All</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}" @if(request('team_id') == $team->id) selected @endif>{{ $team->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label">Position</label>
                    <select name="position" class="form-select">
                        <option value="">All</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos }}" @if(request('position') == $pos) selected @endif>{{ $pos }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label">Age</label>
                    <select name="age" class="form-select">
                        <option value="">All</option>
                        @foreach($ages as $age)
                            <option value="{{ $age }}" @if(request('age') == $age) selected @endif>{{ $age }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ request('name') }}" placeholder="Search name...">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success w-100 fw-bold" type="submit">Filter</button>
                </div>
            </div>
        </form>

        <!-- PLAYER GRID -->
        <div class="row g-4">
            @forelse($players as $player)
                <div class="col-12 col-md-4 wow animate__animated animate__fadeInUp" data-wow-delay="0.1s">
                    <div class="player-card d-flex rounded-4 overflow-hidden shadow bg-white">
                        <div class="player-card-left position-relative d-flex flex-column justify-content-end text-white">
                            <img src="{{ $player->photo_url ? asset('storage/' . $player->photo_url) : 'https://via.placeholder.com/300x300' }}"
                                alt="{{ $player->first_name }} {{ $player->last_name }}" class="w-100 h-100 object-fit-cover">
                            <div class="player-info-overlay position-absolute bottom-0 start-0 w-100 p-3">
                                <small class="d-block">{{ $player->first_name }}</small>
                                <h5 class="mb-1 fw-bold">{{ $player->last_name }}</h5>
                                <a href="{{ route('player', $player->id) }}" class="text-white text-decoration-underline small">View Profile &rarr;</a>
                            </div>
                        </div>
                        <div class="player-card-right d-flex flex-column justify-content-center text-center bg-light p-3">
                            <img src="{{ $player->team && $player->team->logo_small ? asset('storage/' . $player->team->logo_small) : 'https://via.placeholder.com/48' }}"
                                class="team-logo mx-auto mb-2" alt="Team Logo">
                            <div>
                                <div class="stat-block">
                                    <div class="text-uppercase extra-small text-dark">Position</div>
                                    <div class="fw-bold">{{ $player->position }}</div>
                                </div>
                                <div class="stat-block">
                                    <div class="text-uppercase extra-small text-dark">Age</div>
                                    <div class="fw-bold">{{ $player->age }}</div>
                                </div>
                                <div class="stat-block">
                                    <div class="text-uppercase extra-small text-dark">Appearance</div>
                                    <div class="fw-bold">{{ $player->appearances ?? 0 }}</div>
                                </div>
                                <div class="stat-block">
                                    <div class="text-uppercase extra-small text-dark">Goals</div>
                                    <div class="fw-bold">{{ $player->goals ?? 0 }}</div>
                                </div>
                                <div class="stat-block">
                                    <div class="text-uppercase extra-small text-dark">Assists</div>
                                    <div class="fw-bold">{{ $player->assists ?? 0 }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">No players found for the selected filters.</div>
            @endforelse
        </div>
        <div class="mt-4 d-flex justify-content-center">
            {{ $players->links() }}
        </div>
    </section>
@endsection
