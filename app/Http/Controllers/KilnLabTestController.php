<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Support\ErpData;
use App\Support\RolePermissionMap;

class KilnLabTestController extends Controller
{
    public function store(Request $request)
    {
        abort_unless(RolePermissionMap::roleCan(session('active_role'), 'kiln-log-mbd-ctc', ['full', 'enter', 'edit']), 403);

        $data = $request->validate([
            'date'      => 'required|date',
            'shift'     => 'required|string|max:50',
            'lot_no'    => 'required|string|max:100',
            'bag_no'    => 'required|array',
            'bag_no.*'  => 'required|string',
            'time_in'   => 'required|array',
            'time_in.*' => 'nullable|string',
            'time_out'  => 'required|array',
            'time_out.*'=> 'nullable|string',
            'mbd'       => 'required|array',
            'mbd.*'     => 'nullable|numeric',
            'ctc'       => 'required|array',
            'ctc.*'     => 'nullable|numeric',
        ]);

        ErpData::seedSessionData();
        $rows = collect(session('kiln_lab_tests', []));

        $count = count($data['bag_no']);
        for ($i = 0; $i < $count; $i++) {
            $mbd    = $data['mbd'][$i] ?? null;
            $ctc    = $data['ctc'][$i] ?? null;
            $timeIn = $data['time_in'][$i] ?? null;
            $timeOut= $data['time_out'][$i] ?? null;

            if ($mbd !== null || $ctc !== null || $timeIn !== null || $timeOut !== null) {
                $existingIndex = $rows->search(function ($item) use ($data, $i) {
                    return $item['date']   === $data['date']
                        && $item['shift']  === $data['shift']
                        && $item['lot_no'] === $data['lot_no']
                        && $item['bag_no'] === $data['bag_no'][$i];
                });

                if ($existingIndex !== false) {
                    $row = $rows[$existingIndex];
                    $row['time_in']  = $timeIn;
                    $row['time_out'] = $timeOut;
                    $row['mbd']      = $mbd;
                    $row['ctc']      = $ctc;
                    $rows[$existingIndex] = $row;
                } else {
                    $maxId = $rows->max('id') ?? 0;
                    $rows->prepend([
                        'id'         => $maxId + 1,
                        'date'       => $data['date'],
                        'shift'      => $data['shift'],
                        'lot_no'     => $data['lot_no'],
                        'bag_no'     => $data['bag_no'][$i],
                        'time_in'    => $timeIn,
                        'time_out'   => $timeOut,
                        'mbd'        => $mbd,
                        'ctc'        => $ctc,
                        'created_at' => now()->toDateTimeString(),
                    ]);
                }
            }
        }

        session(['kiln_lab_tests' => $rows->values()->all()]);

        return redirect()->route('qc.index', ['tab' => 'kiln-lab'])->with('success', 'Lab Test details saved.');
    }

    public function destroy(Request $request, int $id)
    {
        ErpData::seedSessionData();

        $rows = collect(session('kiln_lab_tests', []))->reject(fn ($row) => (int) ($row['id'] ?? 0) === $id);
        session(['kiln_lab_tests' => $rows->values()->all()]);

        return redirect()->route('qc.index', ['tab' => 'kiln-lab'])->with('success', 'Lab Test detail removed.');
    }
}
