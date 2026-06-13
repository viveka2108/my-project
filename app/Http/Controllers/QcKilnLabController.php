<?php

namespace App\Http\Controllers;

use App\Models\KlLabTest;
use App\Support\RolePermissionMap;
use App\Http\Controllers\Concerns\InteractsWithQcSession;
use Illuminate\Http\Request;

class QcKilnLabController extends Controller
{
    use InteractsWithQcSession;

    public function create(Request $request)
    {
        $shifts = \App\Models\ShiftMaster::orderBy('shift_name', 'asc')->get();
        $shiftOptions = $shifts->isNotEmpty()
            ? $shifts->pluck('shift_name')->values()
            : collect(['A', 'B', 'C']);

        \App\Support\ErpData::seedSessionData();
        $availableLots = $this->rawMaterialLots();

        return view('qc.kiln-lab.add', [
            'shifts' => $shifts,
            'shiftOptions' => $shiftOptions,
            'availableLots' => $availableLots->all(),
            'selectedDate' => now()->format('Y-m-d'),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(RolePermissionMap::roleCan(session('active_role'), 'kiln-log-mbd-ctc', ['full', 'enter', 'edit']), 403);

        $data = $request->validate([
            'date' => 'required|date',
            'shift' => 'required|string|max:50',
            'lot_no' => 'required|string|max:100',
            'bag_no' => 'required|array',
            'bag_no.*' => 'required|string',
            'mbd' => 'required|array',
            'mbd.*' => 'nullable|numeric',
            'ctc' => 'required|array',
            'ctc.*' => 'nullable|numeric',
        ]);

        $count = count($data['bag_no']);
        $sessionRows = session('kiln_lab_tests', []);
        $nextId = count($sessionRows) > 0 ? max(array_column($sessionRows, 'id')) + 1 : 1;

        for ($i = 0; $i < $count; $i++) {
            $mbd = $data['mbd'][$i] ?? null;
            $ctc = $data['ctc'][$i] ?? null;

            if ($mbd !== null || $ctc !== null) {
                // 1. Try DB updateOrCreate
                $dbRecord = null;
                try {
                    $dbRecord = KlLabTest::updateOrCreate(
                        [
                            'lot_no' => $data['lot_no'],
                            'bag_no' => $data['bag_no'][$i]
                        ],
                        [
                            'date' => $data['date'],
                            'shift' => $data['shift'],
                            'mbd' => $mbd,
                            'ctc' => $ctc,
                        ]
                    );
                } catch (\Exception $e) {
                    // DB fail fallback
                }

                // 2. Update/Save to Session
                $found = false;
                foreach ($sessionRows as $k => $row) {
                    if (($row['lot_no'] ?? '') === $data['lot_no'] && ($row['bag_no'] ?? '') === $data['bag_no'][$i]) {
                        $sessionRows[$k]['date'] = $data['date'];
                        $sessionRows[$k]['shift'] = $data['shift'];
                        $sessionRows[$k]['mbd'] = $mbd;
                        $sessionRows[$k]['ctc'] = $ctc;
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    $sessionRows[] = [
                        'id' => $dbRecord ? $dbRecord->id : $nextId++,
                        'date' => $data['date'],
                        'shift' => $data['shift'],
                        'lot_no' => $data['lot_no'],
                        'bag_no' => $data['bag_no'][$i],
                        'mbd' => $mbd,
                        'ctc' => $ctc,
                    ];
                }
            }
        }

        session(['kiln_lab_tests' => $sessionRows]);

        return redirect()->route('qc.index', ['tab' => 'kiln-lab', 'date' => $data['date']])->with('success', 'Lab Test details saved.');
    }

    public function destroy(int $id)
    {
        abort_unless(RolePermissionMap::roleCan(session('active_role'), 'kiln-log-mbd-ctc', ['full', 'enter', 'edit']), 403);

        // 1. Try DB Delete
        try {
            $test = KlLabTest::find($id);
            if ($test) {
                $test->delete();
            }
        } catch (\Exception $e) {
            // DB fail fallback
        }

        // 2. Delete from Session
        $sessionRows = session('kiln_lab_tests', []);
        $updatedRows = array_filter($sessionRows, fn($row) => ($row['id'] ?? null) != $id);
        session(['kiln_lab_tests' => array_values($updatedRows)]);

        return redirect()->route('qc.index', ['tab' => 'kiln-lab'])->with('success', 'Lab Test detail removed.');
    }

    private function normalizeMbd(float $value): float
    {
        return $value > 10 ? round($value / 100, 3) : round($value, 3);
    }
}
