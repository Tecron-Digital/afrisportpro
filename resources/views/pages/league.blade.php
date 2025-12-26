@extends('layouts.main')

@section('title', $league->name . ' - League Details')

@section('content')
    <section class="page-hero-section position-relative" style="height: 40vh; min-height: 220px;">
        <img src="{{ asset('img/hero_ball.jpg') }}" class="w-100" style="object-fit: cover; height: 100%;"
            alt="Hero Background">
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
            <div class="container-fluid px-3 px-md-5">
                <div class="row">
                    <div class="col-md-8 text-white">
                        <h1 class="display-5 fw-bold wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">
                            {{ $league->name }}</h1>
                        <p class="text-white mt-2">{{ $league->description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="container-fluid py-5">
        <div class="mb-4">
            <ul class="nav nav-tabs brand-tabs mb-3" id="leagueTabs" role="tablist">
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
                        'topRating' => $topRating,
                    ])
                </div>
                <div class="tab-pane fade" id="teams" role="tabpanel">
                    @include('partials.league_teams', ['teams' => $teams])
                </div>
            </div>
        </div>
    </section>

    @push('styles')
        <style>
            .brand-table th,
            .brand-table td {
                padding: 0.3rem 0.4rem !important;
                font-size: 0.95rem !important;
                white-space: nowrap;
            }

            .brand-table img {
                width: 16px !important;
                height: 16px !important;
            }

            .fixture-team-name,
            .fixture-date {
                font-size: 1rem;
            }

            @media (max-width: 576px) {

                .brand-table th,
                .brand-table td {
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

                .fixture-team-name {
                    font-size: 0.85rem !important;
                }

                .fixture-date {
                    font-size: 0.75rem !important;
                }

                .d-grid {
                    gap: 0.3rem !important;
                }
            }
        </style>
    @endpush
@endsection
