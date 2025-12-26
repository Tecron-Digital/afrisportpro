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
                    <h3 class="mb-1">{{ $user->name }}</h3>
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
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                <i class="fa fa-arrow-left"></i> Back to Users
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                <i class="fa fa-calendar-alt text-primary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1 small">Member Since</h6>
                            <p class="mb-0 fw-bold">{{ $user->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                <i class="fa fa-credit-card text-info"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1 small">Total Subscriptions</h6>
                            <p class="mb-0 fw-bold">{{ $user->subscriptions->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                <i class="fa fa-check-circle text-success"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1 small">Active Subscriptions</h6>
                            <p class="mb-0 fw-bold">{{ $user->subscriptions()->where('status', 'active')->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                <i class="fa fa-exclamation-triangle text-warning"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1 small">Expired Subscriptions</h6>
                            <p class="mb-0 fw-bold">{{ $user->subscriptions()->where('status', 'expired')->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- User Information -->
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fa fa-user me-2 text-primary"></i>User Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <small class="text-muted d-block">User ID</small>
                                    <p class="mb-0 fw-bold">#{{ $user->id }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 border-top pt-3">
                            <small class="text-muted d-block mb-1">Full Name</small>
                            <p class="mb-0">{{ $user->name }}</p>
                        </div>
                        <div class="col-12 border-top pt-3">
                            <small class="text-muted d-block mb-1">Email Address</small>
                            <p class="mb-0">
                                <a href="mailto:{{ $user->email }}" class="text-decoration-none">{{ $user->email }}</a>
                            </p>
                        </div>
                        @if($user->phone)
                        <div class="col-12 border-top pt-3">
                            <small class="text-muted d-block mb-1">Phone Number</small>
                            <p class="mb-0">{{ $user->phone }}</p>
                        </div>
                        @endif
                        <div class="col-12 border-top pt-3">
                            <small class="text-muted d-block mb-1">Account Created</small>
                            <p class="mb-0">{{ $user->created_at->format('F d, Y \a\t g:i A') }}</p>
                        </div>
                        <div class="col-12 border-top pt-3">
                            <small class="text-muted d-block mb-1">Last Updated</small>
                            <p class="mb-0">{{ $user->updated_at->format('F d, Y \a\t g:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subscription Status -->
        <div class="col-md-6 mb-4">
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
                        <div class="alert alert-success border-0 mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fa fa-check-circle me-2"></i>
                                <strong>Active Subscription</strong>
                            </div>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Plan Name</small>
                            <h6 class="mb-0">{{ $activeSubscription->plan->name ?? 'N/A' }}</h6>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Price</small>
                            <p class="mb-0 fw-bold text-success">${{ number_format($activeSubscription->plan->price ?? 0, 2) }}/month</p>
                        </div>
                        @if($activeSubscription->started_at)
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Started</small>
                            <p class="mb-0">{{ $activeSubscription->started_at->format('M d, Y') }}</p>
                        </div>
                        @endif
                        @if($activeSubscription->ends_at)
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Expires</small>
                            <p class="mb-0">
                                {{ $activeSubscription->ends_at->format('M d, Y') }}
                                @if($activeSubscription->ends_at->isFuture())
                                    <span class="badge bg-info ms-2">{{ $activeSubscription->ends_at->diffForHumans() }}</span>
                                @endif
                            </p>
                        </div>
                        @endif
                        @if($activeSubscription->next_billing_date)
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Next Billing</small>
                            <p class="mb-0">{{ $activeSubscription->next_billing_date->format('M d, Y') }}</p>
                        </div>
                        @endif
                    @else
                        <div class="text-center py-4">
                            <div class="mb-3">
                                <i class="fa fa-exclamation-circle text-warning" style="font-size: 3rem;"></i>
                            </div>
                            <p class="text-muted mb-3">No active subscription</p>
                            <a href="{{ route('admin.users.createSubscription', $user) }}" class="btn btn-primary btn-sm">
                                <i class="fa fa-plus me-1"></i>Assign Subscription
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0 fw-bold">
                <i class="fa fa-bolt me-2 text-primary"></i>Quick Actions
            </h5>
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.users.billing', $user) }}" class="btn btn-primary">
                    <i class="fa fa-credit-card me-1"></i>View Billing Details
                </a>
                <a href="{{ route('admin.users.createSubscription', $user) }}" class="btn btn-success">
                    <i class="fa fa-plus me-1"></i>Assign Subscription
                </a>
                <a href="{{ route('admin.users.editBilling', $user) }}" class="btn btn-warning">
                    <i class="fa fa-edit me-1"></i>Edit Billing Info
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
