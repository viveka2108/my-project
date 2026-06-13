<?php

namespace App\Http\Controllers;

use App\Models\KlMoisture;
use Illuminate\Http\Request;

class KilnFeedMoistureController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'shift' => 'required|string|max:50',
            'sample_label' => 'nullable|string|max:20',
            'time' => 'required',
            'h2o' => 'nullable|numeric',
            'lot_no' => 'nullable|string',
            'bags' => 'nullable|array',
        ]);

        $data['sample_label'] = $data['sample_label'] ?: $this->sampleLabelForShift($data['shift']);

        KlMoisture::updateOrCreate(
            ['date' => $data['date'], 'shift' => $data['shift']],
            \Illuminate\Support\Arr::except($data, ['lot_no', 'bags'])
        );

        $this->updateGranulationBags($request->input('lot_no'), $request->input('bags'));

        return redirect()->route('kiln.index', ['tab' => 'moisture', 'date' => $data['date'] ?? $request->query('date')])->with('success', 'Feed moisture saved.');
    }

    public function update(Request $request, int $id)
    {
        $moisture = KlMoisture::findOrFail($id);
        $data = $request->validate([
            'date' => 'required|date',
            'shift' => 'required|string|max:50',
            'sample_label' => 'nullable|string|max:20',
            'time' => 'required',
            'h2o' => 'nullable|numeric',
            'lot_no' => 'nullable|string',
            'bags' => 'nullable|array',
        ]);

        $data['sample_label'] = $data['sample_label'] ?: $this->sampleLabelForShift($data['shift']);

        $moisture->update(\Illuminate\Support\Arr::except($data, ['lot_no', 'bags']));

        $this->updateGranulationBags($request->input('lot_no'), $request->input('bags'));

        return redirect()->route('kiln.index', ['tab' => 'moisture', 'date' => $data['date'] ?? $request->query('date')])->with('success', 'Feed moisture updated.');
    }

    private function updateGranulationBags($lotNo, $bagsData)
    {
        if (!$lotNo || empty($bagsData)) return;

        // 1. Update GranulationLog if it exists
        $report = \App\Models\GranulationLog::where('lot_no', $lotNo)->first();
        if ($report) {
            $existingBags = is_array($report->bags_data) ? $report->bags_data : json_decode($report->bags_data, true) ?? [];
            foreach ($existingBags as &$bag) {
                foreach ($bagsData as $inputBag) {
                    if (isset($bag['bag_no']) && isset($inputBag['bag_no']) && (string)$bag['bag_no'] === (string)$inputBag['bag_no']) {
                        if (isset($inputBag['moisture_weight']) && $inputBag['moisture_weight'] !== '') {
                            $bag['moisture_weight'] = (float) $inputBag['moisture_weight'];
                        } else {
                            unset($bag['moisture_weight']);
                        }
                    }
                }
            }
            $report->update(['bags_data' => $existingBags]);
        }

        // 2. Update Raw Material bags (OwnMaterial, InternationalSupplier, DomesticSupplier)
        $rmModels = [
            \App\Models\OwnMaterial::class,
            \App\Models\InternationalSupplier::class,
            \App\Models\DomesticSupplier::class
        ];

        foreach ($rmModels as $modelClass) {
            if (class_exists($modelClass)) {
                $rm = $modelClass::where('lot_no', $lotNo)->first();
                if ($rm && isset($rm->bag_weights)) {
                    $existingShifts = is_array($rm->bag_weights) ? $rm->bag_weights : json_decode($rm->bag_weights, true) ?? [];
                    $isLegacy = count($existingShifts) > 0 && !isset($existingShifts[0]['shift_code']);
                    
                    if ($isLegacy) {
                        // Legacy flat array of bags
                        foreach ($existingShifts as $idx => &$bag) {
                            $bagNo = is_array($bag) ? ($bag['bag_no'] ?? ($idx + 1)) : ($idx + 1);
                            foreach ($bagsData as $inputBag) {
                                if (isset($inputBag['bag_no']) && (string)$bagNo === (string)$inputBag['bag_no']) {
                                    if (!is_array($bag)) {
                                        $bag = ['weight' => $bag, 'bag_no' => $bagNo];
                                    }
                                    if (isset($inputBag['moisture_weight']) && $inputBag['moisture_weight'] !== '') {
                                        $bag['moisture_weight'] = (float) $inputBag['moisture_weight'];
                                    } else {
                                        unset($bag['moisture_weight']);
                                    }
                                }
                            }
                        }
                    } else {
                        // New multi-shift array format
                        foreach ($existingShifts as &$shift) {
                            if (isset($shift['bags']) && is_array($shift['bags'])) {
                                foreach ($shift['bags'] as &$bag) {
                                    foreach ($bagsData as $inputBag) {
                                        if (isset($bag['bag_no']) && isset($inputBag['bag_no']) && (string)$bag['bag_no'] === (string)$inputBag['bag_no']) {
                                            if (isset($inputBag['moisture_weight']) && $inputBag['moisture_weight'] !== '') {
                                                $bag['moisture_weight'] = (float) $inputBag['moisture_weight'];
                                            } else {
                                                unset($bag['moisture_weight']);
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                    
                    $rm->update(['bag_weights' => $existingShifts]);
                }
            }
        }
    }

    public function destroy(Request $request, int $id)
    {
        $moisture = KlMoisture::findOrFail($id);
        $moisture->delete();

        return redirect()->route('kiln.index', ['tab' => 'moisture', 'date' => $request->query('date')])->with('success', 'Feed moisture row removed.');
    }

    private function sampleLabelForShift(string $shift): string
    {
        $code = strtoupper(trim($shift));
        if (preg_match('/\b([ABC])\b/', $code, $matches)) {
            $code = $matches[1];
        }

        return match ($code) {
            'A' => 'I',
            'B' => 'II',
            'C' => 'III',
            default => strtoupper(trim($shift)),
        };
    }
}
