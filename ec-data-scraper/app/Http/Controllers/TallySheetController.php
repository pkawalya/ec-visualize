<?php

namespace App\Http\Controllers;

use App\Models\TallySheet;

class TallySheetController extends Controller
{
    /**
     * Display a listing of all tally sheets
     */
    public function index()
    {
        $filter = request('filter', 'all');
        $search = request('search');
        $year = request('year', 'all');

        $query = TallySheet::query();

        // Apply year filter
        if ($year !== 'all') {
            $query->where('election_year', $year);
        }

        // Apply status filters
        switch ($filter) {
            case 'downloaded':
                $query->where('downloaded', true);
                break;
            case 'failed':
                $query->where('downloaded', false);
                break;
            case 'all':
            default:
                // No filter
                break;
        }

        // Apply search
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('district_name', 'like', "%{$search}%")
                  ->orWhere('district_code', 'like', "%{$search}%");
            });
        }

        $tallySheets = $query->orderBy('election_year', 'desc')
                            ->orderBy('district_name')
                            ->paginate(15);

        // Get counts for filter badges
        $baseQuery = TallySheet::query();
        if ($year !== 'all') {
            $baseQuery->where('election_year', $year);
        }

        $counts = [
            'all' => (clone $baseQuery)->count(),
            'downloaded' => (clone $baseQuery)->where('downloaded', true)->count(),
            'failed' => (clone $baseQuery)->where('downloaded', false)->count(),
        ];

        // Get year counts
        $yearCounts = [
            'all' => TallySheet::count(),
            2021 => TallySheet::where('election_year', 2021)->count(),
            2016 => TallySheet::where('election_year', 2016)->count(),
        ];

        return view('tally-sheets.index', compact('tallySheets', 'filter', 'search', 'year', 'counts', 'yearCounts'));
    }

    /**
     * Show statistics about the scraping
     */
    public function stats()
    {
        $stats = [
            'total' => TallySheet::count(),
            'downloaded' => TallySheet::where('downloaded', true)->count(),
            'failed' => TallySheet::where('downloaded', false)->count(),
            'total_size' => $this->getTotalFileSize(),
        ];

        // Stats by year
        $statsByYear = [
            2021 => [
                'total' => TallySheet::where('election_year', 2021)->count(),
                'downloaded' => TallySheet::where('election_year', 2021)->where('downloaded', true)->count(),
                'failed' => TallySheet::where('election_year', 2021)->where('downloaded', false)->count(),
            ],
            2016 => [
                'total' => TallySheet::where('election_year', 2016)->count(),
                'downloaded' => TallySheet::where('election_year', 2016)->where('downloaded', true)->count(),
                'failed' => TallySheet::where('election_year', 2016)->where('downloaded', false)->count(),
            ]
        ];

        return view('tally-sheets.stats', compact('stats', 'statsByYear'));
    }

    /**
     * Download a specific tally sheet
     */
    public function download($id)
    {
        $tallySheet = TallySheet::findOrFail($id);

        if (!$tallySheet->downloaded || !$tallySheet->local_file_path) {
            abort(404, 'Tally sheet not available for download');
        }

        $filePath = storage_path('app/public/' . $tallySheet->local_file_path);

        if (!file_exists($filePath)) {
            abort(404, 'File not found');
        }

        return response()->download($filePath, basename($tallySheet->local_file_path));
    }

    /**
     * Calculate total file size of downloaded PDFs
     */
    private function getTotalFileSize(): string
    {
        $totalBytes = 0;
        $tallySheets = TallySheet::where('downloaded', true)->get();

        foreach ($tallySheets as $sheet) {
            if ($sheet->local_file_path) {
                $filePath = storage_path('app/public/' . $sheet->local_file_path);
                if (file_exists($filePath)) {
                    $totalBytes += filesize($filePath);
                }
            }
        }

        return $this->formatBytes($totalBytes);
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($bytes, $precision = 2): string
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
