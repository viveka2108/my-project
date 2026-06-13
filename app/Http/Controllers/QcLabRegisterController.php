<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithQcSession;
use App\Support\ErpData;
use Illuminate\Http\Request;

class QcLabRegisterController extends Controller
{
    use InteractsWithQcSession;

    public function create()
    {
        ErpData::seedSessionData();

        $availableLots = $this->rawMaterialLots();

        return view('qc.lab-add', [
            'availableLots' => $availableLots->all(),
            'today' => now()->format('Y-m-d'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lot_no' => 'required|string|max:50',
            'date' => 'required|date',
            'bag_rows' => 'required|array|min:1',
            'bag_rows.*.bag_number' => 'required|string|max:50',
            'bag_rows.*.sample_time' => 'nullable|string|max:20',
            'bag_rows.*.psd_plus' => 'nullable|numeric|min:0',
            'bag_rows.*.psd_3x10' => 'nullable|numeric|min:0',
            'bag_rows.*.psd_10x20' => 'nullable|numeric|min:0',
            'bag_rows.*.psd_minus_20' => 'nullable|numeric|min:0',
            'bag_rows.*.moisture_pct' => 'required|numeric|min:0',
            'bag_rows.*.mbd' => 'required|numeric|min:0',
            'bag_rows.*.ctc' => 'required|numeric|min:0',
            'bag_rows.*.ash_pct' => 'nullable|numeric|min:0',
            'bag_rows.*.ph' => 'nullable|numeric|min:0',
            'bag_rows.*.iodine_value' => 'nullable|numeric|min:0',
            'bag_rows.*.status' => 'required|string|max:30',
            'chemist_name' => 'required|string|max:100',
            'remarks' => 'nullable|string|max:255',
            'signature' => 'required|string|max:100',
        ]);

        $rows = $this->qcRows('qc_tests');
        
        // Reverse so that the first bag ends up at the very top when prepended in order
        foreach (array_reverse($data['bag_rows']) as $bag) {
            $dbRecord = null;
            try {
                $dbRecord = \App\Models\QcQualityTest::updateOrCreate(
                    [
                        'lot_no' => $data['lot_no'],
                        'bag_number' => $bag['bag_number'],
                    ],
                    [
                        'date' => $data['date'],
                        'chemist_name' => $data['chemist_name'],
                        'remarks' => $data['remarks'],
                        'signature' => $data['signature'],
                        'sample_time' => $bag['sample_time'] ?? null,
                        'psd_plus' => $bag['psd_plus'] ?? null,
                        'psd_3x10' => $bag['psd_3x10'] ?? null,
                        'psd_10x20' => $bag['psd_10x20'] ?? null,
                        'psd_minus_20' => $bag['psd_minus_20'] ?? null,
                        'moisture_pct' => $bag['moisture_pct'] ?? null,
                        'mbd' => $bag['mbd'] ?? null,
                        'ctc' => $bag['ctc'] ?? null,
                        'ash_pct' => $bag['ash_pct'] ?? null,
                        'ph' => $bag['ph'] ?? null,
                        'iodine_value' => $bag['iodine_value'] ?? null,
                        'status' => $bag['status'] ?? 'APPROVED',
                    ]
                );
            } catch (\Exception $e) {
                // Database save failure fallback
            }

            $foundIndex = $rows->search(function ($item) use ($data, $bag) {
                return ($item['lot_no'] ?? '') === $data['lot_no']
                    && ($item['bag_number'] ?? '') === $bag['bag_number'];
            });

            $sessionRow = [
                'id' => $dbRecord ? $dbRecord->id : ($foundIndex !== false ? $rows[$foundIndex]['id'] : $this->qcNextId('qc_tests')),
                'lot_no' => $data['lot_no'],
                'date' => $data['date'],
                'chemist_name' => $data['chemist_name'],
                'remarks' => $data['remarks'],
                'signature' => $data['signature'],
                'bag_number' => $bag['bag_number'],
                'sample_time' => $bag['sample_time'] ?? null,
                'psd_plus' => $bag['psd_plus'] ?? null,
                'psd_3x10' => $bag['psd_3x10'] ?? null,
                'psd_10x20' => $bag['psd_10x20'] ?? null,
                'psd_minus_20' => $bag['psd_minus_20'] ?? null,
                'moisture_pct' => $bag['moisture_pct'] ?? null,
                'mbd' => $bag['mbd'] ?? null,
                'ctc' => $bag['ctc'] ?? null,
                'ash_pct' => $bag['ash_pct'] ?? null,
                'ph' => $bag['ph'] ?? null,
                'iodine_value' => $bag['iodine_value'] ?? null,
                'status' => $bag['status'] ?? 'APPROVED',
            ];

            if ($foundIndex !== false) {
                $rows[$foundIndex] = $sessionRow;
            } else {
                $rows->prepend($sessionRow);
            }
        }
        $this->saveQcRows('qc_tests', $rows);

        return redirect()->route('qc.index', ['tab' => 'lab-register'])->with('success', 'Lab register rows saved.');
    }

    public function destroy(int $id)
    {
        // 1. Try DB Delete
        try {
            $record = \App\Models\QcQualityTest::find($id);
            if ($record) {
                $record->delete();
            }
        } catch (\Exception $e) {
            // DB fail fallback
        }

        // 2. Session Delete
        $this->removeQcRow('qc_tests', $id);

        return redirect()->route('qc.index', ['tab' => 'lab-register'])->with('success', 'Lab register row removed.');
    }
}
