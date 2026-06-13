<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\InternationalSupplier;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class InternationalSupplierController extends Controller
{
    use HasBagVerificationController;
    public const MODEL_CLASS = \App\Models\InternationalSupplier::class;
    public function index(Request $request)
    {
        $ownCount = \App\Models\OwnMaterial::count();
        $domesticCount = \App\Models\DomesticSupplier::count();
        $internationalCount = \App\Models\InternationalSupplier::count();
        $activeRole = strtolower(session('active_role'));
        $userName = session('user_name') ?? '';
        
        $query = \App\Models\InternationalSupplier::query();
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

        $activeSource = 'international';
        return view('grn.internationalsupplier.index', compact('lot', 'lotsList', 'ownCount', 'domesticCount', 'internationalCount', 'activeSource'));
    }

    public function create()
    {
        $lotNo = InternationalSupplier::nextLotNo();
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
        $countries = \App\Models\CountryMaster::where('is_active', true)->orderBy('country_name', 'asc')->get();
        if ($countries->isEmpty()) {
            $countries = \App\Models\CountryMaster::orderBy('country_name', 'asc')->get();
        }
        $currencies = \App\Models\CurrencyMaster::where('is_active', true)->orderBy('currency_code', 'asc')->get();
        if ($currencies->isEmpty()) {
            $currencies = \App\Models\CurrencyMaster::orderBy('currency_code', 'asc')->get();
        }
        $suppliers = \App\Models\SupplierMaster::where('type', 'International')->where('status', 'Active')->orderBy('supplier_name', 'asc')->get();
        if ($suppliers->isEmpty()) {
            $suppliers = \App\Models\SupplierMaster::orderBy('supplier_name', 'asc')->get();
        }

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

        return view('grn.internationalsupplier.add', compact('lotNo', 'supervisors', 'shifts', 'countries', 'currencies', 'suppliers', 'isEntryOperator', 'prefillShift', 'prefillSupervisor', 'supervisorLabel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date'              => 'required|date',
            'shift'             => 'required|string',
            'supervisor'        => 'required|string|max:150',
            'supplier_name'     => 'required|string|max:200',
            'country_of_origin' => 'required|string',
            'raw_weight'        => 'required|numeric|min:0',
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

        if ($bagTotal > $gross) {
            return back()->withInput()->withErrors([
                'bag_weights' => 'Granulation bag total cannot exceed the net weight.',
            ]);
        }

        $lot = InternationalSupplier::create([
            'created_by'        => session('employee_id'),
            'lot_no'            => InternationalSupplier::nextLotNo(),
            'date'              => $request->date,
            'shift'             => $request->shift,
            'vehicle_no'        => $request->vehicle_no,
            'supervisor'        => $request->supervisor,
            'supplier_name'     => $request->supplier_name,
            'country_of_origin' => $request->country_of_origin,
            'bl_no'             => $request->bl_no,
            'port_of_entry'     => $request->port_of_entry,
            'invoice_no'        => $request->invoice_no,
            'currency'          => $request->currency ?? 'USD',
            'raw_weight'        => $gross,
            'net_weight'        => $gross,   // waste = 0  (pre-certified)
            'qc_notes'          => $request->qc_notes,
            'bag_weights'       => $bagWeights,
            'total_bags'        => $totalBags,
            'bag_total_kg'      => $bagTotal,
            'carry_forward'     => 'no',
            'carry_forward_kg'  => 0,
            'carry_forward_reason' => null,
            'available_for_kiln' => $bagTotal,
            'status'            => 'pending',
        ]);

        $qr = QrCode::format('svg')->size(200)->generate(
            route('grn.international.show', $lot->id) . '|LOT:' . $lot->lot_no
        );
        $lot->update(['qr_code' => $qr]);

        return redirect()->route('grn.international.index')
            ->with('success', "Lot {$lot->lot_no} registered.");
    }

    public function show(InternationalSupplier $internationalSupplier)
    {
        return view('grn.internationalsupplier.view', ['lot' => $internationalSupplier]);
    }

    public function edit(InternationalSupplier $internationalSupplier)
    {
        if ($internationalSupplier->is_verified && strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'This report is verified and cannot be edited by your role.');
        }

        $this->ensureNotApproved($internationalSupplier);
        $lotNo = $internationalSupplier->lot_no;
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
        $countries = \App\Models\CountryMaster::where('is_active', true)->orderBy('country_name', 'asc')->get();
        if ($countries->isEmpty()) {
            $countries = \App\Models\CountryMaster::orderBy('country_name', 'asc')->get();
        }
        $currencies = \App\Models\CurrencyMaster::where('is_active', true)->orderBy('currency_code', 'asc')->get();
        if ($currencies->isEmpty()) {
            $currencies = \App\Models\CurrencyMaster::orderBy('currency_code', 'asc')->get();
        }
        $suppliers = \App\Models\SupplierMaster::where('type', 'International')->where('status', 'Active')->orderBy('supplier_name', 'asc')->get();
        $isEntryOperator = $activeRole === 'entry operator';
        $prefillShift = $internationalSupplier->shift;
        $prefillSupervisor = $internationalSupplier->supervisor;

        if ($activeRole === 'incharge') {
            $creator = \App\Models\Employee::find($internationalSupplier->created_by);
            if ($creator) {
                $prefillSupervisor = $creator->name;
            } else {
                $firstSup = \App\Models\Employee::supervisors()->first();
                $prefillSupervisor = $firstSup ? $firstSup->name : 'N/A';
            }
        }

        return view('grn.internationalsupplier.add', [
            'lot' => $internationalSupplier,
            'lotNo' => $lotNo,
            'supervisors' => $supervisors,
            'shifts' => $shifts,
            'countries' => $countries,
            'currencies' => $currencies,
            'suppliers' => $suppliers,
            'isEntryOperator' => $isEntryOperator,
            'prefillShift' => $prefillShift,
            'prefillSupervisor' => $prefillSupervisor,
            'supervisorLabel' => $supervisorLabel
        ]);
    }

    public function update(Request $request, InternationalSupplier $internationalSupplier)
    {
        if ($internationalSupplier->is_verified && strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'This report is verified and cannot be edited by your role.');
        }

        $this->ensureNotApproved($internationalSupplier);
        $request->validate([
            'date'              => 'required|date',
            'shift'             => 'required|string',
            'supervisor'        => 'required|string|max:150',
            'supplier_name'     => 'required|string|max:200',
            'country_of_origin' => 'required|string',
            'raw_weight'        => 'required|numeric|min:0',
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

        if ($bagTotal > $gross) {
            return back()->withInput()->withErrors([
                'bag_weights' => 'Granulation bag total cannot exceed the net weight.',
            ]);
        }

        $internationalSupplier->update([
            'date'              => $request->date,
            'shift'             => $request->shift,
            'vehicle_no'        => $request->vehicle_no,
            'supervisor'        => $request->supervisor,
            'supplier_name'     => $request->supplier_name,
            'country_of_origin' => $request->country_of_origin,
            'bl_no'             => $request->bl_no,
            'port_of_entry'     => $request->port_of_entry,
            'invoice_no'        => $request->invoice_no,
            'currency'          => $request->currency ?? 'USD',
            'raw_weight'        => $gross,
            'net_weight'        => $gross,
            'qc_notes'          => $request->qc_notes,
            'bag_weights'       => $bagWeights,
            'total_bags'        => $totalBags,
            'bag_total_kg'      => $bagTotal,
            'available_for_kiln' => $bagTotal,
        ]);

        return redirect()->route('grn.international.index')
            ->with('success', "Lot {$internationalSupplier->lot_no} updated.");
    }

    public function updateStatus(Request $request, InternationalSupplier $internationalSupplier)
    {
        $request->validate(['status' => 'required|in:pending,approved,rejected']);
        $internationalSupplier->update(['status' => $request->status]);
        return back()->with('success', "Lot {$internationalSupplier->lot_no} status updated to " . ucfirst($request->status) . ".");
    }

    public function destroy(InternationalSupplier $internationalSupplier)
    {
        if ($internationalSupplier->status === 'approved' && !auth()->user()->hasRole('Super Admin')) {
            abort(403, 'You do not have permission to delete an approved lot.');
        }

        $lotNo = $internationalSupplier->lot_no;
        $internationalSupplier->delete();
        return redirect()->route('grn.international.index')
            ->with('success', "Lot {$lotNo} deleted.");
    }

    public function verifyBag(Request $request, InternationalSupplier $internationalSupplier)
    {
        if (strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'Only an Incharge can verify bags.');
        }

        $bagNo = $request->bag_no;
        $shiftsData = $internationalSupplier->bag_weights ?? [];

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

        $internationalSupplier->update([
            'bag_weights' => $shiftsData,
            'auth_status' => in_array($internationalSupplier->auth_status, ['Supervisor Verified', 'Draft']) ? 'Partially Verified' : $internationalSupplier->auth_status
        ]);

        return redirect()->back()->with('success', 'Bag verified successfully');
    }

    public function updateChecklist(Request $request, InternationalSupplier $internationalSupplier)
    {
        $internationalSupplier->update([
            'bag_numbers_verified' => $request->boolean('bag_numbers_verified'),
            'weight_entries_verified' => $request->boolean('weight_entries_verified'),
            'shift_entries_verified' => $request->boolean('shift_entries_verified'),
            'raw_material_report_verified' => $request->boolean('raw_material_report_verified'),
            'lab_report_verified' => $request->boolean('lab_report_verified'),
            'production_loss_verified' => $request->boolean('production_loss_verified'),
            'qc_results_verified' => $request->boolean('qc_results_verified'),
        ]);

        if ($internationalSupplier->auth_status !== 'Authorized') {
            $allChecked = $internationalSupplier->bag_numbers_verified &&
                $internationalSupplier->weight_entries_verified &&
                $internationalSupplier->shift_entries_verified &&
                $internationalSupplier->raw_material_report_verified &&
                $internationalSupplier->lab_report_verified &&
                $internationalSupplier->production_loss_verified &&
                $internationalSupplier->qc_results_verified;

            if ($allChecked) {
                $internationalSupplier->update(['auth_status' => 'Ready For Authorization']);
            } else {
                $internationalSupplier->update(['auth_status' => 'Partially Verified']);
            }
        }

        return redirect()->back()->with('success', 'Checklist updated successfully');
    }

    public function verify(Request $request, InternationalSupplier $internationalSupplier)
    {
        if (strtolower(session('active_role')) !== 'incharge') {
            abort(403, 'Only an Incharge can verify the report.');
        }

        $internationalSupplier->update([
            'is_verified' => true
        ]);

        return redirect()->back()->with('success', 'Report verified successfully.');
    }

    public function authorizeLot(Request $request, InternationalSupplier $internationalSupplier)
    {
        $request->validate([
            'incharge_remarks' => 'nullable|string'
        ]);

        $internationalSupplier->update([
            'auth_status' => 'Authorized',
            'incharge_remarks' => $request->incharge_remarks,
            'authorized_by' => auth()->user()->name,
            'authorized_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Lot authorized successfully.');
    }
}
