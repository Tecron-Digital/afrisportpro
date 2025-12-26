@extends('layout.admin')
@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="bx bxs-star"></i> Subscription Details</h4>
        <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-outline-secondary">
            <i class="bx bx-arrow-back"></i> Back
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="fw-bold mb-0">User Information</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Name:</strong> {{ $subscription->user->name }}</p>
                    <p class="mb-2"><strong>Email:</strong> {{ $subscription->user->email }}</p>
                    <p class="mb-2"><strong>Phone:</strong> {{ $subscription->user->phone ?? 'N/A' }}</p>
                    <p class="mb-0"><strong>Member Since:</strong> {{ $subscription->user->created_at->format('F d, Y') }}
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="fw-bold mb-0">Subscription Details</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Plan:</strong> {{ $subscription->plan->name }}</p>
                    <p class="mb-2"><strong>Status:</strong>
                        <span
                            class="badge 
                            @if ($subscription->status === 'active') bg-success
                            @elseif ($subscription->status === 'expired') bg-danger
                            @elseif ($subscription->status === 'canceled') bg-secondary
                            @else bg-warning @endif">
                            {{ ucfirst($subscription->status) }}
                        </span>
                    </p>
                    <p class="mb-2"><strong>Started:</strong> {{ $subscription->started_at?->format('F d, Y') ?? 'N/A' }}
                    </p>
                    <p class="mb-0"><strong>Next Billing:</strong>
                        {{ $subscription->next_billing_date?->format('F d, Y') ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="row mb-4">
        @if ($subscription->status === 'active')
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom">
                        <h5 class="fw-bold mb-0">Extend Subscription</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.subscriptions.extend', $subscription) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="days" class="form-label">Days to Add</label>
                                <input type="number" class="form-control" id="days" name="days" value="30"
                                    min="1" max="365" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Extend</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm border-danger">
                    <div class="card-header bg-danger text-white">
                        <h5 class="fw-bold mb-0">Disable Subscription</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.subscriptions.disable', $subscription) }}" method="POST"
                            onsubmit="return confirm('Are you sure?');">
                            @csrf
                            <div class="mb-3">
                                <label for="reason" class="form-label">Reason</label>
                                <textarea class="form-control" id="reason" name="reason" rows="2"
                                    placeholder="Optional reason for disabling"></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger w-100">Disable Subscription</button>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        @if ($subscription->status === 'expired' || $subscription->status === 'canceled')
            <div class="col-md-6">
                <div class="card border-0 shadow-sm border-success">
                    <div class="card-header bg-success text-white">
                        <h5 class="fw-bold mb-0">Reactivate Subscription</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small">This will reactivate the subscription for another month.</p>
                        <form action="{{ route('admin.subscriptions.reactivate', $subscription) }}" method="POST"
                            onsubmit="return confirm('Reactivate this subscription?');">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">Reactivate</button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Invoices -->
    <div class="card">
        <div class="card-header bg-white border-bottom">
            <h5 class="fw-bold mb-0">Invoices</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr class="table-light">
                        <th>Invoice #</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Paid Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subscription->invoices as $invoice)
                        <tr>
                            <td class="fw-bold">{{ $invoice->invoice_number }}</td>
                            <td>${{ number_format($invoice->amount, 2) }}</td>
                            <td>
                                <span
                                    class="badge 
                                    @if ($invoice->status === 'paid') bg-success
                                    @elseif ($invoice->status === 'failed') bg-danger
                                    @else bg-warning @endif">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </td>
                            <td>{{ $invoice->due_at->format('M d, Y') }}</td>
                            <td>{{ $invoice->paid_at?->format('M d, Y') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No invoices found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
