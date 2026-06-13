<?php

namespace App\Http\Controllers;

use App\Models\KlDischarge;
use App\Support\RolePermissionMap;
use Illuminate\Http\Request;

class KilnDischargeDetailController extends Controller
{
    public function store(Request $request)
    {
        abort_unless(RolePermissionMap::roleCan(session('active_role'), 'kiln-log-add-bag-row', ['full', 'create']), 403);

        $data = $request->validate([
            'kiln_id' => 'required|string|max:50',
            'date' => 'required|date',
            'shift' => 'required|string|max:50',
            'lot_no' => 'required|string|max:100',
            'bag_no' => 'required|array',
            'bag_no.*' => 'required|string',
            'time_in' => 'required|array',
            'time_in.*' => 'required|string',
            'time_out' => 'required|array',
            'time_out.*' => 'required|string',
            'weight' => 'required|array',
            'weight.*' => 'required|numeric',
            'mbd' => 'nullable|array',
            'mbd.*' => 'nullable|numeric',
            'ctc' => 'nullable|array',
            'ctc.*' => 'nullable|numeric',
        ]);

        $sessionRows = session('kiln_discharge_rows', []);
        $nextId = count($sessionRows) > 0 ? max(array_column($sessionRows, 'id')) + 1 : 1;

        $count = count($data['bag_no']);
        for ($i = 0; $i < $count; $i++) {
            $rowData = [
                'kiln_id' => $data['kiln_id'],
                'date' => $data['date'],
                'shift' => $data['shift'],
                'lot_no' => $data['lot_no'],
                'bag_no' => $data['bag_no'][$i],
                'time_in' => $data['time_in'][$i],
                'time_out' => $data['time_out'][$i],
                'weight' => $data['weight'][$i],
                'mbd' => $data['mbd'][$i] ?? null,
                'ctc' => $data['ctc'][$i] ?? null,
            ];

            // 1. Try DB Write
            try {
                KlDischarge::create($rowData);
            } catch (\Exception $e) {
                // DB fail fallback
            }

            // 2. Save to Session
            $rowData['id'] = $nextId++;
            $sessionRows[] = $rowData;
        }

        session(['kiln_discharge_rows' => $sessionRows]);

        return redirect()->route('kiln.index', ['tab' => 'discharge', 'date' => $data['date'] ?? $request->query('date')])->with('success', 'Discharge bag details saved.');
    }

    public function update(Request $request, int $id)
    {
        abort_unless(RolePermissionMap::roleCan(session('active_role'), 'kiln-log-add-bag-row', ['full', 'create', 'edit']), 403);

        $discharge = KlDischarge::findOrFail($id);

        $data = $request->validate([
            'kiln_id' => 'required|string|max:50',
            'date' => 'required|date',
            'shift' => 'required|string|max:50',
            'lot_no' => 'required|string|max:100',
        ]);

        $bagNo = $request->input('bag_no');
        if (is_array($bagNo)) $bagNo = $bagNo[0] ?? '';

        $timeIn = $request->input('time_in');
        if (is_array($timeIn)) $timeIn = $timeIn[0] ?? '';

        $timeOut = $request->input('time_out');
        if (is_array($timeOut)) $timeOut = $timeOut[0] ?? '';

        $weight = $request->input('weight');
        if (is_array($weight)) $weight = $weight[0] ?? 0;

        $mbd = $request->input('mbd');
        if (is_array($mbd)) $mbd = $mbd[0] ?? null;

        $ctc = $request->input('ctc');
        if (is_array($ctc)) $ctc = $ctc[0] ?? null;

        $discharge->update([
            'kiln_id' => $data['kiln_id'],
            'date' => $data['date'],
            'shift' => $data['shift'],
            'lot_no' => $data['lot_no'],
            'bag_no' => $bagNo,
            'time_in' => $timeIn,
            'time_out' => $timeOut,
            'weight' => (float) $weight,
            'mbd' => $mbd,
            'ctc' => $ctc,
        ]);

        return redirect()->route('kiln.index', ['tab' => 'discharge', 'date' => $data['date'] ?? $request->query('date')])->with('success', 'Discharge bag details updated.');
    }

    public function updateQuality(Request $request, int $id)
    {
        abort_unless(RolePermissionMap::roleCan(session('active_role'), 'kiln-log-mbd-ctc', ['full', 'enter', 'edit']), 403);

        $data = $request->validate([
            'mbd' => 'nullable|numeric',
            'ctc' => 'nullable|numeric',
        ]);

        $discharge = KlDischarge::findOrFail($id);
        $discharge->update([
            'mbd' => $data['mbd'],
            'ctc' => $data['ctc'],
        ]);

        $sessionRows = collect(session('kiln_discharge_rows', []))->map(function ($row) use ($id, $data) {
            if (($row['id'] ?? null) == $id) {
                $row['mbd'] = $data['mbd'];
                $row['ctc'] = $data['ctc'];
            }
            return $row;
        });
        session(['kiln_discharge_rows' => $sessionRows->toArray()]);

        return redirect()->route('kiln.discharge.index', ['date' => $request->query('date')])->with('success', 'MBD and CTC updated.');
    }

    private function normalizeMbd(float $value): float
    {
        return $value > 10 ? round($value / 100, 3) : round($value, 3);
    }

    public function destroy(Request $request, int $id)
    {
        // 1. Try DB Delete
        try {
            $discharge = KlDischarge::find($id);
            if ($discharge) {
                $discharge->delete();
            }
        } catch (\Exception $e) {
            // DB fail fallback
        }

        // 2. Delete from Session
        $sessionRows = session('kiln_discharge_rows', []);
        $updatedRows = array_filter($sessionRows, fn($row) => ($row['id'] ?? null) != $id);
        session(['kiln_discharge_rows' => array_values($updatedRows)]);

        return redirect()->route('kiln.discharge.index', ['date' => $request->query('date')])->with('success', 'Discharge bag row removed.');
    }
}
