@extends('layout.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2>Manage Seasons</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.seasons.create') }}" class="btn btn-primary">
                <i class="fa fa-plus"></i> Add New Season
            </a>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($message = Session::get('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Year</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Matches</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($seasons as $season)
                        <tr>
                            <td><strong>{{ $season->name }}</strong></td>
                            <td>{{ $season->year ?? '-' }}</td>
                            <td>{{ $season->start_date ? $season->start_date->format('M d, Y') : '-' }}</td>
                            <td>{{ $season->end_date ? $season->end_date->format('M d, Y') : '-' }}</td>
                            <td>
                                @if ($season->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $season->matches->count() }}</span>
                            </td>
                            <td>
                                @if (!$season->is_active)
                                    <form action="{{ route('admin.seasons.set-current', $season) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" title="Set as current season">
                                            <i class="fa fa-check"></i> Set Current
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-success" disabled>
                                        <i class="fa fa-check"></i> Current Season
                                    </button>
                                @endif
                                <a href="{{ route('admin.seasons.edit', $season) }}" class="btn btn-sm btn-warning">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.seasons.destroy', $season) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this season?')">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <p class="text-muted">No seasons found</p>
                                <a href="{{ route('admin.seasons.create') }}" class="btn btn-primary btn-sm">Create First Season</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $seasons->links() }}
    </div>
</div>
@endsection
