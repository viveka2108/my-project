<?php

namespace App\Http\Controllers\Concerns;

use App\Models\DomesticSupplier;
use App\Models\GrnEntry;
use App\Models\InternationalSupplier;
use App\Models\OwnMaterial;
use App\Support\ErpData;
use Illuminate\Support\Collection;
use Throwable;

trait InteractsWithQcSession
{
    protected function qcRows(string $sessionKey): Collection
    {
        ErpData::seedSessionData();

        return collect(session($sessionKey, []));
    }

    protected function qcNextId(string $sessionKey): int
    {
        return (int) $this->qcRows($sessionKey)->max('id') + 1;
    }

    protected function saveQcRows(string $sessionKey, Collection $rows): void
    {
        session([$sessionKey => $rows->values()->all()]);
    }

    protected function removeQcRow(string $sessionKey, int $id): void
    {
        $rows = $this->qcRows($sessionKey)
            ->reject(fn ($row) => (int) ($row['id'] ?? 0) === $id);

        $this->saveQcRows($sessionKey, $rows);
    }

    protected function rawMaterialLots(): Collection
    {
        ErpData::seedSessionData();
        $lots = collect();

        $modelSources = [
            ['source' => 'Own', 'rows' => OwnMaterial::latest()->get()],
            ['source' => 'Domestic', 'rows' => DomesticSupplier::latest()->get()],
            ['source' => 'International', 'rows' => InternationalSupplier::latest()->get()],
        ];

        foreach ($modelSources as $source) {
            foreach ($source['rows'] as $row) {
                $bags = collect($row->bag_weights ?? [])
                    ->filter(fn ($bag) => !empty($bag['bag_no']) || (float) ($bag['weight'] ?? 0) > 0)
                    ->map(fn ($bag) => [
                        'bag_no' => (string) ($bag['bag_no'] ?? ''),
                        'weight' => (float) ($bag['weight'] ?? 0),
                    ])
                    ->values();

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
                    'vehicle_no' => (string) ($row->vehicle_no ?? ''),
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
                'vehicle_no' => (string) ($row['vehicle_no'] ?? ''),
                'bags' => [[
                    'bag_no' => $lotNo,
                    'weight' => (float) ($row['net_weight'] ?? $row['raw_weight'] ?? 0),
                ]],
                'total_weight' => (float) ($row['net_weight'] ?? $row['raw_weight'] ?? 0),
            ]);
        }

        // Also include bags from kiln_discharge_rows for each lot
        $dischargeRows = collect(session('kiln_discharge_rows', []));
        
        $lots = $lots->map(function ($lot) use ($dischargeRows) {
            $lotDischarges = $dischargeRows->where('lot_no', $lot['lot_no'])->values();
            if ($lotDischarges->isNotEmpty()) {
                $dischargeBags = $lotDischarges->map(function ($row) {
                    return [
                        'bag_no' => (string) ($row['bag_no'] ?? ''),
                        'weight' => (float) ($row['weight'] ?? 0),
                    ];
                })->filter(fn ($b) => $b['bag_no'] !== '')->values()->all();
                
                // Merge discharge bags with existing bags, avoiding duplicates by bag_no
                $existingBags = collect($lot['bags']);
                foreach ($dischargeBags as $db) {
                    if (!$existingBags->contains('bag_no', $db['bag_no'])) {
                        $existingBags->push($db);
                    }
                }
                
                // If the only bag was the fallback GRN bag and we have discharge bags, we can optionally remove it
                if ($existingBags->count() > 1 && $existingBags->first()['bag_no'] === $lot['lot_no']) {
                    $existingBags->shift();
                }

                $lot['bags'] = $existingBags->values()->all();
            }
            return $lot;
        });

        return $lots->sortByDesc('date')->values();
    }

    protected function rowsFromModel(string $modelClass, string $sessionKey): Collection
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
}
