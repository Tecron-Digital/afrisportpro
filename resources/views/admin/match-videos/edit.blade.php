@extends('layout.admin')
@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="bx bxs-video"></i> Edit Match Video</h4>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.match-videos.update', $matchVideo) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="match_id" class="form-label">Match <span class="text-danger">*</span></label>
                    <select class="form-select @error('match_id') is-invalid @enderror" id="match_id" name="match_id"
                        required>
                        <option value="">Select a match</option>
                        @foreach ($matches as $match)
                            <option value="{{ $match->id }}"
                                {{ old('match_id', $matchVideo->match_id) == $match->id ? 'selected' : '' }}>
                                {{ $match->home->name ?? 'N/A' }} vs {{ $match->away->name ?? 'N/A' }} -
                                {{ $match->match_date }}
                            </option>
                        @endforeach
                    </select>
                    @error('match_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type"
                                required>
                                <option value="">Select type</option>
                                <option value="live" {{ old('type', $matchVideo->type) === 'live' ? 'selected' : '' }}>
                                    Live Stream</option>
                                <option value="highlight"
                                    {{ old('type', $matchVideo->type) === 'highlight' ? 'selected' : '' }}>
                                    Highlight</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status"
                                name="status" required>
                                <option value="">Select status</option>
                                <option value="coming_soon"
                                    {{ old('status', $matchVideo->status) === 'coming_soon' ? 'selected' : '' }}>
                                    Coming Soon</option>
                                <option value="available"
                                    {{ old('status', $matchVideo->status) === 'available' ? 'selected' : '' }}>
                                    Available</option>
                                <option value="archived"
                                    {{ old('status', $matchVideo->status) === 'archived' ? 'selected' : '' }}>
                                    Archived</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title"
                        name="title" value="{{ old('title', $matchVideo->title) }}" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description"
                        name="description" rows="3">{{ old('description', $matchVideo->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="youtube_url" class="form-label">YouTube URL <span
                                    class="text-danger">*</span></label>
                            <input type="url" class="form-control @error('youtube_url') is-invalid @enderror"
                                id="youtube_url" name="youtube_url" value="{{ old('youtube_url', $matchVideo->youtube_url) }}"
                                placeholder="https://www.youtube.com/embed/..." required>
                            @error('youtube_url')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="youtube_video_id" class="form-label">YouTube Video ID <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('youtube_video_id') is-invalid @enderror"
                                id="youtube_video_id" name="youtube_video_id"
                                value="{{ old('youtube_video_id', $matchVideo->youtube_video_id) }}"
                                placeholder="e.g., dQw4w9WgXcQ" required>
                            @error('youtube_video_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <div class="form-check form-check-inline">
                                <input type="hidden" name="is_premium" value="1">
                                <input class="form-check-input" type="checkbox" id="is_premium" 
                                    value="1" checked disabled readonly>
                                <label class="form-check-label" for="is_premium">
                                    Premium Content (Requires Subscription)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="published_at" class="form-label">Publish Date (Optional)</label>
                    <input type="datetime-local" class="form-control @error('published_at') is-invalid @enderror"
                        id="published_at" name="published_at"
                        value="{{ old('published_at', $matchVideo->published_at) }}">
                    @error('published_at')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save"></i> Update Video
                    </button>
                    <a href="{{ route('admin.match-videos.index') }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
