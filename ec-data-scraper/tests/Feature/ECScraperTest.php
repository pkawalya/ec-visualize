<?php

namespace Tests\Feature;

use App\Models\TallySheet;
use App\Services\ECScraperService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ECScraperTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the scraper service can be instantiated
     */
    public function test_scraper_service_instantiation(): void
    {
        $scraper = new ECScraperService();
        $this->assertInstanceOf(ECScraperService::class, $scraper);
    }

    /**
     * Test that the home page loads correctly
     */
    public function test_home_page_loads(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertViewIs('tally-sheets.stats');
    }

    /**
     * Test that the tally sheets index page loads
     */
    public function test_tally_sheets_index_loads(): void
    {
        $response = $this->get('/tally-sheets');
        $response->assertStatus(200);
        $response->assertViewIs('tally-sheets.index');
    }

    /**
     * Test TallySheet model creation
     */
    public function test_tally_sheet_model_creation(): void
    {
        $tallySheet = TallySheet::create([
            'district_name' => 'Test District',
            'district_code' => '999',
            'pdf_url' => 'https://example.com/test.pdf',
            'downloaded' => true,
            'local_file_path' => 'test/path.pdf',
            'metadata' => ['test' => 'data']
        ]);

        $this->assertDatabaseHas('tally_sheets', [
            'district_name' => 'Test District',
            'district_code' => '999',
            'downloaded' => true
        ]);

        $this->assertEquals(['test' => 'data'], $tallySheet->metadata);
    }

    /**
     * Test PDF URL generation
     */
    public function test_pdf_url_generation(): void
    {
        $scraper = new ECScraperService();
        $url = $scraper->generatePdfUrl('001', 'KAMPALA');

        $expectedUrl = 'https://www.ec.or.ug/ecresults/2021/PRESIDENT_001_KAMPALA.pdf';
        $this->assertEquals($expectedUrl, $url);
    }
}
