<?php

namespace App\Http\Controllers;

use App\Models\QcRawMaterialTest;
use App\Models\QcRawMaterialTestMoisture;
use App\Http\Controllers\Concerns\InteractsWithQcSession;
use App\Support\ErpData;
use Illuminate\Http\Request;
use Carbon\Carbon;

class QcRawMaterialTestController extends Controller
{
    use InteractsWithQcSession;

    public function create()
    {
        ErpData::seedSessionData();
        $allLots = $this->rawMaterialLots();
        $testedLots = \App\Models\QcRawMaterialTest::pluck('lot_no')->toArray();
        $availableLots = collect($allLots)->filter(function ($lot) use ($testedLots) {
            $lotNo = is_array($lot) ? ($lot['lot_no'] ?? '') : ($lot->lot_no ?? '');
            return !in_array($lotNo, $testedLots);
        })->values()->all();

        $companyProfile = [
            'logo' => asset('images/image.png'),
            'name' => 'Austro Carbon Private Limited',
            'website' => 'www.austrocarbon.net',
            'contact_details' => 'Phone: +91 461 2276200, Web: www.austrocarbon.net',
        ];

        return view('qc.raw-material-test.add', [
            'activeTab' => 'raw-materials',
            'availableLots' => $availableLots,
            'today' => now()->format('Y-m-d'),
            'companyProfile' => $companyProfile,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'report_date' => 'required|date',
            'lot_no' => 'required|string',
            'chemist_name' => 'nullable|string',
            'material_type' => 'required|string',
        ]);

        $test = QcRawMaterialTest::create([
            'report_date' => $request->report_date,
            'lot_no' => $request->lot_no,
            'chemist_name' => $request->chemist_name,
            'material_type' => $request->material_type,
            'vehicle_no' => $request->vehicle_no,
            'weight' => $request->weight,
            'dust_sample_total_wt' => $request->dust_sample_total_wt,
            'dust_wt' => $request->dust_wt,
            'dust_percent' => $request->dust_percent,
            'unburned_wt' => $request->unburned_wt,
            'unburned_percent' => $request->unburned_percent,
            'volatile_empty_crucible_wt' => $request->volatile_empty_crucible_wt,
            'volatile_crucible_sample_wt' => $request->volatile_crucible_sample_wt,
            'volatile_crucible_sample_after_wt' => $request->volatile_crucible_sample_after_wt,
            'volatile_percent' => $request->volatile_percent,
            'stone_wt' => $request->stone_wt,
            'stone_percent' => $request->stone_percent,
            'fixed_carbon' => $request->fixed_carbon,
            'remarks' => $request->remarks,
        ]);

        if ($request->has('moisture_date') && is_array($request->moisture_date)) {
            foreach ($request->moisture_date as $key => $date) {
                if ($date) {
                    QcRawMaterialTestMoisture::create([
                        'raw_material_test_id' => $test->id,
                        'date' => $date,
                        'bag_no' => $request->moisture_bag_no[$key] ?? null,
                        'petri_dish_name' => $request->moisture_petri_dish_name[$key] ?? null,
                        'empty_dish_wt' => $request->moisture_empty_dish_wt[$key] ?? null,
                        'dish_sample_wt' => $request->moisture_dish_sample_wt[$key] ?? null,
                        'dish_sample_dried_wt' => $request->moisture_dish_sample_dried_wt[$key] ?? null,
                        'moisture_content_percent' => $request->moisture_content_percent[$key] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('qc.index', ['tab' => 'raw-materials'])
            ->with('success', 'Raw material test details saved successfully.');
    }

    public function edit($id)
    {
        ErpData::seedSessionData();
        $test = QcRawMaterialTest::with('moistures')->findOrFail($id);
        if ($test->is_verified && strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'This report is verified and cannot be edited by your role.');
        }

        $availableLots = $this->rawMaterialLots();
        // Ensure the current lot is in the list
        if (!collect($availableLots)->contains('lot_no', $test->lot_no)) {
            $availableLots[] = ['lot_no' => $test->lot_no];
        }

        $companyProfile = [
            'logo' => asset('images/image.png'),
            'name' => 'Austro Carbon Private Limited',
            'website' => 'www.austrocarbon.net',
            'contact_details' => 'Phone: +91 461 2276200, Web: www.austrocarbon.net',
        ];

        return view('qc.raw-material-test.edit', [
            'activeTab' => 'raw-materials',
            'availableLots' => $availableLots,
            'test' => $test,
            'companyProfile' => $companyProfile,
            'today' => $test->report_date ?? now()->format('Y-m-d'),
        ]);
    }

    public function update(Request $request, $id)
    {
        $test = QcRawMaterialTest::findOrFail($id);
        if ($test->is_verified && strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'This report is verified and cannot be edited by your role.');
        }

        $request->validate([
            'report_date' => 'required|date',
            'lot_no' => 'required|string',
            'chemist_name' => 'nullable|string',
            'material_type' => 'required|string',
        ]);

        $test->update([
            'report_date' => $request->report_date,
            'lot_no' => $request->lot_no,
            'chemist_name' => $request->chemist_name,
            'material_type' => $request->material_type,
            'vehicle_no' => $request->vehicle_no,
            'weight' => $request->weight,
            'dust_sample_total_wt' => $request->dust_sample_total_wt,
            'dust_wt' => $request->dust_wt,
            'dust_percent' => $request->dust_percent,
            'unburned_wt' => $request->unburned_wt,
            'unburned_percent' => $request->unburned_percent,
            'volatile_empty_crucible_wt' => $request->volatile_empty_crucible_wt,
            'volatile_crucible_sample_wt' => $request->volatile_crucible_sample_wt,
            'volatile_crucible_sample_after_wt' => $request->volatile_crucible_sample_after_wt,
            'volatile_percent' => $request->volatile_percent,
            'stone_wt' => $request->stone_wt,
            'stone_percent' => $request->stone_percent,
            'fixed_carbon' => $request->fixed_carbon,
            'remarks' => $request->remarks,
        ]);

        $test->moistures()->delete();

        if ($request->has('moisture_date') && is_array($request->moisture_date)) {
            foreach ($request->moisture_date as $key => $date) {
                if ($date) {
                    QcRawMaterialTestMoisture::create([
                        'raw_material_test_id' => $test->id,
                        'date' => $date,
                        'bag_no' => $request->moisture_bag_no[$key] ?? null,
                        'petri_dish_name' => $request->moisture_petri_dish_name[$key] ?? null,
                        'empty_dish_wt' => $request->moisture_empty_dish_wt[$key] ?? null,
                        'dish_sample_wt' => $request->moisture_dish_sample_wt[$key] ?? null,
                        'dish_sample_dried_wt' => $request->moisture_dish_sample_dried_wt[$key] ?? null,
                        'moisture_content_percent' => $request->moisture_content_percent[$key] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('qc.index', ['tab' => 'raw-materials'])
            ->with('success', 'Raw material test updated successfully.');
    }

    public function verify(Request $request, $id)
    {
        if (strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'Only an Incharge can verify the report.');
        }

        $test = QcRawMaterialTest::findOrFail($id);
        $test->update([
            'is_verified' => true
        ]);

        return redirect()->back()->with('success', 'Report verified successfully.');
    }

    public function destroy($id)
    {
        $test = QcRawMaterialTest::findOrFail($id);
        $test->delete();

        return redirect()->route('qc.index', ['tab' => 'raw-materials'])
            ->with('success', 'Raw material test deleted successfully.');
    }

    public function report(Request $request)
    {
        ErpData::seedSessionData();
        
        $companyProfile = [
            'logo' => asset('images/image.png'),
            'name' => 'Austro Carbon Private Limited',
            'website' => 'www.austrocarbon.net',
            'contact_details' => 'Phone: +91 461 2276200, Web: www.austrocarbon.net',
        ];

        $lot_no = $request->query('lot_no');
        $focus_id = $request->query('focus_id');
        $action = $request->query('action');

        $availableLots = QcRawMaterialTest::select('lot_no')->distinct()->orderBy('created_at', 'desc')->get();

        // If the user hasn't submitted the selection form (action != 'view') and isn't coming from a focus_id
        if ($action !== 'view' && !$focus_id) {
            return view('qc.raw-material-test.report-select', [
                'availableLots' => $availableLots,
                'preselectedLot' => $lot_no,
                'activeTab' => 'raw-materials'
            ]);
        }

        $test = null;
        if ($focus_id) {
            $test = QcRawMaterialTest::with('moistures')->findOrFail($focus_id);
        } elseif ($lot_no) {
            $test = QcRawMaterialTest::with('moistures')->where('lot_no', $lot_no)->first();
        }

        if (!$test) {
            return redirect()->route('qc.raw-material-test.report')->with('error', "Raw material test report not found for lot: " . ($lot_no ?: 'Unknown'));
        }

        return view('qc.raw-material-test.report', [
            'test' => $test,
            'companyProfile' => $companyProfile,
            'activeTab' => 'raw-materials'
        ]);
    }
}
