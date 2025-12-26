@extends("layout.admin")
@section("content")
<div class="container-fluid">

    {{-- MATCH OVERVIEW --}}
    <div class="card my-4 shadow-sm">
        <div class="card-body">
            <h3 class="mb-3 text-success fw-bold">Match Overview</h3>
            <div class="scoreboard bg-dark text-white rounded-4 p-4 mb-4 d-flex justify-content-between align-items-center flex-wrap">
                <div class="team text-center flex-fill mb-3 mb-md-0">
                    <img src="{{ $match->home->logo_small ? asset('storage/' . $match->home->logo_small) : 'https://via.placeholder.com/50' }}" class="img-fluid mb-2" style="width: 70px; height: 70px;">
                    <h5 class="mb-1">{{ $match->home->name }}</h5>
                </div>
                <div class="score text-center flex-fill mb-3 mb-md-0">
                    <h2>{{ $match->home_team_score }} - {{ $match->away_team_score }}</h2>
                    <span class="badge bg-success">{{ ucfirst($match->status) }}</span>
                </div>
                <div class="team text-center flex-fill">
                    <img src="{{ $match->away->logo_small ? asset('storage/' . $match->away->logo_small) : 'https://via.placeholder.com/50' }}" class="img-fluid mb-2" style="width: 70px; height: 70px;">
                    <h5 class="mb-1">{{ $match->away->name }}</h5>
                </div>
            </div>

            <div class="row text-muted mb-4">
                <div class="col-md-4"><i class="fa fa-calendar-alt me-2"></i>{{ \Carbon\Carbon::parse($match->start_date_time)->format('l, F j, Y \a\t g:i A') }}</div>
                <div class="col-md-4"><i class="fa fa-map-marker-alt me-2"></i>{{ $match->venue }}</div>
                <div class="col-md-4"><i class="fa fa-user-tie me-2"></i>{{ $match->referee }}</div>
            </div>
        </div>
    </div>

    {{-- EDIT MATCH --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4 class="mb-3 fw-bold text-success">Edit Match Details</h4>
            <form action="{{ route('admin.match-games.update', $match->id) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')

                <div class="col-md-3"><label>Home Score</label><input type="number" name="home_team_score" class="form-control" value="{{ $match->home_team_score }}"></div>
                <div class="col-md-3"><label>Away Score</label><input type="number" name="away_team_score" class="form-control" value="{{ $match->away_team_score }}"></div>
                <div class="col-md-3"><label>Date & Time</label><input type="datetime-local" name="start_date_time" class="form-control" value="{{ $match->start_date_time ? \Carbon\Carbon::parse($match->start_date_time)->format('Y-m-d\TH:i') : '' }}"></div>
                <div class="col-md-3"><label>Status</label>
                    <select name="status" class="form-select">
                        <option value="scheduled" {{ $match->status == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                        <option value="ongoing" {{ $match->status == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                        <option value="completed" {{ $match->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="postponed" {{ $match->status == 'postponed' ? 'selected' : '' }}>Postponed</option>
                    </select>
                </div>

                <div class="col-md-6"><label>Venue</label><input type="text" name="venue" class="form-control" value="{{ $match->venue }}"></div>
                <div class="col-md-6"><label>Referee</label><input type="text" name="referee" class="form-control" value="{{ $match->referee }}"></div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>


    {{-- MATCH VIDEOS --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h4 class="mb-3 fw-bold text-success">Match Videos</h4>
            <button class="btn btn-sm btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addVideoModal">Add Video</button>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Videos Table --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Type</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Premium</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($match->videos as $video)
                        <tr>
                            <td><span class="badge {{ $video->type === 'live' ? 'bg-danger' : 'bg-info' }}">{{ ucfirst($video->type) }}</span></td>
                            <td>{{ \Illuminate\Support\Str::limit($video->title, 40) }}</td>
                            <td><span class="badge {{ $video->status === 'available' ? 'bg-success' : ($video->status === 'coming_soon' ? 'bg-warning' : 'bg-secondary') }}">{{ ucfirst(str_replace('_', ' ', $video->status)) }}</span></td>
                            <td>{{ $video->is_premium ? 'Premium' : 'Free' }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editVideoModal{{ $video->id }}">Edit</button>
                                <form action="{{ route('admin.match-videos.destroy', $video) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this video?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">No videos added for this match</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- Add Video Modal --}}
<div class="modal fade" id="addVideoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.match-videos.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="match_id" value="{{ $match->id }}">
                    <div class="mb-3"><label>Type</label>
                        <select name="type" class="form-select" required>
                            <option value="">Select type</option>
                            <option value="live">Live Stream</option>
                            <option value="highlight">Highlight</option>
                        </select>
                    </div>
                    <div class="mb-3"><label>Title</label><input type="text" name="title" class="form-control" required></div>
                    <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
                    <div class="mb-3"><label>YouTube URL</label><input type="url" name="youtube_url" class="form-control" placeholder="https://www.youtube.com/watch?v=..." required></div>
                    <div class="row">
                        <div class="col-md-6"><label>Status</label>
                            <select name="status" class="form-select" required>
                                <option value="coming_soon">Coming Soon</option>
                                <option value="available">Available</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                        <div class="col-md-6"><label>Premium</label><div class="form-check">
                            <input type="hidden" name="is_premium" value="1">
                            <input type="checkbox" class="form-check-input" value="1" checked disabled readonly>
                            <label class="form-check-label">Premium Only</label>
                        </div></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save Video</button></div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Video Modals --}}
@foreach($match->videos as $video)
<div class="modal fade" id="editVideoModal{{ $video->id }}" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.match-videos.update', $video) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" name="match_id" value="{{ $match->id }}">
                    <div class="mb-3"><label>Type</label>
                        <select name="type" class="form-select" required>
                            <option value="live" {{ $video->type === 'live' ? 'selected' : '' }}>Live Stream</option>
                            <option value="highlight" {{ $video->type === 'highlight' ? 'selected' : '' }}>Highlight</option>
                        </select>
                    </div>
                    <div class="mb-3"><label>Title</label><input type="text" name="title" class="form-control" value="{{ $video->title }}" required></div>
                    <div class="mb-3"><label>Description</label><textarea name="description" class="form-control">{{ $video->description }}</textarea></div>
                    <div class="mb-3"><label>YouTube URL</label><input type="url" name="youtube_url" class="form-control" value="{{ $video->youtube_url }}" required></div>
                    <div class="row">
                        <div class="col-md-6"><label>Status</label>
                            <select name="status" class="form-select" required>
                                <option value="coming_soon" {{ $video->status === 'coming_soon' ? 'selected' : '' }}>Coming Soon</option>
                                <option value="available" {{ $video->status === 'available' ? 'selected' : '' }}>Available</option>
                                <option value="archived" {{ $video->status === 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                        </div>
                        <div class="col-md-6"><label>Premium</label><div class="form-check">
                            <input type="hidden" name="is_premium" value="1">
                            <input type="checkbox" class="form-check-input" value="1" checked disabled readonly>
                            <label class="form-check-label">Premium Only</label>
                        </div></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Update Video</button></div>
            </form>
        </div>
    </div>
</div>
@endforeach

@endsection
