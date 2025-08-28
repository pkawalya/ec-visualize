@extends('layouts.app')

@section('title', $station->district . ' - District Results')

@section('content')
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('election-results.index', ['year' => $station->election_year]) }}">
                        {{ $station->election_year }} Results
                    </a>
                </li>
                <li class="breadcrumb-item active">{{ $station->district }}</li>
            </ol>
        </nav>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="text-center mb-4">
            <h1 class="display-5 text-primary mb-2">
                <i class="fas fa-map-marker-alt me-3"></i>
                {{ $station->district }} District
            </h1>
            <p class="lead">{{ $station->election_year }} Presidential Election Results</p>
            @if($station->constituency)
                <p class="text-muted">{{ $station->constituency }} Constituency</p>
            @endif
        </div>
    </div>
</div>

<!-- District Statistics -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h3 class="card-title">{{ number_format($station->registered_voters) }}</h3>
                <p class="card-text">Registered Voters</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h3 class="card-title">{{ number_format($station->valid_votes) }}</h3>
                <p class="card-text">Valid Votes</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h3 class="card-title">{{ number_format($station->total_votes) }}</h3>
                <p class="card-text">Total Votes Cast</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                @php
                    $turnout = $station->registered_voters > 0 
                        ? round(($station->total_votes / $station->registered_voters) * 100, 1)
                        : 0;
                @endphp
                <h3 class="card-title">{{ $turnout }}%</h3>
                <p class="card-text">Voter Turnout</p>
            </div>
        </div>
    </div>
</div>

<!-- Winner Card -->
@if($results->isNotEmpty())
@php
    $winner = $results->first();
@endphp
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-crown me-2"></i>
                    District Winner
                </h5>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="text-success mb-2">{{ $winner->candidate->candidate_name }}</h4>
                        <p class="mb-0">
                            <strong>{{ number_format($winner->votes) }}</strong> votes 
                            <span class="text-muted">({{ $winner->vote_percentage }}% of valid votes)</span>
                        </p>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="{{ route('election-results.candidate', $winner->candidate->id) }}" 
                           class="btn btn-success">
                            <i class="fas fa-user me-1"></i>View Candidate Profile
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Detailed Results -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-poll me-2"></i>
                    Detailed Results - {{ $station->district }}
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3">Position</th>
                                <th>Candidate</th>
                                <th>Votes</th>
                                <th>Percentage</th>
                                <th>Vote Share</th>
                                <th class="pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($results as $index => $result)
                            <tr class="{{ $index == 0 ? 'table-success' : '' }}">
                                <td class="ps-3">
                                    @if($index == 0)
                                        <span class="badge bg-success">
                                            <i class="fas fa-crown me-1"></i>1st
                                        </span>
                                    @elseif($index == 1)
                                        <span class="badge bg-warning">2nd</span>
                                    @elseif($index == 2)
                                        <span class="badge bg-info">3rd</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $result->candidate->candidate_name }}</strong>
                                        @if($index == 0)
                                            <i class="fas fa-trophy text-warning ms-2"></i>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <strong>{{ number_format($result->votes) }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $result->vote_percentage > 50 ? 'success' : ($result->vote_percentage > 25 ? 'warning' : ($result->vote_percentage > 10 ? 'info' : 'secondary')) }}">
                                        {{ $result->vote_percentage }}%
                                    </span>
                                </td>
                                <td>
                                    <div class="progress" style="height: 25px; width: 150px;">
                                        <div class="progress-bar bg-{{ $result->vote_percentage > 50 ? 'success' : ($result->vote_percentage > 25 ? 'warning' : ($result->vote_percentage > 10 ? 'info' : 'secondary')) }}" 
                                             style="width: {{ min($result->vote_percentage, 100) }}%">
                                            <small>{{ $result->vote_percentage }}%</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="pe-3">
                                    <a href="{{ route('election-results.candidate', $result->candidate->id) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-user me-1"></i>Profile
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p>No results found for this district</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Analysis Cards -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2"></i>
                    Vote Distribution
                </h6>
            </div>
            <div class="card-body">
                @if($results->isNotEmpty())
                    @php
                        $totalVotes = $results->sum('votes');
                        $topThree = $results->take(3);
                        $others = $results->skip(3)->sum('votes');
                    @endphp
                    
                    @foreach($topThree as $index => $result)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>{{ Str::limit($result->candidate->candidate_name, 20) }}</span>
                            <span class="badge bg-{{ $index == 0 ? 'success' : ($index == 1 ? 'warning' : 'info') }}">
                                {{ number_format($result->votes) }} ({{ $result->vote_percentage }}%)
                            </span>
                        </div>
                        <div class="progress mt-1" style="height: 8px;">
                            <div class="progress-bar bg-{{ $index == 0 ? 'success' : ($index == 1 ? 'warning' : 'info') }}" 
                                 style="width: {{ min($result->vote_percentage, 100) }}%"></div>
                        </div>
                    </div>
                    @endforeach
                    
                    @if($others > 0)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>Others ({{ $results->count() - 3 }} candidates)</span>
                            <span class="badge bg-secondary">
                                {{ number_format($others) }} 
                                ({{ $totalVotes > 0 ? round(($others / $totalVotes) * 100, 1) : 0 }}%)
                            </span>
                        </div>
                        <div class="progress mt-1" style="height: 8px;">
                            <div class="progress-bar bg-secondary" 
                                 style="width: {{ $totalVotes > 0 ? min(($others / $totalVotes) * 100, 100) : 0 }}%"></div>
                        </div>
                    </div>
                    @endif
                @else
                    <p class="text-muted">No vote data available</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    District Information
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="text-center mb-3">
                            <h5 class="text-primary">{{ $results->count() }}</h5>
                            <small class="text-muted">Candidates</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center mb-3">
                            <h5 class="text-success">{{ $station->election_year }}</h5>
                            <small class="text-muted">Election Year</small>
                        </div>
                    </div>
                </div>
                
                @if($results->isNotEmpty())
                <hr>
                <div class="row">
                    <div class="col-12">
                        <h6 class="text-muted mb-2">Margin of Victory</h6>
                        @if($results->count() >= 2)
                            @php
                                $first = $results->first();
                                $second = $results->skip(1)->first();
                                $margin = $first->votes - $second->votes;
                                $marginPercent = $station->valid_votes > 0 
                                    ? round(($margin / $station->valid_votes) * 100, 2)
                                    : 0;
                            @endphp
                            <p class="mb-0">
                                <strong>{{ number_format($margin) }}</strong> votes 
                                <span class="text-muted">({{ $marginPercent }}%)</span>
                            </p>
                            <small class="text-muted">
                                {{ $first->candidate->candidate_name }} defeated 
                                {{ $second->candidate->candidate_name }}
                            </small>
                        @else
                            <p class="text-muted">Only one candidate</p>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
