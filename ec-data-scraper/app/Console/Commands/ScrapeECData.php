<?php

namespace App\Console\Commands;

use App\Services\ECScraperService;
use Illuminate\Console\Command;

class ScrapeECData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ec:scrape {--test : Run in test mode without downloading} {--year=* : Election years to scrape (2016, 2021)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scrape EC Uganda presidential election tally sheets by district (2016 & 2021)';

    /**
     * Execute the console command.
     */
    public function handle(ECScraperService $scraperService)
    {
        $this->info('Starting EC Uganda Presidential Election Tally Sheets Scraper...');

        // Determine which years to scrape
        $requestedYears = $this->option('year');
        $electionYears = empty($requestedYears) ? [2021, 2016] : array_map('intval', $requestedYears);

        // Validate years
        $validYears = [2016, 2021];
        $electionYears = array_intersect($electionYears, $validYears);

        if (empty($electionYears)) {
            $this->error('No valid election years specified. Valid years: 2016, 2021');
            return 1;
        }

        $this->info('Target Elections: ' . implode(', ', $electionYears));
        foreach ($electionYears as $year) {
            $url = $year === 2021
                ? 'https://www.ec.or.ug/2021-presidential-results-tally-sheets-district'
                : 'https://www.ec.or.ug/2016-presidential-results-tally-sheets-district';
            $this->info("- {$year}: {$url}");
        }

        $testMode = $this->option('test');

        if ($testMode) {
            $this->warn('Running in TEST MODE - no files will be downloaded');
            return $this->testScraping($scraperService, $electionYears);
        }

        try {
            $this->info('Scraping districts and downloading tally sheets...');

            $results = $scraperService->processAllDistricts($electionYears);

            $this->info('Scraping completed!');

            // Overall summary
            $this->table(
                ['Metric', 'Count'],
                [
                    ['Total Districts (All Years)', $results['total']],
                    ['Successfully Downloaded', $results['successful']],
                    ['Failed Downloads', $results['failed']],
                ]
            );

            // Per-year breakdown
            if (!empty($results['by_year'])) {
                $this->info('Results by Election Year:');
                $yearData = [];
                foreach ($results['by_year'] as $year => $yearResult) {
                    $yearData[] = [
                        $year,
                        $yearResult['total'],
                        $yearResult['successful'],
                        $yearResult['failed']
                    ];
                }
                $this->table(
                    ['Year', 'Total', 'Downloaded', 'Failed'],
                    $yearData
                );
            }

            if (!empty($results['errors'])) {
                $this->error('Errors encountered:');
                foreach ($results['errors'] as $error) {
                    $this->error("- {$error['year']} {$error['district']}: {$error['error']}");
                }
            }

            $this->info('All tally sheets have been saved to:');
            $this->info('- 2021: storage/app/public/tally_sheets/2021/');
            $this->info('- 2016: storage/app/public/tally_sheets/2016/');

        } catch (\Exception $e) {
            $this->error('Scraping failed: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }

    /**
     * Test the scraping functionality without downloading files
     */
    private function testScraping(ECScraperService $scraperService, array $electionYears): int
    {
        try {
            foreach ($electionYears as $year) {
                $this->info("Testing {$year} district list scraping...");

                $districts = $scraperService->scrapeTallySheetsList($year);

                $this->info("Found " . count($districts) . " districts for {$year}:");

                $tableData = [];
                foreach (array_slice($districts, 0, 5) as $district) {
                    $pdfUrl = $scraperService->generatePdfUrl($district['district_code'], $district['district_name'], $year);
                    $tableData[] = [
                        $year,
                        $district['district_code'],
                        $district['district_name'],
                        $pdfUrl
                    ];
                }

                $this->table(['Year', 'Code', 'District', 'PDF URL'], $tableData);

                if (count($districts) > 5) {
                    $this->info("... and " . (count($districts) - 5) . " more districts for {$year}");
                }

                $this->line(''); // Empty line between years
            }

            $this->info('Test completed successfully for all years!');

        } catch (\Exception $e) {
            $this->error('Test failed: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
