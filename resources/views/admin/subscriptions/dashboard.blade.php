@extends('layout.admin')
@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="bx bxs-star"></i> Subscription Dashboard</h4>
        <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-outline-primary">
            <i class="bx bx-list-ul"></i> View All Subscriptions
        </a>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted small mb-2">Active Subscriptions</h6>
                    <h3 class="fw-bold text-success">{{ $activeSubscriptions }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted small mb-2">Total Subscriptions</h6>
                    <h3 class="fw-bold text-primary">{{ $totalSubscriptions }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted small mb-2">Total Revenue</h6>
                    <h3 class="fw-bold text-info">${{ number_format($totalRevenue, 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted small mb-2">Monthly Revenue</h6>
                    <h3 class="fw-bold text-success">${{ number_format($monthlyRevenue, 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted small mb-2">Expired Subscriptions</h6>
                    <h3 class="fw-bold text-warning">{{ $expiredSubscriptions }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted small mb-2">Cancelled Subscriptions</h6>
                    <h3 class="fw-bold text-danger">{{ $canceledSubscriptions }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white border-bottom">
            <h5 class="fw-bold mb-0">Recent Invoices</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr class="table-light">
                        <th>Invoice #</th>
                        <th>User</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentInvoices as $invoice)
                        <tr>
                            <td class="fw-bold">{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->user->name }}</td>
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
                            <td>{{ $invoice->created_at->format('M d, Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No invoices yet</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
