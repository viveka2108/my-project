<?php

namespace App\Http\Controllers;

use App\Models\DomesticSupplier;
use App\Models\InternationalSupplier;
use App\Models\OwnMaterial;
use App\Support\ErpData;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DestoneController extends Controller
{
    public function index(Request $request)
    {
        return view('destone.index', $this->buildDestoneData($request));
    }

    public function view(Request $request)
    {
        $data = $this->buildDestoneData($request);
        $data['focusId'] = (int) $request->query('focus_id', 0);

        return view('destone.view', $data);
    }

    public function register(Request $request)
    {
        ErpData::seedSessionData();

        $allRows = $this->rowsFromModel(\App\Models\DestoneGrading::class, 'destone_logs')->sortByDesc('id')->values();

        // ── Apply filters (same param names as the filter bar) ──
        $reportRows = $allRows;

        if ($request->filled('from')) {
            $reportRows = $reportRows->filter(fn ($r) => ($r['date'] ?? '') >= $request->query('from'));
        }
        if ($request->filled('to')) {
            $reportRows = $reportRows->filter(fn ($r) => ($r['date'] ?? '') <= $request->query('to'));
        }
        if ($request->filled('kiln')) {
            $reportRows = $reportRows->filter(fn ($r) => ($r['kiln_id'] ?? '') === $request->query('kiln'));
        }
        if ($request->filled('shift')) {
            $reportRows = $reportRows->filter(fn ($r) => ($r['shift'] ?? '') === $request->query('shift'));
        }
        if ($request->filled('grade')) {
            $reportRows = $reportRows->filter(fn ($r) => ($r['grade'] ?? '') === $request->query('grade'));
        }

        $reportRows = $reportRows->values();

        $kilns  = ['Kiln I', 'Kiln II'];
        $grades = ['8x10', '6x11', '10x20', '4x8', '12x40', 'Ex-Kiln'];

        return view('destone.register', compact('reportRows', 'kilns', 'grades'));
    }

    public function create()
    {
        $grades = ['8x10', '6x11', '10x20', '4x8', '12x40', 'Ex-Kiln'];
        $today  = now()->format('Y-m-d');
        $lots   = $this->lotOptions();

        return view('destone.add', compact('grades', 'today', 'lots'));
    }

    private function rowsFromModel(string $modelClass, string $sessionKey): Collection
    {
        $dbRows = collect();
        try {
            $model = new $modelClass();
            if (\Schema::hasTable($model->getTable())) {
                $dbRows = $modelClass::query()->get()->map(fn($row) => $row->toArray());
            }
        } catch (\Throwable $e) {
            // Database error fallback
        }

        if ($dbRows->isNotEmpty()) {
            return $dbRows;
        }

        return collect(session($sessionKey, []))->map(fn($row) => (array) $row);
    }

    private function buildDestoneData(Request $request): array
    {
        ErpData::seedSessionData();

        $activeTab = $request->query('tab', 'report');
        $tabs = ['report', 'receipt'];
        if (!in_array($activeTab, $tabs, true)) {
            $activeTab = 'report';
        }

        // ── All rows from DB (with session fallback) ──
        $allReportRows = $this->rowsFromModel(\App\Models\DestoneGrading::class, 'destone_logs')->sortByDesc('id')->values();
        $receiptRows   = collect(session('destone_grade_receipts', []))->sortByDesc('id')->values();
        $grades        = ['8x10', '6x11', '10x20', '4x8', '12x40', 'Ex-Kiln'];

        // ── Apply filters to report rows ──
        $reportRows = $allReportRows;

        if ($request->filled('from')) {
            $reportRows = $reportRows->filter(fn ($r) => ($r['date'] ?? '') >= $request->query('from'));
        }
        if ($request->filled('to')) {
            $reportRows = $reportRows->filter(fn ($r) => ($r['date'] ?? '') <= $request->query('to'));
        }
        if ($request->filled('kiln')) {
            $reportRows = $reportRows->filter(fn ($r) => ($r['kiln_id'] ?? '') === $request->query('kiln'));
        }
        if ($request->filled('shift')) {
            $reportRows = $reportRows->filter(fn ($r) => ($r['shift'] ?? '') === $request->query('shift'));
        }
        if ($request->filled('grade')) {
            $reportRows = $reportRows->filter(fn ($r) => ($r['grade'] ?? '') === $request->query('grade'));
        }

        $reportRows = $reportRows->values();

        // ── Totals (computed from filtered rows) ──
        $totals = [
            'report_count'  => $reportRows->count(),
            'receipt_count' => $receiptRows->count(),
            'total_input'   => round($reportRows->sum('input'),  2),
            'total_output'  => round($reportRows->sum('output'), 2),
            'total_stone'   => round($reportRows->sum('stones'), 2),
            'avg_ctc'       => round($this->average($receiptRows, 'ctc_pct'), 2),
            'avg_ad'        => round($this->average($receiptRows, 'ad_gl'),   2),
        ];

        // ── Kiln breakdown (from filtered rows) ──
        $reportByKiln = collect(['Kiln I', 'Kiln II'])->mapWithKeys(function ($kiln) use ($reportRows) {
            return [$kiln => $reportRows->where('kiln_id', $kiln)->values()];
        });

        return [
            'activeTab'    => $activeTab,
            'reportRows'   => $reportRows,
            'receiptRows'  => $receiptRows,
            'reportByKiln' => $reportByKiln,
            'grades'       => $grades,
            'totals'       => $totals,
            'today'        => now()->format('Y-m-d'),
        ];
    }

    private function average(Collection $rows, string $key): float
    {
        $values = $rows->pluck($key)->filter(fn ($v) => $v !== null && $v !== '');

        return $values->isEmpty() ? 0 : (float) $values->average();
    }

    private function lotOptions(): Collection
    {
        $sources = collect([
            ['label' => 'Own Material', 'rows' => OwnMaterial::query()->orderByDesc('id')->get()],
            ['label' => 'Domestic Supplier', 'rows' => DomesticSupplier::query()->orderByDesc('id')->get()],
            ['label' => 'International Supplier', 'rows' => InternationalSupplier::query()->orderByDesc('id')->get()],
        ]);

        return $sources
            ->flatMap(function ($source) {
                return $source['rows']->map(function ($lot) use ($source) {
                    $bags = collect($lot->bag_weights ?? [])
                        ->filter(fn ($bag) => filled($bag['bag_no'] ?? null))
                        ->map(fn ($bag) => [
                            'bag_no' => (string) ($bag['bag_no'] ?? ''),
                            'weight' => (float) ($bag['weight'] ?? 0),
                        ])
                        ->values();

                    return [
                        'lot_no' => $lot->lot_no,
                        'source' => $source['label'],
                        'bags' => $bags,
                    ];
                });
            })
            ->filter(fn ($lot) => filled($lot['lot_no']) && $lot['bags']->isNotEmpty())
            ->unique('lot_no')
            ->sortByDesc('lot_no')
            ->values();
    }
}
