<?php

namespace Tests\Feature;

use App\Models\DestoneGrading;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestoneGradingTest extends TestCase
{
    use RefreshDatabase;

    public function test_destone_report_can_be_stored_in_database()
    {
        $response = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->post(route('destone.report.store'), [
            'date' => '2026-06-01',
            'kiln_id' => 'Kiln I',
            'shift' => 'A',
            'grade' => 'Ex-Kiln',
            'lot_no' => 'GRN-101',
            'bag_rows' => [
                [
                    'bag_no' => '35',
                    'weight' => 450,
                    'input' => 450,
                    'output' => 350,
                    'stones' => 100,
                    'sand' => 200,
                    'dust' => 50,
                ]
            ],
            'remarks' => 'Good',
        ]);

        $response->assertRedirect(route('destone.index', ['tab' => 'report']));

        $this->assertDatabaseHas('destone_gradings', [
            'date' => '2026-06-01 00:00:00',
            'kiln_id' => 'Kiln I',
            'shift' => 'A',
            'grade' => 'Ex-Kiln',
            'lot_no' => 'GRN-101',
            'bag_no' => '35',
            'weight' => 450.0,
            'input' => 450.0,
            'output' => 350.0,
            'stones' => 100.0,
            'sand' => 200.0,
            'dust' => 50.0,
            'remarks' => 'Good',
        ]);
    }

    public function test_destone_report_can_be_deleted_from_database()
    {
        $grading = DestoneGrading::create([
            'date' => '2026-06-01',
            'kiln_id' => 'Kiln I',
            'shift' => 'A',
            'grade' => 'Ex-Kiln',
            'lot_no' => 'GRN-101',
            'bag_no' => '35',
            'weight' => 450.0,
            'input' => 450.0,
            'output' => 350.0,
            'stones' => 100.0,
            'sand' => 200.0,
            'dust' => 50.0,
            'remarks' => 'Good',
        ]);

        $response = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->delete(route('destone.report.destroy', $grading->id));

        $response->assertRedirect(route('destone.index', ['tab' => 'report']));

        $this->assertDatabaseMissing('destone_gradings', [
            'id' => $grading->id,
        ]);
    }
}
