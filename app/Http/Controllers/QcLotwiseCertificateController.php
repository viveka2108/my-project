<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithQcSession;
use App\Support\ErpData;
use Illuminate\Http\Request;

class QcLotwiseCertificateController extends Controller
{
    use InteractsWithQcSession;

    public function create()
    {
        ErpData::seedSessionData();

        $availableLots = $this->rawMaterialLots();
        $coaEntries = $this->rowsFromModel(\App\Models\QcCertificateAnalysis::class, 'qc_coa_entries')
            ->sortByDesc('id')
            ->unique('lot_no')
            ->values();
        $selectedLot = $availableLots[0]['lot_no'] ?? '';
        $coa = $coaEntries->firstWhere('lot_no', $selectedLot);

        return view('qc.lotwise-certificate-add', [
            'availableLots' => $availableLots,
            'today' => now()->format('Y-m-d'),
            'coa' => $coa,
            'coaEntries' => $coaEntries,
            'selectedLot' => $selectedLot,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lot_no' => 'required|string|max:50',
            'analysis_date' => 'required|date',
            'container_number' => 'required|string|max:100',
            'quantity_mt' => 'required|string|max:20',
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
        ]);

        // 1. Save to Database
        $dbRecord = null;
        try {
            $dbRecord = \App\Models\QcLotwiseCertificate::create($data);
        } catch (\Exception $e) {
            // Database save fallback
        }

        // 2. Save to Session
        $data['id'] = $dbRecord ? $dbRecord->id : $this->qcNextId('qc_lotwise_certificates');
        $rows = $this->qcRows('qc_lotwise_certificates');
        $rows->prepend($data);
        $this->saveQcRows('qc_lotwise_certificates', $rows);

        return redirect()->route('qc.index', ['tab' => 'lotwise-certificate'])->with('success', 'Lotwise lab test certificate saved.');
    }

    public function destroy(int $id)
    {
        // 1. Try DB delete
        try {
            $record = \App\Models\QcLotwiseCertificate::find($id);
            if ($record) {
                $record->delete();
            }
        } catch (\Exception $e) {
            // Database delete fallback
        }

        // 2. Session delete
        $this->removeQcRow('qc_lotwise_certificates', $id);

        return redirect()->route('qc.index', ['tab' => 'lotwise-certificate'])->with('success', 'Lotwise lab test certificate removed.');
    }
}
