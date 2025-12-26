@extends('layout.admin')
@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="bx bxs-video"></i> Match Videos</h4>
        <a href="{{ route('admin.match-videos.create') }}" class="btn btn-primary">
            <i class="bx bx-plus"></i> Add Video
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr class="table-light">
                        <th>Match</th>
                        <th>Type</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Premium</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($videos as $video)
                        <tr>
                            <td class="fw-bold">
                                {{ $video->match->home->name ?? 'N/A' }} vs
                                {{ $video->match->away->name ?? 'N/A' }}
                            </td>
                            <td>
                                <span
                                    class="badge {{ $video->type === 'live' ? 'bg-danger' : 'bg-info' }}">
                                    {{ ucfirst($video->type) }}
                                </span>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($video->title, 30) }}</td>
                            <td>
                                <span
                                    class="badge 
                                    @if ($video->status === 'available') bg-success
                                    @elseif ($video->status === 'coming_soon') bg-warning
                                    @else bg-secondary @endif">
                                    {{ ucfirst(str_replace('_', ' ', $video->status)) }}
                                </span>
                            </td>
                            <td>
                                @if ($video->is_premium)
                                    <span class="badge bg-primary">Premium</span>
                                @else
                                    <span class="badge bg-secondary">Free</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.match-videos.edit', $video) }}" class="btn btn-sm btn-warning"
                                    title="Edit">
                                    <i class="bx bx-edit"></i>
                                </a>
                                <form action="{{ route('admin.match-videos.destroy', $video) }}" method="POST"
                                    style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this video?')" title="Delete">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No videos found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $videos->links() }}
    </div>
</div>

@endsection
