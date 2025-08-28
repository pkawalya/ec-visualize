@extends('layouts.app')

@section('title', $candidate->candidate_name . ' - Election Results')

@section('content')
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('election-results.index', ['year' => $candidate->election_year]) }}">
                        {{ $candidate->election_year }} Results
                    </a>
                </li>
                <li class="breadcrumb-item active">{{ $candidate->candidate_name }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="text-center mb-4">
            <h1 class="display-5 text-primary mb-2">
                <i class="fas fa-user me-3"></i>
                {{ $candidate->candidate_name }}
            </h1>
            <p class="lead">{{ $candidate->election_year }} Presidential Election Candidate</p>
        </div>
    </div>
</div>

<!-- Candidate Statistics -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h3 class="card-title">{{ number_format($totalVotes) }}</h3>
                <p class="card-text">Total Votes</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h3 class="card-title">{{ $totalStations }}</h3>
                <p class="card-text">Districts</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h3 class="card-title">{{ $totalStations > 0 ? number_format($totalVotes / $totalStations) : 0 }}</h3>
                <p class="card-text">Avg Votes/District</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                @php
                    $bestResult = $results->first();
                    $bestPercentage = $bestResult ? $bestResult->vote_percentage : 0;
                @endphp
                <h3 class="card-title">{{ $bestPercentage }}%</h3>
                <p class="card-text">Best District %</p>
            </div>
        </div>
    </div>
</div>

<!-- Performance by District -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    Performance by District
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3">Rank</th>
                                <th>District</th>
                                <th>Votes</th>
                                <th>Percentage</th>
                                <th>Performance</th>
                                <th class="pe-3">Total District Votes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($results as $index => $result)
                            <tr>
                                <td class="ps-3">
                                    <span class="badge bg-{{ $index < 3 ? 'success' : ($index < 10 ? 'primary' : 'secondary') }}">
                                        #{{ $results->firstItem() + $index }}
                                    </span>
                                </td>
                                <td>
                                    <strong>{{ $result->pollingStation->district }}</strong>
                                    @if($result->pollingStation->constituency)
                                        <br><small class="text-muted">{{ $result->pollingStation->constituency }}</small>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ number_format($result->votes) }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $result->vote_percentage > 50 ? 'success' : ($result->vote_percentage > 25 ? 'warning' : 'danger') }}">
                                        {{ $result->vote_percentage }}%
                                    </span>
                                </td>
                                <td>
                                    <div class="progress" style="height: 20px; width: 100px;">
                                        <div class="progress-bar bg-{{ $result->vote_percentage > 50 ? 'success' : ($result->vote_percentage > 25 ? 'warning' : 'danger') }}" 
                                             style="width: {{ min($result->vote_percentage, 100) }}%">
                                        </div>
                                    </div>
                                </td>
                                <td class="pe-3">
                                    <span class="text-muted">{{ number_format($result->pollingStation->valid_votes) }}</span>
                                    <a href="{{ route('election-results.district', $result->pollingStation->id) }}" 
                                       class="btn btn-sm btn-outline-primary ms-2">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p>No results found for this candidate</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($results->hasPages())
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            <small>
                                <i class="fas fa-info-circle me-2 text-primary"></i>
                                Showing <strong>{{ $results->firstItem() }}</strong> to 
                                <strong>{{ $results->lastItem() }}</strong> of 
                                <strong>{{ $results->total() }}</strong> districts
                            </small>
                        </div>
                        <div>
                            {{ $results->links('pagination::custom-bootstrap-5') }}
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Performance Analysis -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2"></i>
                    Performance Summary
                </h6>
            </div>
            <div class="card-body">
                @php
                    $strongDistricts = $results->where('vote_percentage', '>', 50)->count();
                    $moderateDistricts = $results->where('vote_percentage', '>', 25)->where('vote_percentage', '<=', 50)->count();
                    $weakDistricts = $results->where('vote_percentage', '<=', 25)->count();
                @endphp
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Strong Performance (>50%)</span>
                        <span class="badge bg-success">{{ $strongDistricts }} districts</span>
                    </div>
                    <div class="progress mt-1" style="height: 8px;">
                        <div class="progress-bar bg-success" 
                             style="width: {{ $totalStations > 0 ? ($strongDistricts / $totalStations) * 100 : 0 }}%"></div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Moderate Performance (25-50%)</span>
                        <span class="badge bg-warning">{{ $moderateDistricts }} districts</span>
                    </div>
                    <div class="progress mt-1" style="height: 8px;">
                        <div class="progress-bar bg-warning" 
                             style="width: {{ $totalStations > 0 ? ($moderateDistricts / $totalStations) * 100 : 0 }}%"></div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <span>Weak Performance (<25%)</span>
                        <span class="badge bg-danger">{{ $weakDistricts }} districts</span>
                    </div>
                    <div class="progress mt-1" style="height: 8px;">
                        <div class="progress-bar bg-danger" 
                             style="width: {{ $totalStations > 0 ? ($weakDistricts / $totalStations) * 100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-trophy me-2"></i>
                    Top 5 Districts
                </h6>
            </div>
            <div class="card-body">
                @foreach($results->take(5) as $index => $result)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <span class="badge bg-{{ $index == 0 ? 'success' : 'primary' }} me-2">{{ $index + 1 }}</span>
                        <strong>{{ $result->pollingStation->district }}</strong>
                    </div>
                    <div class="text-end">
                        <div>{{ number_format($result->votes) }} votes</div>
                        <small class="text-muted">{{ $result->vote_percentage }}%</small>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
