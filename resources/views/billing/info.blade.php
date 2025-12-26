@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Billing Information</h4>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Account Information</h5>
                            <p>
                                <strong>Name:</strong> {{ $user->name }}<br>
                                <strong>Email:</strong> {{ $user->email }}<br>
                                <strong>Phone:</strong> {{ $user->phone ?? '-' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h5>Billing Address</h5>
                            <p>
                                <strong>Billing Name:</strong> {{ $user->billing_name ?? '-' }}<br>
                                <strong>Address:</strong> {{ $user->address ?? '-' }}<br>
                                <strong>City:</strong> {{ $user->city ?? '-' }}<br>
                                <strong>State:</strong> {{ $user->state ?? '-' }}<br>
                                <strong>Postal Code:</strong> {{ $user->postal_code ?? '-' }}<br>
                                <strong>Country:</strong> {{ $user->country ?? 'Nigeria' }}
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('billing.edit') }}" class="btn btn-primary">
                        <i class="fa fa-edit"></i> Edit Billing Information
                    </a>
                </div>
            </div>

            <!-- Active Subscriptions -->
            @if ($subscriptions->count() > 0)
                <div class="card mt-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Active Subscriptions</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Plan</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Started</th>
                                    <th>Ends</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($subscriptions as $subscription)
                                    <tr>
                                        <td>
                                            <strong>{{ $subscription->plan->name }}</strong><br>
                                            <small class="text-muted">{{ $subscription->plan->description }}</small>
                                        </td>
                                        <td>
                                            @if ($subscription->status === 'active')
                                                <span class="badge bg-success">Active</span>
                                            @elseif($subscription->status === 'expired')
                                                <span class="badge bg-danger">Expired</span>
                                            @elseif($subscription->status === 'canceled')
                                                <span class="badge bg-secondary">Canceled</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td>${{ number_format($subscription->plan->price, 2) }}</td>
                                        <td>{{ $subscription->started_at ? $subscription->started_at->format('M d, Y') : '-' }}</td>
                                        <td>{{ $subscription->ends_at ? $subscription->ends_at->format('M d, Y') : '-' }}</td>
                                        <td>
                                            @if ($subscription->status === 'active')
                                                <form action="{{ route('subscription.cancel') }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    <input type="hidden" name="subscription_id" value="{{ $subscription->id }}">
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Cancel subscription?')">
                                                        Cancel
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-3">No active subscriptions</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Recent Invoices -->
            @if ($invoices->count() > 0)
                <div class="card mt-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Recent Invoices</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($invoices as $invoice)
                                    <tr>
                                        <td><strong>{{ $invoice->reference }}</strong></td>
                                        <td>${{ number_format($invoice->amount, 2) }}</td>
                                        <td>
                                            @if ($invoice->status === 'paid')
                                                <span class="badge bg-success">Paid</span>
                                            @elseif($invoice->status === 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @else
                                                <span class="badge bg-danger">Failed</span>
                                            @endif
                                        </td>
                                        <td>{{ $invoice->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-3">No invoices</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        {{ $invoices->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
