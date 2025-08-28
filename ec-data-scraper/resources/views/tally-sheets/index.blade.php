@extends('layouts.app')

@section('title', '2021 Presidential Election Tally Sheets - All Districts')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">
            <i class="fas fa-file-pdf text-primary me-2"></i>
            Presidential Election Tally Sheets
            <small class="text-muted">({{ $tallySheets->total() }}
                @if($year !== 'all')
                    {{ $year }}
                @endif
                districts)
            </small>
        </h1>
    </div>
</div>

<!-- Filter and Search Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('tally-sheets.index') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="year" class="form-label">Election Year</label>
                        <select name="year" id="year" class="form-select" onchange="this.form.submit()">
                            <option value="all" {{ $year == 'all' ? 'selected' : '' }}>
                                All Years ({{ $yearCounts['all'] }})
                            </option>
                            <option value="2021" {{ $year == '2021' ? 'selected' : '' }}>
                                2021 ({{ $yearCounts[2021] }})
                            </option>
                            <option value="2016" {{ $year == '2016' ? 'selected' : '' }}>
                                2016 ({{ $yearCounts[2016] }})
                            </option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filter" class="form-label">Filter by Status</label>
                        <select name="filter" id="filter" class="form-select" onchange="this.form.submit()">
                            <option value="all" {{ $filter == 'all' ? 'selected' : '' }}>
                                All Districts ({{ $counts['all'] }})
                            </option>
                            <option value="downloaded" {{ $filter == 'downloaded' ? 'selected' : '' }}>
                                Downloaded ({{ $counts['downloaded'] }})
                            </option>
                            <option value="failed" {{ $filter == 'failed' ? 'selected' : '' }}>
                                Failed Downloads ({{ $counts['failed'] }})
                            </option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="search" class="form-label">Search Districts</label>
                        <input type="text" name="search" id="search" class="form-control"
                               placeholder="Search by district name or code..."
                               value="{{ $search }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i>Search
                            </button>
                            @if($search || $filter != 'all' || $year != 'all')
                            <a href="{{ route('tally-sheets.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-times me-1"></i>Clear
                            </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Status Summary Badges -->
<div class="row mb-3">
    <div class="col-12">
        <div class="d-flex flex-wrap gap-2">
            <span class="badge bg-primary fs-6">
                <i class="fas fa-map-marker-alt me-1"></i>
                Total: {{ $counts['all'] }} Districts
            </span>
            <span class="badge bg-success fs-6">
                <i class="fas fa-download me-1"></i>
                Downloaded: {{ $counts['downloaded'] }} PDFs
            </span>
            <span class="badge bg-danger fs-6">
                <i class="fas fa-exclamation-triangle me-1"></i>
                Failed: {{ $counts['failed'] }} Districts
            </span>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="card-title mb-0">
                    <i class="fas fa-table me-2"></i>
                    Tally Sheets Results
                    @if($year !== 'all')
                        - {{ $year }} Election
                    @endif
                    @if($filter !== 'all')
                        - {{ ucfirst($filter) }}
                    @endif
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-3">Year</th>
                                <th>District Code</th>
                                <th>District Name</th>
                                <th>Status</th>
                                <th>Scraped At</th>
                                <th class="pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tallySheets as $sheet)
                            <tr>
                                <td class="ps-3">
                                    <span class="badge {{ $sheet->election_year == 2021 ? 'bg-primary' : 'bg-secondary' }} fs-6">
                                        {{ $sheet->election_year }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $sheet->district_code }}</span>
                                </td>
                                <td>
                                    <strong class="text-dark">{{ $sheet->district_name }}</strong>
                                </td>
                                <td>
                                    @if($sheet->downloaded)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Downloaded
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times me-1"></i>Failed
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($sheet->metadata && isset($sheet->metadata['scraped_at']))
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($sheet->metadata['scraped_at'])->format('M d, Y H:i') }}
                                        </small>
                                    @else
                                        <small class="text-muted">-</small>
                                    @endif
                                </td>
                                <td class="pe-3">
                                    @if($sheet->downloaded && $sheet->local_file_path)
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('tally-sheets.download', $sheet->id) }}"
                                               class="btn btn-success"
                                               title="Download PDF">
                                                <i class="fas fa-download me-1"></i>
                                                <span class="d-none d-md-inline">Download</span>
                                            </a>
                                            <a href="{{ $sheet->pdf_url }}"
                                               target="_blank"
                                               class="btn btn-outline-primary"
                                               title="View original source">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        </div>
                                    @else
                                        <div class="btn-group btn-group-sm" role="group">
                                            <span class="btn btn-outline-danger disabled">
                                                <i class="fas fa-times me-1"></i>
                                                <span class="d-none d-md-inline">Not Available</span>
                                            </span>
                                            <a href="{{ $sheet->pdf_url }}"
                                               target="_blank"
                                               class="btn btn-warning"
                                               title="Try original EC website link">
                                                <i class="fas fa-external-link-alt me-1"></i>
                                                <span class="d-none d-md-inline">Try Original</span>
                                            </a>
                                        </div>
                                        <div class="mt-1">
                                            <small class="text-danger">
                                                <i class="fas fa-info-circle me-1"></i>
                                                <span class="d-none d-sm-inline">PDF not available on EC server</span>
                                                <span class="d-sm-none">Unavailable</span>
                                            </small>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        @if($filter == 'failed')
                                            <p>No failed downloads found.</p>
                                        @elseif($search)
                                            <p>No districts found matching "{{ $search }}"</p>
                                        @else
                                            <p>No tally sheets found. Run the scraper first:</p>
                                            <code>php artisan ec:scrape</code>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
            </div>
            @if($tallySheets->hasPages())
            <div class="card-footer bg-light">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                    <div class="text-muted order-2 order-md-1">
                        <small class="d-flex align-items-center">
                            <i class="fas fa-info-circle me-2 text-primary"></i>
                            Showing <strong class="mx-1 text-primary">{{ $tallySheets->firstItem() }}</strong> to
                            <strong class="mx-1 text-primary">{{ $tallySheets->lastItem() }}</strong> of
                            <strong class="mx-1 text-primary">{{ $tallySheets->total() }}</strong> results
                        </small>
                    </div>
                    <div class="order-1 order-md-2">
                        {{ $tallySheets->appends(request()->query())->links('pagination::custom-bootstrap-5') }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-terminal me-2"></i>
                    Commands
                </h5>
            </div>
            <div class="card-body">
                <p class="card-text">Use these Artisan commands to manage the scraper:</p>
                <div class="row">
                    <div class="col-md-6">
                        <h6>Test the scraper (no downloads):</h6>
                        <code class="d-block bg-light p-2 rounded">php artisan ec:scrape --test</code>
                    </div>
                    <div class="col-md-6">
                        <h6>Run the full scraper:</h6>
                        <code class="d-block bg-light p-2 rounded">php artisan ec:scrape</code>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if($counts['failed'] > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="alert alert-warning">
            <h5 class="alert-heading">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Failed Downloads ({{ $counts['failed'] }} districts)
            </h5>
            <p class="mb-2">
                Some tally sheets could not be downloaded because the PDF files are not available on the EC server.
                This is common for districts that may have had their files moved or removed.
            </p>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('tally-sheets.index', ['filter' => 'failed']) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-list me-1"></i>View Failed Downloads
                </a>
                <a href="https://www.ec.or.ug/2021-presidential-results-tally-sheets-district"
                   target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-external-link-alt me-1"></i>Check EC Website
                </a>
            </div>
        </div>
    </div>
</div>
@endif

@if($filter == 'failed' && $counts['failed'] > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    About Failed Downloads
                </h5>
            </div>
            <div class="card-body">
                <p class="card-text">
                    The districts listed above have tally sheets that could not be downloaded. This typically happens when:
                </p>
                <ul>
                    <li>The PDF file was moved or removed from the EC server</li>
                    <li>The district code or name format doesn't match the expected URL pattern</li>
                    <li>Temporary server issues during the scraping process</li>
                </ul>
                <p class="card-text">
                    <strong>What you can do:</strong>
                </p>
                <ul>
                    <li>Click "Try Original" to attempt accessing the file directly from the EC website</li>
                    <li>Visit the main EC results page to check if the data is available in a different format</li>
                    <li>Re-run the scraper to attempt downloading again: <code>php artisan ec:scrape</code></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
