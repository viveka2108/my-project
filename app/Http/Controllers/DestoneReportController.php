<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithDestoneSession;
use Illuminate\Http\Request;

class DestoneReportController extends Controller
{
    use InteractsWithDestoneSession;

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'kiln_id' => 'required|string|max:50',
            'shift' => 'required|string|max:2',
            'grade' => 'required|string|max:50',
            'lot_no' => 'required|string|max:50',
            'bag_rows' => 'required|array|min:1',
            'bag_rows.*.bag_no' => 'required|string|max:50',
            'bag_rows.*.weight' => 'required|numeric|min:0',
            'bag_rows.*.input' => 'required|numeric|min:0',
            'bag_rows.*.output' => 'required|numeric|min:0',
            'bag_rows.*.stones' => 'required|numeric|min:0',
            'bag_rows.*.sand' => 'required|numeric|min:0',
            'bag_rows.*.dust' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string|max:255',
        ]);

        $rows = $this->destoneRows('destone_logs');
        $nextId = (int) $rows->max('id') + 1;

        foreach (array_reverse($data['bag_rows']) as $bag) {
            $dust = (double) ($bag['dust'] ?? 0);
            $input = (double) $bag['input'];
            $output = (double) $bag['output'];
            $stones = (double) $bag['stones'];
            $sand = (double) $bag['sand'];
            $cleanBagNo = str_replace('/', '', $bag['bag_no']);
            $barcode = 'AC-DS-' . $cleanBagNo . '-' . date('dmy', strtotime($data['date']));

            $rowData = [
                'date' => $data['date'],
                'kiln_id' => $data['kiln_id'],
                'shift' => $data['shift'],
                'grade' => $data['grade'],
                'lot_no' => $data['lot_no'],
                'bag_no' => $bag['bag_no'],
                'weight' => (double) $bag['weight'],
                'input' => $input,
                'stones' => $stones,
                'sand' => $sand,
                'dust' => $dust,
                'output' => $output,
                'remarks' => $data['remarks'] ?? null,
                'barcode' => $barcode,
            ];

            // 1. Try DB Write
            try {
                \App\Models\DestoneGrading::create($rowData);
            } catch (\Exception $e) {
                // Database write failed (or table doesn't exist), fallback gracefully
            }

            // 2. Add to session logs
            $rowData['id'] = $nextId++;
            $rows->prepend($rowData);
        }

        $this->saveDestoneRows('destone_logs', $rows);

        return redirect()->route('destone.index', ['tab' => 'report'])->with('success', 'Destone report rows saved for lot ' . $data['lot_no'] . '.');
    }

    public function destroy(int $id)
    {
        // 1. Try DB Delete
        try {
            $record = \App\Models\DestoneGrading::find($id);
            if ($record) {
                $record->delete();
            }
        } catch (\Exception $e) {
            // DB fail fallback
        }

        // 2. Remove from session
        $this->removeDestoneRow('destone_logs', $id);

        return redirect()->route('destone.index', ['tab' => 'report'])->with('success', 'Destone report row removed.');
    }
}
