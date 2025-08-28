<?php

namespace App\Console\Commands;

use App\Services\PDFParserService;
use Illuminate\Console\Command;

class ParsePDFData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ec:parse-pdfs {--test : Run in test mode on a few PDFs} {--year=* : Parse specific election years}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Parse PDF tally sheets and extract voting data into database';

    /**
     * Execute the console command.
     */
    public function handle(PDFParserService $pdfParser)
    {
        $this->info('Starting PDF parsing for voting data extraction...');

        $testMode = $this->option('test');
        $years = $this->option('year');

        if ($testMode) {
            $this->warn('Running in TEST MODE - processing only a few PDFs');
            return $this->testParsing($pdfParser);
        }

        try {
            $this->info('Parsing all downloaded PDF tally sheets...');

            $results = $pdfParser->parseAllPDFs();

            $this->info('PDF parsing completed!');
            $this->table(
                ['Metric', 'Count'],
                [
                    ['Total Processed', $results['total_processed']],
                    ['Successfully Parsed', $results['successful']],
                    ['Failed to Parse', $results['failed']],
                ]
            );

            if (!empty($results['errors'])) {
                $this->error('Errors encountered:');
                foreach ($results['errors'] as $error) {
                    $this->error("- {$error['year']} {$error['district']}: {$error['error']}");
                }
            }

            // Show summary statistics
            $this->showDatabaseStats();

        } catch (\Exception $e) {
            $this->error('PDF parsing failed: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }

    /**
     * Test parsing on a few PDFs
     */
    private function testParsing(PDFParserService $pdfParser): int
    {
        try {
            $this->info('Testing PDF parsing on a few files...');

            // Get a few test files
            $testSheets = \App\Models\TallySheet::where('downloaded', true)
                ->limit(3)
                ->get();

            if ($testSheets->isEmpty()) {
                $this->error('No downloaded PDF files found for testing');
                return 1;
            }

            $successful = 0;
            $failed = 0;

            foreach ($testSheets as $sheet) {
                try {
                    $this->info("Testing: {$sheet->election_year} {$sheet->district_name}");
                    $pdfParser->parsePDF($sheet);
                    $this->info("✓ Successfully parsed {$sheet->district_name}");
                    $successful++;
                } catch (\Exception $e) {
                    $this->error("✗ Failed to parse {$sheet->district_name}: " . $e->getMessage());
                    $failed++;
                }
            }

            $this->info("Test completed: {$successful} successful, {$failed} failed");

            if ($successful > 0) {
                $this->showDatabaseStats();
            }

        } catch (\Exception $e) {
            $this->error('Test parsing failed: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }

    /**
     * Show database statistics after parsing
     */
    private function showDatabaseStats(): void
    {
        $this->info('Database Statistics:');

        $pollingStations = \App\Models\PollingStation::count();
        $candidates = \App\Models\Candidate::count();
        $votingResults = \App\Models\VotingResult::count();

        $this->table(
            ['Table', 'Records'],
            [
                ['Polling Stations', $pollingStations],
                ['Candidates', $candidates],
                ['Voting Results', $votingResults],
            ]
        );

        // Show candidates by year
        $candidates2021 = \App\Models\Candidate::where('election_year', 2021)->count();
        $candidates2016 = \App\Models\Candidate::where('election_year', 2016)->count();

        if ($candidates2021 > 0 || $candidates2016 > 0) {
            $this->info('Candidates by Election:');
            $this->table(
                ['Year', 'Candidates'],
                [
                    ['2021', $candidates2021],
                    ['2016', $candidates2016],
                ]
            );
        }
    }
}
