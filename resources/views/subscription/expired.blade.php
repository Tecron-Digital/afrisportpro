@extends('layouts.main')
@section('title', 'Subscription Expired - AfriSportPro')
@section('content')

<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5 text-center">
                        <div class="mb-4">
                            <i class="bi bi-exclamation-triangle-fill text-warning" style="font-size: 4rem;"></i>
                        </div>
                        
                        <h1 class="display-5 fw-bold mb-3">Subscription Expired</h1>
                        <p class="lead text-muted mb-4">
                            Your subscription has expired due to failed payment attempts. 
                            To continue enjoying premium features, please renew your subscription.
                        </p>

                        @if (auth()->check() && auth()->user()->subscriptions()->where('status', 'expired')->latest()->first())
                            @php
                                $expiredSubscription = auth()->user()->subscriptions()->where('status', 'expired')->latest()->first();
                            @endphp
                            
                            <div class="alert alert-info mb-4">
                                <h6 class="fw-bold mb-2">Subscription Details:</h6>
                                <p class="mb-1"><strong>Plan:</strong> {{ $expiredSubscription->plan->name }}</p>
                                <p class="mb-1"><strong>Expired:</strong> {{ $expiredSubscription->ends_at ? $expiredSubscription->ends_at->format('F d, Y') : 'N/A' }}</p>
                                <p class="mb-0"><strong>Failed Payment Attempts:</strong> {{ $expiredSubscription->failed_payment_attempts }}/3</p>
                            </div>
                        @endif

                        <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                            <a href="{{ route('subscription.plans') }}" class="btn btn-primary btn-lg px-5">
                                <i class="bi bi-arrow-repeat"></i> Renew Subscription
                            </a>
                            <a href="{{ route('subscription.billing') }}" class="btn btn-outline-secondary btn-lg px-5">
                                <i class="bi bi-receipt"></i> View Billing History
                            </a>
                        </div>

                        <div class="mt-5 pt-4 border-top">
                            <h5 class="fw-bold mb-3">What happened?</h5>
                            <p class="text-muted">
                                Your subscription was automatically renewed, but the payment failed after 3 attempts. 
                                This could be due to insufficient funds, an expired card, or other payment issues.
                            </p>
                            <p class="text-muted mb-0">
                                To restore your access, please renew your subscription with a valid payment method. 
                                Your subscription will automatically renew monthly once active.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

