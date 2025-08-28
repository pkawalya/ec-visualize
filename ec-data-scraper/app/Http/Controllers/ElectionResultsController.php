<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\PollingStation;
use App\Models\VotingResult;


class ElectionResultsController extends Controller
{
    /**
     * Display election results dashboard
     */
    public function index()
    {
        $year = request('year', 2021);

        // Get overall statistics
        $stats = [
            'total_stations' => PollingStation::where('election_year', $year)->count(),
            'total_candidates' => Candidate::where('election_year', $year)->count(),
            'total_votes' => VotingResult::whereHas('pollingStation', function($q) use ($year) {
                $q->where('election_year', $year);
            })->sum('votes'),
            'total_registered' => PollingStation::where('election_year', $year)->sum('registered_voters'),
        ];

        // Get top candidates
        $topCandidates = Candidate::where('election_year', $year)
            ->withSum('votingResults', 'votes')
            ->orderByDesc('voting_results_sum_votes')
            ->limit(5)
            ->get();

        // Calculate percentages for top candidates
        foreach ($topCandidates as $candidate) {
            $candidate->percentage = $stats['total_votes'] > 0
                ? round(($candidate->voting_results_sum_votes / $stats['total_votes']) * 100, 2)
                : 0;
        }

        // Get district results summary
        $districtResults = PollingStation::where('election_year', $year)
            ->with(['votingResults.candidate'])
            ->orderBy('district')
            ->paginate(10);

        return view('election-results.index', compact('stats', 'topCandidates', 'districtResults', 'year'));
    }

    /**
     * Show detailed results for a specific candidate
     */
    public function candidate($id)
    {
        $candidate = Candidate::with(['votingResults.pollingStation'])
            ->findOrFail($id);

        $results = $candidate->votingResults()
            ->with('pollingStation')
            ->orderByDesc('votes')
            ->paginate(20);

        $totalVotes = $candidate->votingResults()->sum('votes');
        $totalStations = $candidate->votingResults()->count();

        return view('election-results.candidate', compact('candidate', 'results', 'totalVotes', 'totalStations'));
    }

    /**
     * Show detailed results for a specific district
     */
    public function district($id)
    {
        $station = PollingStation::with(['votingResults.candidate'])
            ->findOrFail($id);

        $results = $station->votingResults()
            ->with('candidate')
            ->orderByDesc('votes')
            ->get();

        return view('election-results.district', compact('station', 'results'));
    }

    /**
     * Show comparison between elections
     */
    public function comparison()
    {
        // Get candidates from both elections
        $candidates2021 = Candidate::where('election_year', 2021)
            ->withSum('votingResults', 'votes')
            ->orderByDesc('voting_results_sum_votes')
            ->get();

        $candidates2016 = Candidate::where('election_year', 2016)
            ->withSum('votingResults', 'votes')
            ->orderByDesc('voting_results_sum_votes')
            ->get();

        // Get total votes for each year
        $totalVotes2021 = VotingResult::whereHas('pollingStation', function($q) {
            $q->where('election_year', 2021);
        })->sum('votes');

        $totalVotes2016 = VotingResult::whereHas('pollingStation', function($q) {
            $q->where('election_year', 2016);
        })->sum('votes');

        return view('election-results.comparison', compact(
            'candidates2021', 'candidates2016', 'totalVotes2021', 'totalVotes2016'
        ));
    }

    /**
     * API endpoint for chart data
     */
    public function chartData()
    {
        $year = request('year', 2021);

        $candidates = Candidate::where('election_year', $year)
            ->withSum('votingResults', 'votes')
            ->orderByDesc('voting_results_sum_votes')
            ->limit(10)
            ->get();

        $data = [
            'labels' => $candidates->pluck('candidate_name')->toArray(),
            'votes' => $candidates->pluck('voting_results_sum_votes')->toArray(),
        ];

        return response()->json($data);
    }
}
