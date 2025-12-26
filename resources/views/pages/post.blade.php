@extends('layouts.main')

@section('title', $post->title . ' | AfriSportPro News')
@section('meta_description', Str::limit(strip_tags($post->content), 160))
@section('meta_keywords', $post->category ? $post->category->name . ', afrisportpro, youth football, africa, news' : 'afrisportpro, youth football, africa, news')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow rounded-4 p-4">
                @if($post->featured_image)
                    <img src="{{ asset('storage/' . $post->featured_image) }}" alt="Featured Image" class="mb-4 rounded" style="width: 100%; max-height: 350px; object-fit: cover;">
                @endif
                <h1 class="fw-bold mb-2">{{ $post->title }}</h1>
                <div class="mb-2 text-muted small">
                    By {{ $post->author }} | {{ $post->created_at->format('F j, Y') }}
                </div>
                <div class="mb-3 text-muted small">
                    @if($post->category)
                        <span class="badge bg-secondary">{{ $post->category->name }}</span>
                    @endif
                </div>
                <div class="mb-4">{!! $post->content !!}</div>
            </div>
        </div>
    </div>
</section>
@endsection
