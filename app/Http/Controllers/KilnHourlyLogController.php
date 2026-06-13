<?php

namespace App\Http\Controllers;

use App\Models\KlHourlyLog;
use Illuminate\Http\Request;

class KilnHourlyLogController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'kiln_id' => 'required|string|max:50',
            'date' => 'required|date',
            'shift' => 'required|string|max:50',
            'time' => 'required',
            'feed_rate_rpm' => 'nullable|numeric',
            'feed_rate_kg' => 'nullable|numeric',
            'boiler_press' => 'nullable|numeric',
            'header_press' => 'nullable|numeric',
            'kiln_press' => 'nullable|numeric',
            'damper_md' => 'nullable|numeric',
            'damper_bd' => 'nullable|numeric',
            'dscg_rate' => 'nullable|numeric',
            't1' => 'nullable|numeric',
            't2' => 'nullable|numeric',
            't3' => 'nullable|numeric',
            't4' => 'nullable|numeric',
            'remarks' => 'nullable|string|max:500',
        ]);

        KlHourlyLog::create($data);

        return redirect()->route('kiln.index', ['tab' => 'hourly', 'date' => $data['date'] ?? $request->query('date')])->with('success', 'Hourly kiln row saved.');
    }

    public function update(Request $request, int $id)
    {
        $log = KlHourlyLog::findOrFail($id);
        $data = $request->validate([
            'kiln_id' => 'required|string|max:50',
            'date' => 'required|date',
            'shift' => 'required|string|max:50',
            'time' => 'required',
            'feed_rate_rpm' => 'nullable|numeric',
            'feed_rate_kg' => 'nullable|numeric',
            'boiler_press' => 'nullable|numeric',
            'header_press' => 'nullable|numeric',
            'kiln_press' => 'nullable|numeric',
            'damper_md' => 'nullable|numeric',
            'damper_bd' => 'nullable|numeric',
            'dscg_rate' => 'nullable|numeric',
            't1' => 'nullable|numeric',
            't2' => 'nullable|numeric',
            't3' => 'nullable|numeric',
            't4' => 'nullable|numeric',
            'remarks' => 'nullable|string|max:500',
        ]);

        $log->update($data);

        return redirect()->route('kiln.index', ['tab' => 'hourly', 'date' => $data['date'] ?? $request->query('date')])->with('success', 'Hourly kiln row updated.');
    }


    public function destroy(Request $request, int $id)
    {
        $log = KlHourlyLog::findOrFail($id);
        $log->delete();

        return redirect()->route('kiln.index', ['tab' => 'hourly', 'date' => $request->query('date')])->with('success', 'Hourly kiln row removed.');
    }
}
