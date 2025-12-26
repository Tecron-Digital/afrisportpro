@extends('layouts.main')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">
                    <!-- Logo -->
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="d-block mx-auto mb-4" style="width: 80px;">

                    <h3 class="text-center mb-1 fw-bold">Verify Your Email</h3>
                    <p class="text-center text-muted small mb-4">Check your email for the verification link</p>

                    <!-- Verification Notice -->
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="bx bx-info-circle me-2"></i>
                        Thanks for signing up! Before getting started, please verify your email address by clicking the link we just sent you. If you didn't receive the email, we'll gladly send you another.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>

                    <!-- Success Message -->
                    @if (session('status') == 'verification-link-sent')
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bx bx-check-circle me-2"></i>
                            A new verification link has been sent to the email address you provided.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- Resend Form -->
                    <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold rounded-3">
                            <i class="bx bx-mail-send me-2"></i>
                            Resend Verification Email
                        </button>
                    </form>

                    <!-- Logout Form -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-lg w-100 fw-bold rounded-3">
                            Log Out
                        </button>
                    </form>

                    <!-- Additional Help -->
                    <p class="text-center text-muted small mt-4 mb-0">
                        Didn't receive the email? Check your spam folder or 
                        <a href="mailto:support@afrisportpro.com" class="fw-bold text-primary text-decoration-none">contact support</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
