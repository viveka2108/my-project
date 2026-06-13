<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\OwnMaterial;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class OwnMaterialController extends Controller
{
    use HasBagVerificationController;
    public const MODEL_CLASS = \App\Models\OwnMaterial::class;
    // ─── INDEX (DataTable) ────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $ownCount = \App\Models\OwnMaterial::count();
        $domesticCount = \App\Models\DomesticSupplier::count();
        $internationalCount = \App\Models\InternationalSupplier::count();
        $activeRole = strtolower(session('active_role'));
        $userName = session('user_name') ?? '';
        
        $query = \App\Models\OwnMaterial::query();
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

        $activeSource = 'own';
        return view('grn.ownmaterial.index', compact('lot', 'lotsList', 'ownCount', 'domesticCount', 'internationalCount', 'activeSource'));
    }

    // ─── CREATE FORM ──────────────────────────────────────────────────────────
    public function create()
    {
        $lotNo = OwnMaterial::nextLotNo();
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

        return view('grn.ownmaterial.add', compact('lotNo', 'supervisors', 'shifts', 'isEntryOperator', 'prefillShift', 'prefillSupervisor', 'supervisorLabel'));
    }

    // ─── STORE ────────────────────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'supervisor' => 'required|string|max:150',
            'bag_data_json' => 'required|string'
        ]);

        $shiftsData = json_decode($request->input('bag_data_json'), true) ?? [];

        $bagTotal = 0;
        $totalBags = 0;
        $carryForwardKg = 0;
        $primaryDate = date('Y-m-d');
        $primaryShift = 'A';

        if (count($shiftsData) > 0) {
            $primaryDate = $shiftsData[0]['shift_date'] ?? date('Y-m-d');
            $primaryShift = $shiftsData[0]['shift_name'] ?? 'A (Current)';

            foreach ($shiftsData as $shift) {
                $carryForwardKg += (float) ($shift['carry_in'] ?? 0);
                foreach ($shift['bags'] ?? [] as $bag) {
                    $bagTotal += (float) ($bag['weight'] ?? 0);
                    $totalBags++;
                }
            }
        }

        $availableForKiln = $bagTotal + $carryForwardKg;

        $lot = OwnMaterial::create([
            'created_by'        => session('employee_id'),
            'lot_no'            => OwnMaterial::nextLotNo(),
            'date'              => $primaryDate,
            'shift'             => $primaryShift,
            'vehicle_no'        => $request->vehicle_no,
            'supervisor'        => $request->supervisor,
            'origin_region'     => $request->origin_region,
            'bag_weights'       => $shiftsData,
            'total_bags'        => $totalBags,
            'bag_total_kg'      => $bagTotal,
            'carry_forward'     => $carryForwardKg > 0 ? 'yes' : 'no',
            'carry_forward_kg'  => $carryForwardKg,
            'carry_forward_reason' => null,
            'available_for_kiln' => $availableForKiln,
            'status'            => 'pending',
        ]);

        // Generate QR code (store as SVG string in DB)
        $qr = QrCode::format('svg')->size(200)->generate(
            route('grn.own.show', $lot->id) . '|LOT:' . $lot->lot_no
        );
        $lot->update(['qr_code' => $qr]);

        return redirect()->route('grn.own.index')
            ->with('success', "Lot {$lot->lot_no} registered successfully.");
    }

    // ─── VIEW ─────────────────────────────────────────────────────────────────
    public function show(OwnMaterial $ownMaterial)
    {
        return view('grn.ownmaterial.view', ['lot' => $ownMaterial]);
    }

    // ─── EDIT FORM ────────────────────────────────────────────────────────────
    public function edit(OwnMaterial $ownMaterial)
    {
        if ($ownMaterial->is_verified && strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'This report is verified and cannot be edited by your role.');
        }

        $this->ensureNotApproved($ownMaterial);
        $lotNo = $ownMaterial->lot_no;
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
        $prefillShift = $ownMaterial->shift;
        $prefillSupervisor = $ownMaterial->supervisor;

        if ($activeRole === 'incharge') {
            $creator = \App\Models\Employee::find($ownMaterial->created_by);
            if ($creator) {
                $prefillSupervisor = $creator->name;
            } else {
                $firstSup = \App\Models\Employee::supervisors()->first();
                $prefillSupervisor = $firstSup ? $firstSup->name : 'N/A';
            }
        }

        return view('grn.ownmaterial.add', [
            'lot' => $ownMaterial,
            'lotNo' => $lotNo,
            'supervisors' => $supervisors,
            'shifts' => $shifts,
            'isEntryOperator' => $isEntryOperator,
            'prefillShift' => $prefillShift,
            'prefillSupervisor' => $prefillSupervisor,
            'supervisorLabel' => $supervisorLabel
        ]);
    }

    // ─── UPDATE ───────────────────────────────────────────────────────────────
    public function update(Request $request, OwnMaterial $ownMaterial)
    {
        if ($ownMaterial->is_verified && strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'This report is verified and cannot be edited by your role.');
        }

        $this->ensureNotApproved($ownMaterial);
        $request->validate([
            'supervisor' => 'required|string|max:150',
            'bag_data_json' => 'required|string'
        ]);

        $shiftsData = json_decode($request->input('bag_data_json'), true) ?? [];

        $bagTotal = 0;
        $totalBags = 0;
        $carryForwardKg = 0;
        $primaryDate = $ownMaterial->date;
        $primaryShift = $ownMaterial->shift;

        if (count($shiftsData) > 0) {
            $primaryDate = $shiftsData[0]['shift_date'] ?? $ownMaterial->date;
            $primaryShift = $shiftsData[0]['shift_name'] ?? $ownMaterial->shift;

            foreach ($shiftsData as $shift) {
                $carryForwardKg += (float) ($shift['carry_in'] ?? 0);
                foreach ($shift['bags'] ?? [] as $bag) {
                    $bagTotal += (float) ($bag['weight'] ?? 0);
                    $totalBags++;
                }
            }
        }

        $availableForKiln = $bagTotal + $carryForwardKg;

        $ownMaterial->update([
            'date'              => $primaryDate,
            'shift'             => $primaryShift,
            'vehicle_no'        => $request->vehicle_no,
            'supervisor'        => $request->supervisor,
            'origin_region'     => $request->origin_region,
            'bag_weights'       => $shiftsData,
            'total_bags'        => $totalBags,
            'bag_total_kg'      => $bagTotal,
            'carry_forward'     => $carryForwardKg > 0 ? 'yes' : 'no',
            'carry_forward_kg'  => $carryForwardKg,
            'carry_forward_reason' => null,
            'available_for_kiln' => $availableForKiln,
        ]);

        return redirect()->route('grn.own.index')
            ->with('success', "Lot {$ownMaterial->lot_no} updated.");
    }

    // ─── DESTROY ──────────────────────────────────────────────────────────────
    public function updateStatus(Request $request, OwnMaterial $ownMaterial)
    {
        $request->validate(['status' => 'required|in:pending,approved,rejected']);
        $ownMaterial->update(['status' => $request->status]);
        return back()->with('success', "Lot {$ownMaterial->lot_no} status updated to " . ucfirst($request->status) . ".");
    }

    public function destroy(OwnMaterial $ownMaterial)
    {
        if ($ownMaterial->status === 'approved' && !auth()->user()->hasRole('Super Admin')) {
            abort(403, 'You do not have permission to delete an approved lot.');
        }

        $lotNo = $ownMaterial->lot_no;
        $ownMaterial->delete();
        return redirect()->route('grn.own.index')
            ->with('success', "Lot {$lotNo} deleted.");
    }

    public function verifyBag(Request $request, OwnMaterial $ownMaterial)
    {
        if (strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'Only an Incharge can verify bags.');
        }

        $bagNo = $request->bag_no;
        $shiftsData = $ownMaterial->bag_weights ?? [];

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

        $ownMaterial->update([
            'bag_weights' => $shiftsData,
            'auth_status' => in_array($ownMaterial->auth_status, ['Supervisor Verified', 'Draft']) ? 'Partially Verified' : $ownMaterial->auth_status
        ]);

        return redirect()->back()->with('success', 'Bag verified successfully');
    }

    public function updateChecklist(Request $request, OwnMaterial $ownMaterial)
    {
        $ownMaterial->update([
            'bag_numbers_verified' => $request->boolean('bag_numbers_verified'),
            'weight_entries_verified' => $request->boolean('weight_entries_verified'),
            'shift_entries_verified' => $request->boolean('shift_entries_verified'),
            'raw_material_report_verified' => $request->boolean('raw_material_report_verified'),
            'lab_report_verified' => $request->boolean('lab_report_verified'),
            'production_loss_verified' => $request->boolean('production_loss_verified'),
            'qc_results_verified' => $request->boolean('qc_results_verified'),
        ]);

        if ($ownMaterial->auth_status !== 'Authorized') {
            $allChecked = $ownMaterial->bag_numbers_verified &&
                $ownMaterial->weight_entries_verified &&
                $ownMaterial->shift_entries_verified &&
                $ownMaterial->raw_material_report_verified &&
                $ownMaterial->lab_report_verified &&
                $ownMaterial->production_loss_verified &&
                $ownMaterial->qc_results_verified;

            if ($allChecked) {
                $ownMaterial->update(['auth_status' => 'Ready For Authorization']);
            } else {
                $ownMaterial->update(['auth_status' => 'Partially Verified']);
            }
        }

        return redirect()->back()->with('success', 'Checklist updated successfully');
    }

    public function verify(Request $request, OwnMaterial $ownMaterial)
    {
        if (strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'Only an Incharge can verify the report.');
        }

        $ownMaterial->update([
            'is_verified' => true
        ]);

        return redirect()->back()->with('success', 'Report verified successfully.');
    }

    public function authorizeLot(Request $request, OwnMaterial $ownMaterial)
    {
        $request->validate([
            'incharge_remarks' => 'nullable|string'
        ]);

        $ownMaterial->update([
            'auth_status' => 'Authorized',
            'incharge_remarks' => $request->incharge_remarks,
            'authorized_by' => auth()->user()->name,
            'authorized_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Lot authorized successfully.');
    }
}
