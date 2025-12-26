@extends("layout.admin")
@section("content")

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="h3 py-4">
                Settings
            </div>

            <hr class="mb-4">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold">
                        <i class="fa fa-cog me-2 text-primary"></i>Exchange Rate Settings
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="usd_to_ngn_rate" class="form-label fw-bold">
                                USD to NGN Exchange Rate <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="number" 
                                step="0.01" 
                                min="1" 
                                max="10000"
                                class="form-control form-control-lg @error('usd_to_ngn_rate') is-invalid @enderror" 
                                id="usd_to_ngn_rate" 
                                name="usd_to_ngn_rate" 
                                value="{{ old('usd_to_ngn_rate', $exchangeRate) }}" 
                                required>
                            @error('usd_to_ngn_rate')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted mt-1">
                                <i class="fa fa-info-circle me-1"></i>
                                Current rate: <strong>{{ number_format($exchangeRate, 2) }} NGN</strong> per 1 USD
                                @if($lastUpdated)
                                    <br>
                                    <i class="fa fa-clock me-1"></i>
                                    Last updated: <strong>{{ $lastUpdated->format('M d, Y g:i A') }}</strong>
                                @endif
                            </small>
                        </div>

                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input 
                                    class="form-check-input" 
                                    type="checkbox" 
                                    id="auto_update_exchange_rate" 
                                    name="auto_update_exchange_rate" 
                                    value="1"
                                    {{ $autoUpdate === '1' ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="auto_update_exchange_rate">
                                    Enable Automatic Exchange Rate Updates
                                </label>
                            </div>
                            <small class="form-text text-muted mt-1 d-block">
                                <i class="fa fa-info-circle me-1"></i>
                                When enabled, the exchange rate will be automatically updated every 2 hours from the API.
                                When disabled, you must manually update the rate.
                            </small>
                        </div>

                        <div class="alert alert-info border-0">
                            <div class="d-flex align-items-start">
                                <i class="fa fa-clock me-2 mt-1"></i>
                                <div>
                                    <strong>Automatic Updates:</strong> Runs every 2 hours (12 times per day) via cron job.
                                    Last update will be logged in the system logs.
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end pt-3 border-top">
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="fa fa-save me-1"></i>Save Settings
                            </button>
                        </div>
                    </form>

                    <div class="mt-3 pt-3 border-top">
                        <form action="{{ route('admin.settings.updateNow') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-lg px-4" onclick="return confirm('Update exchange rate from API now?');">
                                <i class="fa fa-sync me-1"></i>Update Now
                            </button>
                        </form>
                        <small class="text-muted d-block mt-2">
                            <i class="fa fa-info-circle me-1"></i>
                            Click "Update Now" to fetch the latest exchange rate from the API immediately.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
