@extends('layouts.main')
@section('title', 'Certificate Verification')
@section('content')

    <div class="container py-5 min-vh-100 d-flex flex-column align-items-center justify-content-center bg-light">
        <div class="card shadow border-0 p-4" style="max-width: 400px; width: 100%;">
            <div class="text-center mb-4">
                <img src="{{ asset('logo.png') }}" alt="AfriSportPro Logo" width="60" class="mb-2">
                <h2 class="fw-bold mb-1" style="color: #1a8731;">Verify Certificate</h2>
                <p class="text-muted small">Enter your certificate ID to check its authenticity.</p>
            </div>
            <form method="POST" action="{{ route('verify') }}">
                @csrf
                <div class="mb-3">
                    <input type="text" name="certificate_id" class="form-control form-control-lg"
                        placeholder="Certificate ID" required autofocus value="{{ old('certificate_id') }}" />
                </div>
                <button type="submit" class="btn btn-success w-100">Verify Now</button>
            </form>
            @if (isset($result) && request('certificate_id'))
                <div class="mt-4">
                    @if ($result === 'not_found')
                        <div class="alert alert-danger text-center">
                            <i class="fa fa-times-circle fa-2x mb-2"></i><br>
                            Certificate Not Found
                        </div>
                    @else
                        <div class="alert alert-success text-center">
                            <i class="fa fa-check-circle fa-2x mb-2"></i><br>
                            <span class="fw-bold">Verified!</span><br>
                            <span class="small text-muted">Academy:</span> <span
                                class="fw-semibold">{{ $result->academy_name }}</span><br>
                            <span class="small text-muted">Certificate ID:</span> <span
                                class="fw-semibold">{{ $result->certificate_id }}</span><br>
                            <span class="small text-muted">Issued:</span> <span
                                class="fw-semibold">{{ \Carbon\Carbon::parse($result->issue_date)->format('F j, Y') }}</span>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

@endsection
