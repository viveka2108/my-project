<?php

namespace App\Http\Controllers;

use App\Models\GradeReceipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Concerns\InteractsWithQcSession;

class GradeReceiptController extends Controller
{
    use InteractsWithQcSession;

    /**
     * Display a listing of the grade receipts.
     */
    public function index()
    {
        try {
            $dbReceipts = GradeReceipt::orderBy('date', 'desc')->get()->toArray();
        } catch (\Exception $e) {
            $dbReceipts = [];
        }
        $sessionReceipts = Session::get('grade_receipts', []);
        $allReceipts = array_merge($dbReceipts, $sessionReceipts);
        usort($allReceipts, fn($a, $b) => strtotime($b['date']) <=> strtotime($a['date']));
        
        $receiptRows = $this->withLabRegisterValues(collect($allReceipts))->values();

        return view('grade.index', compact('receiptRows'));
    }

    private function withLabRegisterValues($receiptRows)
    {
        $labRows = collect(session('qc_tests', []))
            ->sortByDesc('id')
            ->values();

        return $receiptRows->map(function ($row) use ($labRows) {
            $lotNo = (string) ($row['lot_no'] ?? '');
            $bagNo = (string) ($row['bag_no'] ?? '');

            $labRow = $labRows->first(function ($lab) use ($lotNo, $bagNo) {
                return (string) ($lab['lot_no'] ?? '') === $lotNo
                    && (string) ($lab['bag_number'] ?? '') === $bagNo;
            });

            if (!$labRow && $bagNo !== '') {
                $labRow = $labRows->first(fn ($lab) => (string) ($lab['bag_number'] ?? '') === $bagNo);
            }

            if (!$labRow) {
                return $row;
            }

            $row['mc_pct'] = $this->filledValue($row['mc_pct'] ?? null, $labRow['moisture_pct'] ?? null);
            $row['ad_gl'] = $this->filledValue($row['ad_gl'] ?? null, $labRow['mbd'] ?? null);
            $row['ctc_pct'] = $this->filledValue($row['ctc_pct'] ?? null, $labRow['ctc'] ?? null);

            if (empty($row['chemist_name']) && !empty($labRow['chemist_name'])) {
                $row['chemist_name'] = $labRow['chemist_name'];
            }

            return $row;
        });
    }

    private function filledValue($current, $fallback)
    {
        return $current !== null && $current !== '' ? $current : $fallback;
    }

    public function create()
    {
        $labRows = $this->rowsFromModel(\App\Models\QcQualityTest::class, 'qc_tests');
        $gradeLots = $this->rawMaterialLots()->map(function ($lot) use ($labRows) {
            $lotNo = $lot['lot_no'];
            $bags = collect($lot['bags'] ?? [])->map(function ($bag) use ($lotNo, $labRows) {
                $bagNo = (string) ($bag['bag_no'] ?? '');
                $labRow = $labRows->first(function ($lab) use ($lotNo, $bagNo) {
                    return (string) ($lab['lot_no'] ?? '') === $lotNo
                        && (string) ($lab['bag_number'] ?? '') === $bagNo;
                });
                if (!$labRow && $bagNo !== '') {
                    $labRow = $labRows->first(fn ($lab) => (string) ($lab['bag_number'] ?? '') === $bagNo);
                }
                return [
                    'bag_no' => $bagNo,
                    'mc_pct' => $labRow['moisture_pct'] ?? null,
                    'ad_gl' => $labRow['mbd'] ?? null,
                    'ctc_pct' => $labRow['ctc'] ?? null,
                    'ash' => $labRow['ash_pct'] ?? null,
                    'ph' => $labRow['ph'] ?? null,
                    'iv' => $labRow['iodine_value'] ?? null,
                ];
            })->all();
            return [
                'lot_no' => $lotNo,
                'bags' => $bags
            ];
        })->values()->all();

        return view('grade.add', compact('gradeLots'));
    }

    /**
     * Store a new grade receipt.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'kiln_id' => 'required|string',
            'lot_no' => 'required|string',
            'chemist_name' => 'nullable|string',
            'remarks' => 'nullable|string',
            
            'bag_rows' => 'required|array|min:1',
            'bag_rows.*.bag_no' => 'required|string|max:50',
            'bag_rows.*.plus_6' => 'nullable|numeric|min:0',
            'bag_rows.*.size_6x8' => 'nullable|numeric|min:0',
            'bag_rows.*.size_8x10' => 'nullable|numeric|min:0',
            'bag_rows.*.size_10x12' => 'nullable|numeric|min:0',
            'bag_rows.*.size_12x14' => 'nullable|numeric|min:0',
            'bag_rows.*.minus_14' => 'nullable|numeric|min:0',
            'bag_rows.*.minus_12' => 'nullable|numeric|min:0',
            'bag_rows.*.platelet' => 'nullable|numeric|min:0',
            'bag_rows.*.mc_pct' => 'nullable|numeric|min:0',
            'bag_rows.*.ad_gl' => 'nullable|numeric|min:0',
            'bag_rows.*.ctc_pct' => 'nullable|numeric|min:0',
            'bag_rows.*.total_ash' => 'nullable|numeric|min:0',
            'bag_rows.*.sand' => 'nullable|numeric|min:0',
            'bag_rows.*.ash' => 'nullable|numeric|min:0',
            'bag_rows.*.bph' => 'nullable|numeric|min:0',
            'bag_rows.*.ph' => 'nullable|numeric|min:0',
            'bag_rows.*.iv' => 'nullable|numeric|min:0',
        ]);

        $receipts = Session::get('grade_receipts', []);
        $labRows = $this->rowsFromModel(\App\Models\QcQualityTest::class, 'qc_tests')->sortByDesc('id')->values();

        $grade = null;
        try {
            $coa = \App\Models\QcCertificateAnalysis::where('lot_no', $request->input('lot_no'))->first();
            if ($coa) {
                $grade = $coa->mesh_size;
            }
        } catch (\Exception $e) {
            // ignore
        }

        if (!$grade) {
            $coaRows = $this->rowsFromModel(\App\Models\QcCertificateAnalysis::class, 'qc_coa_entries');
            $matchedCoa = $coaRows->firstWhere('lot_no', $request->input('lot_no'));
            if ($matchedCoa) {
                $grade = $matchedCoa['mesh_size'] ?? null;
            }
        }

        if (!$grade) {
            $grade = '10x20'; // default fallback
        }
        
        foreach (array_reverse($request->input('bag_rows')) as $bag) {
            $labRow = $labRows->first(function ($lab) use ($request, $bag) {
                return (string) ($lab['lot_no'] ?? '') === (string) $request->input('lot_no')
                    && (string) ($lab['bag_number'] ?? '') === (string) ($bag['bag_no'] ?? '');
            });

            $data = [
                'date' => $request->input('date'),
                'kiln_id' => $request->input('kiln_id'),
                'lot_no' => $request->input('lot_no'),
                'grade' => $grade,
                'chemist_name' => $request->input('chemist_name'),
                'remarks' => $request->input('remarks'),
                'bag_no' => $bag['bag_no'],
                'plus_6' => $bag['plus_6'] ?? null,
                'size_6x8' => $bag['size_6x8'] ?? null,
                'size_8x10' => $bag['size_8x10'] ?? null,
                'size_10x12' => $bag['size_10x12'] ?? null,
                'size_12x14' => $bag['size_12x14'] ?? null,
                'minus_14' => $bag['minus_14'] ?? null,
                'minus_12' => $bag['minus_12'] ?? null,
                'platelet' => $bag['platelet'] ?? null,
                'total_ash' => (isset($bag['total_ash']) && $bag['total_ash'] !== '') ? $bag['total_ash'] : null,
                'sand' => (isset($bag['sand']) && $bag['sand'] !== '') ? $bag['sand'] : null,
                'ash' => (isset($bag['ash']) && $bag['ash'] !== '') ? $bag['ash'] : ($labRow['ash_pct'] ?? null),
                'bph' => (isset($bag['bph']) && $bag['bph'] !== '') ? $bag['bph'] : null,
                'ph' => (isset($bag['ph']) && $bag['ph'] !== '') ? $bag['ph'] : ($labRow['ph'] ?? null),
                'iv' => (isset($bag['iv']) && $bag['iv'] !== '') ? $bag['iv'] : ($labRow['iodine_value'] ?? null),
                'mc_pct' => (isset($bag['mc_pct']) && $bag['mc_pct'] !== '') ? $bag['mc_pct'] : ($labRow['moisture_pct'] ?? null),
                'ad_gl' => (isset($bag['ad_gl']) && $bag['ad_gl'] !== '') ? $bag['ad_gl'] : ($labRow['mbd'] ?? null),
                'ctc_pct' => (isset($bag['ctc_pct']) && $bag['ctc_pct'] !== '') ? $bag['ctc_pct'] : ($labRow['ctc'] ?? null),
            ];

            try {
                GradeReceipt::create($data);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Failed to store GradeReceipt in database: " . $e->getMessage(), [
                    'exception' => $e,
                    'data' => $data
                ]);
                $newId = count($receipts) > 0 ? max(array_column($receipts, 'id')) + 1 : 1;
                $data['id'] = $newId;
                array_unshift($receipts, $data);
            }
        }
        
        Session::put('grade_receipts', $receipts);

        return redirect()->route('grade.index')->with('success', 'Grade receipts added.');
    }

    /**
     * Remove the specified grade receipt.
     */
    public function destroy($id)
    {
        try {
            GradeReceipt::destroy($id);
        } catch (\Exception $e) {
            // ignore DB errors
        }
        $receipts = array_values(array_filter(Session::get('grade_receipts', []), fn($r) => $r['id'] != $id));
        Session::put('grade_receipts', $receipts);
        return redirect()->route('grade.index')->with('success', 'Grade receipt removed.');
    }
    /**
     * Show a single grade receipt.
     */
    public function show($id)
    {
        try {
            $receipt = GradeReceipt::findOrFail($id);
            $allMatches = GradeReceipt::where('date', $receipt->date)
                                      ->where('lot_no', $receipt->lot_no)
                                      ->orderBy('id', 'asc')
                                      ->get()->toArray();
        } catch (\Exception $e) {
            $receipts = Session::get('grade_receipts', []);
            $receipt = collect($receipts)->first(function($item) use ($id) {
                return $item['id'] == $id;
            });
            
            if ($receipt) {
                $allMatches = collect($receipts)->filter(function($item) use ($receipt) {
                    return $item['date'] == $receipt['date'] && ($item['lot_no'] ?? null) == ($receipt['lot_no'] ?? null);
                })->values()->toArray();
            }
        }

        if (!$receipt) {
            return redirect()->route('grade.index')->with('error', 'Receipt not found.');
        }

        return view('grade.view', ['receipt' => $allMatches]);
    }

    public function edit($id)
    {
        try {
            $receipt = GradeReceipt::findOrFail($id);
            $receipts = GradeReceipt::where('date', $receipt->date)
                                      ->where('lot_no', $receipt->lot_no)
                                      ->orderBy('id', 'asc')
                                      ->get()->toArray();
        } catch (\Exception $e) {
            $sessionReceipts = Session::get('grade_receipts', []);
            $receipt = collect($sessionReceipts)->first(function($item) use ($id) {
                return $item['id'] == $id;
            });
            if ($receipt) {
                $receipts = collect($sessionReceipts)->filter(function($item) use ($receipt) {
                    return $item['date'] == $receipt['date'] && ($item['lot_no'] ?? null) == ($receipt['lot_no'] ?? null);
                })->values()->toArray();
            } else {
                $receipts = [];
            }
        }

        if (!$receipt) {
            return redirect()->route('grade.index')->with('error', 'Receipt not found.');
        }

        return view('grade.add', [
            'receipt' => $receipt,
            'receipts' => $receipts
        ]);
    }

    public function update(Request $request, $id)
    {
        $receiptForDefaults = GradeReceipt::find($id);

        if (!$request->has('bag_rows') && $request->filled('bag_no')) {
            $request->merge([
                'lot_no' => $request->input('lot_no', $receiptForDefaults?->lot_no),
                'bag_rows' => [[
                    'id' => $id,
                    'bag_no' => $request->input('bag_no'),
                    'plus_6' => $request->input('plus_6'),
                    'size_6x8' => $request->input('size_6x8'),
                    'size_8x10' => $request->input('size_8x10'),
                    'size_10x12' => $request->input('size_10x12'),
                    'size_12x14' => $request->input('size_12x14'),
                    'minus_14' => $request->input('minus_14'),
                    'minus_12' => $request->input('minus_12'),
                    'platelet' => $request->input('platelet'),
                    'mc_pct' => $request->input('mc_pct'),
                    'ad_gl' => $request->input('ad_gl'),
                    'ctc_pct' => $request->input('ctc_pct'),
                    'total_ash' => $request->input('total_ash'),
                    'sand' => $request->input('sand'),
                    'ash' => $request->input('ash'),
                    'bph' => $request->input('bph'),
                    'ph' => $request->input('ph'),
                    'iv' => $request->input('iv'),
                ]],
            ]);
        }

        $validated = $request->validate([
            'date' => 'required|date',
            'kiln_id' => 'required|string',
            'lot_no' => 'required|string',
            'chemist_name' => 'nullable|string',
            'remarks' => 'nullable|string',
            
            'bag_rows' => 'required|array|min:1',
            'bag_rows.*.id' => 'nullable|integer',
            'bag_rows.*.bag_no' => 'required|string|max:50',
            'bag_rows.*.plus_6' => 'nullable|numeric|min:0',
            'bag_rows.*.size_6x8' => 'nullable|numeric|min:0',
            'bag_rows.*.size_8x10' => 'nullable|numeric|min:0',
            'bag_rows.*.size_10x12' => 'nullable|numeric|min:0',
            'bag_rows.*.size_12x14' => 'nullable|numeric|min:0',
            'bag_rows.*.minus_14' => 'nullable|numeric|min:0',
            'bag_rows.*.minus_12' => 'nullable|numeric|min:0',
            'bag_rows.*.platelet' => 'nullable|numeric|min:0',
            'bag_rows.*.mc_pct' => 'nullable|numeric|min:0',
            'bag_rows.*.ad_gl' => 'nullable|numeric|min:0',
            'bag_rows.*.ctc_pct' => 'nullable|numeric|min:0',
            'bag_rows.*.total_ash' => 'nullable|numeric|min:0',
            'bag_rows.*.sand' => 'nullable|numeric|min:0',
            'bag_rows.*.ash' => 'nullable|numeric|min:0',
            'bag_rows.*.bph' => 'nullable|numeric|min:0',
            'bag_rows.*.ph' => 'nullable|numeric|min:0',
            'bag_rows.*.iv' => 'nullable|numeric|min:0',
        ]);

        $receipts = Session::get('grade_receipts', []);

        try {
            $receipt = GradeReceipt::findOrFail($id);
            $existingReceipts = GradeReceipt::where('date', $receipt->date)
                                           ->where('lot_no', $receipt->lot_no)
                                           ->get();

            $submittedIds = collect($request->input('bag_rows'))->pluck('id')->filter()->toArray();

            // 1. Delete receipts that were removed
            foreach ($existingReceipts as $existing) {
                if (!in_array($existing->id, $submittedIds)) {
                    $existing->delete();
                }
            }

            $grade = $receipt->grade ?: '10x20';

            // 2. Update or Create submitted bags
            foreach ($request->input('bag_rows') as $bag) {
                $data = [
                    'date' => $request->input('date'),
                    'kiln_id' => $request->input('kiln_id'),
                    'lot_no' => $request->input('lot_no'),
                    'grade' => $grade,
                    'chemist_name' => $request->input('chemist_name'),
                    'remarks' => $request->input('remarks'),
                    'bag_no' => $bag['bag_no'],
                    'plus_6' => (isset($bag['plus_6']) && $bag['plus_6'] !== '') ? $bag['plus_6'] : null,
                    'size_6x8' => (isset($bag['size_6x8']) && $bag['size_6x8'] !== '') ? $bag['size_6x8'] : null,
                    'size_8x10' => (isset($bag['size_8x10']) && $bag['size_8x10'] !== '') ? $bag['size_8x10'] : null,
                    'size_10x12' => (isset($bag['size_10x12']) && $bag['size_10x12'] !== '') ? $bag['size_10x12'] : null,
                    'size_12x14' => (isset($bag['size_12x14']) && $bag['size_12x14'] !== '') ? $bag['size_12x14'] : null,
                    'minus_14' => (isset($bag['minus_14']) && $bag['minus_14'] !== '') ? $bag['minus_14'] : null,
                    'minus_12' => (isset($bag['minus_12']) && $bag['minus_12'] !== '') ? $bag['minus_12'] : null,
                    'platelet' => (isset($bag['platelet']) && $bag['platelet'] !== '') ? $bag['platelet'] : null,
                    'total_ash' => (isset($bag['total_ash']) && $bag['total_ash'] !== '') ? $bag['total_ash'] : null,
                    'sand' => (isset($bag['sand']) && $bag['sand'] !== '') ? $bag['sand'] : null,
                    'ash' => (isset($bag['ash']) && $bag['ash'] !== '') ? $bag['ash'] : null,
                    'bph' => (isset($bag['bph']) && $bag['bph'] !== '') ? $bag['bph'] : null,
                    'ph' => (isset($bag['ph']) && $bag['ph'] !== '') ? $bag['ph'] : null,
                    'iv' => (isset($bag['iv']) && $bag['iv'] !== '') ? $bag['iv'] : null,
                    'mc_pct' => (isset($bag['mc_pct']) && $bag['mc_pct'] !== '') ? $bag['mc_pct'] : null,
                    'ad_gl' => (isset($bag['ad_gl']) && $bag['ad_gl'] !== '') ? $bag['ad_gl'] : null,
                    'ctc_pct' => (isset($bag['ctc_pct']) && $bag['ctc_pct'] !== '') ? $bag['ctc_pct'] : null,
                ];

                if (!empty($bag['id'])) {
                    $rec = GradeReceipt::find($bag['id']);
                    if ($rec) {
                        $rec->update($data);
                    }
                } else {
                    GradeReceipt::create($data);
                }
            }

            // Sync with session
            $allDbReceipts = GradeReceipt::all()->toArray();
            Session::put('grade_receipts', $allDbReceipts);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Failed to update GradeReceipt in database: " . $e->getMessage());

            // Fallback for session
            $targetSessionReceipt = collect($receipts)->first(fn($item) => $item['id'] == $id);
            if ($targetSessionReceipt) {
                // Find all matching session receipts
                $matchingSession = collect($receipts)->filter(fn($item) => 
                    $item['date'] == $targetSessionReceipt['date'] && ($item['lot_no'] ?? null) == ($targetSessionReceipt['lot_no'] ?? null)
                );

                // Remove all matching session receipts
                $matchingIds = $matchingSession->pluck('id')->toArray();
                $receipts = array_values(array_filter($receipts, fn($r) => !in_array($r['id'], $matchingIds)));

                // Add new/updated ones
                foreach ($request->input('bag_rows') as $bag) {
                    $newId = !empty($bag['id']) ? $bag['id'] : (count($receipts) > 0 ? max(array_column($receipts, 'id')) + 1 : 1);
                    $data = [
                        'id' => $newId,
                        'date' => $request->input('date'),
                        'kiln_id' => $request->input('kiln_id'),
                        'lot_no' => $request->input('lot_no'),
                        'grade' => '10x20',
                        'chemist_name' => $request->input('chemist_name'),
                        'remarks' => $request->input('remarks'),
                        'bag_no' => $bag['bag_no'],
                        'plus_6' => $bag['plus_6'] ?? null,
                        'size_6x8' => $bag['size_6x8'] ?? null,
                        'size_8x10' => $bag['size_8x10'] ?? null,
                        'size_10x12' => $bag['size_10x12'] ?? null,
                        'size_12x14' => $bag['size_12x14'] ?? null,
                        'minus_14' => $bag['minus_14'] ?? null,
                        'minus_12' => $bag['minus_12'] ?? null,
                        'platelet' => $bag['platelet'] ?? null,
                        'total_ash' => $bag['total_ash'] ?? null,
                        'sand' => $bag['sand'] ?? null,
                        'ash' => $bag['ash'] ?? null,
                        'bph' => $bag['bph'] ?? null,
                        'ph' => $bag['ph'] ?? null,
                        'iv' => $bag['iv'] ?? null,
                        'mc_pct' => $bag['mc_pct'] ?? null,
                        'ad_gl' => $bag['ad_gl'] ?? null,
                        'ctc_pct' => $bag['ctc_pct'] ?? null,
                    ];
                    $receipts[] = $data;
                }
                Session::put('grade_receipts', $receipts);
            }
        }

        return redirect()->route('grade.index')->with('success', 'Grade receipts updated.');
    }
}
