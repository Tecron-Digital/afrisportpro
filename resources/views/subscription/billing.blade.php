@extends('layouts.main')
@section('title', 'Billing - AfriSportPro')
@section('content')

<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="display-5 fw-bold mb-3">Billing & Subscriptions</h1>
                <p class="text-muted">Manage your subscription and view billing history</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Expired Subscription Alert -->
        @if (isset($expiredSubscription) && $expiredSubscription && ($expiredSubscription->status === 'expired' || ($expiredSubscription->ends_at && $expiredSubscription->ends_at->isPast())) && !$subscriptions->where('status', 'active')->first())
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-danger border-0 shadow-lg" role="alert" style="border-left: 4px solid #dc3545 !important;">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <div class="mb-3 mb-md-0 flex-grow-1">
                                <h5 class="alert-heading mb-2 fw-bold d-flex align-items-center">
                                    <i class="bi bi-exclamation-triangle-fill me-2" style="font-size: 1.5rem;"></i>Subscription Expired
                                </h5>
                                <p class="mb-2">
                                    <strong>Your subscription expired on {{ $expiredSubscription->ends_at ? $expiredSubscription->ends_at->format('F d, Y') : 'N/A' }}.</strong>
                                </p>
                                <p class="mb-0 small">
                                    Renew now to restore access to all premium content including live streams and match highlights. 
                                    Your subscription will be automatically renewed monthly after the first payment.
                                </p>
                            </div>
                            <div class="ms-md-3">
                                <form action="{{ route('subscription.subscribe') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="plan_id" value="{{ $expiredSubscription->subscription_plan_id }}">
                                    <button type="submit" class="btn btn-danger btn-lg px-4">
                                        <i class="bi bi-arrow-repeat me-2"></i>Renew Now
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="row">
            <!-- Current Subscription -->
            <div class="col-md-12 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        @if ($subscriptions->where('status', 'active')->first())
                            @php
                                $activeSubscription = $subscriptions->where('status', 'active')->first();
                            @endphp
                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <div>
                                    <h5 class="mb-1">{{ $activeSubscription->plan->name }}</h5>
                                    <p class="text-muted mb-0">${{ number_format($activeSubscription->plan->price, 2) }}/month</p>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-success mb-2 d-block">Active</span>
                                    <form action="{{ route('subscription.cancel') }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to cancel your subscription?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Cancel</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-3">
                                <p class="text-muted mb-3">You don't have an active subscription.</p>
                                <a href="{{ route('subscription.plans') }}" class="btn btn-primary">View Plans</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Billing History -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="mb-0">Billing History</h5>
                    </div>
                    <div class="card-body">
                        @if ($subscriptions->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Plan</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($subscriptions as $subscription)
                                            <tr>
                                                <td>{{ $subscription->plan->name }}</td>
                                                <td>{{ $subscription->created_at->format('M d, Y') }}</td>
                                                <td>${{ number_format($subscription->plan->price, 2) }}</td>
                                                <td>
                                                    @if ($subscription->status === 'active')
                                                        <span class="badge bg-success">Active</span>
                                                    @elseif ($subscription->status === 'expired')
                                                        <span class="badge bg-danger">Expired</span>
                                                    @elseif ($subscription->status === 'pending')
                                                        <span class="badge bg-warning">Pending</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ ucfirst($subscription->status) }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mt-3">
                                {{ $subscriptions->links() }}
                            </div>
                        @else
                            <p class="text-muted text-center py-4 mb-0">No billing history available.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
