@extends('layouts.main')

@section('title', 'Player Profile')

@section('content')
    <section class="player-hero-section position-relative" style="background: #155940; min-height: 320px;">
        <div class="container-fluid position-relative py-4">
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                    <img src="{{ asset('storage/'.$player->photo_url ?? 'logo_clip.png') }}" alt="{{ $player->first_name }}{{ $player->middle_name ? ' ' . $player->middle_name : '' }} {{ $player->last_name }}" class="player-img wow animate__animated animate__fadeInLeft" style="max-width: 180px; width: 100%; border-radius: 1.5rem; box-shadow: 0 4px 24px rgba(0,0,0,0.12); background: #fff; object-fit: cover;">
                </div>
                <div class="col-md-6 text-white">
                    <h1 class="display-4 fw-bold mb-1 wow animate__animated animate__fadeInUp" data-wow-delay="0.1s">{{ $player->first_name }}{{ $player->middle_name ? ' ' . $player->middle_name : '' }} {{ $player->last_name }}</h1>
                    <div class="fs-5 mb-2 wow animate__animated animate__fadeInUp" data-wow-delay="0.2s">
                        @if($player->team && $player->team->logo_small)
                            <img src="{{ asset('storage/' . $player->team->logo_small) }}" alt="Team" width="24" class="me-2 rounded-circle border">
                        @endif
                        <i class="bi bi-shield-fill"></i> {{ $player->team->name ?? 'No Team' }}
                    </div>
                    <div class="d-flex gap-3 align-items-center mt-2">
                        <span class="badge bg-light text-dark px-3 py-2">{{ $player->position }}</span>
                        <span class="badge bg-success px-3 py-2">#{{ $player->number }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="player-details-section bg-white py-4">
        <div class="container-fluid">
            <ul class="nav nav-tabs mb-4 wow animate__animated animate__fadeIn" id="playerTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">Overview</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="stats-tab" data-bs-toggle="tab" data-bs-target="#stats" type="button" role="tab">Stats</button>
                </li>
            </ul>
            <div class="tab-content" id="playerTabContent">
                <div class="tab-pane fade show active" id="overview" role="tabpanel">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Position</div>
                                <div class="fs-5">{{ $player->position }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Team Number</div>
                                <div class="fs-5">{{ $player->number }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Country</div>
                                <div class="fs-5">{{ $player->country ?? ($player->team->country ?? 'N/A') }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Date of Birth</div>
                                <div class="fs-5">{{ \Carbon\Carbon::parse($player->dob)->format('d/m/Y') }} ({{ \Carbon\Carbon::parse($player->dob)->age }})</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Height</div>
                                <div class="fs-5">{{ $player->height ? $player->height . ' cm' : 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Weight</div>
                                <div class="fs-5">{{ $player->weight ? $player->weight . ' kg' : 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Preferred Foot</div>
                                <div class="fs-5">{{ $player->preferred_foot ?? 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Joined Team</div>
                                <div class="fs-5">{{ $player->joined_at ? \Carbon\Carbon::parse($player->joined_at)->format('Y') : 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Contract Until</div>
                                <div class="fs-5">{{ $player->contract_until ? \Carbon\Carbon::parse($player->contract_until)->format('Y') : 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="stats" role="tabpanel">
                    <div class="row g-4 mt-2">
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Appearances</div>
                                <div class="fs-5">{{ $player->appearances ?? 0 }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Goals</div>
                                <div class="fs-5">{{ $player->goals ?? 0 }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Assists</div>
                                <div class="fs-5">{{ $player->assists ?? 0 }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Yellow Cards</div>
                                <div class="fs-5">{{ $player->yellow_cards ?? 0 }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Red Cards</div>
                                <div class="fs-5">{{ $player->red_cards ?? 0 }}</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box p-3 bg-light rounded-3 h-100">
                                <div class="fw-bold text-muted">Clean Sheets</div>
                                <div class="fs-5">{{ $player->clean_sheets ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
