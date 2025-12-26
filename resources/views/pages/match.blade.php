@extends('layouts.main')
@section('title', 'Match Details')
@section('content')

<div class="container-fluid py-5">
    <!-- Match Header -->
    <div class="card mb-5 shadow-sm border-0">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <!-- Home Team -->
                <div class="col-md-4 text-center">
                    <img src="{{ asset('storage/' . $match->home->logo) ?? '' }}" alt="{{ $match->home->name ?? '' }}" class="mb-3" style="height: 80px; object-fit: contain;">
                    <h3 class="fw-bold mb-0">{{ $match->home->name ?? '' }}</h3>
                </div>

                <!-- Score & Info -->
                <div class="col-md-4 text-center border-start border-end">
                    <div class="display-4 fw-bold text-success mb-3">{{ $match->home_team_score }} - {{ $match->away_team_score }}</div>
                    <div class="small text-muted mb-3">{{ \Carbon\Carbon::parse($match->start_date_time)->format('M d, Y H:i') }}</div>
                    <div class="mb-3">
                        <span class="badge bg-success me-2" style="font-size: 0.95rem; padding: 0.5rem 1rem;">{{ $match->league->name ?? '' }}</span>
                        <span class="badge bg-info" style="font-size: 0.95rem; padding: 0.5rem 1rem;">{{ $match->state->name ?? '' }}</span>
                    </div>
                    <div>
                        <span class="badge bg-{{ $match->status == 'completed' ? 'success' : ($match->status == 'live' ? 'danger' : 'warning') }}" style="font-size: 0.95rem; padding: 0.5rem 1rem;">
                            {{ ucfirst($match->status) }}
                        </span>
                    </div>
                </div>

                <!-- Away Team -->
                <div class="col-md-4 text-center">
                    <img src="{{ asset('storage/' . $match->away->logo) ?? '' }}" alt="{{ $match->away->name ?? '' }}" class="mb-3" style="height: 80px; object-fit: contain;">
                    <h3 class="fw-bold mb-0">{{ $match->away->name ?? '' }}</h3>
                </div>
            </div>

            <!-- Match Details -->
            <div class="row mt-4 pt-4 border-top">
                <div class="col-md-6">
                    <div class="mb-3">
                        <strong class="text-muted">Venue:</strong>
                        <span class="d-block">{{ $match->venue ?? 'TBD' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Premium Membership Notice -->
    @php
        $userHasSubscription = auth()->check() && auth()->user()->hasActiveSubscription();
    @endphp
    @if (!$userHasSubscription)
        <div class="alert alert-info border-0 mb-5" style="background-color: #e7f3ff;">
            <div class="d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="mb-2 fw-bold">Premium Membership Required</h6>
                    <p class="mb-0 text-muted">Unlock full access to live match streams, exclusive highlights, and in-depth match analysis with an AfriSportPro premium membership. <a href="{{ route('subscription.plans') }}" class="fw-bold text-decoration-none">Upgrade now</a></p>
                </div>
            </div>
        </div>
    @endif
        <h4 class="mb-4 fw-bold">Live Stream</h4>
        @php
            $liveStream = $match->videos->where('type', 'live')->where('status', 'available')->first();
        @endphp
        @if($liveStream)
            <div class="card shadow-sm border-0 position-relative" style="overflow: hidden;">
                <div class="embed-responsive embed-responsive-16by9 position-relative" style="padding-bottom: 56.25%;">
                    <iframe class="embed-responsive-item" 
                            style="position: absolute; width: 100%; height: 100%; top: 0; left: 0; border: none; {{ !$userHasSubscription ? 'filter: blur(8px);' : '' }}" 
                            src="https://www.youtube.com/embed/{{ $liveStream->youtube_video_id }}" 
                            allowfullscreen="" frameborder="0"></iframe>
                </div>
                @if (!$userHasSubscription)
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.3); z-index: 10; cursor: pointer;">
                        <div class="text-center" style="background: white; padding: 2rem; border-radius: 8px;">
                            <h5 class="fw-bold mb-3">Subscribe to Watch</h5>
                            <p class="text-muted mb-4">Get instant access to live streams and exclusive highlights</p>
                            <a href="{{ route('subscription.plans') }}" class="btn btn-success btn-lg">View Plans</a>
                        </div>
                    </div>
                @endif
                <div class="card-body bg-light border-top">
                    <h5 class="card-title mb-2">{{ $liveStream->title }}</h5>
                    @if($liveStream->description)
                        <p class="card-text text-muted mb-3">{{ $liveStream->description }}</p>
                    @endif
                    @if($liveStream->is_premium)
                        <span class="badge bg-warning text-dark">Premium Content</span>
                    @endif
                </div>
            </div>
        @else
            <div class="card border-0 bg-light">
                <div class="card-body p-5 text-center">
                    <h5 class="mb-2">Live Stream Not Available</h5>
                    <p class="text-muted mb-0">The live stream is not currently available. Check back later or view the highlights below.</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Highlights Section - Full Width -->
    <div class="container-fluid py-5">
    <div class="mb-5">
        <h4 class="mb-4 fw-bold">Match Highlights</h4>
        @php
            $highlights = $match->videos->where('type', 'highlight')->where('status', 'available');
        @endphp
        @if($highlights->count() > 0)
            @foreach($highlights as $highlight)
                <div class="card shadow-sm border-0 mb-4 position-relative" style="overflow: hidden;">
                    <div class="embed-responsive embed-responsive-16by9 position-relative" style="padding-bottom: 56.25%;">
                        <iframe class="embed-responsive-item" 
                                style="position: absolute; width: 100%; height: 100%; top: 0; left: 0; border: none; {{ !$userHasSubscription ? 'filter: blur(8px);' : '' }}" 
                                src="https://www.youtube.com/embed/{{ $highlight->youtube_video_id }}" 
                                allowfullscreen="" frameborder="0"></iframe>
                    </div>
                    @if (!$userHasSubscription)
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.3); z-index: 10; cursor: pointer;">
                            <div class="text-center" style="background: white; padding: 2rem; border-radius: 8px;">
                                <h5 class="fw-bold mb-3">Subscribe to Watch</h5>
                                <p class="text-muted mb-4">Get instant access to live streams and exclusive highlights</p>
                                <a href="{{ route('subscription.plans') }}" class="btn btn-success btn-lg">View Plans</a>
                            </div>
                        </div>
                    @endif
                    <div class="card-body bg-light border-top">
                        <h5 class="card-title mb-2">{{ $highlight->title }}</h5>
                        @if($highlight->description)
                            <p class="card-text text-muted mb-3">{{ $highlight->description }}</p>
                        @endif
                        @if($highlight->is_premium)
                            <span class="badge bg-warning text-dark">Premium Content</span>
                        @endif
                    </div>
                </div>
            @endforeach
        @else
            <div class="card border-0 bg-light">
                <div class="card-body p-4 text-center">
                    <h6 class="mb-2">Highlights Coming Soon</h6>
                    <p class="text-muted mb-0">Match highlights will be available after the match ends.</p>
                </div>
            </div>
        @endif
    </div>
    </div>

    {{-- Match Events Section - Hidden --}}
    {{-- 
    <div class="container-fluid py-5">
    <div class="mb-5">
        <h4 class="mb-4 fw-bold">Match Events</h4>
            @if($match->events && count($match->events))
                <div class="card shadow-sm border-0">
                    <ul class="list-group list-group-flush">
                        @foreach($match->events as $event)
                            <li class="list-group-item d-flex align-items-center justify-content-between border-bottom">
                                <div class="d-flex align-items-center flex-grow-1">
                                    <span class="fw-bold me-3 bg-light px-3 py-2 rounded" style="min-width: 50px; text-align: center;">{{ $event->minute }}'</span>
                                    <div>
                                        <span class="badge 
                                            @if($event->type == 'goal')
                                                bg-success
                                            @elseif($event->type == 'yellow_card')
                                                bg-warning text-dark
                                            @elseif($event->type == 'red_card')
                                                bg-danger
                                            @elseif($event->type == 'substitution')
                                                bg-info
                                            @else
                                                bg-secondary
                                            @endif
                                        " style="font-size: 0.85rem;">
                                            @if($event->type == 'goal')
                                                Goal
                                            @elseif($event->type == 'yellow_card')
                                                Yellow Card
                                            @elseif($event->type == 'red_card')
                                                Red Card
                                            @elseif($event->type == 'substitution')
                                                Substitution
                                            @else
                                                {{ ucfirst(str_replace('_',' ',$event->type)) }}
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="text-end ms-3">
                                    <div class="small fw-bold">{{ $event->player->first_name ?? '' }} {{ $event->player->last_name ?? '' }}</div>
                                    <small class="text-muted">{{ $event->team->name ?? '' }}</small>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <div class="card border-0 bg-light">
                    <div class="card-body p-4 text-center">
                        <p class="text-muted mb-0">No events recorded for this match yet.</p>
                    </div>
                </div>
            @endif
        </div>
    --}}

        <!-- Related Matches Carousel -->
        @if(isset($relatedMatches) && $relatedMatches->count() > 0)
            <div class="mb-5">
                <h4 class="mb-4 fw-bold">More from {{ $match->league->name }}</h4>
                <div class="row g-3">
                    @foreach($relatedMatches as $relatedMatch)
                        <div class="col-md-6 col-lg-4">
                            <div class="card shadow-sm border-0 h-100 hover-shadow" style="transition: all 0.3s ease;">
                                <div class="card-body p-3">
                                    <!-- Match Header -->
                                    <div class="text-center mb-3">
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($relatedMatch->start_date_time)->format('M d, Y') }}
                                        </small>
                                        <div class="badge bg-{{ $relatedMatch->status == 'completed' ? 'success' : ($relatedMatch->status == 'live' ? 'danger' : 'warning') }} ms-2" 
                                             style="font-size: 0.75rem;">
                                            {{ ucfirst($relatedMatch->status) }}
                                        </div>
                                    </div>

                                    <!-- Team Logos & Score -->
                                    <div class="mb-3">
                                        <div class="row align-items-center text-center">
                                            <div class="col-4">
                                                <img src="{{ asset('storage/' . $relatedMatch->home->logo) ?? '' }}" 
                                                     alt="{{ $relatedMatch->home->name }}" 
                                                     style="height: 50px; object-fit: contain; margin-bottom: 0.5rem;">
                                                <small class="d-block fw-bold" style="font-size: 0.8rem;">{{ Str::limit($relatedMatch->home->name, 10) }}</small>
                                            </div>
                                            <div class="col-4">
                                                <div class="fw-bold" style="font-size: 1.5rem;">
                                                    {{ $relatedMatch->home_team_score ?? '-' }} - {{ $relatedMatch->away_team_score ?? '-' }}
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <img src="{{ asset('storage/' . $relatedMatch->away->logo) ?? '' }}" 
                                                     alt="{{ $relatedMatch->away->name }}" 
                                                     style="height: 50px; object-fit: contain; margin-bottom: 0.5rem;">
                                                <small class="d-block fw-bold" style="font-size: 0.8rem;">{{ Str::limit($relatedMatch->away->name, 10) }}</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Venue -->
                                    <small class="text-muted d-block mb-3" style="font-size: 0.85rem;">
                                        Venue: {{ Str::limit($relatedMatch->venue ?? 'TBD', 20) }}
                                    </small>

                                    <!-- View Button -->
                                    <a href="{{ route('match', $relatedMatch->id) }}" class="btn btn-sm btn-success w-100">
                                        View Match
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Back Button -->
    <div class="text-center mb-4">
        <a href="{{ route('fixtures') }}" class="btn btn-outline-success">Back to Matches</a>
    </div>
</div>
</div>

@endsection
