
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
    $today = \Carbon\Carbon::today();
    if ($tab === 'recent') {
        // Only show matches before or on today, sorted newest first
        $filteredFixtures = $fixtures->filter(function($f) use ($today) {
            return \Carbon\Carbon::parse($f->start_date_time)->lte($today);
        })->sortByDesc('start_date_time');
    } else {
        // Only show matches after today, sorted soonest first
        $filteredFixtures = $fixtures->filter(function($f) use ($today) {
            return \Carbon\Carbon::parse($f->start_date_time)->gt($today);
        })->sortBy('start_date_time');
    }
    $grouped = $filteredFixtures->groupBy(fn($f) => \Carbon\Carbon::parse($f->start_date_time)->format('l, d M Y'));
@endphp

<div>
    <h5 class="fw-bold mb-3">Fixtures</h5>
    <div class="mb-3">
        <ul class="nav nav-tabs justify-content-center" id="leagueFixtureTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ request('tab', 'upcoming') == 'upcoming' ? 'active' : '' }}" href="?tab=upcoming{{ request('league') ? '&league='.request('league') : '' }}">Upcoming</a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ request('tab') == 'recent' ? 'active' : '' }}" href="?tab=recent{{ request('league') ? '&league='.request('league') : '' }}">Recent</a>
            </li>
        </ul>
    </div>
    <!-- Filter form removed as requested -->
    @if($filteredFixtures->count())
        @foreach($grouped as $date => $dateFixtures)
            <h6 class="fw-bold mt-4 mb-3 text-success">{{ $date }}</h6>
            <ul class="list-unstyled mb-0">
                @foreach ($dateFixtures as $fixture)
                    <li class="mb-4">
                        <div class="d-grid" style="grid-template-columns: 1fr auto 1fr; align-items: center;">
                            <div class="d-flex align-items-center gap-2 justify-content-end">
                                <span class="fw-semibold text-end fixture-team-name">{{ $fixture->home->name ?? '' }}</span>
                                <img src="{{ $fixture->home->logo_small ? asset('storage/' . $fixture->home->logo_small) : 'https://via.placeholder.com/24' }}"
                                    width="24" height="24" class="rounded-circle border">
                            </div>
                            <div class="text-center">
                                <span class="fw-bold text-dark border mx-1 border-secondary-subtle rounded-2 px-3 py-1 bg-white fixture-date" style="font-size: 1.1rem;">
                                    @if($tab === 'recent' && $fixture->status === 'completed')
                                        {{ $fixture->home_team_score }} - {{ $fixture->away_team_score }}
                                    @else
                                        {{ $fixture->start_date_time ? \Carbon\Carbon::parse($fixture->start_date_time)->format('H:i') : '' }}
                                    @endif
                                </span>
                            </div>
                            <div class="d-flex align-items-center gap-2 justify-content-start">
                                <img src="{{ $fixture->away->logo_small ? asset('storage/' . $fixture->away->logo_small) : 'https://via.placeholder.com/24' }}"
                                    width="24" height="24" class="rounded-circle border">
                                <span class="fw-semibold text-start fixture-team-name">{{ $fixture->away->name ?? '' }}</span>
                            </div>
                        </div>
                        <div class="text-center text-muted small mt-2 fixture-date">
                            {{ $fixture->start_date_time ? \Carbon\Carbon::parse($fixture->start_date_time)->format('l, d M, Y') : '' }}
                        </div>
                    </li>
                @endforeach
            </ul>
        @endforeach
        <div class="mt-4">
            {{ $fixtures->links() }}
        </div>
    @else
        <p>No fixtures found for this league.</p>
    @endif
</div>
@push('styles')
<style>
    .fixture-team-name, .fixture-date {
        font-size: 1rem;
    }
    @media (max-width: 576px) {
        .fixture-team-name {
            font-size: 0.89rem !important;
        }
        .fixture-date {
            font-size: 0.80rem !important;
        }
        .d-grid {
            gap: 0.3rem !important;
        }
    }
</style>
@endpush
