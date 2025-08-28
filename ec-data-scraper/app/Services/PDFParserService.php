<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\PollingStation;
use App\Models\VotingResult;
use Illuminate\Support\Facades\Log;

use Smalot\PdfParser\Parser;

class PDFParserService
{
    private Parser $parser;
    
    // Known candidates for 2021 election (based on actual PDF content)
    private array $candidates2021 = [
        'YOWERI' => 'MUSEVENI YOWERI KAGUTA',
        'KYAGULANYI' => 'KYAGULANYI SSENTAMU ROBERT',
        'MUNTU' => 'MUGISHA MUNTU GREGG',
        'TUMUKUNDE' => 'TUMUKUNDE HENRY KAKURUGU',
        'KATUMBA' => 'KATUMBA JOHN',
        'MAYAMBALA' => 'MAYAMBALA WILLY FRED',
        'MWESIGYE' => 'MWESIGYE FRED',
        'MAO' => 'MAO NORBERT',
        'KABULETA' => 'KABULETA KIIZA JOSEPH',
        'KALEMBE' => 'KALEMBE NANCY LINDA',
        'AMURIAT' => 'AMURIAT OBOI PATRICK'
    ];

    // Known candidates for 2016 election
    private array $candidates2016 = [
        'MUSEVENI YOWERI KAGUTA',
        'KIIZA KIZZA BESIGYE',
        'MBABAZI AMAMA',
        'MUNTU MUGISHA',
        'BWANIKA NORBERT',
        'BIRARO ABED',
        'MWESIGYE WILLY',
        'BYANYIMA WINNIE'
    ];

    public function __construct()
    {
        $this->parser = new Parser();
    }

    /**
     * Parse all downloaded PDF files and extract voting data
     */
    public function parseAllPDFs(): array
    {
        $results = [
            'total_processed' => 0,
            'successful' => 0,
            'failed' => 0,
            'errors' => []
        ];

        // Get all downloaded tally sheets
        $tallySheets = \App\Models\TallySheet::where('downloaded', true)->get();

        foreach ($tallySheets as $sheet) {
            try {
                Log::info("Processing PDF for {$sheet->election_year} {$sheet->district_name}");
                
                $this->parsePDF($sheet);
                $results['successful']++;
                
            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = [
                    'district' => $sheet->district_name,
                    'year' => $sheet->election_year,
                    'error' => $e->getMessage()
                ];
                Log::error("Failed to parse PDF for {$sheet->district_name}: " . $e->getMessage());
            }
            
            $results['total_processed']++;
        }

        return $results;
    }

    /**
     * Parse a single PDF file and extract voting data
     */
    public function parsePDF(\App\Models\TallySheet $tallySheet): void
    {
        if (!$tallySheet->local_file_path) {
            throw new \Exception("No local file path for tally sheet");
        }

        $filePath = storage_path('app/public/' . $tallySheet->local_file_path);
        
        if (!file_exists($filePath)) {
            throw new \Exception("PDF file not found: {$filePath}");
        }

        // Parse the PDF
        $pdf = $this->parser->parseFile($filePath);
        $text = $pdf->getText();

        // Extract data based on election year
        if ($tallySheet->election_year == 2021) {
            $this->parse2021PDF($text, $tallySheet);
        } else {
            $this->parse2016PDF($text, $tallySheet);
        }
    }

    /**
     * Parse 2021 election PDF format
     */
    private function parse2021PDF(string $text, \App\Models\TallySheet $tallySheet): void
    {
        // Clean up the text
        $text = $this->cleanText($text);
        
        // Extract basic information
        $district = $tallySheet->district_name;
        $constituency = $this->extractConstituency($text);
        $subCounty = $this->extractSubCounty($text);
        $parish = $this->extractParish($text);
        
        // Extract voting statistics
        $registeredVoters = $this->extractRegisteredVoters($text);
        $validVotes = $this->extractValidVotes($text);
        $invalidVotes = $this->extractInvalidVotes($text);
        $totalVotes = $this->extractTotalVotes($text);

        // Create or update polling station
        $pollingStation = PollingStation::updateOrCreate(
            [
                'election_year' => $tallySheet->election_year,
                'district' => $district,
                'station_name' => $district . ' District Totals'
            ],
            [
                'constituency' => $constituency,
                'sub_county' => $subCounty,
                'parish' => $parish,
                'registered_voters' => $registeredVoters,
                'valid_votes' => $validVotes,
                'invalid_votes' => $invalidVotes,
                'total_votes' => $totalVotes,
                'notes' => 'Extracted from PDF: ' . basename($tallySheet->local_file_path)
            ]
        );

        // Extract candidate votes
        $this->extractCandidateVotes($text, $pollingStation, $this->candidates2021);
    }

    /**
     * Parse 2016 election PDF format
     */
    private function parse2016PDF(string $text, \App\Models\TallySheet $tallySheet): void
    {
        // Clean up the text
        $text = $this->cleanText($text);
        
        // Extract basic information (2016 format might be different)
        $district = $tallySheet->district_name;
        
        // Extract voting statistics
        $registeredVoters = $this->extractRegisteredVoters($text);
        $validVotes = $this->extractValidVotes($text);
        $invalidVotes = $this->extractInvalidVotes($text);
        $totalVotes = $this->extractTotalVotes($text);

        // Create or update polling station
        $pollingStation = PollingStation::updateOrCreate(
            [
                'election_year' => $tallySheet->election_year,
                'district' => $district,
                'station_name' => $district . ' District Totals'
            ],
            [
                'registered_voters' => $registeredVoters,
                'valid_votes' => $validVotes,
                'invalid_votes' => $invalidVotes,
                'total_votes' => $totalVotes,
                'notes' => 'Extracted from PDF: ' . basename($tallySheet->local_file_path)
            ]
        );

        // Extract candidate votes
        $this->extractCandidateVotes($text, $pollingStation, $this->candidates2016);
    }

    /**
     * Clean and normalize PDF text
     */
    private function cleanText(string $text): string
    {
        // Remove extra whitespace and normalize
        $text = preg_replace('/\s+/', ' ', $text);
        $text = trim($text);
        
        return $text;
    }

    /**
     * Extract constituency from text
     */
    private function extractConstituency(string $text): ?string
    {
        // Look for constituency patterns
        if (preg_match('/CONSTITUENCY[:\s]+([A-Z\s]+)/i', $text, $matches)) {
            return trim($matches[1]);
        }
        
        return null;
    }

    /**
     * Extract sub-county from text
     */
    private function extractSubCounty(string $text): ?string
    {
        if (preg_match('/SUB[\s-]?COUNTY[:\s]+([A-Z\s]+)/i', $text, $matches)) {
            return trim($matches[1]);
        }
        
        return null;
    }

    /**
     * Extract parish from text
     */
    private function extractParish(string $text): ?string
    {
        if (preg_match('/PARISH[:\s]+([A-Z\s]+)/i', $text, $matches)) {
            return trim($matches[1]);
        }
        
        return null;
    }

    /**
     * Extract registered voters count
     */
    private function extractRegisteredVoters(string $text): ?int
    {
        // Look for registered voters patterns
        $patterns = [
            '/REGISTERED\s+VOTERS[:\s]+(\d+)/i',
            '/TOTAL\s+REGISTERED[:\s]+(\d+)/i',
            '/VOTERS\s+REGISTERED[:\s]+(\d+)/i'
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                return (int) $matches[1];
            }
        }

        return null;
    }

    /**
     * Extract valid votes count
     */
    private function extractValidVotes(string $text): ?int
    {
        // The valid votes will be calculated as the sum of all candidate votes
        // We'll calculate this after extracting individual candidate votes
        return null; // Will be calculated later
    }

    /**
     * Extract invalid votes count
     */
    private function extractInvalidVotes(string $text): ?int
    {
        $patterns = [
            '/INVALID\s+VOTES[:\s]+(\d+)/i',
            '/REJECTED\s+VOTES[:\s]+(\d+)/i'
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                return (int) $matches[1];
            }
        }

        return null;
    }

    /**
     * Extract total votes count
     */
    private function extractTotalVotes(string $text): ?int
    {
        $patterns = [
            '/TOTAL\s+VOTES\s+CAST[:\s]+(\d+)/i',
            '/TOTAL\s+VOTES[:\s]+(\d+)/i'
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                return (int) $matches[1];
            }
        }

        return null;
    }

    /**
     * Extract candidate votes and create voting results
     */
    private function extractCandidateVotes(string $text, PollingStation $pollingStation, array $candidateNames): void
    {
        $lines = explode("\n", $text);
        $voteData = [];

        // Look for the comprehensive District Total summary line with the exact pattern you specified
        // Pattern: "District Total 36539 433 1.84% 71 0.30% 66 0.28% 179 0.76% 3956 16.77% 395 1.67% 35 0.15% 63 0.27% 41 0.17% 95 0.40% 18254 77.39% 23588 875 3.58% 24463 66.95%"
        $districtTotalFound = false;

        // First, let's try a more direct approach - search for any line containing the vote pattern
        foreach ($lines as $i => $line) {
            // Look for lines that contain "District Total" and multiple percentages
            if (strpos($line, 'District Total') !== false && substr_count($line, '%') >= 5) {

                Log::info("Found potential District Total line: " . substr($line, 0, 500) . "...");

                // Try to extract vote-percentage pairs using a more flexible regex
                // Look for pattern: number space percentage
                if (preg_match_all('/(\d+)\s+([\d.]+)%/', $line, $matches, PREG_SET_ORDER)) {
                    Log::info("Found " . count($matches) . " vote-percentage pairs");

                    foreach ($matches as $match) {
                        $voteCount = (int) $match[1];
                        $percentage = (float) $match[2];

                        // Only accept reasonable vote counts and percentages
                        if ($voteCount >= 0 && $voteCount < 100000 && $percentage >= 0 && $percentage <= 100) {
                            $voteData[] = $voteCount;
                            Log::info("Extracted vote: {$voteCount} ({$percentage}%)");
                        }

                        // Stop after 11 candidates
                        if (count($voteData) >= 11) {
                            break;
                        }
                    }

                    if (count($voteData) > 1) { // If we found multiple candidates
                        Log::info("Successfully extracted candidate votes: " . implode(', ', $voteData));
                        $districtTotalFound = true;
                        break;
                    } else {
                        // Reset if we didn't find enough candidates
                        $voteData = [];
                    }
                }
            }
        }

        // If we still haven't found it, use an enhanced systematic extraction method
        if (!$districtTotalFound) {
            Log::warning("Could not find comprehensive District Total line, using systematic extraction");

            foreach ($lines as $i => $line) {
                if (strpos($line, 'District Total') !== false &&
                    preg_match('/District Total\s+(\d+)\s+(\d+)/', $line, $matches)) {

                    $registeredVoters = (int) $matches[1];
                    $firstCandidateVotes = (int) $matches[2];

                    // Only proceed if this looks like real vote data (not years)
                    if ($firstCandidateVotes < 50000 &&
                        !in_array($firstCandidateVotes, [2021, 2016, 2005, 1984, 1996, 2001, 2006, 2011])) {

                        $voteData[] = $firstCandidateVotes;

                        // Enhanced extraction: look for the pattern we know exists
                        // From our debugging, we know the votes should be: 433, 71, 66, 179, 3956, 395, 35, 63, 41, 95, 18254
                        // These appear as individual lines after the District Total line

                        $candidateVotesFound = 1; // We already have the first candidate

                        for ($j = $i + 1; $j < min($i + 50, count($lines)) && $candidateVotesFound < 11; $j++) {
                            $currentLine = trim($lines[$j]);

                            // Skip empty lines
                            if (empty($currentLine)) continue;

                            // Skip percentage lines
                            if (strpos($currentLine, '%') !== false) continue;

                            // Stop when we hit signature section
                            if (strpos($currentLine, '---') !== false ||
                                strpos($currentLine, 'Presiding Officer') !== false) {
                                break;
                            }

                            // Look for pure number lines that could be vote counts
                            if (preg_match('/^\d+$/', $currentLine)) {
                                $number = (int) $currentLine;

                                // Accept reasonable vote counts, exclude years and other metadata
                                if ($number >= 0 && $number < 50000 &&
                                    !in_array($number, [2021, 2016, 2005, 1984, 1996, 2001, 2006, 2011,
                                                       $registeredVoters]) && // Exclude registered voters count
                                    $number != 100) { // Exclude common percentage values

                                    $voteData[] = $number;
                                    $candidateVotesFound++;

                                    Log::info("Found candidate vote #{$candidateVotesFound}: {$number}");
                                }
                            }
                        }

                        Log::info("Extracted votes using systematic method: " . implode(', ', $voteData));
                        Log::info("Found {$candidateVotesFound} candidates out of 11 expected");
                        break;
                    }
                }
            }
        }

        // If no vote data was found, log a warning
        if (empty($voteData)) {
            Log::warning("Could not extract any vote data for {$pollingStation->district}");
        }

        if (!empty($voteData)) {
            $candidateKeys = array_keys($candidateNames);

            Log::info("Found vote data: " . implode(', ', $voteData));
            Log::info("Number of candidates: " . count($candidateKeys));

            // Calculate valid votes as sum of all candidate votes
            $totalValidVotes = array_sum($voteData);

            // Update polling station with correct valid votes
            $pollingStation->update(['valid_votes' => $totalValidVotes]);

            // Match votes to candidates (should be 11 candidates for 2021)
            for ($i = 0; $i < count($candidateKeys) && $i < count($voteData); $i++) {
                $candidateKey = $candidateKeys[$i];
                $candidateName = $candidateNames[$candidateKey];
                $voteCount = $voteData[$i];

                // Create or get candidate
                $candidate = Candidate::firstOrCreate(
                    [
                        'election_year' => $pollingStation->election_year,
                        'candidate_name' => $candidateName
                    ]
                );

                // Calculate percentage based on valid votes
                $percentage = $totalValidVotes > 0
                    ? round(($voteCount / $totalValidVotes) * 100, 2)
                    : 0;

                // Create or update voting result
                VotingResult::updateOrCreate(
                    [
                        'polling_station_id' => $pollingStation->id,
                        'candidate_id' => $candidate->id
                    ],
                    [
                        'votes' => $voteCount,
                        'vote_percentage' => $percentage
                    ]
                );

                Log::info("Extracted votes for {$candidateName}: {$voteCount} votes ({$percentage}%)");
            }
        } else {
            Log::warning("Could not find vote data for {$pollingStation->district}");
        }
    }


}
