<?php

namespace Tests\Feature;

use App\Models\GradeReceipt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradeReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_grade_receipt_can_be_stored_in_database_and_session()
    {
        $response = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->post(route('dispatch.grade.store'), [
            'date' => '2026-06-02',
            'kiln_id' => 'Kiln I',
            'lot_no' => 'GRN-101',
            'chemist_name' => 'kannan',
            'remarks' => 'Test remarks',
            'bag_rows' => [
                [
                    'bag_no' => '35',
                    'plus_6' => '0.50',
                    'size_6x8' => '1.20',
                    'size_8x10' => '5.60',
                    'size_10x12' => '85.20',
                    'size_12x14' => '5.40',
                    'minus_14' => '1.10',
                    'minus_12' => '0.50',
                    'platelet' => '0.50',
                    'total_ash' => '2.40',
                    'sand' => '0.10',
                    'ash' => '2.30',
                    'bph' => '10.20',
                    'ph' => '10.00',
                    'iv' => '1020.00',
                    'mc_pct' => '3.50',
                    'ad_gl' => '560',
                    'ctc_pct' => '62.0',
                ]
            ]
        ]);

        $response->assertRedirect(route('dispatch.index', ['tab' => 'grade']));

        // Assert database persistence
        $this->assertDatabaseHas('grade_receipts', [
            'lot_no' => 'GRN-101',
            'kiln_id' => 'Kiln I',
            'bag_no' => '35',
            'plus_6' => 0.50,
            'size_6x8' => 1.20,
            'size_10x12' => 85.20,
            'total_ash' => 2.40,
            'sand' => 0.10,
            'ash' => 2.30,
            'bph' => 10.20,
            'ph' => 10.00,
            'iv' => 1020.00,
            'mc_pct' => 3.50,
            'ad_gl' => 560.00,
        ]);
    }

    public function test_grade_receipt_can_be_deleted_from_database_and_session()
    {
        $receipt = GradeReceipt::create([
            'date' => '2026-06-02',
            'kiln_id' => 'Kiln I',
            'lot_no' => 'GRN-101',
            'grade' => '10x20',
            'bag_no' => '35',
            'plus_6' => 0.50,
            'size_6x8' => 1.20,
            'size_8x10' => 5.60,
            'size_10x12' => 85.20,
            'size_12x14' => 5.40,
            'minus_14' => 1.10,
            'minus_12' => 0.50,
            'platelet' => 0.50,
            'mc_pct' => 3.50,
            'ad_gl' => 560.00,
            'ctc_pct' => 62.00,
            'chemist_name' => 'kannan',
            'remarks' => 'Test remarks',
        ]);

        // Seed session to verify deletion
        session(['grade_receipts' => [
            [
                'id' => $receipt->id,
                'lot_no' => 'GRN-101',
                'bag_no' => '35',
            ]
        ]]);

        $response = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->delete(route('dispatch.grade.destroy', $receipt->id));

        $response->assertRedirect(route('dispatch.index', ['tab' => 'grade']));

        $this->assertDatabaseMissing('grade_receipts', [
            'id' => $receipt->id,
        ]);

        $this->assertEmpty(session('grade_receipts', []));
    }

    public function test_grade_receipt_can_be_updated_in_database_and_session()
    {
        $receipt = GradeReceipt::create([
            'date' => '2026-06-02',
            'kiln_id' => 'Kiln I',
            'lot_no' => 'GRN-101',
            'grade' => '10x20',
            'bag_no' => '35',
            'plus_6' => 0.50,
            'size_6x8' => 1.20,
            'mc_pct' => 3.50,
            'chemist_name' => 'kannan',
            'remarks' => 'Original remarks',
        ]);

        session(['grade_receipts' => [
            [
                'id' => $receipt->id,
                'lot_no' => 'GRN-101',
                'bag_no' => '35',
                'chemist_name' => 'kannan',
            ]
        ]]);

        $response = $this->withSession([
            'logged_in' => true,
            'active_role' => 'Super Admin / MD',
        ])->put(route('dispatch.grade.update', $receipt->id), [
            'date' => '2026-06-02',
            'kiln_id' => 'Kiln II',
            'bag_no' => '36',
            'plus_6' => '0.80',
            'size_6x8' => '1.50',
            'mc_pct' => '4.20',
            'chemist_name' => 'kannan updated',
            'remarks' => 'Updated remarks',
        ]);

        $response->assertRedirect(route('dispatch.index', ['tab' => 'grade']));

        // Assert DB was updated
        $this->assertDatabaseHas('grade_receipts', [
            'id' => $receipt->id,
            'kiln_id' => 'Kiln II',
            'bag_no' => '36',
            'plus_6' => 0.80,
            'size_6x8' => 1.50,
            'mc_pct' => 4.20,
            'chemist_name' => 'kannan updated',
            'remarks' => 'Updated remarks',
        ]);

        // Assert Session was updated
        $updatedSession = session('grade_receipts');
        $this->assertCount(1, $updatedSession);
        $this->assertEquals('36', $updatedSession[0]['bag_no']);
        $this->assertEquals('kannan updated', $updatedSession[0]['chemist_name']);
    }
}

