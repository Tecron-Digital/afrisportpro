@extends('layouts.main')

@section('title', 'Teams')

@section('content')
    <section class="page-hero-section position-relative" style="height: 50vh; min-height: 300px;">
        <img src="{{ asset('img/hero_ball.jpg') }}" class="w-100" style="object-fit: cover; height: 100%;"
            alt="Hero Background">

        <!-- Overlay Content -->
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
            <div class="container-fluid px-3 px-md-5">
                <div class="row">
                    <div class="col-md-6 text-white">
                        <h1 class="display-5 fw-bold wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">Browse
                            Participating Clubs By State</h1>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="container-fluid py-5">
        <h2 class="fw-bold mb-4">Our Teams</h2>
        @foreach ($states as $state)
            <h4 class="fw-bold mt-5 mb-3">{{ $state->name }}</h4>
            <div class="row g-4">
                @foreach ($state->teams as $team)
                    <div class="col-12 col-sm-6 col-md-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <img src="{{ $team->logo ? asset('storage/' . $team->logo) : 'https://via.placeholder.com/48' }}"
                                    alt="{{ $team->name }} Logo" class="mb-3" loading="lazy"
                                    style="height: 48px; object-fit: contain;">
                                <h6 class="fw-bold mb-1">{{ $team->name }}</h6>
                                <div class="mb-2 small text-muted">{{ $team->league->name ?? '' }}</div>
                                <a href="{{ route('team', $team->slug) }}"
                                    class="btn btn-outline-success btn-sm rounded-pill px-3">View Team</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    </section>
@endsection
