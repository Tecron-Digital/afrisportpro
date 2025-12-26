@extends("layout.admin")
@section("content")

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="h3 py-4">
                Team Profile
            </div>

            <hr class="mb-4">

            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <!-- Team Logo -->
                    <div class="mb-4">
                        <img src="{{ asset('storage/'.$team->logo) ?? 'https://via.placeholder.com/150' }}"
                             alt="{{ $team->name }}"
                             class="rounded-circle border border-3 border-primary shadow"
                             style="width: 150px; height: 150px; object-fit: cover;">
                    </div>

                    <!-- Edit Form -->
                    <div class="mt-5">
                        <h5 class="text-secondary mb-3">Team Details</h5>
                        <form action="{{ route('admin.teams.update', $team->id) }}" method="POST" class="text-start" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" id="name" name="name" class="form-control" value="{{ $team->name }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="league" class="form-label">League</label>
                                    <select id="league" name="league_id" class="form-select" required>
                                        @foreach ($leagues as $league)
                                            <option value="{{ $league->id }}" {{ $team->league_id == $league->id ? 'selected' : '' }}>
                                                {{ $league->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="coach" class="form-label">Coach</label>
                                    <input type="text" id="coach" name="coach" class="form-control" value="{{ $team->coach }}">
                                </div>
                                <div class="col-md-6">
                                    <label for="created_at" class="form-label">Created At</label>
                                    <input type="text" id="created_at" class="form-control" value="{{ $team->created_at->format('F d, Y') }}" disabled>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="logo" class="form-label">Logo</label>
                                    <input type="file" id="logo" name="logo" class="form-control">
                
                                </div>
                                <div class="col-md-4 d-none">
                                    <label for="logo_small" class="form-label">Miniature Logo (auto-generated)</label>
                                    <input type="text" class="form-control" value="{{ $team->logo_small }}" disabled>
                                    @if($team->logo_small)
                                        <img src="{{ asset('storage/' . $team->logo_small) }}" alt="Mini Logo" class="mt-2 rounded" style="width: 24px; height: 24px; object-fit: cover;">
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <label for="cover" class="form-label">Cover Image</label>
                                    <input type="file" id="cover" name="cover" class="form-control">
                                    @if($team->cover)
                                        <img src="{{ asset('storage/' . $team->cover) }}" alt="Cover" class="mt-2 rounded" style="width: 100%; max-width: 180px; height: 40px; object-fit: cover;">
                                    @endif
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Save Changes</button>
                        </form>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-5">
                        <form action="{{ route('admin.teams.destroy', $team->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="fas fa-trash-alt"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
