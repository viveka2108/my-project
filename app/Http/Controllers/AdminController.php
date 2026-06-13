<?php

namespace App\Http\Controllers;

use App\Models\CustomerMaster;
use App\Models\DispatchOrder;
use App\Models\DomesticSupplier;
use App\Models\Employee;
use App\Models\EmployeeMaster;
use App\Models\GranulationLog;
use App\Models\InternationalSupplier;
use App\Models\KlDischarge;
use App\Models\OwnMaterial;
use App\Models\QcQualityTest;
use App\Models\SupplierMaster;
use App\Support\ErpData;
use App\Support\RolePermissionMap;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    public function index()
    {
        $data = ErpData::dashboardData();
        $workflow = ErpData::workflowSteps();
        $activeRole = session('active_role');

        $grns = $this->grnRows($data['grns'] ?? []);
        $kilnLogs = collect($data['kilnLogs'] ?? []);
        $kilnDischarges = $this->rowsFromModel(KlDischarge::class, session('kiln_discharge_rows', []));
        $qcTests = $this->rowsFromModel(QcQualityTest::class, $data['qcTests'] ?? []);
        $coaEntries = collect(session('qc_coa_entries', []));
        $destoneLogs = $this->rowsFromModel(\App\Models\DestoneGrading::class, $data['destoneLogs'] ?? []);
        $granulationLogs = $this->rowsFromModel(GranulationLog::class, $data['granulationLogs'] ?? []);
        $dispatchOrders = $this->rowsFromModel(DispatchOrder::class, $data['dispatchOrders'] ?? []);
        $gradeReceipts = collect(session('destone_grade_receipts', []));
        $inventory = collect($data['inventory'] ?? []);

        $operationalDate = $this->resolveOperationalDate([
            $grns->pluck('date'),
            $kilnLogs->pluck('date'),
            $kilnDischarges->pluck('date'),
            $qcTests->pluck('date'),
            $destoneLogs->pluck('date'),
            $granulationLogs->pluck('date'),
            $dispatchOrders->pluck('dispatch_date'),
        ]);

        $todaySummary = [
            ['label' => 'GRN Lots', 'value' => $grns->count(), 'meta' => 'Total lots received', 'icon' => 'fa-truck-ramp-box', 'tone' => 'green'],
            ['label' => 'Kiln Bags', 'value' => $kilnDischarges->count(), 'meta' => 'Total bags discharged', 'icon' => 'fa-fire-burner', 'tone' => 'amber'],
            ['label' => 'Granulation Kg', 'value' => number_format((float) $granulationLogs->sum(fn($row) => (float) ($row['total_weight_kg'] ?? $row['weight'] ?? 0))), 'meta' => 'Total output weight', 'icon' => 'fa-table-cells-large', 'tone' => 'blue'],
            ['label' => 'QC Completed', 'value' => $qcTests->count(), 'meta' => 'Total tests done', 'icon' => 'fa-flask-vial', 'tone' => 'violet'],
            ['label' => 'Dispatch Orders', 'value' => $dispatchOrders->count(), 'meta' => 'Total orders raised', 'icon' => 'fa-file-export', 'tone' => 'teal'],
        ];

        $moduleCounts = [
            ['label' => 'Raw Materials', 'value' => $grns->count(), 'icon' => 'fa-truck-ramp-box', 'route' => route('grn.index')],
            ['label' => 'Kiln Log', 'value' => $kilnDischarges->count(), 'icon' => 'fa-fire-burner', 'route' => route('kiln.index')],
            ['label' => 'Lab Test', 'value' => $qcTests->count(), 'icon' => 'fa-flask-vial', 'route' => route('qc.index')],
            ['label' => 'Destone', 'value' => $destoneLogs->count(), 'icon' => 'fa-filter-circle-dollar', 'route' => route('destone.index')],
            ['label' => 'Granulation', 'value' => $granulationLogs->count(), 'icon' => 'fa-table-cells-large', 'route' => route('granulation.index')],
            ['label' => 'Dispatch', 'value' => $dispatchOrders->count(), 'icon' => 'fa-file-export', 'route' => route('dispatch.index')],

            ['label' => 'Suppliers', 'value' => $this->safeCount(SupplierMaster::class), 'icon' => 'fa-truck-field', 'route' => route('masters.view', 'supplier')],
            ['label' => 'Employees', 'value' => max($this->safeCount(Employee::class), $this->safeCount(EmployeeMaster::class)), 'icon' => 'fa-id-badge', 'route' => url('employees')],
        ];

        $pendingActions = collect([
            ['label' => 'Pending QC Approval', 'count' => $qcTests->where('status', '!=', 'APPROVED')->count(), 'icon' => 'fa-vial-circle-check', 'route' => route('qc.index')],
            ['label' => 'Pending COA Authorization', 'count' => $coaEntries->filter(fn($row) => strtoupper((string) ($row['coa_status'] ?? 'Pending')) !== 'AUTHORIZED')->count(), 'icon' => 'fa-certificate', 'route' => route('qc.index', ['tab' => 'coa'])],
            ['label' => 'Ready For Loading', 'count' => $dispatchOrders->where('dispatch_status', 'Ready for Loading')->count(), 'icon' => 'fa-truck-loading', 'route' => route('dispatch.index')],
            ['label' => 'Pending Lab Test Entries', 'count' => max(0, $kilnDischarges->count() - $qcTests->count()), 'icon' => 'fa-hourglass-half', 'route' => route('qc.index')],
            ['label' => 'Grade Receipt Review', 'count' => $gradeReceipts->count(), 'icon' => 'fa-box-open', 'route' => route('dispatch.index')],
        ])->filter(fn($item) => $item['count'] > 0)->values()->all();

        $recentActivity = $this->collectRecentActivity([
            ['rows' => $grns, 'date_key' => 'date', 'title' => 'GRN received', 'detail' => fn($row) => ($row['lot_no'] ?? '-') . ' from ' . ($row['supplier'] ?? 'Supplier'), 'route' => route('grn.index')],
            ['rows' => $kilnDischarges, 'date_key' => 'date', 'title' => 'Kiln bag processed', 'detail' => fn($row) => ($row['bag_no'] ?? '-') . ' - ' . ($row['kiln_id'] ?? 'Kiln'), 'route' => route('kiln.index')],
            ['rows' => $destoneLogs, 'date_key' => 'date', 'title' => 'Destone report saved', 'detail' => fn($row) => ($row['bag_number'] ?? '-') . ' output ' . number_format((float) ($row['output'] ?? 0)) . ' kg', 'route' => route('destone.index')],
            ['rows' => $granulationLogs, 'date_key' => 'date', 'title' => 'Granulation saved', 'detail' => fn($row) => ($row['lot_no'] ?? '-') . ' total ' . number_format((float) ($row['total_weight_kg'] ?? $row['weight'] ?? 0)) . ' kg', 'route' => route('granulation.index')],
            ['rows' => $qcTests, 'date_key' => 'date', 'title' => 'QC updated', 'detail' => fn($row) => ($row['lot_no'] ?? '-') . ' status ' . ($row['status'] ?? 'Pending'), 'route' => route('qc.index')],
            ['rows' => $dispatchOrders, 'date_key' => 'dispatch_date', 'title' => 'Dispatch created', 'detail' => fn($row) => ($row['container_number'] ?? '-') . ' for ' . ($row['customer_name'] ?? 'Customer'), 'route' => route('dispatch.index')],
        ]);





        $qcStatus = [
            'approved' => $qcTests->where('status', 'APPROVED')->count(),
            'hold' => $qcTests->where('status', 'RE-ROTATION')->count(),
            'pending' => $qcTests->filter(fn($row) => !in_array(($row['status'] ?? ''), ['APPROVED', 'RE-ROTATION'], true))->count(),
            'coa_pending' => $coaEntries->count(),
        ];



        $quickActions = collect([
            ['label' => 'Add GRN', 'route' => route('grn.index'), 'icon' => 'fa-truck-ramp-box', 'module' => 'raw-materials', 'actions' => ['full', 'create', 'view']],
            ['label' => 'Add Kiln Log', 'route' => route('kiln.index'), 'icon' => 'fa-fire-burner', 'module' => 'kiln-log-add-bag-row', 'actions' => ['full', 'create', 'view']],
            ['label' => 'Add QC Test', 'route' => route('qc.index'), 'icon' => 'fa-flask-vial', 'module' => 'lab-test-enter-values', 'actions' => ['full', 'enter', 'view']],
            ['label' => 'Create COA', 'route' => route('qc.coa.create'), 'icon' => 'fa-certificate', 'module' => 'coa-create-fill', 'actions' => ['full', 'create', 'view']],
            ['label' => 'Add Dispatch', 'route' => route('dispatch.index'), 'icon' => 'fa-file-export', 'module' => 'dispatch', 'actions' => ['full', 'create', 'view']],
            ['label' => 'Add Employee', 'route' => url('employees'), 'icon' => 'fa-user-plus', 'module' => 'employees', 'actions' => ['full', 'create', 'view']],
        ])->filter(fn($item) => RolePermissionMap::roleCan($activeRole, $item['module'], $item['actions']))->values()->all();

        $alerts = collect([
            ['tone' => 'amber', 'text' => $qcStatus['hold'] . ' QC bags are in hold or re-rotation.'],

            ['tone' => 'red', 'text' => max(0, 3 - $this->safeCount(SupplierMaster::class)) . ' supplier master records may still be incomplete.'],

        ])->filter(function ($alert) {
            return !str_starts_with($alert['text'], '0 ');
        })->values()->all();

        $topLots = $grns->sortByDesc('date')->take(6)->map(function ($row) use ($qcTests, $granulationLogs, $dispatchOrders) {
            $lotNo = $row['lot_no'] ?? '-';
            $stage = 'GRN';
            if ($granulationLogs->contains('lot_no', $lotNo)) {
                $stage = 'Granulation';
            } elseif ($qcTests->contains('lot_no', $lotNo)) {
                $stage = 'QC';
            } elseif ($dispatchOrders->contains(fn($order) => str_contains((string) ($order['lot_numbers'] ?? ''), $lotNo))) {
                $stage = 'Dispatch';
            }

            return [
                'lot_no' => $lotNo,
                'supplier' => $row['supplier'] ?? 'Supplier',
                'weight' => (float) ($row['net_weight'] ?? 0),
                'stage' => $stage,
            ];
        })->values()->all();


        $chartProduction = $this->throughputChart($grns, $kilnDischarges, $granulationLogs, $dispatchOrders);
        $chartGranulationTrend = $this->granulationTrendChart($granulationLogs);
        $chartGradeDistribution = $this->gradeDistributionChart($dispatchOrders, $destoneLogs);
        $chartQcMonthly = $this->qcMonthlyChart($qcTests);

        $chartQc = [
            'labels' => ['Approved', 'Hold', 'Pending', 'COA Pending'],
            'values' => [$qcStatus['approved'], $qcStatus['hold'], $qcStatus['pending'], $qcStatus['coa_pending']],
        ];

        $chartInventory = [
            'labels' => $inventory->pluck('grade')->values()->all(),
            'values' => $inventory->pluck('weight')->values()->all(),
        ];

        return view('admin.dashboard', array_merge($data, compact(
            'workflow',
            'operationalDate',
            'todaySummary',
            'moduleCounts',
            'pendingActions',
            'recentActivity',


            'qcStatus',

            'quickActions',
            'alerts',
            'topLots',

            'chartProduction',
            'chartGranulationTrend',
            'chartGradeDistribution',
            'chartQcMonthly',
            'chartQc',
            'chartInventory'
        )));
    }

    private function rowsFromModel(string $modelClass, array $fallback = []): Collection
    {
        try {
            $model = new $modelClass();
            if (!Schema::hasTable($model->getTable())) {
                return collect($fallback);
            }

            $rows = $modelClass::query()->get()->map(fn($row) => $row->toArray());
            return $rows->isNotEmpty() ? $rows : collect($fallback);
        } catch (\Throwable) {
            return collect($fallback);
        }
    }

    private function grnRows(array $fallback): Collection
    {
        $own = $this->rowsFromModel(OwnMaterial::class)->map(fn($row) => $this->normalizeGrnRow($row, 'Own Material'));
        $domestic = $this->rowsFromModel(DomesticSupplier::class)->map(fn($row) => $this->normalizeGrnRow($row, $row['supplier_name'] ?? 'Domestic Supplier'));
        $international = $this->rowsFromModel(InternationalSupplier::class)->map(fn($row) => $this->normalizeGrnRow($row, $row['supplier_name'] ?? 'International Supplier'));
        $rows = $own->merge($domestic)->merge($international)->values();

        return $rows->isNotEmpty() ? $rows : collect($fallback);
    }

    private function normalizeGrnRow(array $row, string $supplier): array
    {
        return array_merge($row, [
            'supplier' => $supplier,
            'net_weight' => (float) ($row['net_weight'] ?? $row['available_for_kiln'] ?? $row['bag_total_kg'] ?? 0),
            'raw_weight' => (float) ($row['raw_weight'] ?? $row['bag_total_kg'] ?? 0),
        ]);
    }

    private function throughputChart(Collection $grns, Collection $kilnDischarges, Collection $granulationLogs, Collection $dispatchOrders): array
    {
        $dates = $this->recentDateLabels([
            $grns->pluck('date'),
            $kilnDischarges->pluck('date'),
            $granulationLogs->pluck('date'),
            $dispatchOrders->pluck('dispatch_date'),
        ], 5);

        return [
            'labels' => $dates->map(fn($date) => Carbon::parse($date)->format('d M'))->values()->all(),
            'raw' => $this->sumByDates($grns, 'date', 'net_weight', $dates),
            'kiln' => $this->sumByDates($kilnDischarges, 'date', 'weight', $dates),
            'granulation' => $this->sumByDates($granulationLogs, 'date', 'total_weight_kg', $dates, 'weight'),
            'dispatch' => $this->sumByDates($dispatchOrders, 'dispatch_date', 'total_weight_kg', $dates),
        ];
    }

    private function granulationTrendChart(Collection $granulationLogs): array
    {
        $dates = $this->recentDateLabels([$granulationLogs->pluck('date')], 10);

        return [
            'labels' => $dates->map(fn($date) => Carbon::parse($date)->format('d M'))->values()->all(),
            'values' => $this->sumByDates($granulationLogs, 'date', 'total_weight_kg', $dates, 'weight'),
        ];
    }

    private function gradeDistributionChart(Collection $dispatchOrders, Collection $destoneLogs): array
    {
        // 1. Get all active grades from the GradeMaster model
        $activeGrades = collect();
        try {
            if (class_exists(\App\Models\GradeMaster::class) && \Schema::hasTable((new \App\Models\GradeMaster())->getTable())) {
                $activeGrades = \App\Models\GradeMaster::where('status', 'Active')
                    ->pluck('grade_value')
                    ->map(fn($val) => trim((string) $val))
                    ->unique();
            }
        } catch (\Throwable) {
            // fallback if table does not exist or database query fails
        }

        // 2. Fetch the actual weights from dispatch orders or destone logs
        $source = $dispatchOrders->isNotEmpty()
            ? $dispatchOrders->groupBy(fn($row) => trim((string) ($row['product_grade'] ?? 'Unknown')))
                ->map(fn($rows) => $rows->sum(fn($row) => (float) ($row['total_weight_kg'] ?? 0)))
            : $destoneLogs->groupBy(fn($row) => trim((string) ($row['grade'] ?? 'Unknown')))
                ->map(fn($rows) => $rows->sum(fn($row) => (float) ($row['output'] ?? 0)));

        $source = $source->filter(fn($value, $label) => $label !== '' && $value > 0);

        // 3. Map all active grades, initializing them to 0 if they don't have records
        $chartData = collect();
        if ($activeGrades->isNotEmpty()) {
            foreach ($activeGrades as $grade) {
                // Find matching key ignoring case
                $matchedKey = $source->keys()->first(fn($k) => strtolower(trim((string)$k)) === strtolower(trim($grade)));
                $value = $matchedKey ? $source->get($matchedKey) : 0;
                $chartData->put($grade, (float) $value);
            }

            // Also add any other grades from source that are not in GradeMaster but have values > 0
            foreach ($source as $key => $value) {
                $keyTrimmed = trim((string)$key);
                if ($value > 0 && !$chartData->has($keyTrimmed) && !$activeGrades->contains(fn($g) => strtolower(trim($g)) === strtolower($keyTrimmed))) {
                    $chartData->put($keyTrimmed, (float) $value);
                }
            }
        } else {
            // Fallback if no active grades are configured in GradeMaster
            $chartData = $source;
            if ($chartData->isEmpty()) {
                $chartData = collect(['Grade A' => 42, 'Grade B' => 31, 'Grade C' => 17, 'Rejects' => 10]);
            }
        }

        return [
            'labels' => $chartData->keys()->values()->all(),
            'values' => $chartData->values()->map(fn($value) => round((float) $value, 2))->all(),
        ];
    }

    private function qcMonthlyChart(Collection $qcTests): array
    {
        $months = $this->recentMonthLabels($qcTests->pluck('date'), 5);

        return [
            'labels' => $months->map(fn($month) => Carbon::createFromFormat('Y-m', $month)->format('M'))->values()->all(),
            'passed' => $this->countQcByMonths($qcTests, $months, ['APPROVED', 'PASSED', 'PASS']),
            'failed' => $this->countQcByMonths($qcTests, $months, ['RE-ROTATION', 'FAILED', 'FAIL']),
            'pending' => $this->countQcPendingByMonths($qcTests, $months),
        ];
    }

    private function recentDateLabels(array $dateCollections, int $limit): Collection
    {
        $dates = collect($dateCollections)
            ->flatten()
            ->filter()
            ->map(fn($date) => $this->dateString($date))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        if ($dates->isEmpty()) {
            return collect(range($limit - 1, 0))->map(fn($days) => Carbon::today()->subDays($days)->toDateString());
        }

        $last = Carbon::parse($dates->last());
        return collect(range($limit - 1, 0))->map(fn($days) => $last->copy()->subDays($days)->toDateString());
    }

    private function recentMonthLabels(Collection $dates, int $limit): Collection
    {
        $last = $dates->filter()->map(fn($date) => $this->dateString($date))->filter()->sort()->last();
        $lastMonth = $last ? Carbon::parse($last)->startOfMonth() : Carbon::today()->startOfMonth();

        return collect(range($limit - 1, 0))->map(fn($months) => $lastMonth->copy()->subMonths($months)->format('Y-m'));
    }

    private function sumByDates(Collection $rows, string $dateKey, string $valueKey, Collection $dates, ?string $fallbackValueKey = null): array
    {
        return $dates->map(function ($date) use ($rows, $dateKey, $valueKey, $fallbackValueKey) {
            return round($rows
                ->filter(fn($row) => $this->dateString($row[$dateKey] ?? null) === $date)
                ->sum(fn($row) => (float) ($row[$valueKey] ?? ($fallbackValueKey ? ($row[$fallbackValueKey] ?? 0) : 0))), 2);
        })->values()->all();
    }

    private function countQcByMonths(Collection $rows, Collection $months, array $statuses): array
    {
        return $months->map(function ($month) use ($rows, $statuses) {
            return $rows->filter(function ($row) use ($month, $statuses) {
                $date = $this->dateString($row['date'] ?? null);
                return $date && Carbon::parse($date)->format('Y-m') === $month
                    && in_array(strtoupper((string) ($row['status'] ?? '')), $statuses, true);
            })->count();
        })->values()->all();
    }

    private function countQcPendingByMonths(Collection $rows, Collection $months): array
    {
        return $months->map(function ($month) use ($rows) {
            return $rows->filter(function ($row) use ($month) {
                $date = $this->dateString($row['date'] ?? null);
                $status = strtoupper((string) ($row['status'] ?? ''));
                return $date && Carbon::parse($date)->format('Y-m') === $month
                    && !in_array($status, ['APPROVED', 'PASSED', 'PASS', 'RE-ROTATION', 'FAILED', 'FAIL'], true);
            })->count();
        })->values()->all();
    }

    private function dateString(mixed $date): ?string
    {
        if (!$date) {
            return null;
        }

        try {
            return Carbon::parse($date)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }

    private function resolveOperationalDate(array $dateCollections): string
    {
        $dates = collect($dateCollections)
            ->flatten()
            ->filter()
            ->map(function ($date) {
                try {
                    return Carbon::parse($date)->toDateString();
                } catch (\Throwable) {
                    return null;
                }
            })
            ->filter()
            ->sort()
            ->values();

        return $dates->last() ?? Carbon::today()->toDateString();
    }

    private function collectRecentActivity(array $sources): array
    {
        return collect($sources)
            ->flatMap(function ($source) {
                $dateKey = $source['date_key'];
                return collect($source['rows'])->map(function ($row) use ($source, $dateKey) {
                    return [
                        'title' => $source['title'],
                        'detail' => $source['detail']($row),
                        'date' => $row[$dateKey] ?? null,
                        'route' => $source['route'],
                    ];
                });
            })
            ->filter(fn($item) => !empty($item['date']))
            ->sortByDesc('date')
            ->take(10)
            ->values()
            ->all();
    }

    private function safeCount(string $modelClass): int
    {
        try {
            $model = new $modelClass();
            $table = $model->getTable();
            if (!Schema::hasTable($table)) {
                return 0;
            }

            return (int) $modelClass::count();
        } catch (\Throwable) {
            return 0;
        }
    }
}
