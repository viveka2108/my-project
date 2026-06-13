<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithQcSession;
use App\Support\ErpData;
use Illuminate\Http\Request;

class QcCertificateController extends Controller
{
    use InteractsWithQcSession;

    public function create()
    {
        ErpData::seedSessionData();

        $availableLots = $this->rawMaterialLots();
        $labRowsByLot = $this->rowsFromModel(\App\Models\QcQualityTest::class, 'qc_tests')
            ->groupBy('lot_no')
            ->map(fn ($rows) => $rows->values())
            ->all();

        return view('qc.coa-add', [
            'availableLots' => $availableLots,
            'today' => now()->format('Y-m-d'),
            'labRowsByLot' => $labRowsByLot,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lot_no' => 'required|string|max:50',
            'analysis_date' => 'required|date',
            'container_number' => 'required|string|max:100',
            'quantity_mt' => 'required|string|max:20',
            'product_name' => 'required|string|max:100',
            'product_description' => 'required|string|max:255',
            'mesh_size' => 'required|string|max:50',
            'method' => 'required|string|max:50',
            'analysed_by' => 'required|string|max:100',
            'authorised_by' => 'required|string|max:100',
            'spec_plus_10' => 'required|string|max:50',
            'result_plus_10' => 'required|numeric|min:0',
            'spec_10x20' => 'required|string|max:50',
            'result_10x20' => 'required|numeric|min:0',
            'spec_minus_20' => 'required|string|max:50',
            'result_minus_20' => 'required|numeric|min:0',
            'spec_moisture' => 'required|string|max:50',
            'result_moisture' => 'required|numeric|min:0',
            'spec_ad' => 'required|string|max:50',
            'result_ad' => 'required|numeric|min:0',
            'spec_iodine' => 'required|string|max:50',
            'result_iodine' => 'required|numeric|min:0',
            'spec_ash' => 'required|string|max:50',
            'result_ash' => 'required|numeric|min:0',
            'spec_ph' => 'required|string|max:50',
            'result_ph' => 'required|numeric|min:0',
            'bag_rows' => 'nullable|array',
            'bag_rows.*.bag_no' => 'nullable|string|max:50',
            'bag_rows.*.gt10_pct' => 'nullable|numeric|min:0',
            'bag_rows.*.mesh_10x20_pct' => 'nullable|numeric|min:0',
            'bag_rows.*.lt20_pct' => 'nullable|numeric|min:0',
            'bag_rows.*.moisture_pct' => 'nullable|numeric|min:0',
            'bag_rows.*.ad_gl' => 'nullable|numeric|min:0',
            'bag_rows.*.iodine_mg' => 'nullable|numeric|min:0',
            'bag_rows.*.ash_pct' => 'nullable|numeric|min:0',
            'bag_rows.*.ph' => 'nullable|numeric|min:0',
        ]);

        $bagResults = $this->parseBagRows($data['bag_rows'] ?? []);
        unset($data['bag_rows']);

        // 1. Save to Database
        $dbRecord = null;
        try {
            \DB::transaction(function () use ($data, $bagResults, &$dbRecord) {
                $dbRecord = \App\Models\QcCertificateAnalysis::create($data);
                foreach ($bagResults as $bag) {
                    $dbRecord->bagResults()->create([
                        'bag_no' => $bag['bag_no'],
                        'gt10_pct' => $bag['gt10_pct'],
                        'mesh_10x20_pct' => $bag['mesh_10x20_pct'],
                        'lt20_pct' => $bag['lt20_pct'],
                        'moisture_pct' => $bag['moisture_pct'],
                        'ad_gl' => $bag['ad_gl'],
                        'iodine_mg' => $bag['iodine_mg'],
                        'ash_pct' => $bag['ash_pct'],
                        'ph' => $bag['ph'],
                    ]);
                }
            });
        } catch (\Exception $e) {
            // Database save fallback
        }

        // 2. Save to Session
        $data['bag_results'] = $bagResults;
        $data['id'] = $dbRecord ? $dbRecord->id : $this->qcNextId('qc_coa_entries');
        $rows = $this->qcRows('qc_coa_entries');
        $rows->prepend($data);
        $this->saveQcRows('qc_coa_entries', $rows);

        return redirect()->route('qc.index', ['tab' => 'coa'])->with('success', 'Certificate of analysis saved.');
    }

    public function destroy(int $id)
    {
        // 1. Try DB delete
        try {
            $record = \App\Models\QcCertificateAnalysis::find($id);
            if ($record) {
                $record->delete();
            }
        } catch (\Exception $e) {
            // Database delete fallback
        }

        // 2. Session delete
        $this->removeQcRow('qc_coa_entries', $id);

        return redirect()->route('qc.index', ['tab' => 'coa'])->with('success', 'Certificate of analysis removed.');
    }

    private function parseBagRows(array|string $input): array
    {
        $rows = [];

        if (is_array($input)) {
            foreach ($input as $row) {
                $bagNo = trim((string) ($row['bag_no'] ?? ''));
                if ($bagNo === '') {
                    continue;
                }

                $rows[] = [
                    'bag_no' => $bagNo,
                    'gt10_pct' => (double) ($row['gt10_pct'] ?? 0),
                    'mesh_10x20_pct' => (double) ($row['mesh_10x20_pct'] ?? 0),
                    'lt20_pct' => (double) ($row['lt20_pct'] ?? 0),
                    'moisture_pct' => (double) ($row['moisture_pct'] ?? 0),
                    'ad_gl' => (double) ($row['ad_gl'] ?? 0),
                    'iodine_mg' => (double) ($row['iodine_mg'] ?? 0),
                    'ash_pct' => (double) ($row['ash_pct'] ?? 0),
                    'ph' => (double) ($row['ph'] ?? 0),
                ];
            }

            return $rows;
        }

        foreach (preg_split('/\r\n|\r|\n/', trim($input)) as $line) {
            if (trim($line) === '') {
                continue;
            }

            $parts = array_map('trim', explode('|', $line));
            $rows[] = [
                'bag_no' => $parts[0] ?? '',
                'gt10_pct' => (double) ($parts[1] ?? 0),
                'mesh_10x20_pct' => (double) ($parts[2] ?? 0),
                'lt20_pct' => (double) ($parts[3] ?? 0),
                'moisture_pct' => (double) ($parts[4] ?? 0),
                'ad_gl' => (double) ($parts[5] ?? 0),
                'iodine_mg' => (double) ($parts[6] ?? 0),
                'ash_pct' => (double) ($parts[7] ?? 0),
                'ph' => (double) ($parts[8] ?? 0),
            ];
        }

        return $rows;
    }
}
