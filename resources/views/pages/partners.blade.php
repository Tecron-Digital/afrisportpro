@extends('layouts.main')

@section('title', 'Partners')

@section('content')
    <!-- Hero Section -->
    <section class="page-hero-section position-relative" style="height: 50vh; min-height: 300px; overflow: hidden;">
        <img src="{{ asset('img/hero_ball.jpg') }}" class="w-100" style="object-fit: cover; height: 100%;" alt="Hero Background">
        
        <!-- Dark Overlay -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.4) 100%);"></div>

        <!-- Overlay Content -->
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 text-white">
                        <h1 class="display-4 fw-bold mb-3 wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">
                            Our Supporters and Collaborators
                        </h1>
                        <p class="lead mb-0 wow animate__animated animate__fadeInUp" data-wow-delay="0.4s">
                            Building strong partnerships to advance African sports
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partners Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="display-6 fw-bold mb-3">Our Valued Partners</h2>
                    <p class="text-muted lead">We're proud to work with these amazing organizations</p>
                </div>
            </div>

            @if($partners->count() > 0)
                <div class="row g-4">
                    @foreach($partners as $partner)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card border-0 shadow-sm h-100 partner-card" style="transition: all 0.3s ease; border-radius: 12px; overflow: hidden;">
                                <div class="card-body text-center p-4 d-flex flex-column">
                                    <!-- Logo Section -->
                                    <div class="partner-logo-wrapper mb-3" style="min-height: 80px; display: flex; align-items: center; justify-content: center;">
                                        @if($partner->logo)
                                            <img 
                                                src="{{ asset('storage/' . $partner->logo) }}" 
                                                alt="{{ $partner->name }} Logo" 
                                                class="partner-logo img-fluid" 
                                                style="max-height: 80px; max-width: 100%; object-fit: contain; filter: grayscale(0.2); transition: all 0.3s ease;"
                                                loading="lazy"
                                                onerror="this.onerror=null; this.src='https://via.placeholder.com/150?text={{ urlencode($partner->name) }}';"
                                            >
                                        @else
                                            <div class="partner-placeholder d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px; color: white; font-weight: bold; font-size: 1.5rem;">
                                                {{ strtoupper(substr($partner->name, 0, 2)) }}
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Partner Info -->
                                    <h5 class="fw-bold mb-2" style="font-size: 1.1rem; line-height: 1.3;">{{ $partner->name }}</h5>
                                    
                                    @if($partner->description)
                                        <p class="text-muted small mb-3 flex-grow-1" style="font-size: 0.875rem; line-height: 1.5;">
                                            {{ Str::limit($partner->description, 100) }}
                                        </p>
                                    @endif

                                    <!-- Action Button -->
                                    @if($partner->website)
                                        <a 
                                            href="{{ $partner->website }}" 
                                            target="_blank" 
                                            rel="noopener noreferrer"
                                            class="btn btn-outline-primary btn-sm rounded-pill px-4 mt-auto"
                                            style="transition: all 0.3s ease;"
                                        >
                                            <i class="bi bi-box-arrow-up-right me-1"></i>Visit Website
                                        </a>
                                    @else
                                        <span class="text-muted small"></span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($partners->hasPages())
                    <div class="row mt-5">
                        <div class="col-12 d-flex justify-content-center">
                            {{ $partners->links() }}
                        </div>
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="row">
                    <div class="col-12">
                        <div class="text-center py-5">
                            <div class="mb-4">
                                <i class="bi bi-people" style="font-size: 4rem; color: #dee2e6;"></i>
                            </div>
                            <h3 class="fw-bold mb-2">No Partners Yet</h3>
                            <p class="text-muted">We're working on building great partnerships. Check back soon!</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    @push('styles')
    <style>
        .partner-card {
            cursor: pointer;
        }

        .partner-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
        }

        .partner-card:hover .partner-logo {
            transform: scale(1.1);
            filter: grayscale(0) !important;
        }

        .partner-card:hover .btn-outline-primary {
            background-color: var(--bs-primary);
            color: white;
            border-color: var(--bs-primary);
        }

        .partner-logo-wrapper {
            position: relative;
        }

        @media (max-width: 768px) {
            .partner-card {
                margin-bottom: 1rem;
            }
        }
    </style>
    @endpush
@endsection
