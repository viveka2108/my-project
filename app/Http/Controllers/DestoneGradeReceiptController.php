<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithDestoneSession;
use Illuminate\Http\Request;

class DestoneGradeReceiptController extends Controller
{
    use InteractsWithDestoneSession;

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'kiln_id' => 'required|string|max:50',
            'lot_no' => 'required|string|max:50',
            'chemist_name' => 'nullable|string|max:100',
            'remarks' => 'nullable|string|max:255',
            'bag_rows' => 'required|array|min:1',
            'bag_rows.*.bag_no' => 'required|string|max:50',
            'bag_rows.*.grade' => 'required|string|max:50',
            'bag_rows.*.plus_6' => 'nullable|numeric|min:0',
            'bag_rows.*.size_6x8' => 'nullable|numeric|min:0',
            'bag_rows.*.size_8x10' => 'nullable|numeric|min:0',
            'bag_rows.*.size_10x12' => 'nullable|numeric|min:0',
            'bag_rows.*.size_12x14' => 'nullable|numeric|min:0',
            'bag_rows.*.minus_14' => 'nullable|numeric|min:0',
            'bag_rows.*.minus_12' => 'nullable|numeric|min:0',
            'bag_rows.*.platelet' => 'nullable|numeric|min:0',
            'bag_rows.*.total_ash' => 'nullable|numeric|min:0',
            'bag_rows.*.sand' => 'nullable|numeric|min:0',
            'bag_rows.*.ash' => 'nullable|numeric|min:0',
            'bag_rows.*.bph' => 'nullable|numeric|min:0',
            'bag_rows.*.ph' => 'nullable|numeric|min:0',
            'bag_rows.*.mc_pct' => 'nullable|numeric|min:0',
            'bag_rows.*.ad_gl' => 'nullable|numeric|min:0',
            'bag_rows.*.ctc_pct' => 'nullable|numeric|min:0',
        ]);

        $rows = $this->destoneRows('destone_grade_receipts');
        
        foreach (array_reverse($data['bag_rows']) as $bag) {
            foreach ([
                'plus_6', 'size_6x8', 'size_8x10', 'size_10x12', 'size_12x14', 'minus_14', 'minus_12',
                'platelet', 'total_ash', 'sand', 'ash', 'bph', 'ph', 'mc_pct', 'ad_gl', 'ctc_pct'
            ] as $field) {
                $bag[$field] = (double) ($bag[$field] ?? 0);
            }
            
            $row = array_merge([
                'id' => $this->destoneNextId('destone_grade_receipts'),
                'date' => $data['date'],
                'kiln_id' => $data['kiln_id'],
                'lot_no' => $data['lot_no'],
                'chemist_name' => $data['chemist_name'] ?? '',
                'remarks' => $data['remarks'] ?? '',
            ], $bag);
            
            $rows->prepend($row);
            $this->saveDestoneRows('destone_grade_receipts', $rows);
        }

        return redirect()->route('dispatch.index', ['tab' => 'receipt'])->with('success', 'Grade wise distribution receipt row saved.');
    }

    public function destroy(int $id)
    {
        $this->removeDestoneRow('destone_grade_receipts', $id);

        return redirect()->route('dispatch.index', ['tab' => 'receipt'])->with('success', 'Grade wise receipt row removed.');
    }
}
