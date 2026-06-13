<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DomesticSupplier;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DomesticSupplierController extends Controller
{
    use HasBagVerificationController;
    public const MODEL_CLASS = \App\Models\DomesticSupplier::class;
    public function index(Request $request)
    {
        $ownCount = \App\Models\OwnMaterial::count();
        $domesticCount = \App\Models\DomesticSupplier::count();
        $internationalCount = \App\Models\InternationalSupplier::count();
        $activeRole = strtolower(session('active_role'));
        $userName = session('user_name') ?? '';
        
        $query = \App\Models\DomesticSupplier::query();
        if ($activeRole === 'incharge') {
            $query->where('supervisor', $userName);
        }

        $lotsList = $query->orderByDesc('id')->get(['id', 'lot_no']);

        $selectedLotId = $request->input('lot_id');
        if ($selectedLotId) {
            $lot = $query->find($selectedLotId) ?? $query->orderByDesc('id')->first();
        } else {
            $lot = $query->orderByDesc('id')->first();
        }

        $activeSource = 'domestic';
        return view('grn.domesticsupplier.index', compact('lot', 'lotsList', 'ownCount', 'domesticCount', 'internationalCount', 'activeSource'));
    }

    public function create()
    {
        $lotNo = DomesticSupplier::nextLotNo();
        $activeRole = strtolower(session('active_role'));

        if ($activeRole === 'supervisor') {
            $supervisors = \App\Models\Employee::whereHas('role', function ($q) {
                $q->whereRaw('LOWER(name) = ?', ['incharge']);
            })->with('shift')->orderBy('name', 'asc')->get();
            $supervisorLabel = 'Incharge';
        } else {
            $supervisors = \App\Models\Employee::supervisors()->with('shift')->orderBy('name', 'asc')->get();
            $supervisorLabel = 'Supervisor Incharge';
        }

        $shifts = \App\Models\ShiftMaster::orderBy('shift_name', 'asc')->get();
        $suppliers = \App\Models\SupplierMaster::where('type', 'Domestic')->where('status', 'Active')->get();

        $isEntryOperator = $activeRole === 'entry operator';
        $prefillShift = '';
        $prefillSupervisor = '';

        if ($isEntryOperator && session('employee_id')) {
            $emp = \App\Models\Employee::find(session('employee_id'));
            if ($emp && $emp->shift_id) {
                $shift = \App\Models\ShiftMaster::find($emp->shift_id);
                if ($shift) {
                    $prefillShift = $shift->shift_name;
                }
                $sup = \App\Models\Employee::supervisors()->where('shift_id', $emp->shift_id)->first();
                if ($sup) {
                    $prefillSupervisor = $sup->name;
                }
            }
        }

        return view('grn.domesticsupplier.add', compact('lotNo', 'supervisors', 'shifts', 'suppliers', 'isEntryOperator', 'prefillShift', 'prefillSupervisor', 'supervisorLabel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date'            => 'required|date',
            'shift'           => 'required|string',
            'supervisor'      => 'required|string|max:150',
            'supplier_name'   => 'required|string|max:200',
            'supplier_region' => 'required|string|max:200',

            'raw_weight'      => 'required|numeric|min:0',
            'has_carry_forward' => 'nullable|in:yes,no',
            'carry_forward_kg' => 'nullable|numeric|min:0',
            'carry_forward_reason' => 'nullable|string|max:80',
        ]);

        $request->validate([
            'bag_data_json' => 'required|string'
        ]);

        $shiftsData = json_decode($request->input('bag_data_json'), true) ?? [];

        $bagTotal = 0;
        $totalBags = 0;
        if (count($shiftsData) > 0) {
            foreach ($shiftsData as $shift) {
                foreach ($shift['bags'] ?? [] as $bag) {
                    $bagTotal += (float) ($bag['weight'] ?? 0);
                    $totalBags++;
                }
            }
        }
        $bagWeights = $shiftsData;

        $gross     = (float) $request->raw_weight;
        $waste     = (float) ($request->waste_weight ?? 0);
        $net       = max(0, $gross - $waste);
        $carryForward = $request->input('has_carry_forward', 'no') === 'yes';
        $carryForwardKg = $carryForward ? (float) $request->input('carry_forward_kg', 0) : 0;
        $carryForwardReason = $carryForward ? $request->input('carry_forward_reason') : null;

        if ($bagTotal > $net) {
            return back()->withInput()->withErrors([
                'bag_weights' => 'Granulation bag total cannot exceed the net usable weight.',
            ]);
        }

        $lot = DomesticSupplier::create([
            'created_by'        => session('employee_id'),
            'lot_no'          => DomesticSupplier::nextLotNo(),
            'date'            => $request->date,
            'shift'           => $request->shift,
            'vehicle_no'      => $request->vehicle_no,
            'supervisor'      => $request->supervisor,
            'supplier_name'   => $request->supplier_name,
            'supplier_region' => $request->supplier_region,
            'invoice_no'      => $request->invoice_no,
            'invoice_date'    => $request->invoice_date,
            'purchase_rate'   => $request->purchase_rate,
            'raw_weight'      => $gross,
            'waste_weight'    => $waste,
            'net_weight'      => $net,
            'qc_notes'        => $request->qc_notes,
            'bag_weights'     => $bagWeights,
            'total_bags'      => $totalBags,
            'bag_total_kg'    => $bagTotal,
            'carry_forward'   => $carryForward ? 'yes' : 'no',
            'carry_forward_kg' => $carryForwardKg,
            'carry_forward_reason' => $carryForwardReason,
            'available_for_kiln' => $bagTotal + $carryForwardKg,
            'status'          => 'pending',
        ]);

        $qr = QrCode::format('svg')->size(200)->generate(
            route('grn.domestic.show', $lot->id) . '|LOT:' . $lot->lot_no
        );
        $lot->update(['qr_code' => $qr]);

        return redirect()->route('grn.domestic.index')
            ->with('success', "Lot {$lot->lot_no} registered.");
    }

    public function show(DomesticSupplier $domesticSupplier)
    {
        return view('grn.domesticsupplier.view', ['lot' => $domesticSupplier]);
    }

    public function edit(DomesticSupplier $domesticSupplier)
    {
        if ($domesticSupplier->is_verified && strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'This report is verified and cannot be edited by your role.');
        }

        $this->ensureNotApproved($domesticSupplier);
        $lotNo = $domesticSupplier->lot_no;
        $activeRole = strtolower(session('active_role'));

        if ($activeRole === 'supervisor') {
            $supervisors = \App\Models\Employee::whereHas('role', function ($q) {
                $q->whereRaw('LOWER(name) = ?', ['incharge']);
            })->with('shift')->orderBy('name', 'asc')->get();
            $supervisorLabel = 'Incharge';
        } else {
            $supervisors = \App\Models\Employee::supervisors()->with('shift')->orderBy('name', 'asc')->get();
            $supervisorLabel = 'Supervisor Incharge';
        }

        $shifts = \App\Models\ShiftMaster::orderBy('shift_name', 'asc')->get();
        $isEntryOperator = $activeRole === 'entry operator';
        $prefillShift = $domesticSupplier->shift;
        $prefillSupervisor = $domesticSupplier->supervisor;

        if ($activeRole === 'incharge') {
            $creator = \App\Models\Employee::find($domesticSupplier->created_by);
            if ($creator) {
                $prefillSupervisor = $creator->name;
            } else {
                $firstSup = \App\Models\Employee::supervisors()->first();
                $prefillSupervisor = $firstSup ? $firstSup->name : 'N/A';
            }
        }

        return view('grn.domesticsupplier.add', [
            'lot' => $domesticSupplier,
            'lotNo' => $lotNo,
            'supervisors' => $supervisors,
            'shifts' => $shifts,
            'isEntryOperator' => $isEntryOperator,
            'prefillShift' => $prefillShift,
            'prefillSupervisor' => $prefillSupervisor,
            'supervisorLabel' => $supervisorLabel
        ]);
    }

    public function update(Request $request, DomesticSupplier $domesticSupplier)
    {
        if ($domesticSupplier->is_verified && strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'This report is verified and cannot be edited by your role.');
        }

        $this->ensureNotApproved($domesticSupplier);
        $request->validate([
            'date'            => 'required|date',
            'shift'           => 'required|string',
            'supervisor'      => 'required|string|max:150',
            'supplier_name'   => 'required|string|max:200',
            'supplier_region' => 'required|string|max:200',
            'raw_weight'      => 'required|numeric|min:0',
            'has_carry_forward' => 'nullable|in:yes,no',
            'carry_forward_kg' => 'nullable|numeric|min:0',
            'carry_forward_reason' => 'nullable|string|max:80',
        ]);

        $request->validate([
            'bag_data_json' => 'required|string'
        ]);

        $shiftsData = json_decode($request->input('bag_data_json'), true) ?? [];

        $bagTotal = 0;
        $totalBags = 0;
        if (count($shiftsData) > 0) {
            foreach ($shiftsData as $shift) {
                foreach ($shift['bags'] ?? [] as $bag) {
                    $bagTotal += (float) ($bag['weight'] ?? 0);
                    $totalBags++;
                }
            }
        }
        $bagWeights = $shiftsData;
        $gross = (float) $request->raw_weight;
        $waste = (float) ($request->waste_weight ?? 0);
        $net   = max(0, $gross - $waste);
        $carryForward = $request->input('has_carry_forward', 'no') === 'yes';
        $carryForwardKg = $carryForward ? (float) $request->input('carry_forward_kg', 0) : 0;
        $carryForwardReason = $carryForward ? $request->input('carry_forward_reason') : null;

        if ($bagTotal > $net) {
            return back()->withInput()->withErrors([
                'bag_weights' => 'Granulation bag total cannot exceed the net usable weight.',
            ]);
        }

        $domesticSupplier->update([
            'date'            => $request->date,
            'shift'           => $request->shift,
            'vehicle_no'      => $request->vehicle_no,
            'supervisor'      => $request->supervisor,
            'supplier_name'   => $request->supplier_name,
            'supplier_region' => $request->supplier_region,
            'invoice_no'      => $request->invoice_no,
            'invoice_date'    => $request->invoice_date,
            'purchase_rate'   => $request->purchase_rate,
            'raw_weight'      => $gross,
            'waste_weight'    => $waste,
            'net_weight'      => $net,
            'qc_notes'        => $request->qc_notes,
            'bag_weights'     => $bagWeights,
            'total_bags'      => $totalBags,
            'bag_total_kg'    => $bagTotal,
            'carry_forward'   => $carryForward ? 'yes' : 'no',
            'carry_forward_kg' => $carryForwardKg,
            'carry_forward_reason' => $carryForwardReason,
            'available_for_kiln' => $bagTotal + $carryForwardKg,
        ]);

        return redirect()->route('grn.domestic.index')
            ->with('success', "Lot {$domesticSupplier->lot_no} updated.");
    }

    public function updateStatus(Request $request, DomesticSupplier $domesticSupplier)
    {
        $request->validate(['status' => 'required|in:pending,approved,rejected']);
        $domesticSupplier->update(['status' => $request->status]);
        return back()->with('success', "Lot {$domesticSupplier->lot_no} status updated to " . ucfirst($request->status) . ".");
    }

    public function destroy(DomesticSupplier $domesticSupplier)
    {
        if ($domesticSupplier->status === 'approved' && !auth()->user()->hasRole('Super Admin')) {
            abort(403, 'You do not have permission to delete an approved lot.');
        }

        $lotNo = $domesticSupplier->lot_no;
        $domesticSupplier->delete();
        return redirect()->route('grn.domestic.index')
            ->with('success', "Lot {$lotNo} deleted.");
    }

    public function verifyBag(Request $request, DomesticSupplier $domesticSupplier)
    {
        if (strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'Only an Incharge can verify bags.');
        }

        $bagNo = $request->bag_no;
        $shiftsData = $domesticSupplier->bag_weights ?? [];

        $isLegacy = count($shiftsData) > 0 && !isset($shiftsData[0]['shift_code']);

        if ($isLegacy) {
            foreach ($shiftsData as $idx => &$bag) {
                if (!is_array($bag)) {
                    $bag = ['bag_no' => $idx + 1, 'weight' => $bag];
                }
                if (($bag['bag_no'] ?? '') == $bagNo) {
                    $bag['status'] = 'Verified';
                }
            }
        } else {
            foreach ($shiftsData as &$shift) {
                if (isset($shift['bags'])) {
                    foreach ($shift['bags'] as &$bag) {
                        if (($bag['bag_no'] ?? '') == $bagNo) {
                            $bag['status'] = 'Verified';
                        }
                    }
                }
            }
        }

        $domesticSupplier->update([
            'bag_weights' => $shiftsData,
            'auth_status' => in_array($domesticSupplier->auth_status, ['Supervisor Verified', 'Draft']) ? 'Partially Verified' : $domesticSupplier->auth_status
        ]);

        return redirect()->back()->with('success', 'Bag verified successfully');
    }

    public function updateChecklist(Request $request, DomesticSupplier $domesticSupplier)
    {
        $domesticSupplier->update([
            'bag_numbers_verified' => $request->boolean('bag_numbers_verified'),
            'weight_entries_verified' => $request->boolean('weight_entries_verified'),
            'shift_entries_verified' => $request->boolean('shift_entries_verified'),
            'raw_material_report_verified' => $request->boolean('raw_material_report_verified'),
            'lab_report_verified' => $request->boolean('lab_report_verified'),
            'production_loss_verified' => $request->boolean('production_loss_verified'),
            'qc_results_verified' => $request->boolean('qc_results_verified'),
        ]);

        if ($domesticSupplier->auth_status !== 'Authorized') {
            $allChecked = $domesticSupplier->bag_numbers_verified &&
                $domesticSupplier->weight_entries_verified &&
                $domesticSupplier->shift_entries_verified &&
                $domesticSupplier->raw_material_report_verified &&
                $domesticSupplier->lab_report_verified &&
                $domesticSupplier->production_loss_verified &&
                $domesticSupplier->qc_results_verified;

            if ($allChecked) {
                $domesticSupplier->update(['auth_status' => 'Ready For Authorization']);
            } else {
                $domesticSupplier->update(['auth_status' => 'Partially Verified']);
            }
        }

        return redirect()->back()->with('success', 'Checklist updated successfully');
    }

    public function verify(Request $request, DomesticSupplier $domesticSupplier)
    {
        if (strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'Only an Incharge can verify the report.');
        }

        $domesticSupplier->update([
            'is_verified' => true
        ]);

        return redirect()->back()->with('success', 'Report verified successfully.');
    }

    public function authorizeLot(Request $request, DomesticSupplier $domesticSupplier)
    {
        $request->validate([
            'incharge_remarks' => 'nullable|string'
        ]);

        $domesticSupplier->update([
            'auth_status' => 'Authorized',
            'incharge_remarks' => $request->incharge_remarks,
            'authorized_by' => auth()->user()->name,
            'authorized_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Lot authorized successfully.');
    }
}
