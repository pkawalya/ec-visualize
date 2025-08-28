@extends('layouts.app')

@section('title', '2021 Presidential Election Results - EC Uganda')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="text-center mb-4">
            <h1 class="display-4 text-primary mb-2">
                <i class="fas fa-vote-yea me-3"></i>
                Uganda Presidential Elections Archive
            </h1>
            <h2 class="h4 text-muted">Official Tally Sheets by District - 2016 & 2021</h2>
            <p class="lead">Electoral Commission of Uganda - Complete Historical Results</p>
        </div>
    </div>
</div>

<!-- Overall Statistics -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $stats['total'] }}</h4>
                        <p class="card-text">Total Districts</p>
                        <small class="text-light">Both Elections</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-map-marker-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $stats['downloaded'] }}</h4>
                        <p class="card-text">Downloaded</p>
                        <small class="text-light">PDF Files</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-download fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $stats['failed'] }}</h4>
                        <p class="card-text">Failed</p>
                        <small class="text-light">Unavailable</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ $stats['total_size'] }}</h4>
                        <p class="card-text">Total Size</p>
                        <small class="text-light">Archive Size</small>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-hdd fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Election Year Breakdown -->
<div class="row mb-4">
    <div class="col-12">
        <h3 class="mb-3">
            <i class="fas fa-calendar-alt text-primary me-2"></i>
            Results by Election Year
        </h3>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-vote-yea me-2"></i>
                    2021 Presidential Election
                </h5>
                <small>January 14, 2021</small>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <h4 class="text-primary">{{ $statsByYear[2021]['total'] }}</h4>
                        <small class="text-muted">Total</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-success">{{ $statsByYear[2021]['downloaded'] }}</h4>
                        <small class="text-muted">Downloaded</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-danger">{{ $statsByYear[2021]['failed'] }}</h4>
                        <small class="text-muted">Failed</small>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('tally-sheets.index', ['year' => 2021]) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-eye me-1"></i>View 2021 Results
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card border-secondary">
            <div class="card-header bg-secondary text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-vote-yea me-2"></i>
                    2016 Presidential Election
                </h5>
                <small>February 18, 2016</small>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <h4 class="text-primary">{{ $statsByYear[2016]['total'] }}</h4>
                        <small class="text-muted">Total</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-success">{{ $statsByYear[2016]['downloaded'] }}</h4>
                        <small class="text-muted">Downloaded</small>
                    </div>
                    <div class="col-4">
                        <h4 class="text-danger">{{ $statsByYear[2016]['failed'] }}</h4>
                        <small class="text-muted">Failed</small>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('tally-sheets.index', ['year' => 2016]) }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-eye me-1"></i>View 2016 Results
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    About the 2021 Presidential Election
                </h5>
            </div>
            <div class="card-body">
                <p class="card-text">
                    This archive contains the official tally sheets from Uganda's 2021 Presidential Election,
                    scraped from the <a href="https://www.ec.or.ug/2021-presidential-results-tally-sheets-district" target="_blank">
                        Electoral Commission of Uganda website
                    </a>.
                </p>
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-calendar me-2"></i>Election Details:</h6>
                        <ul class="list-unstyled ms-3">
                            <li><strong>Date:</strong> January 14, 2021</li>
                            <li><strong>Type:</strong> Presidential Election</li>
                            <li><strong>Districts:</strong> 146 total</li>
                            <li><strong>Source:</strong> Electoral Commission of Uganda</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-cogs me-2"></i>Archive Features:</h6>
                        <ul class="list-unstyled ms-3">
                            <li>✓ Complete district coverage</li>
                            <li>✓ Original PDF tally sheets</li>
                            <li>✓ Searchable by district</li>
                            <li>✓ Download individual or browse all</li>
                        </ul>
                    </div>
                </div>
                
                <div class="mt-3">
                    <a href="{{ route('tally-sheets.index') }}" class="btn btn-primary">
                        <i class="fas fa-file-pdf me-1"></i>
                        View All Tally Sheets
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@if($stats['downloaded'] > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="alert alert-success">
            <h5 class="alert-heading">
                <i class="fas fa-check-circle me-2"></i>
                Scraping Complete!
            </h5>
            <p class="mb-0">
                Successfully downloaded {{ $stats['downloaded'] }} out of {{ $stats['total'] }} tally sheets.
                @if($stats['failed'] > 0)
                    {{ $stats['failed'] }} downloads failed.
                @endif
            </p>
        </div>
    </div>
</div>
@endif
@endsection
