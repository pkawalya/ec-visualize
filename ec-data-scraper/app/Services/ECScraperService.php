<?php

namespace App\Services;

use App\Models\TallySheet;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\DomCrawler\Crawler;

class ECScraperService
{
    private Client $client;
    private string $baseUrl = 'https://www.ec.or.ug';

    private array $elections = [
        2021 => [
            'url' => 'https://www.ec.or.ug/2021-presidential-results-tally-sheets-district',
            'pdf_pattern' => '/ecresults/2021/PRESIDENT_{code}_{district}.pdf',
            'date' => 'January 14, 2021'
        ],
        2016 => [
            'url' => 'https://www.ec.or.ug/2016-presidential-results-tally-sheets-district',
            'pdf_pattern' => '/ecresults/District{code}_TallySheet_PRESIDENT_1.pdf',
            'date' => 'February 18, 2016'
        ]
    ];

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 30,
            'verify' => false, // Disable SSL verification if needed
            'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36'
            ]
        ]);
    }

    /**
     * Scrape the main tally sheets page to get district information
     */
    public function scrapeTallySheetsList(int $electionYear = 2021): array
    {
        if (!isset($this->elections[$electionYear])) {
            throw new \InvalidArgumentException("Election year {$electionYear} not supported");
        }

        if ($electionYear === 2016) {
            // For 2016, use a predefined list since the page structure is different
            return $this->get2016Districts();
        }

        $election = $this->elections[$electionYear];

        try {
            Log::info("Starting to scrape {$electionYear} tally sheets list from: " . $election['url']);

            $response = $this->client->get($election['url']);
            $html = $response->getBody()->getContents();

            $crawler = new Crawler($html);
            $districts = [];

            // Look for table rows containing district information
            $crawler->filter('table tr')->each(function (Crawler $row) use (&$districts, $electionYear) {
                $cells = $row->filter('td');

                if ($cells->count() >= 3) {
                    $districtCode = trim($cells->eq(1)->text());
                    $districtName = trim($cells->eq(2)->text());

                    if (!empty($districtCode) && !empty($districtName) && is_numeric($districtCode)) {
                        $districts[] = [
                            'election_year' => $electionYear,
                            'district_code' => $districtCode,
                            'district_name' => $districtName,
                        ];
                    }
                }
            });

            Log::info("Found " . count($districts) . " districts for {$electionYear}");
            return $districts;

        } catch (RequestException $e) {
            Log::error("Failed to scrape {$electionYear} tally sheets list: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get 2016 districts list (predefined since page structure is different)
     */
    private function get2016Districts(): array
    {
        // Based on the search results and known Uganda districts in 2016
        $districts2016 = [
            ['district_code' => '001', 'district_name' => 'KALANGALA'],
            ['district_code' => '002', 'district_name' => 'KAMPALA'],
            ['district_code' => '003', 'district_name' => 'KIBOGA'],
            ['district_code' => '004', 'district_name' => 'LUWERO'],
            ['district_code' => '005', 'district_name' => 'MASAKA'],
            ['district_code' => '006', 'district_name' => 'MPIGI'],
            ['district_code' => '007', 'district_name' => 'MUBENDE'],
            ['district_code' => '008', 'district_name' => 'MUKONO'],
            ['district_code' => '009', 'district_name' => 'NAKASONGOLA'],
            ['district_code' => '010', 'district_name' => 'RAKAI'],
            ['district_code' => '011', 'district_name' => 'SEMBABULE'],
            ['district_code' => '012', 'district_name' => 'KAYUNGA'],
            ['district_code' => '013', 'district_name' => 'WAKISO'],
            ['district_code' => '014', 'district_name' => 'LYANTONDE'],
            ['district_code' => '015', 'district_name' => 'MITYANA'],
            ['district_code' => '016', 'district_name' => 'NAKASEKE'],
            ['district_code' => '017', 'district_name' => 'BUIKWE'],
            ['district_code' => '018', 'district_name' => 'BUKOMANSIMBI'],
            ['district_code' => '019', 'district_name' => 'BUTAMBALA'],
            ['district_code' => '020', 'district_name' => 'BUVUMA'],
            ['district_code' => '021', 'district_name' => 'GOMBA'],
            ['district_code' => '022', 'district_name' => 'KALUNGU'],
            ['district_code' => '023', 'district_name' => 'KYANKWANZI'],
            ['district_code' => '024', 'district_name' => 'LWENGO'],
            ['district_code' => '025', 'district_name' => 'SSEMBABULE'],
            ['district_code' => '026', 'district_name' => 'BUGIRI'],
            ['district_code' => '027', 'district_name' => 'BUSIA'],
            ['district_code' => '028', 'district_name' => 'IGANGA'],
            ['district_code' => '029', 'district_name' => 'JINJA'],
            ['district_code' => '030', 'district_name' => 'KAMULI'],
            ['district_code' => '031', 'district_name' => 'KAPCHORWA'],
            ['district_code' => '032', 'district_name' => 'KATAKWI'],
            ['district_code' => '033', 'district_name' => 'KUMI'],
            ['district_code' => '034', 'district_name' => 'MANAFWA'],
            ['district_code' => '035', 'district_name' => 'MBALE'],
            ['district_code' => '036', 'district_name' => 'PALLISA'],
            ['district_code' => '037', 'district_name' => 'SIRONKO'],
            ['district_code' => '038', 'district_name' => 'SOROTI'],
            ['district_code' => '039', 'district_name' => 'TORORO'],
            ['district_code' => '040', 'district_name' => 'KABERAMAIDO'],
            ['district_code' => '041', 'district_name' => 'MAYUGE'],
            ['district_code' => '042', 'district_name' => 'NAMUTUMBA'],
            ['district_code' => '043', 'district_name' => 'BUDAKA'],
            ['district_code' => '044', 'district_name' => 'BUKEDEA'],
            ['district_code' => '045', 'district_name' => 'BUKWO'],
            ['district_code' => '046', 'district_name' => 'BUTALEJA'],
            ['district_code' => '047', 'district_name' => 'KALIRO'],
            ['district_code' => '048', 'district_name' => 'KIBUKU'],
            ['district_code' => '049', 'district_name' => 'KWEEN'],
            ['district_code' => '050', 'district_name' => 'LUUKA'],
            ['district_code' => '051', 'district_name' => 'NAMAYINGO'],
            ['district_code' => '052', 'district_name' => 'NGORA'],
            ['district_code' => '053', 'district_name' => 'SERERE'],
            ['district_code' => '054', 'district_name' => 'BUYENDE'],
            ['district_code' => '055', 'district_name' => 'KALAKI'],
            ['district_code' => '056', 'district_name' => 'KIBOGA'],
            ['district_code' => '057', 'district_name' => 'BUNDIBUGYO'],
            ['district_code' => '058', 'district_name' => 'BUSHENYI'],
            ['district_code' => '059', 'district_name' => 'HOIMA'],
            ['district_code' => '060', 'district_name' => 'IBANDA'],
            ['district_code' => '061', 'district_name' => 'ISINGIRO'],
            ['district_code' => '062', 'district_name' => 'KABALE'],
            ['district_code' => '063', 'district_name' => 'KABAROLE'],
            ['district_code' => '064', 'district_name' => 'KAMWENGE'],
            ['district_code' => '065', 'district_name' => 'KANUNGU'],
            ['district_code' => '066', 'district_name' => 'KASESE'],
            ['district_code' => '067', 'district_name' => 'KIBAALE'],
            ['district_code' => '068', 'district_name' => 'KIRUHURA'],
            ['district_code' => '069', 'district_name' => 'KISORO'],
            ['district_code' => '070', 'district_name' => 'KYENJOJO'],
            ['district_code' => '071', 'district_name' => 'MASINDI'],
            ['district_code' => '072', 'district_name' => 'MBARARA'],
            ['district_code' => '073', 'district_name' => 'NTUNGAMO'],
            ['district_code' => '074', 'district_name' => 'RUKUNGIRI'],
            ['district_code' => '075', 'district_name' => 'KAMWENGE'],
            ['district_code' => '076', 'district_name' => 'KYEGEGWA'],
            ['district_code' => '077', 'district_name' => 'MITOOMA'],
            ['district_code' => '078', 'district_name' => 'NTOROKO'],
            ['district_code' => '079', 'district_name' => 'RUBIRIZI'],
            ['district_code' => '080', 'district_name' => 'SHEEMA'],
            ['district_code' => '081', 'district_name' => 'BUHWEJU'],
            ['district_code' => '082', 'district_name' => 'BUNYANGABU'],
            ['district_code' => '083', 'district_name' => 'APAC'],
            ['district_code' => '084', 'district_name' => 'ARUA'],
            ['district_code' => '085', 'district_name' => 'GULU'],
            ['district_code' => '086', 'district_name' => 'KITGUM'],
            ['district_code' => '087', 'district_name' => 'KOTIDO'],
            ['district_code' => '088', 'district_name' => 'LIRA'],
            ['district_code' => '089', 'district_name' => 'MOROTO'],
            ['district_code' => '090', 'district_name' => 'MOYO'],
            ['district_code' => '091', 'district_name' => 'NAKAPIRIPIRIT'],
            ['district_code' => '092', 'district_name' => 'NEBBI'],
            ['district_code' => '093', 'district_name' => 'PADER'],
            ['district_code' => '094', 'district_name' => 'YUMBE'],
            ['district_code' => '095', 'district_name' => 'ADJUMANI'],
            ['district_code' => '096', 'district_name' => 'DOKOLO'],
            ['district_code' => '097', 'district_name' => 'AMOLATAR'],
            ['district_code' => '098', 'district_name' => 'AMURIA'],
            ['district_code' => '099', 'district_name' => 'AMURU'],
            ['district_code' => '100', 'district_name' => 'KOBOKO'],
            ['district_code' => '101', 'district_name' => 'ABIM'],
            ['district_code' => '102', 'district_name' => 'AMUDAT'],
            ['district_code' => '103', 'district_name' => 'KAABONG'],
            ['district_code' => '104', 'district_name' => 'MARACHA'],
            ['district_code' => '105', 'district_name' => 'OYAM'],
            ['district_code' => '106', 'district_name' => 'AGAGO'],
            ['district_code' => '107', 'district_name' => 'ALEBTONG'],
            ['district_code' => '108', 'district_name' => 'OTUKE'],
            ['district_code' => '109', 'district_name' => 'LAMWO'],
            ['district_code' => '110', 'district_name' => 'ZOMBO'],
        ];

        // Add election year to each district
        return array_map(function($district) {
            $district['election_year'] = 2016;
            return $district;
        }, $districts2016);
    }

    /**
     * Generate PDF URL for a district based on the election year pattern
     */
    public function generatePdfUrl(string $districtCode, string $districtName, int $electionYear = 2021): string
    {
        if (!isset($this->elections[$electionYear])) {
            throw new \InvalidArgumentException("Election year {$electionYear} not supported");
        }

        $election = $this->elections[$electionYear];
        $pattern = $election['pdf_pattern'];

        if ($electionYear === 2021) {
            // 2021 pattern: /ecresults/2021/PRESIDENT_{code}_{district}.pdf
            $formattedCode = str_pad($districtCode, 3, '0', STR_PAD_LEFT);
            $formattedName = strtoupper(str_replace(' ', '', $districtName));
            $url = str_replace(['{code}', '{district}'], [$formattedCode, $formattedName], $pattern);
        } else {
            // 2016 pattern: /ecresults/District{code}_TallySheet_PRESIDENT_1.pdf
            $formattedCode = str_pad($districtCode, 3, '0', STR_PAD_LEFT);
            $url = str_replace('{code}', $formattedCode, $pattern);
        }

        return $this->baseUrl . $url;
    }

    /**
     * Download a PDF file and save it locally
     */
    public function downloadPdf(string $url, string $filename, string $directory = 'tally_sheets'): bool
    {
        try {
            Log::info("Downloading PDF: {$url}");

            $response = $this->client->get($url);
            $content = $response->getBody()->getContents();

            // Create downloads directory if it doesn't exist
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory, 0755, true);
            }

            $filePath = $directory . '/' . $filename;
            Storage::disk('public')->put($filePath, $content);

            Log::info("Successfully downloaded: {$filename} to {$directory}");
            return true;

        } catch (RequestException $e) {
            Log::error("Failed to download PDF {$url}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Process all districts for specific election years
     */
    public function processAllDistricts(array $electionYears = [2021]): array
    {
        $results = [
            'total' => 0,
            'successful' => 0,
            'failed' => 0,
            'errors' => [],
            'by_year' => []
        ];

        foreach ($electionYears as $year) {
            try {
                Log::info("Processing {$year} election data...");
                $districts = $this->scrapeTallySheetsList($year);
                $yearResults = [
                    'year' => $year,
                    'total' => count($districts),
                    'successful' => 0,
                    'failed' => 0,
                    'errors' => []
                ];

                foreach ($districts as $district) {
                    try {
                        $this->processDistrict($district, $year);
                        $yearResults['successful']++;
                        $results['successful']++;
                    } catch (\Exception $e) {
                        $yearResults['failed']++;
                        $results['failed']++;
                        $error = [
                            'year' => $year,
                            'district' => $district['district_name'],
                            'error' => $e->getMessage()
                        ];
                        $yearResults['errors'][] = $error;
                        $results['errors'][] = $error;
                        Log::error("Failed to process {$year} district {$district['district_name']}: " . $e->getMessage());
                    }
                }

                $results['total'] += $yearResults['total'];
                $results['by_year'][$year] = $yearResults;
                Log::info("Completed {$year}: {$yearResults['successful']}/{$yearResults['total']} successful");

            } catch (\Exception $e) {
                Log::error("Failed to process {$year} districts: " . $e->getMessage());
                $results['errors'][] = [
                    'year' => $year,
                    'district' => 'ALL',
                    'error' => $e->getMessage()
                ];
            }
        }

        return $results;
    }

    /**
     * Process a single district
     */
    private function processDistrict(array $district, int $electionYear = 2021): void
    {
        $pdfUrl = $this->generatePdfUrl($district['district_code'], $district['district_name'], $electionYear);

        if ($electionYear === 2021) {
            $filename = "PRESIDENT_{$district['district_code']}_{$district['district_name']}.pdf";
            $directory = "tally_sheets/2021";
        } else {
            $filename = "District{$district['district_code']}_TallySheet_PRESIDENT_1.pdf";
            $directory = "tally_sheets/2016";
        }

        // Check if already exists in database
        $existingTallySheet = TallySheet::where([
            'district_code' => $district['district_code'],
            'election_year' => $electionYear
        ])->first();

        if ($existingTallySheet && $existingTallySheet->downloaded) {
            Log::info("Tally sheet for {$electionYear} {$district['district_name']} already downloaded, skipping");
            return;
        }

        // Download the PDF
        $downloaded = $this->downloadPdf($pdfUrl, $filename, $directory);

        // Save or update in database
        TallySheet::updateOrCreate(
            [
                'district_code' => $district['district_code'],
                'election_year' => $electionYear
            ],
            [
                'election_year' => $electionYear,
                'election_type' => 'PRESIDENTIAL',
                'district_name' => $district['district_name'],
                'pdf_url' => $pdfUrl,
                'local_file_path' => $downloaded ? "{$directory}/{$filename}" : null,
                'downloaded' => $downloaded,
                'metadata' => [
                    'scraped_at' => now()->toISOString(),
                    'filename' => $filename,
                    'election_date' => $this->elections[$electionYear]['date']
                ]
            ]
        );
    }
}
