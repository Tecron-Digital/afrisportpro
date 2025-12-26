@extends('layout.admin')
@section('content')
    <div class="container-fluid">
        <div class="row">

            <div class="h3 py-4">
                Welcome, {{ auth()->user()->name }}
            </div>

            <hr>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card text-white bg-white">
                        <div class="card-body d-flex align-items-center">
                            <i class="bx bx-calendar text-primary h1 me-3"></i>
                            <div>
                                <h5 class="card-title">Upcoming Matches</h5>
                                <p class="card-text text-dark h4">{{ $data['upcoming_matches_count'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-white">
                        <div class="card-body d-flex align-items-center">
                            <i class="bx bx-group text-success h1 me-3"></i>
                            <div>
                                <h5 class="card-title">Teams</h5>
                                <p class="card-text text-dark h4">{{ $data['teams_count'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-white bg-white">
                        <div class="card-body d-flex align-items-center">
                            <i class="bx bx-user-circle text-warning h1 me-3"></i>
                            <div>
                                <h5 class="card-title">Players</h5>
                                <p class="card-text text-dark h4">{{ $data['players_count'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tables Section -->
            <div class="row">
                <!-- Upcoming Matches Table -->
                <div class="col-md-7">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h4 class="d-flex align-items-center">
                                Upcoming Matches
                            </h4>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Home</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data['upcoming_matches'] as $match)
                                            <tr>
                                                <td class="d-flex align-items-center">
                                                    <img src="{{ asset('storage/' . $match->home->logo_small) ?? '' }}"
                                                        width="25" class="me-2" />
                                                    <span class="me-2">{{ $match->home->name }}</span>
                                                    <span class="fw-bold me-2">vs</span>
                                                    <span class="me-2">{{ $match->away->name }}</span>
                                                    <img src="{{ asset('storage/' . $match->away->logo_small) ?? '' }}"
                                                        width="25" class="ms-2" />
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($match->start_date_time)->format('d M Y H:i') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            {{ $data['upcoming_matches']->links() }}
                        </div>
                    </div>
                </div>

                <!-- Recent Players Table -->
                <div class="col-md-5">
                    <div class="card mb-4">
                        <div class="card-body">
                            <h4 class="d-flex align-items-center">
                                Recent Players
                            </h4>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Age</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data['recent_players'] as $player)
                                            <tr>
                                                <td>
                                                    {{ $player->name }}
                                                </td>
                                                <td>{{ $player->age }}</td>
                                                <td>
                                                    <img src="{{ $player->team->logo_small }}" width="25" />
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            {{ $data['recent_players']->links() }}
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
