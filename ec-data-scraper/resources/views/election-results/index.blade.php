@extends('layouts.app')

@section('title', 'Election Results - ' . $year . ' Presidential Election')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="text-center mb-4">
            <h1 class="display-4 text-primary mb-2">
                <i class="fas fa-poll me-3"></i>
                {{ $year }} Presidential Election Results
            </h1>
            <p class="lead">Detailed voting data extracted from official tally sheets</p>
        </div>
    </div>
</div>

<!-- Year Selection -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('election-results.index', ['year' => 2021]) }}" 
                       class="btn {{ $year == 2021 ? 'btn-primary' : 'btn-outline-primary' }}">
                        <i class="fas fa-calendar me-1"></i>2021 Election
                    </a>
                    <a href="{{ route('election-results.index', ['year' => 2016]) }}" 
                       class="btn {{ $year == 2016 ? 'btn-secondary' : 'btn-outline-secondary' }}">
                        <i class="fas fa-calendar me-1"></i>2016 Election
                    </a>
                    <a href="{{ route('election-results.comparison') }}" class="btn btn-outline-info">
                        <i class="fas fa-balance-scale me-1"></i>Compare Elections
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ number_format($stats['total_stations']) }}</h4>
                        <p class="card-text">Districts</p>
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
                        <h4 class="card-title">{{ number_format($stats['total_candidates']) }}</h4>
                        <p class="card-text">Candidates</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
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
                        <h4 class="card-title">{{ number_format($stats['total_votes']) }}</h4>
                        <p class="card-text">Total Votes</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-vote-yea fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4 class="card-title">{{ number_format($stats['total_registered']) }}</h4>
                        <p class="card-text">Registered Voters</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-id-card fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Top Candidates -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-trophy me-2"></i>
                    Top Candidates - {{ $year }} Election
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($topCandidates as $index => $candidate)
                    <div class="col-md-6 mb-3">
                        <div class="card border-{{ $index == 0 ? 'success' : ($index == 1 ? 'warning' : 'info') }}">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="card-title mb-1">
                                            @if($index == 0)
                                                <i class="fas fa-crown text-warning me-1"></i>
                                            @endif
                                            {{ $candidate->candidate_name }}
                                        </h6>
                                        <p class="card-text mb-0">
                                            <strong>{{ number_format($candidate->voting_results_sum_votes) }}</strong> votes
                                            <span class="text-muted">({{ $candidate->percentage }}%)</span>
                                        </p>
                                    </div>
                                    <div>
                                        <a href="{{ route('election-results.candidate', $candidate->id) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye me-1"></i>Details
                                        </a>
                                    </div>
                                </div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-{{ $index == 0 ? 'success' : ($index == 1 ? 'warning' : 'info') }}" 
                                         style="width: {{ min($candidate->percentage, 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- District Results -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-map me-2"></i>
                    Results by District
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3">District</th>
                                <th>Registered Voters</th>
                                <th>Total Votes</th>
                                <th>Turnout</th>
                                <th>Leading Candidate</th>
                                <th class="pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($districtResults as $station)
                            @php
                                $leadingResult = $station->votingResults->sortByDesc('votes')->first();
                                $turnout = $station->registered_voters > 0 
                                    ? round(($station->total_votes / $station->registered_voters) * 100, 1)
                                    : 0;
                            @endphp
                            <tr>
                                <td class="ps-3">
                                    <strong>{{ $station->district }}</strong>
                                </td>
                                <td>{{ number_format($station->registered_voters) }}</td>
                                <td>{{ number_format($station->total_votes) }}</td>
                                <td>
                                    <span class="badge bg-{{ $turnout > 70 ? 'success' : ($turnout > 50 ? 'warning' : 'danger') }}">
                                        {{ $turnout }}%
                                    </span>
                                </td>
                                <td>
                                    @if($leadingResult)
                                        <div>
                                            <strong>{{ Str::limit($leadingResult->candidate->candidate_name, 25) }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ number_format($leadingResult->votes) }} votes ({{ $leadingResult->vote_percentage }}%)
                                            </small>
                                        </div>
                                    @else
                                        <span class="text-muted">No data</span>
                                    @endif
                                </td>
                                <td class="pe-3">
                                    <a href="{{ route('election-results.district', $station->id) }}" 
                                       class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye me-1"></i>View Details
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p>No election results found for {{ $year }}</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($districtResults->hasPages())
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            <small>
                                <i class="fas fa-info-circle me-2 text-primary"></i>
                                Showing <strong>{{ $districtResults->firstItem() }}</strong> to 
                                <strong>{{ $districtResults->lastItem() }}</strong> of 
                                <strong>{{ $districtResults->total() }}</strong> districts
                            </small>
                        </div>
                        <div>
                            {{ $districtResults->appends(request()->query())->links('pagination::custom-bootstrap-5') }}
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
