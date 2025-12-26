@extends('layouts.main')
@section('title', 'Premium Subscription - AfriSportPro')
@section('meta_description', 'Subscribe to AfriSportPro Premium to access live streams and match highlights.')
@section('content')

<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h1 class="display-4 fw-bold mb-3">Premium Subscription</h1>
                <p class="lead text-muted">Get exclusive access to live streams and match highlights</p>
            </div>
        </div>

        <!-- Auto-Billing Notice -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info border-0 shadow-sm" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-info-circle-fill me-3" style="font-size: 1.5rem;"></i>
                        <div>
                            <h5 class="alert-heading mb-2 fw-bold">Automatic Monthly Billing</h5>
                            <p class="mb-0">
                                <strong>Your subscription will automatically renew every month</strong> using the payment method you provide. 
                                You'll be charged on the same date each month. You can cancel anytime from your billing page, 
                                and your access will remain active until the end of your current billing period.
                            </p>
                            <p class="mb-0 mt-2">
                                <small>
                                    <strong>Payment Retry Policy:</strong> If a payment fails, we'll automatically retry up to 3 times. 
                                    If all attempts fail, your subscription will expire and you'll need to manually renew.
                                </small>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row justify-content-center">
            @forelse ($plans as $plan)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100 border-0">
                        <div class="card-body p-5">
                            <h3 class="card-title fw-bold mb-2">{{ $plan->name }}</h3>
                            @if ($plan->description)
                                <p class="text-muted small mb-4">{{ $plan->description }}</p>
                            @endif

                            <div class="mb-4">
                                <span class="display-6 fw-bold text-success">${{ number_format($plan->price, 2) }}</span>
                                <span class="text-muted">/month</span>
                            </div>

                            <ul class="list-unstyled mb-4">
                                <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Live Match Streams</li>
                                <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Match Highlights</li>
                                <li class="mb-2"><i class="bi bi-check-circle text-success"></i> <strong>Auto-renewal every month</strong></li>
                                <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Cancel anytime</li>
                            </ul>
                            
                            <div class="alert alert-light border mb-3">
                                <small class="text-muted">
                                    <i class="bi bi-credit-card"></i> 
                                    <strong>Payment Authorization:</strong> By subscribing, you authorize us to charge your payment method 
                                    automatically each month. Your card will be saved securely for recurring billing.
                                </small>
                            </div>

                            @if ($userSubscription && $userSubscription->subscription_plan_id === $plan->id)
                                <button class="btn btn-success w-100" disabled>
                                    <i class="bi bi-check-circle"></i> Currently Subscribed
                                </button>
                            @else
                                @if (auth()->check())
                                    <form action="{{ route('subscription.subscribe') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                        <button type="submit" class="btn btn-primary w-100">
                                            Subscribe Now
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.login') }}" class="btn btn-primary w-100">
                                        Sign In to Subscribe
                                    </a>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-md-8 text-center">
                    <p class="text-muted">No subscription plans available at the moment.</p>
                </div>
            @endforelse
        </div>

        <div class="row mt-5">
            <div class="col-12">
                <div class="bg-white p-4 rounded-3 shadow-sm">
                    <h4 class="fw-bold mb-3">Frequently Asked Questions</h4>
                    <div class="accordion accordion-flush" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq1">
                                    How do I cancel my subscription?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    You can cancel your subscription anytime from your billing page. Your access will
                                    remain active until the end of your billing period.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq2">
                                    Will I be automatically charged?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, your subscription will automatically renew every month on the same date using
                                    the payment method you provide.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq3">
                                    What payment methods do you accept?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We accept all major credit and debit cards through our secure payment processor,
                                    Paystack.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq4">
                                    What if my payment fails?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    If a payment fails, we'll send you an email notification. You'll have multiple
                                    attempts to retry the payment before your subscription is suspended.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .bi-check-circle {
        margin-right: 10px;
    }

    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2) !important;
    }
</style>

@endsection
