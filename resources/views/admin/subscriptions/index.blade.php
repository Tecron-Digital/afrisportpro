@extends('layout.admin')
@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="bx bxs-star"></i> Subscriptions</h4>
        <a href="{{ route('admin.subscriptions.dashboard') }}" class="btn btn-outline-primary">
            <i class="bx bx-chart"></i> Dashboard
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
                        <th>User</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Started</th>
                        <th>Next Billing</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subscriptions as $subscription)
                        <tr>
                            <td class="fw-bold">{{ $subscription->user->name }}</td>
                            <td>{{ $subscription->plan->name }}</td>
                            <td>
                                <span
                                    class="badge 
                                    @if ($subscription->status === 'active') bg-success
                                    @elseif ($subscription->status === 'expired') bg-danger
                                    @elseif ($subscription->status === 'canceled') bg-secondary
                                    @else bg-warning @endif">
                                    {{ ucfirst($subscription->status) }}
                                </span>
                            </td>
                            <td>{{ $subscription->started_at?->format('M d, Y') ?? '-' }}</td>
                            <td>{{ $subscription->next_billing_date?->format('M d, Y') ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.subscriptions.show', $subscription) }}"
                                    class="btn btn-sm btn-info" title="View">
                                    <i class="bx bx-show"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No subscriptions found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $subscriptions->links() }}
    </div>
</div>

@endsection
