@extends('layout.admin')

@section('content')
<div class="container-fluid mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" 
                         style="width: 60px; height: 60px; font-size: 24px;">
                        <i class="fa fa-plus"></i>
                    </div>
                </div>
                <div>
                    <h3 class="mb-1">Assign Subscription</h3>
                    <p class="text-muted mb-0">
                        <i class="fa fa-user me-1"></i>{{ $user->name }}
                        <span class="ms-2"><i class="fa fa-envelope me-1"></i>{{ $user->email }}</span>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.users.billing', $user) }}" class="btn btn-outline-secondary">
                <i class="fa fa-arrow-left"></i> Back to Billing
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa fa-exclamation-circle me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Form -->
        <div class="col-md-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fa fa-credit-card me-2 text-primary"></i>Subscription Details
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.users.storeSubscription', $user) }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="subscription_plan_id" class="form-label fw-bold">
                                Subscription Plan <span class="text-danger">*</span>
                            </label>
                            <select name="subscription_plan_id" id="subscription_plan_id" class="form-select form-select-lg @error('subscription_plan_id') is-invalid @enderror" required>
                                <option value="">Choose a plan...</option>
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}" {{ old('subscription_plan_id') == $plan->id ? 'selected' : '' }}>
                                        {{ $plan->name }} - ${{ number_format($plan->price, 2) }}/month
                                    </option>
                                @endforeach
                            </select>
                            @error('subscription_plan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="duration_months" class="form-label fw-bold">
                                    Duration (Months) <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                       name="duration_months" 
                                       id="duration_months" 
                                       class="form-control form-control-lg @error('duration_months') is-invalid @enderror" 
                                       value="{{ old('duration_months', 1) }}" 
                                       min="1" 
                                       max="12" 
                                       required>
                                @error('duration_months')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted mt-1">
                                    <i class="fa fa-info-circle me-1"></i>Subscription will be valid for the specified number of months.
                                </small>
                            </div>
                            <div class="col-md-6">
                                <label for="status" class="form-label fw-bold">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <select name="status" id="status" class="form-select form-select-lg @error('status') is-invalid @enderror" required>
                                    <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active (Immediate Access)</option>
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending (Requires Payment)</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted mt-1">
                                    <i class="fa fa-info-circle me-1"></i>
                                    <strong>Active:</strong> User gets immediate access.<br>
                                    <strong>Pending:</strong> Requires payment to activate.
                                </small>
                            </div>
                        </div>

                        <div class="alert alert-warning border-0 mb-4">
                            <div class="d-flex align-items-start">
                                <i class="fa fa-exclamation-triangle me-2 mt-1"></i>
                                <div>
                                    <strong>Important:</strong> If the user already has an active subscription, it will be automatically canceled and replaced with this new one.
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="{{ route('admin.users.billing', $user) }}" class="btn btn-outline-secondary">
                                <i class="fa fa-times me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="fa fa-check me-1"></i>Assign Subscription
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- User Info Sidebar -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fa fa-user me-2 text-info"></i>User Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Name</small>
                        <p class="mb-0 fw-bold">{{ $user->name }}</p>
                    </div>
                    <div class="mb-3 border-top pt-3">
                        <small class="text-muted d-block mb-1">Email</small>
                        <p class="mb-0">
                            <a href="mailto:{{ $user->email }}" class="text-decoration-none">{{ $user->email }}</a>
                        </p>
                    </div>
                    @if($user->phone)
                    <div class="mb-3 border-top pt-3">
                        <small class="text-muted d-block mb-1">Phone</small>
                        <p class="mb-0">{{ $user->phone }}</p>
                    </div>
                    @endif
                    <div class="mb-3 border-top pt-3">
                        <small class="text-muted d-block mb-1">Member Since</small>
                        <p class="mb-0">{{ $user->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>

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
                                <strong>{{ $activeSubscription->plan->name ?? 'N/A' }}</strong>
                            </div>
                            <p class="mb-1 small">
                                <strong>${{ number_format($activeSubscription->plan->price ?? 0, 2) }}/month</strong>
                            </p>
                            @if($activeSubscription->ends_at)
                                <p class="mb-0 small">
                                    Expires: {{ $activeSubscription->ends_at->format('M d, Y') }}
                                </p>
                            @endif
                        </div>
                        <div class="alert alert-warning border-0 mb-0">
                            <small>
                                <i class="fa fa-exclamation-triangle me-1"></i>
                                This subscription will be replaced by the new one.
                            </small>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fa fa-info-circle text-muted mb-2" style="font-size: 2rem;"></i>
                            <p class="text-muted mb-0 small">No active subscription</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

