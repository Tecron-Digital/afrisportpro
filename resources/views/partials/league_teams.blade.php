<div>
    <h5 class="fw-bold mb-4">Competing Teams</h5>
    <div class="row g-4">
        @forelse($teams as $team)
            <div class="col-12 col-sm-6 col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <img src="{{ $team->logo ? asset('storage/' . $team->logo) : 'https://via.placeholder.com/48' }}" alt="{{ $team->name }} Logo" class="mb-3" style="height: 48px; object-fit: contain;" loading="lazy">
                        <h6 class="fw-bold mb-1">{{ $team->name }}</h6>
                        <div class="mb-2 small text-muted">{{ $team->league->name ?? '' }}</div>
                        <a href="{{ route('team', $team->slug) }}" class="btn btn-outline-success btn-sm rounded-pill px-3">View Team</a>
                    </div>
                </div>
            </div>
        @empty
            <p>No teams found for this league.</p>
        @endforelse
    </div>
</div>
