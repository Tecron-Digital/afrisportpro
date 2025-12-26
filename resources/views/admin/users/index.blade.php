@extends('layout.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Users Management</h2>
        </div>
        <div class="col-md-4 text-end">
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search by name or email..." value="{{ request('search') }}">
                <select name="subscription" class="form-select" style="max-width: 200px;">
                    <option value="">All Subscriptions</option>
                    <option value="active" {{ request('subscription') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="expired" {{ request('subscription') === 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="none" {{ request('subscription') === 'none' ? 'selected' : '' }}>None</option>
                </select>
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subscription Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if($user->subscriptions->count() > 0)
                                    @php
                                        $activeSubscription = $user->subscriptions()->orderBy('created_at', 'desc')->where('status', 'active')->first();
                                    @endphp
                                    @if($activeSubscription && $activeSubscription->ends_at > now())
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-warning">Expired</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">None</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-info">
                                    <i class="fa fa-eye"></i> View
                                </a>
                                <a href="{{ route('admin.users.billing', $user) }}" class="btn btn-sm btn-primary">
                                    <i class="fa fa-credit-card"></i> Billing
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <p class="text-muted">No users found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
