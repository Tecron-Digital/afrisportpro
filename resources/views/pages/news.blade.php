@extends('layouts.main')

@section('title', 'AfriSportPro Blog & News | Latest Updates')
@section('meta_description', 'Read the latest news, articles, and updates from AfriSportPro. Stay informed about youth football events, player stories, and league announcements.')
@section('meta_keywords', 'afrisportpro news, football blog, youth football updates, africa soccer news, articles, stories')

@section('content')
    <section class="page-hero-section position-relative" style="height: 50vh; min-height: 300px;">
   <img src="{{ asset('img/hero_ball.jpg') }}" class="w-100" style="object-fit: cover; height: 100%;" alt="Hero Background">


        <!-- Overlay Content -->
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
            <div class="container-fluid px-3 px-md-5">
                <div class="row">
                    <div class="col-md-6 text-white">
                        <h1 class="display-5 fw-bold wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">Blog & Updates</h1>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <section class="container-fluid py-5">
        <h2 class="fw-bold mb-4">Latest Articles</h2>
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

            {{ $news->links() }}
        </div>
    </section>
@endsection
