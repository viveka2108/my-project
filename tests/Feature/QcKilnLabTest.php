<?php

namespace Tests\Feature;

use App\Models\KlLabTest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QcKilnLabTest extends TestCase
{
    use RefreshDatabase;

    public function test_kiln_lab_test_can_be_stored_in_database()
    {
        $response = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->post(route('qc.kiln-lab.store'), [
            'date' => '2026-06-01',
            'shift' => 'Shift A',
            'lot_no' => 'GRN-101',
            'bag_no' => ['35'],
            'mbd' => ['0.505'],
            'ctc' => ['60.50'],
        ]);

        $response->assertRedirect(route('qc.index', ['tab' => 'kiln-lab', 'date' => '2026-06-01']));

        $this->assertDatabaseHas('kl_lab_tests', [
            'date' => '2026-06-01',
            'shift' => 'Shift A',
            'lot_no' => 'GRN-101',
            'bag_no' => '35',
            'mbd' => 0.505,
            'ctc' => 60.50,
        ]);
    }

    public function test_kiln_lab_test_can_be_deleted_from_database()
    {
        $test = KlLabTest::create([
            'date' => '2026-06-01',
            'shift' => 'Shift A',
            'lot_no' => 'GRN-101',
            'bag_no' => '35',
            'mbd' => 0.505,
            'ctc' => 60.50,
        ]);

        $response = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->delete(route('qc.kiln-lab.destroy', $test->id));

        $response->assertRedirect(route('qc.index', ['tab' => 'kiln-lab']));

        $this->assertDatabaseMissing('kl_lab_tests', [
            'id' => $test->id,
        ]);
    }
}
