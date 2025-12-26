@extends('layouts.main')

@section('title', 'Partner Profile')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow rounded-4 p-4 text-center">
                @if($partner->logo)
                    <img src="{{ asset('storage/' . $partner->logo) }}" alt="{{ $partner->name }} Logo" class="mb-4 rounded" style="max-width: 180px; max-height: 180px; object-fit: contain;">
                @endif
                <h2 class="fw-bold mb-2">{{ $partner->name }}</h2>
                @if($partner->website)
                    <a href="{{ $partner->website }}" target="_blank" class="btn btn-outline-success mb-3">Visit Website</a>
                @endif
                <div class="mb-3 text-muted">{{ $partner->description }}</div>
            </div>
        </div>
    </div>
</section>
@endsection
