@extends('layouts.main')
@section('title', 'Fixtures')
@section('content')
    <section class="page-hero-section position-relative" style="height: 50vh; min-height: 300px;">
   <img src="{{ asset('img/hero_leg.jpg') }}" class="w-100" style="object-fit: cover; height: 100%;" alt="Hero Background">


        <!-- Overlay Content -->
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
            <div class="container-fluid px-5">
                <div class="row">
                    <div class="col-md-6 text-white">
                        <h1 class="display-5 fw-bold wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">Upcoming & Recent Football Matches</h1>
                        <p class="lead wow animate__animated animate__fadeInUp" data-wow-delay="0.4s">
                            Explore fixtures, results, and details for all football matches.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </section>
<div class="container-fluid py-4">
    <!-- Tabs for Upcoming and Recent Matches -->
    <div class="row mb-4">
        <div class="col-12 col-md-10 mx-auto">
            @php
                $tab = request('tab', 'upcoming');
                $today = \Carbon\Carbon::today()->format('Y-m-d');
                $weekAgo = \Carbon\Carbon::today()->subWeek()->format('Y-m-d');
                $weekAhead = \Carbon\Carbon::today()->addWeek()->format('Y-m-d');
                $twoWeeksAhead = \Carbon\Carbon::today()->addWeeks(2)->format('Y-m-d');
                if ($tab === 'recent') {
                    $defaultStart = $weekAgo;
                    $defaultEnd = $today;
                } else {
                    $defaultStart = $today;
                    $defaultEnd = $twoWeeksAhead;
                }
                $startDate = request('start_date', $defaultStart);
                $endDate = request('end_date', $defaultEnd);
            @endphp
            <form method="GET" class="mb-5">
    <div class="row g-3 align-items-end">
        <div class="col-12 col-md-3">
            <label class="form-label">League</label>
            <select name="league" class="form-select" required>
                <option value="" disabled selected>Select League</option>
                @foreach($leagues ?? [] as $league)
                    <option value="{{ $league->id }}" {{ request('league') == $league->id ? 'selected' : '' }}>{{ $league->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-3">
            <label class="form-label">Season</label>
            <select name="season" class="form-select">
                <option value="">All Seasons</option>
                @foreach($seasons ?? [] as $season)
                    <option value="{{ $season->id }}" {{ request('season') == $season->id ? 'selected' : '' }}>
                        {{ $season->name }}
                        @if($season->is_active) (Current) @endif
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-2">
            <label class="form-label">Start Date</label>
            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
        </div>
        <div class="col-12 col-md-2">
            <label class="form-label">End Date</label>
            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
        </div>
        <div class="col-12 col-md-2">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <button type="submit" class="btn btn-success w-100 fw-bold">Filter</button>
        </div>
    </div>
</form>
@if(!request('league'))
    <div class="alert alert-warning text-center mt-3">Please select a league to view matches.</div>
@endif
            <ul class="nav nav-tabs justify-content-center" id="matchTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ request('tab', 'upcoming') == 'upcoming' ? 'active' : '' }}" href="?tab=upcoming{{ request('league') ? '&league='.request('league') : '' }}{{ request('search') ? '&search='.request('search') : '' }}">Upcoming</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ request('tab') == 'recent' ? 'active' : '' }}" href="?tab=recent{{ request('league') ? '&league='.request('league') : '' }}{{ request('search') ? '&search='.request('search') : '' }}">Recent</a>
                </li>
            </ul>
        </div>
    </div>

    @php
        $grouped = $matches->groupBy(fn($m) => \Carbon\Carbon::parse($m->start_date_time)->format('l, d M Y'));
    @endphp
    @foreach($grouped as $date => $dateMatches)
        <h5 class="fw-bold mt-4 mb-3 text-success">{{ $date }}</h5>
        <ul class="list-unstyled mb-0">
            @foreach ($dateMatches as $match)
                <li class="mb-4">
                    <div class="d-grid" style="grid-template-columns: 1fr auto 1fr; align-items: center;">
                        <div class="d-flex align-items-center gap-2 justify-content-end">
                            <span class="fw-semibold text-end fixture-team-name">{{ $match->home->name ?? '' }}</span>
                            <img src="{{ $match->home->logo_small ? asset('storage/' . $match->home->logo_small) : 'https://via.placeholder.com/24' }}"
                                width="24" height="24" class="rounded-circle border">
                        </div>
                        <div class="text-center">
                            <span class="fw-bold text-dark border mx-1 border-secondary-subtle rounded-2 px-3 py-1 bg-white fixture-date" style="font-size: 1.1rem;">
                                @if($match->status === 'completed')
                                    {{ $match->home_team_score }} - {{ $match->away_team_score }}
                                @else
                                    {{ $match->start_date_time ? \Carbon\Carbon::parse($match->start_date_time)->format('H:i') : '' }}
                                @endif
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2 justify-content-start">
                            <img src="{{ $match->away->logo_small ? asset('storage/' . $match->away->logo_small) : 'https://via.placeholder.com/24' }}"
                                width="24" height="24" class="rounded-circle border">
                            <span class="fw-semibold text-start fixture-team-name">{{ $match->away->name ?? '' }}</span>
                        </div>
                    </div>
                    <div class="text-center text-muted small mt-2 fixture-date">
                        {{ $match->start_date_time ? \Carbon\Carbon::parse($match->start_date_time)->format('l, d M, Y') : '' }}
                    </div>
                    <div class="text-center mt-2 small">
                        <a href="{{ route('match', $match->id) }}" class="btn btn-outline-success btn-sm rounded-pill px-4 small">View Details</a>
                    </div>
                </li>
            @endforeach
        </ul>
    @endforeach
    <div class="mt-4">
        {{ $matches->links() }}
    </div>
</div>
@push('styles')
<style>
    .fixture-team-name, .fixture-date {
        font-size: 1rem;
    }
    @media (max-width: 576px) {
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
