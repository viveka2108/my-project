<?php

namespace App\Http\Controllers;

use App\Models\DispatchOrder;
use App\Models\GrnEntry;
use App\Models\GradeReceipt;
use App\Support\ErpData;
use Illuminate\Http\Request;
use App\Http\Controllers\Concerns\InteractsWithQcSession;
use Illuminate\Support\Facades\Session;

class DispatchController extends Controller
{
    use InteractsWithQcSession;

    public function index(Request $request)
    {
        ErpData::seedSessionData();

        // Active tab: dispatch (default) or grade (grade wise distribution)
        $activeTab = $request->query('tab', 'dispatch');
        if (!in_array($activeTab, ['dispatch', 'grade'])) {
            $activeTab = 'dispatch';
        }

        try {
            $dbOrders = DispatchOrder::orderBy('dispatch_date', 'desc')
                ->orderBy('id', 'desc')
                ->get()
                ->map(fn (DispatchOrder $order) => $order->toArray())
                ->all();
        } catch (\Exception $e) {
            $dbOrders = [];
        }

        $dispatchOrders = !empty($dbOrders) ? $dbOrders : session('dispatch_orders', []);

        $coaRows = [
            ['bag' => 1, 'plus10' => 0.40, 'ten20' => 99.30, 'minus20' => 0.30, 'moisture' => 3.28, 'ad' => 556, 'iodine' => 1018, 'ash' => 2.64, 'ph' => 10.13],
            ['bag' => 2, 'plus10' => 0.10, 'ten20' => 99.50, 'minus20' => 0.40, 'moisture' => 2.93, 'ad' => 554, 'iodine' => 1022, 'ash' => 1.97, 'ph' => 10.08],
            ['bag' => 3, 'plus10' => 0.11, 'ten20' => 99.62, 'minus20' => 0.27, 'moisture' => 2.59, 'ad' => 552, 'iodine' => 1027, 'ash' => 1.54, 'ph' => 10.05],
        ];

        // Grade Wise Distribution Receipt data
        try {
            $dbReceipts = GradeReceipt::orderBy('date', 'desc')->get()->toArray();
        } catch (\Exception $e) {
            $dbReceipts = [];
        }
        $sessionReceipts = Session::get('grade_receipts', []);
        $allReceipts = array_merge($dbReceipts, $sessionReceipts);
        usort($allReceipts, fn($a, $b) => strtotime($b['date']) <=> strtotime($a['date']));
        $receiptRows = $this->withLabRegisterValues(collect($allReceipts))->values();
        
        $today = now()->format('Y-m-d');

        // Build lots with bags for auto-filling the grade form from Raw Materials, prefilling Lab Register values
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
        $dispatchLots = $this->dispatchLotSummaries($receiptRows);
        $lots = $dispatchLots->pluck('lot_no')->values()->all();

        return view('dispatch.index', compact('dispatchOrders', 'lots', 'coaRows', 'activeTab', 'receiptRows', 'today', 'gradeLots', 'dispatchLots'));
    }

    public function create()
    {
        ErpData::seedSessionData();

        try {
            $dbReceipts = GradeReceipt::orderBy('date', 'desc')->get()->toArray();
        } catch (\Exception $e) {
            $dbReceipts = [];
        }
        $sessionReceipts = Session::get('grade_receipts', []);
        $allReceipts = array_merge($dbReceipts, $sessionReceipts);
        usort($allReceipts, fn($a, $b) => strtotime($b['date']) <=> strtotime($a['date']));
        $receiptRows = $this->withLabRegisterValues(collect($allReceipts))->values();

        $dispatchLots = $this->dispatchLotSummaries($receiptRows);
        $lots = $dispatchLots->pluck('lot_no')->values()->all();

        return view('dispatch.add', compact('lots', 'dispatchLots'));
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dispatch_date' => 'required|date',
            'customer_name' => 'required|string',
            'customer_country' => 'required|string',
            'container_number' => 'required|string',
            'quantity_mt' => 'required|numeric|min:0',
            'lot_numbers' => 'required|string',
            'own_material' => 'nullable|boolean',
            'product_grade' => 'nullable|string',
            'bag_count' => 'nullable|numeric|min:0',
            'total_weight_kg' => 'nullable|numeric|min:0',
        ]);

        if ($request->boolean('own_material')) {
            $validated['customer_name'] = 'Austro Carbon Pvt Ltd';
            $validated['customer_country'] = 'India';
        }

        $lotSummary = $this->dispatchLotSummaries()->firstWhere('lot_no', $validated['lot_numbers']);
        if ($lotSummary) {
            $validated['product_grade'] = $lotSummary['grade_display'];
            $validated['bag_count'] = $lotSummary['bag_count'];
            $validated['total_weight_kg'] = $lotSummary['total_weight'];
            $validated['container_number'] = $lotSummary['container_number'] ?: $validated['container_number'];
        }

        $validated['vessel_name'] = '-';

        $validated['coa_reference'] = 'COA-' . strtoupper(str_replace(' ', '', $request->lot_numbers));
        $validated['dispatch_status'] = 'Ready for Loading';

        try {
            DispatchOrder::create($validated);
        } catch (\Exception $e) {
            // Database fallback handled by session storage below.
        }

        $orders = session('dispatch_orders', []);
        $newId = count($orders) > 0 ? max(array_column($orders, 'id')) + 1 : 1;

        array_unshift($orders, [
            'id' => $newId,
            'dispatch_date' => $request->dispatch_date,
            'customer_name' => $validated['customer_name'],
            'customer_country' => $validated['customer_country'],
            'container_number' => $validated['container_number'],
            'vessel_name' => $validated['vessel_name'],
            'quantity_mt' => (double) $request->quantity_mt,
            'product_grade' => $validated['product_grade'] ?? '',
            'lot_numbers' => $request->lot_numbers,
            'bag_count' => (int) ($validated['bag_count'] ?? 0),
            'total_weight_kg' => (double) ($validated['total_weight_kg'] ?? 0),
            'coa_reference' => 'COA-' . strtoupper(str_replace(' ', '', $request->lot_numbers)),
            'dispatch_status' => 'Ready for Loading',
        ]);

        session(['dispatch_orders' => $orders]);

        return redirect()->route('dispatch.index')->with('success', 'Dispatch planning saved for container ' . $validated['container_number'] . '.');
    }

    public function destroy($id)
    {
        try {
            DispatchOrder::destroy($id);
        } catch (\Exception $e) {
            // Keep session cleanup even if DB is unavailable.
        }

        $orders = array_values(array_filter(session('dispatch_orders', []), fn ($order) => $order['id'] != $id));
        session(['dispatch_orders' => $orders]);

        return redirect()->route('dispatch.index')->with('success', 'Dispatch record removed.');
    }

    private function dispatchLotSummaries($receiptRows = null)
    {
        $rawLots = $this->rawMaterialLots();

        $rawSummaries = $rawLots->mapWithKeys(function ($lot) {
            $bags = collect($lot['bags'] ?? [])
                ->filter(fn ($bag) => filled($bag['bag_no'] ?? null))
                ->mapWithKeys(fn ($bag) => [(string) $bag['bag_no'] => (float) ($bag['weight'] ?? 0)]);

            return [$lot['lot_no'] => [
                'lot_no' => $lot['lot_no'],
                'bags' => $bags,
                'total_weight' => (float) ($lot['total_weight'] ?? $bags->sum()),
                'vehicle_no' => (string) ($lot['vehicle_no'] ?? ''),
            ]];
        });

        $gradeRows = collect($receiptRows ?? [])
            ->merge(session('grade_receipts', []))
            ->merge(session('destone_grade_receipts', []))
            ->filter(fn ($row) => filled($row['lot_no'] ?? null));

        $dbDestone = collect();
        try {
            if (\Schema::hasTable((new \App\Models\DestoneGrading())->getTable())) {
                $dbDestone = \App\Models\DestoneGrading::query()->get()->map(fn($row) => $row->toArray());
            }
        } catch (\Throwable $e) {}

        if ($dbDestone->isNotEmpty()) {
            $destoneRows = $dbDestone->filter(fn ($row) => filled($row['lot_no'] ?? null));
        } else {
            $destoneRows = collect(session('destone_logs', []))
                ->filter(fn ($row) => filled($row['lot_no'] ?? null));
        }

        $lotNumbers = $rawSummaries->keys()
            ->merge($gradeRows->pluck('lot_no'))
            ->merge($destoneRows->pluck('lot_no'))
            ->filter()
            ->unique()
            ->values();

        return $lotNumbers->map(function ($lotNo) use ($rawSummaries, $gradeRows, $destoneRows) {
            $raw = $rawSummaries->get($lotNo, [
                'lot_no' => $lotNo,
                'bags' => collect(),
                'total_weight' => 0,
                'vehicle_no' => '',
            ]);

            $lotGradeRows = $gradeRows->where('lot_no', $lotNo)->values();
            $lotDestoneRows = $destoneRows->where('lot_no', $lotNo)->values();
            $sourceRows = $lotGradeRows->isNotEmpty() ? $lotGradeRows : $lotDestoneRows;

            $grades = $sourceRows->pluck('grade')
                ->filter()
                ->map(fn ($grade) => trim((string) $grade))
                ->filter()
                ->unique()
                ->values();

            $bagNos = $sourceRows->pluck('bag_no')
                ->merge(collect($raw['bags'])->keys())
                ->filter()
                ->map(fn ($bagNo) => (string) $bagNo)
                ->unique()
                ->values();

            $destoneWeights = $lotDestoneRows
                ->filter(fn ($row) => filled($row['bag_no'] ?? null))
                ->mapWithKeys(fn ($row) => [(string) $row['bag_no'] => (float) ($row['weight'] ?? 0)]);

            $rawWeights = collect($raw['bags']);
            $totalWeight = $bagNos->sum(function ($bagNo) use ($destoneWeights, $rawWeights) {
                return (float) ($destoneWeights->get($bagNo) ?: $rawWeights->get($bagNo, 0));
            });

            if ($totalWeight <= 0) {
                $totalWeight = (float) ($raw['total_weight'] ?? 0);
            }

            $containerNumber = $this->containerNumberForLot($lotNo) ?: (string) ($raw['vehicle_no'] ?? '');

            return [
                'lot_no' => $lotNo,
                'grades' => $grades->all(),
                'grade_display' => $grades->implode(', '),
                'bag_count' => $bagNos->count(),
                'total_weight' => round($totalWeight, 2),
                'container_number' => $containerNumber,
            ];
        })->sortByDesc('lot_no')->values();
    }

    private function containerNumberForLot(string $lotNo): string
    {
        $row = collect(session('qc_certificates', []))
            ->merge(session('qc_lotwise_certificates', []))
            ->merge(session('dispatch_orders', []))
            ->first(function ($row) use ($lotNo) {
                return str_contains((string) ($row['lot_no'] ?? $row['lot_numbers'] ?? ''), $lotNo)
                    && filled($row['container_number'] ?? null);
            });

        return (string) ($row['container_number'] ?? '');
    }
}
