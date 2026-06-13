<?php

namespace App\Http\Controllers;

use App\Models\KlParameter;
use Illuminate\Http\Request;

class KilnProcessParameterController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'kiln_id' => 'required|string|max:50',
            't1_min' => 'nullable|numeric',
            't1_max' => 'nullable|numeric',
            't2_min' => 'nullable|numeric',
            't2_max' => 'nullable|numeric',
            't3_min' => 'nullable|numeric',
            't3_max' => 'nullable|numeric',
            't4_min' => 'nullable|numeric',
            't4_max' => 'nullable|numeric',
            'steam' => 'nullable|string|max:100',
            'feed_rate' => 'nullable|string|max:100',
            'dscg_rate' => 'nullable|string|max:100',
            'bag_weight' => 'nullable|string|max:100',
            'grade_ctc' => 'nullable|string|max:100',
            'kiln_speed' => 'nullable|string|max:100',
            'cooler_rotary_speed' => 'nullable|string|max:100',
        ]);

        $data['t1_range'] = isset($data['t1_min']) && isset($data['t1_max']) ? "{$data['t1_min']}°C - {$data['t1_max']}°C" : null;
        $data['t2_range'] = isset($data['t2_min']) && isset($data['t2_max']) ? "{$data['t2_min']}°C - {$data['t2_max']}°C" : null;
        $data['t3_range'] = isset($data['t3_min']) && isset($data['t3_max']) ? "{$data['t3_min']}°C - {$data['t3_max']}°C" : null;
        $data['t4_range'] = isset($data['t4_min']) && isset($data['t4_max']) ? "{$data['t4_min']}°C - {$data['t4_max']}°C" : null;

        unset($data['t1_min'], $data['t1_max'], $data['t2_min'], $data['t2_max'], $data['t3_min'], $data['t3_max'], $data['t4_min'], $data['t4_max']);

        KlParameter::create($data);

        return redirect()->route('kiln.index', ['tab' => 'parameters', 'date' => $data['date'] ?? $request->query('date')])->with('success', 'Process parameters saved.');
    }

    public function update(Request $request, int $id)
    {
        $param = KlParameter::findOrFail($id);
        $data = $request->validate([
            'date' => 'required|date',
            'kiln_id' => 'required|string|max:50',
            't1_min' => 'nullable|numeric',
            't1_max' => 'nullable|numeric',
            't2_min' => 'nullable|numeric',
            't2_max' => 'nullable|numeric',
            't3_min' => 'nullable|numeric',
            't3_max' => 'nullable|numeric',
            't4_min' => 'nullable|numeric',
            't4_max' => 'nullable|numeric',
            'steam' => 'nullable|string|max:100',
            'feed_rate' => 'nullable|string|max:100',
            'dscg_rate' => 'nullable|string|max:100',
            'bag_weight' => 'nullable|string|max:100',
            'grade_ctc' => 'nullable|string|max:100',
            'kiln_speed' => 'nullable|string|max:100',
            'cooler_rotary_speed' => 'nullable|string|max:100',
        ]);

        $data['t1_range'] = isset($data['t1_min']) && isset($data['t1_max']) ? "{$data['t1_min']}°C - {$data['t1_max']}°C" : null;
        $data['t2_range'] = isset($data['t2_min']) && isset($data['t2_max']) ? "{$data['t2_min']}°C - {$data['t2_max']}°C" : null;
        $data['t3_range'] = isset($data['t3_min']) && isset($data['t3_max']) ? "{$data['t3_min']}°C - {$data['t3_max']}°C" : null;
        $data['t4_range'] = isset($data['t4_min']) && isset($data['t4_max']) ? "{$data['t4_min']}°C - {$data['t4_max']}°C" : null;

        unset($data['t1_min'], $data['t1_max'], $data['t2_min'], $data['t2_max'], $data['t3_min'], $data['t3_max'], $data['t4_min'], $data['t4_max']);

        $param->update($data);

        return redirect()->route('kiln.index', ['tab' => 'parameters', 'date' => $data['date'] ?? $request->query('date')])->with('success', 'Process parameters updated.');
    }

    public function destroy(Request $request, int $id)
    {
        $param = KlParameter::findOrFail($id);
        $param->delete();

        return redirect()->route('kiln.index', ['tab' => 'parameters', 'date' => $request->query('date')])->with('success', 'Process parameter row removed.');
    }
}
