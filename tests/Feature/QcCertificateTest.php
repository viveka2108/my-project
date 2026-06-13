<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QcCertificateTest extends TestCase
{
    use RefreshDatabase;

    public function test_coa_certificate_can_be_stored_in_database_and_session()
    {
        $response = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->post(route('qc.coa.store'), [
            'lot_no' => 'GRN-101',
            'analysis_date' => '2026-06-01',
            'container_number' => 'CONT-123',
            'quantity_mt' => '11.0',
            'product_name' => 'GAC',
            'product_description' => 'Coconut shell carbon',
            'mesh_size' => '10x20',
            'method' => 'ASTM',
            'analysed_by' => 'John',
            'authorised_by' => 'MD',
            'spec_plus_10' => 'Max 5',
            'result_plus_10' => '0.2',
            'spec_10x20' => 'Min 90',
            'result_10x20' => '99.4',
            'spec_minus_20' => 'Max 5',
            'result_minus_20' => '0.3',
            'spec_moisture' => 'Max 5',
            'result_moisture' => '3.0',
            'spec_ad' => 'Min 550',
            'result_ad' => '555',
            'spec_iodine' => 'Min 900',
            'result_iodine' => '1020',
            'spec_ash' => 'Max 5',
            'result_ash' => '2.4',
            'spec_ph' => '9-11',
            'result_ph' => '10.0',
            'bag_rows' => [
                [
                    'bag_no' => '35',
                    'gt10_pct' => '0.4',
                    'mesh_10x20_pct' => '99.3',
                    'lt20_pct' => '0.3',
                    'moisture_pct' => '3.2',
                    'ad_gl' => '556',
                    'iodine_mg' => '1018',
                    'ash_pct' => '2.6',
                    'ph' => '10.1',
                ]
            ]
        ]);

        $response->assertRedirect(route('qc.index', ['tab' => 'coa']));

        // Assert database persistence
        $this->assertDatabaseHas('qc_certificate_analyses', [
            'lot_no' => 'GRN-101',
            'container_number' => 'CONT-123',
            'analysis_date' => '2026-06-01 00:00:00',
        ]);

        $this->assertDatabaseHas('qc_certificate_bag_results', [
            'bag_no' => '35',
            'gt10_pct' => 0.4,
            'mesh_10x20_pct' => 99.3,
            'lt20_pct' => 0.3,
            'moisture_pct' => 3.2,
            'ad_gl' => 556,
            'iodine_mg' => 1018,
            'ash_pct' => 2.6,
            'ph' => 10.1,
        ]);

        $coaEntries = session('qc_coa_entries', []);
        $this->assertNotEmpty($coaEntries);
        $this->assertEquals('GRN-101', $coaEntries[0]['lot_no']);
        $this->assertEquals('CONT-123', $coaEntries[0]['container_number']);
        $this->assertCount(1, $coaEntries[0]['bag_results']);
        $this->assertEquals('35', $coaEntries[0]['bag_results'][0]['bag_no']);
    }

    public function test_coa_print_page_and_view_page_loads_successfully()
    {
        $coa = \App\Models\QcCertificateAnalysis::create([
            'lot_no' => 'GRN-101',
            'analysis_date' => '2026-06-01',
            'container_number' => 'CONT-123',
            'quantity_mt' => '11.0',
            'product_name' => 'GAC',
            'product_description' => 'Coconut shell carbon',
            'mesh_size' => '10x20',
            'method' => 'ASTM',
            'analysed_by' => 'John',
            'authorised_by' => 'MD',
            'spec_plus_10' => 'Max 5',
            'result_plus_10' => 0.2,
            'spec_10x20' => 'Min 90',
            'result_10x20' => 99.4,
            'spec_minus_20' => 'Max 5',
            'result_minus_20' => 0.3,
            'spec_moisture' => 'Max 5',
            'result_moisture' => 3.0,
            'spec_ad' => 'Min 550',
            'result_ad' => 555,
            'spec_iodine' => 'Min 900',
            'result_iodine' => 1020,
            'spec_ash' => 'Max 5',
            'result_ash' => 2.4,
            'spec_ph' => '9-11',
            'result_ph' => 10.0,
        ]);

        $responsePrint = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->get(route('qc.print', ['focus_id' => $coa->id]));

        $responsePrint->assertStatus(200);
        $responsePrint->assertViewHas('companyProfile');

        $responseView = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->get(route('qc.view', ['tab' => 'coa', 'focus_id' => $coa->id]));

        $responseView->assertStatus(200);
        $responseView->assertViewHas('companyProfile');
    }
}
