<!-- Live Streams and Highlights Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <!-- Live Streams -->
            <div class="col-12 mb-5">
                <div class="d-flex align-items-center mb-4">
                    <h2 class="fw-bold mb-0">
                        <i class="bx bx-play-circle text-danger"></i> Live Matches
                    </h2>
                    @if ($liveStreams->count() == 0)
                        <span class="ms-auto badge bg-secondary">No live streams</span>
                    @endif
                </div>

                @if ($liveStreams->count() > 0)
                    <div class="row g-4">
                        @foreach ($liveStreams as $stream)
                            <div class="col-md-6 col-lg-4 wow animate__animated animate__fadeInUp"
                                data-wow-delay="0.1s">
                                <a href="{{ route('match', $stream->match_id) }}" class="text-decoration-none text-dark">
                                    <div class="card shadow-sm border-0 overflow-hidden h-100">
                                        <!-- Video Thumbnail -->
                                        <div class="ratio ratio-16x9 bg-dark position-relative overflow-hidden">
                                            <img src="https://img.youtube.com/vi/{{ $stream->youtube_video_id }}/maxresdefault.jpg" 
                                                 alt="{{ $stream->title }}"
                                                 class="w-100 h-100 object-fit-cover"
                                                 style="transition: transform 0.3s ease;"
                                                 onerror="this.src='https://img.youtube.com/vi/{{ $stream->youtube_video_id }}/hqdefault.jpg'">
                                            <!-- Play Button Overlay -->
                                            <div class="position-absolute top-50 start-50 translate-middle" style="z-index: 5;">
                                                <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 60px; height: 60px; opacity: 0.9;">
                                                    <i class="bx bx-play text-white" style="font-size: 2rem; margin-left: 4px;"></i>
                                                </div>
                                            </div>
                                            @if (!$userHasSubscription && $stream->is_premium)
                                                <div class="position-absolute top-0 end-0 m-2" style="z-index: 6;">
                                                    <span class="badge bg-primary">
                                                        <i class="bx bxs-lock"></i> Premium
                                                    </span>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="card-body">
                                            <div class="d-flex align-items-start gap-2 mb-2">
                                                <span class="badge bg-danger flex-shrink-0">
                                                    <i class="bx bxs-circle"></i> LIVE
                                                </span>
                                                @if ($stream->is_premium)
                                                    <span class="badge bg-primary flex-shrink-0">Premium</span>
                                                @endif
                                            </div>

                                            <h5 class="card-title fw-bold mb-2">{{ $stream->title }}</h5>

                                            <p class="card-text text-muted small mb-2">
                                                <i class="bx bx-time"></i>
                                                {{ $stream->match->home->name ?? 'N/A' }} vs
                                                {{ $stream->match->away->name ?? 'N/A' }}
                                            </p>

                                            @if ($stream->description)
                                                <p class="card-text text-muted small">
                                                    {{ \Illuminate\Support\Str::limit($stream->description, 80) }}</p>
                                            @endif

                                            <p class="text-muted small mb-0">
                                                <i class="bx bx-calendar"></i>
                                                {{ $stream->published_at?->format('M d, Y h:i A') }}
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">No live matches at the moment. Check back soon!</p>
                @endif
            </div>

            <!-- Match Highlights -->
            <div class="col-12">
                <div class="d-flex align-items-center mb-4">
                    <h2 class="fw-bold mb-0">
                        <i class="bx bxs-videos text-success"></i> Match Highlights
                    </h2>
                    @if ($highlights->count() == 0)
                        <span class="ms-auto badge bg-secondary">No highlights</span>
                    @endif
                </div>

                @if ($highlights->count() > 0)
                    <div class="row g-4">
                        @foreach ($highlights as $highlight)
                            <div class="col-md-6 col-lg-4 wow animate__animated animate__fadeInUp"
                                data-wow-delay="0.15s">
                                <a href="{{ route('match', $highlight->match_id) }}" class="text-decoration-none text-dark">
                                    <div class="card shadow-sm border-0 overflow-hidden h-100">
                                        <!-- Video Thumbnail -->
                                        <div class="ratio ratio-16x9 bg-dark position-relative overflow-hidden">
                                            <img src="https://img.youtube.com/vi/{{ $highlight->youtube_video_id }}/maxresdefault.jpg" 
                                                 alt="{{ $highlight->title }}"
                                                 class="w-100 h-100 object-fit-cover"
                                                 style="transition: transform 0.3s ease;"
                                                 onerror="this.src='https://img.youtube.com/vi/{{ $highlight->youtube_video_id }}/hqdefault.jpg'">
                                            <!-- Play Button Overlay -->
                                            <div class="position-absolute top-50 start-50 translate-middle" style="z-index: 5;">
                                                <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center" 
                                                     style="width: 60px; height: 60px; opacity: 0.9;">
                                                    <i class="bx bx-play text-white" style="font-size: 2rem; margin-left: 4px;"></i>
                                                </div>
                                            </div>
                                            @if (!$userHasSubscription && $highlight->is_premium)
                                                <div class="position-absolute top-0 end-0 m-2" style="z-index: 6;">
                                                    <span class="badge bg-primary">
                                                        <i class="bx bxs-lock"></i> Premium
                                                    </span>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="card-body">
                                            <div class="d-flex align-items-start gap-2 mb-2">
                                                <span class="badge bg-success flex-shrink-0">Highlight</span>
                                                @if ($highlight->is_premium)
                                                    <span class="badge bg-primary flex-shrink-0">Premium</span>
                                                @endif
                                            </div>

                                            <h5 class="card-title fw-bold mb-2">{{ $highlight->title }}</h5>

                                            <p class="card-text text-muted small mb-2">
                                                <i class="bx bx-time"></i>
                                                {{ $highlight->match->home->name ?? 'N/A' }} vs
                                                {{ $highlight->match->away->name ?? 'N/A' }}
                                            </p>

                                            @if ($highlight->description)
                                                <p class="card-text text-muted small">
                                                    {{ \Illuminate\Support\Str::limit($highlight->description, 80) }}</p>
                                            @endif

                                            <p class="text-muted small mb-0">
                                                <i class="bx bx-calendar"></i>
                                                {{ $highlight->published_at?->format('M d, Y') }}
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">No match highlights available yet.</p>
                @endif
            </div>
        </div>
    </div>
</section>

<style>
    .ratio-16x9 {
        --bs-aspect-ratio: calc(9 / 16 * 100%);
    }

    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
    }

    .card:hover img {
        transform: scale(1.05);
    }

    .object-fit-cover {
        object-fit: cover;
    }
</style>
