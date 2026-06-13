<?php

namespace Tests\Feature;

use App\Models\QcCertificateAnalysis;
use App\Models\QcLotwiseCertificate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QcLotwiseCertificateTest extends TestCase
{
    use RefreshDatabase;

    public function test_lotwise_certificate_can_be_stored_in_database_and_session()
    {
        $response = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->post(route('qc.lotwise-certificate.store'), [
            'lot_no' => 'LOT-202',
            'analysis_date' => '2026-06-02',
            'container_number' => 'CONT-789',
            'quantity_mt' => '15.5',
            'analysed_by' => 'Jane Doe',
            'authorised_by' => 'Tech Manager',
            'spec_plus_10' => 'Max 5',
            'result_plus_10' => '0.5',
            'spec_10x20' => 'Min 90',
            'result_10x20' => '95.0',
            'spec_minus_20' => 'Max 5',
            'result_minus_20' => '0.4',
            'spec_moisture' => 'Max 5',
            'result_moisture' => '2.5',
            'spec_ad' => 'Min 550',
            'result_ad' => '560',
            'spec_iodine' => 'Min 900',
            'result_iodine' => '980',
            'spec_ash' => 'Max 5',
            'result_ash' => '2.1',
            'spec_ph' => '9-11',
            'result_ph' => '9.8',
        ]);

        $response->assertRedirect(route('qc.index', ['tab' => 'lotwise-certificate']));

        // Assert database persistence
        $this->assertDatabaseHas('qc_lotwise_certificates', [
            'lot_no' => 'LOT-202',
            'container_number' => 'CONT-789',
            'quantity_mt' => '15.5',
            'result_moisture' => 2.5,
            'result_iodine' => 980,
            'result_ph' => 9.8,
        ]);

        // Assert session fallback
        $lotwiseEntries = session('qc_lotwise_certificates', []);
        $this->assertNotEmpty($lotwiseEntries);
        $this->assertEquals('LOT-202', $lotwiseEntries[0]['lot_no']);
        $this->assertEquals('CONT-789', $lotwiseEntries[0]['container_number']);
        $this->assertEquals(980.0, (double) $lotwiseEntries[0]['result_iodine']);
    }

    public function test_lotwise_certificate_can_be_deleted_from_database_and_session()
    {
        $cert = QcLotwiseCertificate::create([
            'lot_no' => 'LOT-202',
            'analysis_date' => '2026-06-02',
            'container_number' => 'CONT-789',
            'quantity_mt' => '15.5',
            'analysed_by' => 'Jane Doe',
            'authorised_by' => 'Tech Manager',
            'spec_plus_10' => 'Max 5',
            'result_plus_10' => 0.5,
            'spec_10x20' => 'Min 90',
            'result_10x20' => 95.0,
            'spec_minus_20' => 'Max 5',
            'result_minus_20' => 0.4,
            'spec_moisture' => 'Max 5',
            'result_moisture' => 2.5,
            'spec_ad' => 'Min 550',
            'result_ad' => 560,
            'spec_iodine' => 'Min 900',
            'result_iodine' => 980,
            'spec_ash' => 'Max 5',
            'result_ash' => 2.1,
            'spec_ph' => '9-11',
            'result_ph' => 9.8,
        ]);

        // Seed session with same item to ensure both are deleted
        session(['qc_lotwise_certificates' => [
            [
                'id' => $cert->id,
                'lot_no' => 'LOT-202',
                'container_number' => 'CONT-789',
            ]
        ]]);

        $response = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->delete(route('qc.lotwise-certificate.destroy', $cert->id));

        $response->assertRedirect(route('qc.index', ['tab' => 'lotwise-certificate']));

        $this->assertDatabaseMissing('qc_lotwise_certificates', [
            'id' => $cert->id,
        ]);

        $this->assertEmpty(session('qc_lotwise_certificates', []));
    }

    public function test_lotwise_certificate_creation_prefills_data_from_coa()
    {
        // 1. Create a COA entry in DB
        $coa = QcCertificateAnalysis::create([
            'lot_no' => 'COA-LOT-123',
            'analysis_date' => '2026-06-02',
            'container_number' => 'CONT-COA',
            'quantity_mt' => '12.5',
            'product_name' => 'GAC',
            'product_description' => 'Test GAC',
            'mesh_size' => '10x20',
            'method' => 'ASTM',
            'analysed_by' => 'Chemist A',
            'authorised_by' => 'Auth B',
            'spec_plus_10' => 'Max 5',
            'result_plus_10' => 0.1,
            'spec_10x20' => 'Min 90',
            'result_10x20' => 99.1,
            'spec_minus_20' => 'Max 5',
            'result_minus_20' => 0.2,
            'spec_moisture' => 'Max 5',
            'result_moisture' => 3.1,
            'spec_ad' => 'Min 550',
            'result_ad' => 552,
            'spec_iodine' => 'Min 900',
            'result_iodine' => 1010,
            'spec_ash' => 'Max 5',
            'result_ash' => 2.2,
            'spec_ph' => '9-11',
            'result_ph' => 10.2,
        ]);

        // 2. Access the lotwise create page
        $response = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->get(route('qc.lotwise-certificate.create'));

        $response->assertStatus(200);

        // Assert that the page receives the coaEntries with the correct values
        $response->assertViewHas('coaEntries');
        $coaEntries = $response->viewData('coaEntries');
        $matched = $coaEntries->firstWhere('lot_no', 'COA-LOT-123');
        $this->assertNotNull($matched);
        $this->assertEquals('CONT-COA', $matched['container_number']);
        $this->assertEquals('12.5', $matched['quantity_mt']);
        $this->assertEquals('Chemist A', $matched['analysed_by']);
        $this->assertEquals(1010.0, (double) $matched['result_iodine']);
    }
}
