@props(['match'])

<a href="{{ route('match', $match->id) }}"
   class="text-decoration-none text-dark">
    <div class="card h-100 shadow-sm border-0 rounded-4 match-card">
        <div class="card-body d-flex flex-column justify-content-between p-3">

            {{-- Top Section: League and Location --}}
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="badge rounded-pill px-3 py-2" style="background-color: #1fb166;">
                    {{ $match->league->name ?? '' }}
                </span>
                <span class="badge bg-light text-dark rounded-pill px-3 py-2">
                    {{ $match->state->name ?? '' }}
                </span>
            </div>

            {{-- Middle Section: Teams and Match Info --}}
            <div class="d-flex align-items-center justify-content-between">

                {{-- Home Team --}}
                <div class="text-center flex-grow-1">
                    <img src="{{ asset('storage/' . $match->home->logo_small) ?? '' }}"
                         alt="{{ $match->home->name ?? '' }}"
                         class="mb-2" style="height: 35px; object-fit: contain;">
                    <div class="fw-bold small text-break" style="word-break: break-word; white-space: normal; max-width: 90px; margin: 0 auto;">{{ $match->home->name ?? '' }}</div>
                </div>

                {{-- Match Info --}}
                <div class="mx-3 text-center">
                    @if($match->status === 'completed')
                        <div class="fs-4 fw-bold">{{ $match->home_team_score }} - {{ $match->away_team_score }}</div>
                    @else
                        <div class="fw-semibold text-muted">VS</div>
                    @endif

                    <div class="small text-secondary mt-1">
                        {{ \Carbon\Carbon::parse($match->start_date_time)->format('M d, H:i') }}
                    </div>

                    @php
                        $matchDate = \Carbon\Carbon::parse($match->start_date_time)->toDateString();
                        $today = now()->toDateString();
                    @endphp

                    @if($match->status === 'completed')
                        <span class="badge bg-secondary rounded-pill mt-1">Completed</span>
                    @elseif($matchDate === $today)
                        <span class="badge bg-danger rounded-pill mt-1">Live</span>
                    @else
                        <span class="badge bg-primary rounded-pill mt-1">Scheduled</span>
                    @endif
                </div>

                {{-- Away Team --}}
                <div class="text-center flex-grow-1">
                    <img src="{{ asset('storage/' . $match->away->logo_small) ?? '' }}"
                         alt="{{ $match->away->name ?? '' }}"
                         class="mb-2" style="height: 35px; object-fit: contain;">
                    <div class="fw-bold small text-break" style="word-break: break-word; white-space: normal; max-width: 90px; margin: 0 auto;">{{ $match->away->name ?? '' }}</div>
                </div>
            </div>

        </div>
    </div>
</a>

<style>
    .match-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.match-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
.match-card img {
    transition: transform 0.2s ease;
}
.match-card:hover img {
    transform: scale(1.05);
}


</style>
