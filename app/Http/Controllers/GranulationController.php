<?php

namespace App\Http\Controllers;

use App\Models\GranulationLog;
use App\Models\OwnMaterial;
use App\Models\DomesticSupplier;
use App\Models\InternationalSupplier;
use App\Support\ErpData;
use Illuminate\Http\Request;

class GranulationController extends Controller
{
    use HasBagVerificationController;
    public const MODEL_CLASS = \App\Models\GranulationLog::class;
    public function index()
    {
        $activeRole = strtolower(session('active_role'));
        $userName = session('user_name') ?? '';
        
        $query = GranulationLog::query();
        if ($activeRole === 'incharge') {
            $query->where('supervisor', $userName);
        }
        $reports = $query->orderBy('date', 'desc')->get();

        return view('granulation.index', compact('reports'));
    }

    public function create()
    {
        // Get all LOT NOS across all 3 tables
        $activeRole = strtolower(session('active_role'));
        $userName = session('user_name') ?? '';
        
        $ownQuery = OwnMaterial::query();
        $domQuery = DomesticSupplier::query();
        $intQuery = InternationalSupplier::query();

        if ($activeRole === 'incharge') {
            $ownQuery->where('supervisor', $userName);
            $domQuery->where('supervisor', $userName);
            $intQuery->where('supervisor', $userName);
        }

        $ownLots = $ownQuery->pluck('lot_no')->toArray();
        $domLots = $domQuery->pluck('lot_no')->toArray();
        $intLots = $intQuery->pluck('lot_no')->toArray();

        $lots = array_unique(array_merge($ownLots, $domLots, $intLots));
        rsort($lots);

        return view('granulation.add', compact('lots'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date'          => 'required|date',
            'lot_no'        => 'required|string',
            'shift'         => 'required|string',
            'supervisor'    => 'nullable|string',
            'vehicle_no'    => 'nullable|string',
            'bags_data'     => 'required|json'
        ]);

        $bags = json_decode($request->bags_data, true) ?? [];
        $bags = collect($bags)->map(function ($bag) {
            return [
                'date' => $bag['date'] ?? null,
                'shift' => $bag['shift'] ?? null,
                'bag_no' => $bag['bag_no'] ?? null,
                'weight' => (float) ($bag['weight'] ?? 0),
                'sample_bag_no' => $bag['sample_bag_no'] ?? null,
                'sample_time' => $bag['sample_time'] ?? null,
                'qc_signature' => $bag['qc_signature'] ?? null,
                'status' => 'Pending',
            ];
        })->values()->all();

        $totalWeight = array_sum(array_column($bags, 'weight'));

        GranulationLog::create([
            'date' => $request->date,
            'lot_no' => $request->lot_no,
            'shift' => $request->shift,
            'supervisor' => $request->supervisor,
            'vehicle_no' => $request->vehicle_no,
            'total_bags' => count($bags),
            'total_weight_kg' => $totalWeight,
            'bags_data' => $bags
        ]);

        return redirect()->route('granulation.index')
            ->with('success', 'Granulation report saved for lot ' . $request->lot_no . '.');
    }

    public function destroy($id)
    {
        GranulationLog::destroy($id);
        return redirect()->route('granulation.index')
            ->with('success', 'Granulation report removed.');
    }

    public function show($id)
    {
        $report = GranulationLog::findOrFail($id);
        return view('granulation.view', compact('report'));
    }

    public function print($id)
    {
        $report = GranulationLog::findOrFail($id);
        return view('granulation.print', compact('report'));
    }

    public function fetchLotDetails(Request $request)
    {
        $lotNo = $request->get('lot_no');

        $own = OwnMaterial::where('lot_no', $lotNo)->first();
        if ($own) {
            return response()->json([
                'found' => true,
                'date' => optional($own->date)->format('Y-m-d'),
                'shift' => $own->shift,
                'supervisor' => $own->supervisor,
                'vehicle_no' => $own->vehicle_no,
                'bags' => $own->bag_weights
            ]);
        }

        $domestic = DomesticSupplier::where('lot_no', $lotNo)->first();
        if ($domestic) {
            return response()->json([
                'found' => true,
                'date' => optional($domestic->date)->format('Y-m-d'),
                'shift' => $domestic->shift,
                'supervisor' => $domestic->supervisor ?? '',
                'vehicle_no' => $domestic->vehicle_no ?? '',
                'bags' => $domestic->bag_weights
            ]);
        }

        $intl = InternationalSupplier::where('lot_no', $lotNo)->first();
        if ($intl) {
            return response()->json([
                'found' => true,
                'date' => optional($intl->date)->format('Y-m-d'),
                'shift' => $intl->shift,
                'supervisor' => $intl->supervisor ?? '',
                'vehicle_no' => $intl->vehicle_no ?? '',
                'bags' => $intl->bag_weights
            ]);
        }

        return response()->json(['found' => false]);
    }

    public function verifyBag(Request $request, $id)
    {
        $log = GranulationLog::findOrFail($id);
        $bags = $log->bags_data ?? [];
        $bagNo = $request->bag_no;

        $verifiedCount = 0;
        foreach ($bags as &$bag) {
            if (($bag['bag_no'] ?? '') == $bagNo) {
                $bag['status'] = 'Verified';
            }
            if (($bag['status'] ?? 'Pending') === 'Verified') {
                $verifiedCount++;
            }
        }

        $log->bags_data = $bags;

        if ($verifiedCount === count($bags)) {
            $log->status = 'Ready For Authorization';
        } elseif ($verifiedCount > 0) {
            $log->status = 'Partially Verified';
        }

        $log->save();

        return response()->json(['success' => true, 'status' => $log->status]);
    }

    public function updateChecklist(Request $request, $id)
    {
        $log = GranulationLog::findOrFail($id);

        $log->bag_numbers_verified = $request->boolean('bag_numbers_verified');
        $log->weight_entries_verified = $request->boolean('weight_entries_verified');
        $log->shift_entries_verified = $request->boolean('shift_entries_verified');
        $log->raw_material_report_verified = $request->boolean('raw_material_report_verified');
        $log->lab_report_verified = $request->boolean('lab_report_verified');
        $log->production_loss_verified = $request->boolean('production_loss_verified');
        $log->qc_results_verified = $request->boolean('qc_results_verified');

        $log->save();

        return response()->json(['success' => true]);
    }

    public function authorizeLot(Request $request, $id)
    {
        $log = GranulationLog::findOrFail($id);

        $log->status = 'Authorized';
        $log->authorized_by = auth()->user()->name ?? 'Incharge';
        $log->authorized_at = now();
        $log->incharge_remarks = $request->incharge_remarks;

        $log->save();

        return redirect()->back()->with('success', 'Lot authorized successfully.');
    }
}
