@extends('layout.admin')

@section('content')
<div class="container-fluid mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                         style="width: 60px; height: 60px; font-size: 24px; font-weight: bold;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                </div>
                <div>
                    <h3 class="mb-1">Billing & Subscriptions</h3>
                    <p class="text-muted mb-0">
                        <i class="fa fa-envelope me-1"></i>{{ $user->email }}
                        @if($user->phone)
                            <span class="ms-3"><i class="fa fa-phone me-1"></i>{{ $user->phone }}</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-end">
            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('admin.users.createSubscription', $user) }}" class="btn btn-success">
                    <i class="fa fa-plus me-1"></i>Assign Subscription
                </a>
                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary">
                    <i class="fa fa-arrow-left"></i> Back
                </a>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i>{{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Current Subscription -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fa fa-star me-2 text-warning"></i>Current Subscription
                    </h5>
                </div>
                <div class="card-body">
                    @php
                        $activeSubscription = $user->activeSubscription();
                    @endphp
                    @if($activeSubscription)
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                                        <i class="fa fa-check-circle text-success"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-1">{{ $activeSubscription->plan->name ?? 'N/A' }}</h5>
                                        <p class="text-muted mb-0">
                                            <span class="fw-bold text-success">${{ number_format($activeSubscription->plan->price ?? 0, 2) }}</span>/month
                                        </p>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    @if($activeSubscription->started_at)
                                    <div class="col-md-4">
                                        <small class="text-muted d-block">Started</small>
                                        <p class="mb-0">{{ $activeSubscription->started_at->format('M d, Y') }}</p>
                                    </div>
                                    @endif
                                    @if($activeSubscription->ends_at)
                                    <div class="col-md-4">
                                        <small class="text-muted d-block">Expires</small>
                                        <p class="mb-0">
                                            {{ $activeSubscription->ends_at->format('M d, Y') }}
                                            @if($activeSubscription->ends_at->isFuture())
                                                <span class="badge bg-info ms-2">{{ $activeSubscription->ends_at->diffForHumans() }}</span>
                                            @endif
                                        </p>
                                    </div>
                                    @endif
                                    @if($activeSubscription->next_billing_date)
                                    <div class="col-md-4">
                                        <small class="text-muted d-block">Next Billing</small>
                                        <p class="mb-0">{{ $activeSubscription->next_billing_date->format('M d, Y') }}</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-4 text-end">
                                <span class="badge bg-success fs-6 px-3 py-2 mb-2 d-block">Active</span>
                                <form action="{{ route('admin.users.cancelSubscription', [$user, $activeSubscription]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel this subscription?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fa fa-times me-1"></i>Cancel
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <div class="mb-3">
                                <i class="fa fa-exclamation-circle text-muted" style="font-size: 3rem;"></i>
                            </div>
                            <p class="text-muted mb-3">No active subscription</p>
                            <a href="{{ route('admin.users.createSubscription', $user) }}" class="btn btn-primary">
                                <i class="fa fa-plus me-1"></i>Assign Subscription
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Subscription History -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">
                <i class="fa fa-history me-2 text-primary"></i>Subscription History
            </h5>
            <a href="{{ route('admin.users.createSubscription', $user) }}" class="btn btn-sm btn-success">
                <i class="fa fa-plus me-1"></i>New Subscription
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Plan</th>
                            <th>Created</th>
                            <th>Started</th>
                            <th>Expires</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->subscriptions()->orderBy('created_at', 'desc')->get() as $subscription)
                            <tr>
                                <td class="ps-3">
                                    <strong>{{ $subscription->plan->name ?? 'N/A' }}</strong>
                                </td>
                                <td>
                                    <small>{{ $subscription->created_at->format('M d, Y') }}</small>
                                </td>
                                <td>
                                    <small>{{ $subscription->started_at ? $subscription->started_at->format('M d, Y') : '-' }}</small>
                                </td>
                                <td>
                                    <small>{{ $subscription->ends_at ? $subscription->ends_at->format('M d, Y') : '-' }}</small>
                                </td>
                                <td>
                                    <strong>${{ number_format($subscription->plan->price ?? 0, 2) }}</strong>
                                </td>
                                <td>
                                    <span class="badge 
                                        {{ $subscription->status === 'active' ? 'bg-success' : 
                                           ($subscription->status === 'expired' ? 'bg-danger' : 
                                           ($subscription->status === 'canceled' ? 'bg-secondary' : 'bg-warning')) }}">
                                        {{ ucfirst($subscription->status) }}
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    @if($subscription->status === 'active')
                                        <form action="{{ route('admin.users.cancelSubscription', [$user, $subscription]) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel this subscription?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fa fa-times me-1"></i>Cancel
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="py-3">
                                        <i class="fa fa-inbox text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                    <p class="text-muted mb-0">No subscription history found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
