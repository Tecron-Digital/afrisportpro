@extends('layouts.main')

@section('title', 'League Table')

@section('content')
    <section class="page-hero-section position-relative" style="height: 50vh; min-height: 300px;">
        <img src="{{ asset('img/hero_ball.jpg') }}" class="w-100" style="object-fit: cover; height: 100%;"
            alt="Hero Background">
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
            <div class="container-fluid px-3 px-md-5">
                <div class="row">
                    <div class="col-md-6 text-white">
                        <h1 class="display-5 fw-bold wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">Full
                            League Tables</h1>
                        <p class="text-white mt-2">
                            Realtime league league standings for all states nationwide with complete match histories for
                            every team</p>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container-fluid py-5">
        <h2 class="fw-bold mb-4">
        </h2>
        <a href="{{ route('teams') }}" class="btn btn-primary mb-4">
        View all Teams </a>
        @foreach ($states as $state)
            <h4 class="fw-bold mt-5 mb-3">{{ $state->name }}</h4>
            @foreach ($state->leagues as $league)
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold mb-0">{{ $league->name }}</h5>
                        <a href="{{ route('leagues') }}/{{ $league->slug }}" class="btn btn-success btn-sm d-none d-sm-inline">View League</a>
                        <a href="{{ route('leagues') }}/{{ $league->slug }}" class="btn btn-success btn-sm d-inline d-sm-none"><i class="bi bi-arrow-right"></i></a>
                    </div>
                    <div class="table-responsive rounded-4 shadow-sm mb-4">
                        <table class="table table-hover align-middle mb-0 brand-table">
                            <thead class="bg-brand-primary text-white">
                                <tr>
                                    <th>Pos</th>
                                    <th>Club</th>
                                    <th>P</th>
                                    <th>W</th>
                                    <th>D</th>
                                    <th>L</th>
                                    <th  class="d-none d-sm-table-cell">GF</th>
                                    <th  class="d-none d-sm-table-cell">GA</th>
                                    <th>GD</th>
                                    <th>PTS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $standings = $league->teams
                                        ->map(function ($team) use ($league) {
                                            // Calculate stats from matches in this league
                                            $matches = \App\Models\MatchGame::where('league_id', $league->id)
                                                ->where(function ($q) use ($team) {
                                                    $q->where('home_team_id', $team->id)->orWhere(
                                                        'away_team_id',
                                                        $team->id,
                                                    );
                                                })
                                                ->where('status', 'completed')
                                                ->get();
                                            $played = $matches->count();
                                            $won = $drawn = $lost = $gf = $ga = 0;
                                            foreach ($matches as $match) {
                                                $isHome = $match->home_team_id == $team->id;
                                                $isAway = $match->away_team_id == $team->id;
                                                $goalsFor = $isHome ? $match->home_team_score : $match->away_team_score;
                                                $goalsAgainst = $isHome
                                                    ? $match->away_team_score
                                                    : $match->home_team_score;
                                                $gf += $goalsFor;
                                                $ga += $goalsAgainst;
                                                if ($goalsFor > $goalsAgainst) {
                                                    $won++;
                                                } elseif ($goalsFor == $goalsAgainst) {
                                                    $drawn++;
                                                } else {
                                                    $lost++;
                                                }
                                            }
                                            $gd = $gf - $ga;
                                            $points = $won * 3 + $drawn;
                                            return (object) [
                                                'id' => $team->id,
                                                'name' => $team->name,
                                                'logo_small' => $team->logo_small,
                                                'played' => $played,
                                                'won' => $won,
                                                'drawn' => $drawn,
                                                'lost' => $lost,
                                                'gf' => $gf,
                                                'ga' => $ga,
                                                'gd' => $gd,
                                                'points' => $points,
                                            ];
                                        })
                                        ->sort(function($a, $b) {
                                            if ($a->points !== $b->points) {
                                                return $b->points <=> $a->points;
                                            }
                                            if ($a->gd !== $b->gd) {
                                                return $b->gd <=> $a->gd;
                                            }
                                            if ($a->gf !== $b->gf) {
                                                return $b->gf <=> $a->gf;
                                            }
                                            return strcmp($a->name, $b->name);
                                        })
                                        ->values();
                                @endphp
                                @foreach ($standings as $i => $row)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td><img src="{{ $row->logo_small ? asset('storage/' . $row->logo_small) : 'https://via.placeholder.com/20' }}"
                                                width="20" class="me-2"> {{ $row->name }}</td>
                                        <td>{{ $row->played }}</td>
                                        <td>{{ $row->won }}</td>
                                        <td>{{ $row->drawn }}</td>
                                        <td>{{ $row->lost }}</td>
                                        <td class="d-none d-sm-table-cell">{{ $row->gf }}</td>
                                        <td class="d-none d-sm-table-cell">{{ $row->ga }}</td>
                                        <td>{{ $row->gd }}</td>
                                        <td>{{ $row->points }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        @endforeach
    </section>
@endsection

@push('styles')
<style>
    .brand-table th, .brand-table td {
        padding: 0.3rem 0.4rem !important;
        font-size: 0.95rem !important;
        white-space: nowrap;
    }
    .brand-table img {
        width: 16px !important;
        height: 16px !important;
    }
    @media (max-width: 576px) {
        .brand-table th, .brand-table td {
            font-size: 0.85rem !important;
            padding: 0.2rem 0.2rem !important;
        }
        .brand-table img {
            width: 12px !important;
            height: 12px !important;
        }
        .table-responsive {
            overflow-x: auto;
        }
    }
</style>
@endpush
