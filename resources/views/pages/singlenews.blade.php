@extends('layouts.main')

@section('title', $post->title . ' | AfriSportPro News')
@section('meta_description', Str::limit(strip_tags($post->content), 160))
@section('meta_keywords', $post->category ? $post->category->name . ', afrisportpro, youth football, africa, news' : 'afrisportpro, youth football, africa, news')

@section('content')
    <section class="page-hero-section position-relative" style="height: 50vh; min-height: 300px;">
        <img src="{{ asset('storage/' . $post->featured_image) }}" class="w-100" style="object-fit: cover; height: 100%;"
            alt="Hero Background">

        <!-- Dark Overlay -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.6); z-index: 1;"></div>

        <!-- Overlay Content -->
        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="z-index: 2;">
            <div class="container-fluid px-5">
                <div class="row">
                    <div class="col-md-6 text-white">
                        <h3 class="h1 fw-bold wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">
                            {{ $post->title }}</h3>
                        <div class="mb-3 text-white h6">
                            <span>By {{ $post->author }}</span> |
                            <span>{{ $post->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="mb-4">
                    {!! $post->content !!}
                </div>
            </div>
        </div>
    </div>
@endsection
