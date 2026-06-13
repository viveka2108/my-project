<?php

namespace App\Http\Controllers;

use App\Models\ShiftMaster;
use App\Models\DomesticSupplier;
use App\Models\InternationalSupplier;
use App\Models\OwnMaterial;
use App\Support\ErpData;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class KilnProcessController extends Controller
{
    public function hourlyIndex(Request $request) { return view('kiln.hourly.index', $this->buildKilnViewData('hourly', $request->query('date'))); }
    public function hourlyCreate(Request $request) { return view('kiln.hourly.add', $this->buildKilnViewData('hourly', $request->query('date'))); }

    public function parametersIndex(Request $request) { return view('kiln.parameters.index', $this->buildKilnViewData('parameters', $request->query('date'))); }
    public function parametersCreate(Request $request) { return view('kiln.parameters.add', $this->buildKilnViewData('parameters', $request->query('date'))); }

    public function moistureIndex(Request $request) { return view('kiln.moisture.index', $this->buildKilnViewData('moisture', $request->query('date'))); }
    public function moistureCreate(Request $request) { return view('kiln.moisture.add', $this->buildKilnViewData('moisture', $request->query('date'))); }

    public function operatorsIndex(Request $request) { return view('kiln.operators.index', $this->buildKilnViewData('operators', $request->query('date'))); }
    public function operatorsCreate(Request $request) { return view('kiln.operators.add', $this->buildKilnViewData('operators', $request->query('date'))); }

    public function feedIndex(Request $request) { return view('kiln.feed.index', $this->buildKilnViewData('feed', $request->query('date'))); }
    public function feedCreate(Request $request) { return view('kiln.feed.add', $this->buildKilnViewData('feed', $request->query('date'))); }

    public function dischargeIndex(Request $request) { return view('kiln.discharge.index', $this->buildKilnViewData('discharge', $request->query('date'))); }
    public function dischargeCreate(Request $request) { return view('kiln.discharge.add', $this->buildKilnViewData('discharge', $request->query('date'))); }

    public function remarksIndex(Request $request) { return view('kiln.remarks.index', $this->buildKilnViewData('remarks', $request->query('date'))); }
    public function remarksCreate(Request $request) { return view('kiln.remarks.add', $this->buildKilnViewData('remarks', $request->query('date'))); }

    public function hourlyEdit(Request $request, $id) { 
        $data = $this->buildKilnViewData('hourly', $request->query('date'));
        $data['isEdit'] = true;
        $data['editData'] = \App\Models\KlHourlyLog::findOrFail($id);
        return view('kiln.hourly.add', $data);
    }
    public function parametersEdit(Request $request, $id) { 
        $data = $this->buildKilnViewData('parameters', $request->query('date'));
        $data['isEdit'] = true;
        $data['editData'] = \App\Models\KlParameter::findOrFail($id);
        return view('kiln.parameters.add', $data);
    }
    public function moistureEdit(Request $request, $id) { 
        $data = $this->buildKilnViewData('moisture', $request->query('date'));
        $data['isEdit'] = true;
        $data['editData'] = \App\Models\KlMoisture::findOrFail($id);
        return view('kiln.moisture.add', $data);
    }
    public function operatorsEdit(Request $request, $id) { 
        $data = $this->buildKilnViewData('operators', $request->query('date'));
        $data['isEdit'] = true;
        $data['editData'] = \App\Models\KlOperator::findOrFail($id);
        return view('kiln.operators.add', $data);
    }
    public function feedEdit(Request $request, $id) { 
        $data = $this->buildKilnViewData('feed', $request->query('date'));
        $data['isEdit'] = true;
        $data['editData'] = \App\Models\KlFeed::findOrFail($id);
        return view('kiln.feed.add', $data);
    }
    public function dischargeEdit(Request $request, $id) { 
        $data = $this->buildKilnViewData('discharge', $request->query('date'));
        $data['isEdit'] = true;
        $data['editData'] = \App\Models\KlDischarge::findOrFail($id);
        return view('kiln.discharge.add', $data);
    }
    public function remarksEdit(Request $request, $id) { 
        $data = $this->buildKilnViewData('remarks', $request->query('date'));
        $data['isEdit'] = true;
        $data['editData'] = \App\Models\KlRemark::findOrFail($id);
        return view('kiln.remarks.add', $data);
    }

    public function view(Request $request)
    {
        $data = $this->buildKilnViewData($request->query('tab', 'hourly'));
        $data['focusId'] = (int) $request->query('focus_id', 0);

        return view('kiln.view', $data);
    }

    public function print(Request $request)
    {
        return view('kiln.print', $this->buildKilnViewData('hourly', $request->query('date')));
    }

    public function tag(int $id)
    {
        ErpData::seedSessionData();

        $batch = collect(session('kiln_discharge_rows', []))
            ->first(fn ($row) => (int) ($row['id'] ?? 0) === $id);

        if (!$batch) {
            return redirect()->route('kiln.index')->with('error', 'Batch tag not found.');
        }

        return view('kiln.tag', ['batch' => $batch]);
    }

    private function rowsFromModel(string $modelClass, string $sessionKey, ?string $filterDate = null, ?string $dateColumn = 'date'): Collection
    {
        $dbRows = collect();
        try {
            $model = new $modelClass();
            if (\Schema::hasTable($model->getTable())) {
                $query = $modelClass::query();
                if ($filterDate && $dateColumn) {
                    $query->whereDate($dateColumn, $filterDate);
                }
                $dbRows = $query->get()->map(fn($row) => $row->toArray());
            }
        } catch (\Throwable $e) {
            // Database error fallback
        }

        if ($dbRows->isNotEmpty()) {
            return $dbRows;
        }

        // Session fallback
        $sessionRows = collect(session($sessionKey, []))->map(fn($row) => (array) $row);
        if ($filterDate && $dateColumn) {
            $sessionRows = $sessionRows->filter(function ($row) use ($filterDate, $dateColumn) {
                $rowDate = $row[$dateColumn] ?? '';
                if ($rowDate === '') {
                    return false;
                }
                try {
                    return \Carbon\Carbon::parse($rowDate)->format('Y-m-d') === $filterDate;
                } catch (\Exception $e) {
                    return $rowDate === $filterDate;
                }
            });
        }

        return $sessionRows;
    }

    private function buildKilnViewData(string $activeTab, ?string $filterDate = null): array
    {
        ErpData::seedSessionData();

        $validTabs = ['hourly', 'parameters', 'moisture', 'operators', 'feed', 'discharge', 'remarks'];
        if (!in_array($activeTab, $validTabs, true)) {
            $activeTab = 'hourly';
        }

        $selectedDate = $filterDate ?: now()->format('Y-m-d');

        // Helper to check if a row's date matches the selected date
        $matchesDate = function ($row) use ($selectedDate) {
            $rowDate = $row['date'] ?? '';
            if ($rowDate === '') {
                return false;
            }

            try {
                return \Carbon\Carbon::parse($rowDate)->format('Y-m-d') === $selectedDate;
            } catch (\Exception $e) {
                return $rowDate === $selectedDate;
            }
        };

        $hourlyRows = $this->rowsFromModel(\App\Models\KlHourlyLog::class, 'kiln_logs', $selectedDate)
            ->sortBy('shift')
            ->sortBy('time')
            ->values();

        $parameterRows = $this->rowsFromModel(\App\Models\KlParameter::class, 'kiln_process_parameter_rows', $selectedDate);
        $moistureRows = $this->rowsFromModel(\App\Models\KlMoisture::class, 'kiln_moisture_rows', $selectedDate);
        $operatorRows = $this->rowsFromModel(\App\Models\KlOperator::class, 'kiln_operator_rows', $selectedDate);
        $feedRows = $this->rowsFromModel(\App\Models\KlFeed::class, 'kiln_feed_rows', $selectedDate);
        $allFeedRows = $this->rowsFromModel(\App\Models\KlFeed::class, 'kiln_feed_rows');

        $labTestRows = collect();
        try {
            if (\Schema::hasTable((new \App\Models\KlLabTest())->getTable())) {
                $labTestRows = \App\Models\KlLabTest::all();
            }
        } catch (\Throwable $e) {}
        if ($labTestRows->isEmpty()) {
            $labTestRows = collect(session('kiln_lab_tests', []));
        }

        $dischargeRows = $this->rowsFromModel(\App\Models\KlDischarge::class, 'kiln_discharge_rows', $selectedDate)
            ->map(function ($row) use ($labTestRows) {
                $rowArr = is_array($row) ? $row : $row->toArray();

                $labTest = collect($labTestRows)->first(function ($lt) use ($rowArr) {
                    return (string)($lt['lot_no'] ?? '') === (string)($rowArr['lot_no'] ?? '') 
                        && (string)($lt['bag_no'] ?? '') === (string)($rowArr['bag_no'] ?? '');
                });

                if ($labTest) {
                    if (isset($labTest['mbd']) && $labTest['mbd'] !== null && $labTest['mbd'] !== '') {
                        $rowArr['mbd'] = $labTest['mbd'];
                    }
                    if (isset($labTest['ctc']) && $labTest['ctc'] !== null && $labTest['ctc'] !== '') {
                        $rowArr['ctc'] = $labTest['ctc'];
                    }
                }

                if (isset($rowArr['mbd']) && $rowArr['mbd'] !== '') {
                    $rowArr['mbd'] = $this->normalizeMbd((float) $rowArr['mbd']);
                }

                return $rowArr;
            })
            ->sortByDesc('id')
            ->values();

        $remarkRows = $this->rowsFromModel(\App\Models\KlRemark::class, 'kiln_day_notes', $selectedDate);

        $shifts = ShiftMaster::orderBy('shift_name', 'asc')->get();
        $shiftOptions = $shifts->isNotEmpty()
            ? $shifts->pluck('shift_name')->values()
            : collect(['A', 'B', 'C']);

        $moistureSummary = $shiftOptions->map(function ($shift) use ($moistureRows) {
            $row = $moistureRows
                ->where('shift', $shift)
                ->sortByDesc('id')
                ->first();

            return [
                'shift' => $shift,
                'sample_label' => $this->sampleLabelForShift((string) $shift),
                'time' => $row['time'] ?? '',
                'h2o' => isset($row['h2o']) && $row['h2o'] !== '' ? (float) $row['h2o'] : null,
            ];
        })->values();

        $moistureValues = $moistureSummary
            ->pluck('h2o')
            ->filter(fn ($value) => $value !== null);

        $moistureAverage = $moistureValues->isNotEmpty()
            ? round($moistureValues->avg(), 2)
            : null;

        $hourlyByShift = $shiftOptions->mapWithKeys(function ($shift) use ($hourlyRows) {
            return [$shift => $hourlyRows->where('shift', $shift)->sortBy('time')->values()];
        });

        $shiftSummary = $shiftOptions->map(function ($shift) use ($hourlyRows, $dischargeRows) {
            $shiftLogs = $hourlyRows->where('shift', $shift);
            $shiftDischarge = $dischargeRows->where('shift', $shift);

            $inputKg = round($shiftLogs->sum(fn ($row) => ((float) ($row['feed_rate_kg'] ?? 0)) * 60), 2);
            $outputKg = round($shiftDischarge->sum(fn ($row) => (float) ($row['weight'] ?? 0)), 2);
            $yieldPct = $inputKg > 0 ? round(($outputKg / $inputKg) * 100, 2) : 0;

            return compact('shift', 'inputKg', 'outputKg', 'yieldPct');
        });

        $dischargeSummary = [
            'weight_total' => round($dischargeRows->sum(fn ($row) => (float) ($row['weight'] ?? 0)), 2),
            'mbd_total' => round($this->sumNumeric($dischargeRows, 'mbd'), 3),
            'ctc_total' => round($this->sumNumeric($dischargeRows, 'ctc'), 2),
        ];

        $rawMaterialLots = $this->rawMaterialLots();

        $dashboard = [
            'hourly_logs' => $hourlyRows->count(),
            'process_rows' => $parameterRows->count(),
            'moisture_rows' => $moistureRows->count(),
            'feed_rows' => $feedRows->count(),
            'discharge_rows' => $dischargeRows->count(),
            'avg_mbd' => $dischargeSummary['mbd_total'],
            'avg_ctc' => $dischargeSummary['ctc_total'],
        ];

        $latestBatch = $dischargeRows->sortByDesc(fn ($row) => ($row['date'] ?? '') . ' ' . ($row['time_out'] ?? $row['time_in'] ?? ''))->first();

        $tabs = [
            'hourly' => 'Hourly',
            'parameters' => 'Parameters',
            'moisture' => 'Moisture',
            'operators' => 'Operators',
            'feed' => 'Feed',
            'discharge' => 'Discharge',
            'remarks' => 'Remarks',
        ];
        $kilns = ['Kiln I', 'Kiln II', 'Kiln V'];
        $canAddDischargeBag = \App\Support\RolePermissionMap::roleCan(session('active_role'), 'kiln-log-add-bag-row', ['full', 'create']);
        $canEnterDischargeQuality = \App\Support\RolePermissionMap::roleCan(session('active_role'), 'kiln-log-mbd-ctc', ['full', 'enter', 'edit']);

        return [
            'tabs' => $tabs,
            'kilns' => $kilns,
            'canAddDischargeBag' => $canAddDischargeBag,
            'canEnterDischargeQuality' => $canEnterDischargeQuality,
            'activeTab' => $activeTab,
            'selectedDate' => $selectedDate,
            'hourlyRows' => $hourlyRows,
            'parameterRows' => $parameterRows,
            'moistureRows' => $moistureRows,
            'moistureSummary' => $moistureSummary,
            'moistureAverage' => $moistureAverage,
            'operatorRows' => $operatorRows,
            'feedRows' => $feedRows,
            'allFeedRows' => $allFeedRows,
            'feedRowsJson' => collect($allFeedRows)->values()->all(),
            'labTestRowsJson' => collect($labTestRows)->values()->all(),
            'dischargeRows' => $dischargeRows,
            'remarkRows' => $remarkRows,
            'hourlyByShift' => $hourlyByShift,
            'shiftSummary' => $shiftSummary,
            'dischargeSummary' => $dischargeSummary,
            'dashboard' => $dashboard,
            'latestBatch' => $latestBatch,
            'shifts' => $shifts,
            'shiftOptions' => $shiftOptions,
            'rawMaterialLots' => $rawMaterialLots,
            'granulationReportsJson' => \App\Models\GranulationLog::orderBy('date', 'desc')->get()->toArray(),
            'today' => now()->format('Y-m-d'),
            'currentTime' => now()->format('H:i'),
        ];
    }

    private function rawMaterialLots(): Collection
    {
        $lots = collect();

        $modelSources = [
            ['source' => 'Own', 'rows' => OwnMaterial::latest()->get()],
            ['source' => 'Domestic', 'rows' => DomesticSupplier::latest()->get()],
            ['source' => 'International', 'rows' => InternationalSupplier::latest()->get()],
        ];

        foreach ($modelSources as $source) {
            foreach ($source['rows'] as $row) {
                $rawBags = $row->bag_weights ?? [];
                $flatBags = [];
                
                if (count($rawBags) > 0 && !isset($rawBags[0]['shift_code'])) {
                    // Legacy flat format
                    foreach ($rawBags as $idx => $b) {
                        if (!empty($b['bag_no']) || (float) ($b['weight'] ?? $b ?? 0) > 0) {
                            $flatBags[] = [
                                'bag_no' => (string) (is_array($b) ? ($b['bag_no'] ?? ($idx + 1)) : ($idx + 1)),
                                'weight' => (float) (is_array($b) ? ($b['weight'] ?? 0) : $b),
                                'moisture_weight' => is_array($b) ? ($b['moisture_weight'] ?? '') : ''
                            ];
                        }
                    }
                } else {
                    // New multi-shift format
                    foreach ($rawBags as $shift) {
                        if (isset($shift['bags']) && is_array($shift['bags'])) {
                            foreach ($shift['bags'] as $b) {
                                if (!empty($b['bag_no']) || (float) ($b['weight'] ?? 0) > 0) {
                                    $flatBags[] = [
                                        'bag_no' => (string) ($b['bag_no'] ?? ''),
                                        'weight' => (float) ($b['weight'] ?? 0),
                                        'moisture_weight' => $b['moisture_weight'] ?? ''
                                    ];
                                }
                            }
                        }
                    }
                }
                
                $bags = collect($flatBags);

                $carryForwardKg = (float) ($row->carry_forward_kg ?? 0);
                if (($row->carry_forward ?? 'no') === 'yes' && $carryForwardKg > 0) {
                    $bags->push([
                        'bag_no' => 'Carry Forward',
                        'weight' => $carryForwardKg,
                    ]);
                }

                $storedAvailable = (float) ($row->available_for_kiln ?? 0);
                $availableForKiln = $storedAvailable > 0
                    ? $storedAvailable
                    : (float) (($row->bag_total_kg ?? 0) ?: ($row->net_weight ?? $row->raw_weight ?? $bags->sum('weight')));

                if ($bags->isEmpty()) {
                    $bags = collect([[
                        'bag_no' => (string) ($row->lot_no ?? ''),
                        'weight' => $availableForKiln,
                    ]]);
                }

                $lots->push([
                    'lot_no' => (string) $row->lot_no,
                    'source' => $source['source'],
                    'date' => optional($row->date)->format('Y-m-d'),
                    'shift' => (string) ($row->shift ?? ''),
                    'supervisor' => (string) ($row->supervisor ?? ''),
                    'bags' => $bags->all(),
                    'total_weight' => $availableForKiln,
                ]);
            }
        }

        foreach (session('grn_entries', []) as $row) {
            $lotNo = (string) ($row['lot_no'] ?? '');
            if ($lotNo === '' || $lots->contains('lot_no', $lotNo)) {
                continue;
            }

            $lots->push([
                'lot_no' => $lotNo,
                'source' => 'Legacy GRN',
                'date' => (string) ($row['date'] ?? ''),
                'shift' => (string) ($row['shift'] ?? ''),
                'bags' => [[
                    'bag_no' => $lotNo,
                    'weight' => (float) ($row['net_weight'] ?? $row['raw_weight'] ?? 0),
                ]],
                'total_weight' => (float) ($row['net_weight'] ?? $row['raw_weight'] ?? 0),
            ]);
        }

        return $lots->sortByDesc('date')->values();
    }

    private function sumNumeric(Collection $rows, string $key): float
    {
        $values = $rows->pluck($key)->filter(fn ($value) => $value !== null && $value !== '');

        return (float) $values->sum(fn ($value) => (float) $value);
    }

    private function normalizeMbd(float $value): float
    {
        return $value > 10 ? round($value / 100, 3) : round($value, 3);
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
