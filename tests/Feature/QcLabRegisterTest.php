<?php

namespace Tests\Feature;

use App\Models\QcQualityTest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QcLabRegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_lab_register_can_be_stored_in_database()
    {
        $response = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->post(route('qc.lab-register.store'), [
            'lot_no' => 'GRN-101',
            'date' => '2026-06-01',
            'chemist_name' => 'John Doe',
            'remarks' => 'Good quality',
            'signature' => 'J.D.',
            'bag_rows' => [
                [
                    'bag_number' => '42',
                    'sample_time' => '10:00',
                    'moisture_pct' => '1.5',
                    'mbd' => '0.510',
                    'ctc' => '59.5',
                    'status' => 'APPROVED'
                ]
            ]
        ]);

        $response->assertRedirect(route('qc.index', ['tab' => 'lab-register']));

        $this->assertDatabaseHas('qc_quality_tests', [
            'lot_no' => 'GRN-101',
            'date' => '2026-06-01 00:00:00',
            'chemist_name' => 'John Doe',
            'bag_number' => '42',
            'sample_time' => '10:00',
            'moisture_pct' => 1.5,
            'mbd' => 0.510,
            'ctc' => 59.5,
            'status' => 'APPROVED'
        ]);
    }

    public function test_lab_register_can_be_deleted_from_database()
    {
        $test = QcQualityTest::create([
            'lot_no' => 'GRN-101',
            'date' => '2026-06-01',
            'chemist_name' => 'John Doe',
            'bag_number' => '42',
            'sample_time' => '10:00',
            'moisture_pct' => 1.5,
            'mbd' => 0.510,
            'ctc' => 59.5,
            'status' => 'APPROVED',
            'signature' => 'J.D.',
        ]);

        $response = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->delete(route('qc.lab-register.destroy', $test->id));

        $response->assertRedirect(route('qc.index', ['tab' => 'lab-register']));

        $this->assertDatabaseMissing('qc_quality_tests', [
            'id' => $test->id,
        ]);
    }
}
