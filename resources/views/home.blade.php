@extends('layouts.main')
@section('title', 'AfriSportPro | Africa’s Leading Youth Football League')
@section('meta_description', 'Join AfriSportPro, Africa’s premier youth football league. Discover top teams, players, fixtures, and the latest news in African youth football.')
@section('meta_keywords', 'afrisportpro, youth football, africa, league, teams, players, fixtures, news, soccer, grassroots')
@section('content')
    <section class="hero-section position-relative mb-5 mb-md-1">
        <img src="hero.jpg" class="w-100" style="height: 100%; object-fit: cover;" alt="Hero Background">
        <!-- Overlay Content -->
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
            <div class="container px-5 ">
                <div class="row py-5 py-md-1">
                    <div class="col-md-5 text-white mt-30p px-0 pt-5">
                        <h1 class="display-5 main-headline fw-bold wow animate__animated animate__fadeInUp"
                            data-wow-delay="0.2s">Africa’s Largest Football Talent Hub
                        </h1>
                        <p class="mt-3 wow animate__animated animate__fadeInUp" data-wow-delay="0.1s"
                            data-wow-duration="0.5s" data-wow-duration="0.5s" data-wow-duration="0.5s">Transforming African Football through a structured data-driven youth league, talent development, and career opportunities</p>
                    </div>
                    <!-- News Sidebar -->
                    <div class="col-md-7 px-0 d-md-flex  justify-content-end">
                        <div class="bg-white text-dark p-4 rounded-4 shadow-sm wow animate__animated animate__fadeInRight"
                            data-wow-delay="0.6s" style="max-width: 340px;">
                            <h3 class="fw-bold mb-4">Recent News</h3>
                            <ul class="list-unstyled">
                                @foreach ($news as $item)
                                    <li class="mb-3 d-flex">
                                        <a href="{{ route('singlenews', $item->slug) }}"
                                            class="d-flex align-items-center text-dark text-decoration-none">
                                            <img src="{{ $item->featured_image ? asset('storage/' . $item->featured_image) : 'https://via.placeholder.com/50' }}"
                                                alt="News" class="me-3 rounded" width="100" height="80"
                                                style="object-fit: cover">
                                            <p class="mb-0 small text-truncate-news" title="{{ $item->title }}">
                                                {{ \Illuminate\Support\Str::limit($item->title, 60) }}
                                            </p>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS COUNTER SECTION -->
    <section class="bg-white py-5 wow animate__animated animate__fadeIn py-4 mt-1" data-wow-delay="0.2s"
        id="stats-counter-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-12 col-md-4 mb-4 mb-md-0">
                    <div class="fs-1 fw-bold stat-count" data-count="{{ \App\Models\State::count() }}">0<span
                            class="text-success">+</span></div>
                    <div class="text-muted small">States</div>
                </div>
                <div class="col-12 col-md-4 mb-4 mb-md-0">
                    <div class="fs-1 fw-bold stat-count" data-count="{{ \App\Models\Team::count() }}">0<span
                            class="text-success">+</span></div>
                    <div class="text-muted small">Teams</div>
                </div>
                <div class="col-12 col-md-4 mb-4 mb-md-0">
                    <div class="fs-1 fw-bold stat-count" data-count="1700">0<span
                            class="text-success">+</span></div>
                    <div class="text-muted small">Young Talents</div>
                </div>

            </div>
        </div>
    </section>

    <!-- Live Streams & Highlights Section -->
    @include('components.live-streams-highlights')

    <script>
        // Stat counter animation on scroll
        document.addEventListener('DOMContentLoaded', function() {
            var counted = false;

            function animateCount(el, target, duration = 1200) {
                let start = 0;
                let startTime = null;

                function step(timestamp) {
                    if (!startTime) startTime = timestamp;
                    let progress = Math.min((timestamp - startTime) / duration, 1);
                    let value = Math.floor(progress * (target - start) + start);
                    el.childNodes[0].nodeValue = value;
                    if (progress < 1) {
                        requestAnimationFrame(step);
                    } else {
                        el.childNodes[0].nodeValue = target;
                    }
                }
                requestAnimationFrame(step);
            }

            function isInViewport(elem) {
                var rect = elem.getBoundingClientRect();
                return (
                    rect.top < window.innerHeight &&
                    rect.bottom > 0
                );
            }

            function triggerCounters() {
                if (counted) return;
                var section = document.getElementById('stats-counter-section');
                if (section && isInViewport(section)) {
                    counted = true;
                    document.querySelectorAll('.stat-count').forEach(function(el) {
                        var target = parseInt(el.getAttribute('data-count'));
                        animateCount(el, target);
                    });
                }
            }
            window.addEventListener('scroll', triggerCounters);
            triggerCounters();
        });
    </script>

    <!-- STANDINGS + FIXTURES SECTION -->
    <section class="py-5 bg-dark-green text-white wow fadeInUp" data-wow-delay="0.2s">
        <div class="container-fluid">
            <div class="row mb-4">


                <div class="col-md-6 ">
                    <h4 class="fw-bold">Teams</h4>
                    <div class="bg-white text-dark rounded-4 p-4 shadow-sm">
                        <ul class="list-group list-group-flush">
                            @foreach ($teams as $team)
                                <li class="list-group-item d-flex align-items-center border-0 justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $team->logo_small ? asset('storage/' . $team->logo_small) : 'https://via.placeholder.com/24' }}"
                                            width="32" height="32" class="me-2 rounded-circle border">
                                        <div>
                                            <a href="{{ route('team', $team->slug) }}" class="fw-semibold text-dark text-decoration-none">{{ $team->name }}</a>
                                            <div class="small text-muted">
                                                {{ $team->league->state->name ?? 'Unknown City' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="small">
                                            <span
                                                class="badge bg-success">{{ $team->players_count ?? ($team->players ? $team->players->count() : 0) }}</span>
                                            <span class="text-muted">Players</span>
                                        </div>
                                        @if (isset($team->coach_name) && $team->coach_name)
                                            <div class="small text-muted">Coach: {{ $team->coach_name }}</div>
                                        @endif
                                        @if (isset($team->founded_year) && $team->founded_year)
                                            <div class="small text-muted">Founded: {{ $team->founded_year }}</div>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        <div class="text-center mt-4">
                            <a href="{{ route('teams') }}" class="btn btn-outline-success btn-sm">View All Teams →</a>
                        </div>
                    </div>
                </div>


                <div class="col-md-6 mt-4 mt-md-0">
                    <h4 class="fw-bold">Upcoming Fixtures</h4>
                    <div class="bg-white text-dark rounded-4 p-4 shadow-sm">
                        <ul class="list-unstyled mb-0">
                            @foreach ($fixtures as $fixture)
                                <li class="mb-4">
                                    <div class="d-grid" style="grid-template-columns: 1fr auto 1fr; align-items: center;">
                                        <div class="d-flex align-items-center gap-2 justify-content-end">
                                            <span class="fw-semibold text-end">{{ $fixture->home->name ?? '' }}</span>
                                            <img src="{{ $fixture->home->logo_small ? asset('storage/' . $fixture->home->logo_small) : 'https://via.placeholder.com/24' }}"
                                                width="24" height="24" class="rounded-circle border">
                                        </div>
                                        <div class="text-center">
                                            <span
                                                class="fw-bold text-dark border mx-1 border-secondary-subtle rounded-2 px-3 py-1 bg-white"
                                                style="font-size: 1.1rem;">
                                                {{ $fixture->start_date_time ? \Carbon\Carbon::parse($fixture->start_date_time)->format('H:i') : '' }}
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 justify-content-start">
                                            <img src="{{ $fixture->away->logo_small ? asset('storage/' . $fixture->away->logo_small) : 'https://via.placeholder.com/24' }}"
                                                width="24" height="24" class="rounded-circle border">
                                            <span class="fw-semibold text-start">{{ $fixture->away->name ?? '' }}</span>
                                        </div>
                                    </div>
                                    <div class="text-center text-muted small mt-2">
                                        {{ $fixture->start_date_time ? \Carbon\Carbon::parse($fixture->start_date_time)->format('l, d M, Y') : '' }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                        <div class="mt-3">
                            <a href="{{ route('fixtures') }}" class="btn btn-success btn-sm rounded-pill px-4">View Full
                                Schedule &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURED PLAYERS SECTION -->
    <section class="bg-white py-5 wow fadeIn" data-wow-delay="0.2s">
        <div class="container-fluid">
            <div class="mb-4">
                @include('templates.heading', ['heading' => 'Top Performers'])
                <p class="text-muted small">Meet top-performing talents from recent matches.</p>
            </div>
            <div class="row g-4">
                @if (isset($topScorer) && $topScorer)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="mb-2 fw-bold fs-5">Top Goal Scorer</div>
                        <div
                            class="player-card wow animate__animated animate__fadeInUp d-flex rounded-4 overflow-hidden shadow bg-white">
                            <!-- Left: Player Image & Name -->
                            <div
                                class="player-card-left position-relative d-flex flex-column justify-content-end text-white">
                                <img src="{{ $topScorer->photo_url ? asset('storage/' . $topScorer->photo_url) : 'https://via.placeholder.com/300x300' }}"
                                    alt="{{ $topScorer->first_name }} {{ $topScorer->last_name }}"
                                    class="w-100 h-100 object-fit-cover">
                                <div class="player-info-overlay position-absolute bottom-0 start-0 w-100 p-3">
                                    <small class="d-block">{{ $topScorer->first_name }}</small>
                                    <h5 class="mb-1 fw-bold">{{ $topScorer->last_name }}</h5>
                                    <a href="{{ route('player', $topScorer->id) }}"
                                        class="text-white text-decoration-underline small">View Profile &rarr;</a>
                                </div>
                            </div>
                            <!-- Right: Stats Panel -->
                            <div
                                class="player-card-right d-flex flex-column justify-content-center text-center bg-light p-3">
                                <img src="{{ $topScorer->team->logo_small ? asset('storage/' . $topScorer->team->logo_small) : 'https://via.placeholder.com/48' }}"
                                    class="team-logo mx-auto mb-2" alt="Team Logo">
                                <div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Position</div>
                                        <div class="fw-bold">{{ $topScorer->position }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Age</div>
                                        <div class="fw-bold">{{ $topScorer->age }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Appearance</div>
                                        <div class="fw-bold">{{ $topScorer->appearances ?? 0 }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Goals</div>
                                        <div class="fw-bold">{{ $topScorer->goals ?? 0 }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Assists</div>
                                        <div class="fw-bold">{{ $topScorer->assists ?? 0 }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if (isset($topAssist) && $topAssist)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="mb-2 fw-bold fs-5">Top Assist</div>
                        <div
                            class="player-card wow animate__animated animate__fadeInUp d-flex rounded-4 overflow-hidden shadow bg-white">
                            <!-- Left: Player Image & Name -->
                            <div
                                class="player-card-left position-relative d-flex flex-column justify-content-end text-white">
                                <img src="{{ $topAssist->photo_url ? asset('storage/' . $topAssist->photo_url) : 'https://via.placeholder.com/300x300' }}"
                                    alt="{{ $topAssist->first_name }} {{ $topAssist->last_name }}"
                                    class="w-100 h-100 object-fit-cover">
                                <div class="player-info-overlay position-absolute bottom-0 start-0 w-100 p-3">
                                    <small class="d-block">{{ $topAssist->first_name }}</small>
                                    <h5 class="mb-1 fw-bold">{{ $topAssist->last_name }}</h5>
                                    <a href="{{ route('player', $topAssist->id) }}"
                                        class="text-white text-decoration-underline small">View Profile &rarr;</a>
                                </div>
                            </div>
                            <!-- Right: Stats Panel -->
                            <div
                                class="player-card-right d-flex flex-column justify-content-center text-center bg-light p-3">
                                <img src="{{ $topAssist->team->logo_small ? asset('storage/' . $topAssist->team->logo_small) : 'https://via.placeholder.com/48' }}"
                                    class="team-logo mx-auto mb-2" alt="Team Logo">
                                <div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Position</div>
                                        <div class="fw-bold">{{ $topAssist->position }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Age</div>
                                        <div class="fw-bold">{{ $topAssist->age }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Appearance</div>
                                        <div class="fw-bold">{{ $topAssist->appearances ?? 0 }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Goals</div>
                                        <div class="fw-bold">{{ $topAssist->goals ?? 0 }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Assists</div>
                                        <div class="fw-bold">{{ $topAssist->assists ?? 0 }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if (isset($topTackler) && $topTackler)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="mb-2 fw-bold fs-5">Top Tackler</div>
                        <div
                            class="player-card wow animate__animated animate__fadeInUp d-flex rounded-4 overflow-hidden shadow bg-white">
                            <!-- Left: Player Image & Name -->
                            <div
                                class="player-card-left position-relative d-flex flex-column justify-content-end text-white">
                                <img src="{{ $topTackler->photo_url ? asset('storage/' . $topTackler->photo_url) : 'https://via.placeholder.com/300x300' }}"
                                    alt="{{ $topTackler->first_name }} {{ $topTackler->last_name }}"
                                    class="w-100 h-100 object-fit-cover">
                                <div class="player-info-overlay position-absolute bottom-0 start-0 w-100 p-3">
                                    <small class="d-block">{{ $topTackler->first_name }}</small>
                                    <h5 class="mb-1 fw-bold">{{ $topTackler->last_name }}</h5>
                                    <a href="{{ route('player', $topTackler->id) }}"
                                        class="text-white text-decoration-underline small">View Profile &rarr;</a>
                                </div>
                            </div>
                            <!-- Right: Stats Panel -->
                            <div
                                class="player-card-right d-flex flex-column justify-content-center text-center bg-light p-3">
                                <img src="{{ $topTackler->team->logo_small ? asset('storage/' . $topTackler->team->logo_small) : 'https://via.placeholder.com/48' }}"
                                    class="team-logo mx-auto mb-2" alt="Team Logo">
                                <div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Position</div>
                                        <div class="fw-bold">{{ $topTackler->position }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Age</div>
                                        <div class="fw-bold">{{ $topTackler->age }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Appearance</div>
                                        <div class="fw-bold">{{ $topTackler->appearances ?? 0 }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Goals</div>
                                        <div class="fw-bold">{{ $topTackler->goals ?? 0 }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Assists</div>
                                        <div class="fw-bold">{{ $topTackler->assists ?? 0 }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if (isset($topCleanSheet) && $topCleanSheet)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="mb-2 fw-bold fs-5">Top Clean Sheet</div>
                        <div
                            class="player-card wow animate__animated animate__fadeInUp d-flex rounded-4 overflow-hidden shadow bg-white">
                            <!-- Left: Player Image & Name -->
                            <div
                                class="player-card-left position-relative d-flex flex-column justify-content-end text-white">
                                <img src="{{ $topCleanSheet->photo_url ? asset('storage/' . $topCleanSheet->photo_url) : 'https://via.placeholder.com/300x300' }}"
                                    alt="{{ $topCleanSheet->first_name }} {{ $topCleanSheet->last_name }}"
                                    class="w-100 h-100 object-fit-cover">
                                <div class="player-info-overlay position-absolute bottom-0 start-0 w-100 p-3">
                                    <small class="d-block">{{ $topCleanSheet->first_name }}</small>
                                    <h5 class="mb-1 fw-bold">{{ $topCleanSheet->last_name }}</h5>
                                    <a href="{{ route('player', $topCleanSheet->id) }}"
                                        class="text-white text-decoration-underline small">View Profile &rarr;</a>
                                </div>
                            </div>
                            <!-- Right: Stats Panel -->
                            <div
                                class="player-card-right d-flex flex-column justify-content-center text-center bg-light p-3">
                                <img src="{{ $topCleanSheet->team->logo_small ? asset('storage/' . $topCleanSheet->team->logo_small) : 'https://via.placeholder.com/48' }}"
                                    class="team-logo mx-auto mb-2" alt="Team Logo">
                                <div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Position</div>
                                        <div class="fw-bold">{{ $topCleanSheet->position }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Age</div>
                                        <div class="fw-bold">{{ $topCleanSheet->age }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Appearance</div>
                                        <div class="fw-bold">{{ $topCleanSheet->appearances ?? 0 }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Goals</div>
                                        <div class="fw-bold">{{ $topCleanSheet->goals ?? 0 }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Assists</div>
                                        <div class="fw-bold">{{ $topCleanSheet->assists ?? 0 }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if (isset($topPasser) && $topPasser)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="mb-2 fw-bold fs-5">Top Passes</div>
                        <div
                            class="player-card wow animate__animated animate__fadeInUp d-flex rounded-4 overflow-hidden shadow bg-white">
                            <!-- Left: Player Image & Name -->
                            <div
                                class="player-card-left position-relative d-flex flex-column justify-content-end text-white">
                                <img src="{{ $topPasser->photo_url ? asset('storage/' . $topPasser->photo_url) : 'https://via.placeholder.com/300x300' }}"
                                    alt="{{ $topPasser->first_name }} {{ $topPasser->last_name }}"
                                    class="w-100 h-100 object-fit-cover">
                                <div class="player-info-overlay position-absolute bottom-0 start-0 w-100 p-3">
                                    <small class="d-block">{{ $topPasser->first_name }}</small>
                                    <h5 class="mb-1 fw-bold">{{ $topPasser->last_name }}</h5>
                                    <a href="{{ route('player', $topPasser->id) }}"
                                        class="text-white text-decoration-underline small">View Profile &rarr;</a>
                                </div>
                            </div>
                            <!-- Right: Stats Panel -->
                            <div
                                class="player-card-right d-flex flex-column justify-content-center text-center bg-light p-3">
                                <img src="{{ $topPasser->team->logo_small ? asset('storage/' . $topPasser->team->logo_small) : 'https://via.placeholder.com/48' }}"
                                    class="team-logo mx-auto mb-2" alt="Team Logo">
                                <div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Position</div>
                                        <div class="fw-bold">{{ $topPasser->position }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Age</div>
                                        <div class="fw-bold">{{ $topPasser->age }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Appearance</div>
                                        <div class="fw-bold">{{ $topPasser->appearances ?? 0 }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Goals</div>
                                        <div class="fw-bold">{{ $topPasser->goals ?? 0 }}</div>
                                    </div>
                                    <div class="stat-block">
                                        <div class="text-uppercase extra-small text-dark">Assists</div>
                                        <div class="fw-bold">{{ $topPasser->assists ?? 0 }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('players') }}" class="btn btn-outline-success">View All Players →</a>
            </div>
        </div>
    </section>

    <!-- JOIN OUR NETWORK SECTION -->
    <section class="bg-dark-green text-white py-5" data-wow-delay="0.2s">
        <div class="container-fluid py-5">
            <div class="row align-items-center" data-wow-delay="0.2s">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h2 class="fw-bold display-5">Start <br><span class="text-white">Your Journey</span>

                    </h2>

                </div>
                <div class="col-md-6 wow animate__animated animate__fadeInRight" data-wow-delay="0.3s">
                    <p class="lead">We connect talented young African footballers with scouts and international clubs,
                        providing a platform for them to showcase their skills and pursue their dreams. Take the next step
                        towards football stardom and unlock a world of opportunities that awaits you.</p>
                    <a href="{{ route('contact') }}" class="btn btn-success mt-3">Contact Us &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    <!-- WHO WE ARE SECTION -->
    <section class="py-5 bg-white wow fadeInUp" data-wow-delay="0.2s">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-6 " data-wow-delay="0.1s" data-wow-duration="0.5s" data-wow-duration="0.5s"
                    data-wow-duration="0.5s">
                    @include('templates.heading', ['heading' => 'Who We Are'])
                    <p class="text-muted">AfrisportsPro is an innovative platform showcasing Africa’s football potential,
                        starting with Nigeria. We organize state-to-national level competitions and offer a window into
                        player performance.</p>
                    <a href="{{ route('about-us') }}" class="btn btn-outline-success mt-3">Learn More →</a>
                </div>
                <div class="col-md-6 text-center wow animate__animated animate__fadeInUp mt-4 mt-md-0"
                    data-wow-delay="0.1s" data-wow-duration="0.5s" data-wow-duration="0.5s" data-wow-duration="0.5s">
                    <img src="{{ asset('img/image2.jpg') }}" alt="Football Action" class="img-fluid rounded-4 shadow">
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white wow fadeInUp" data-wow-delay="0.2s">
        <div class="container-fluid">
            <!-- Section Title -->
            <div class="mb-4">
                @include('templates.heading', ['heading' => 'Latest From The Field'])
                <p class="text-muted">Breaking news, player updates, match reviews, and more.</p>
            </div>

            <!-- News Cards -->
        <div class="row g-4">
            @foreach ($news as $i => $item)
                <div class="col-12 col-sm-6 col-md-3">
                    <a href="{{ route('singlenews', $item->slug) }}" class="text-dark text-decoration-none">
                        <div class="card h-100 border-0 wow animate__animated animate__fadeInUp bg-transparent"
                            data-wow-delay="{{ 0.2 + $i * 0.2 }}s">
                            <img src="{{ $item->featured_image ? asset('storage/' . $item->featured_image) : 'https://via.placeholder.com/400x400' }}" alt="News Image" class="rounded mb-2"
                                style="aspect-ratio: 1 / 1; object-fit: cover; width: 100%;" loading="lazy">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <small class="text-uppercase text-muted">{{ strtoupper($item->category->name ?? "UNCATEGORIZED") }}</small>
                                    <small class="text-muted">{{ $item->created_at->format('M d, Y') }}</small>
                                </div>
                                <h5 class="fw-semibold mt-2">{{ $item['title'] }}</h5>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach

        </div>

            <!-- See All Button -->
            <div class="text-start mt-4">
                <a href="{{ route('news') }}" class="btn btn-outline-dark rounded-pill px-4">See all →</a>
            </div>
        </div>
    </section>
@endsection
