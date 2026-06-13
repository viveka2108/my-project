<?php

namespace App\Http\Controllers;

use App\Models\KlOperator;
use Illuminate\Http\Request;

class KilnOperatorController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'shift_1' => 'nullable|string|max:100',
            'shift_2' => 'nullable|string|max:100',
            'shift_3' => 'nullable|string|max:100',
            'incharge' => 'nullable|string|max:100',
        ]);

        KlOperator::create($data);

        return redirect()->route('kiln.index', ['tab' => 'operators', 'date' => $data['date'] ?? $request->query('date')])->with('success', 'Operators saved.');
    }

    public function update(Request $request, int $id)
    {
        $operator = KlOperator::findOrFail($id);
        $data = $request->validate([
            'date' => 'required|date',
            'shift_1' => 'nullable|string|max:100',
            'shift_2' => 'nullable|string|max:100',
            'shift_3' => 'nullable|string|max:100',
            'incharge' => 'nullable|string|max:100',
        ]);

        $operator->update($data);

        return redirect()->route('kiln.index', ['tab' => 'operators', 'date' => $data['date'] ?? $request->query('date')])->with('success', 'Operators updated.');
    }

    public function destroy(Request $request, int $id)
    {
        $operator = KlOperator::findOrFail($id);
        $operator->delete();

        return redirect()->route('kiln.index', ['tab' => 'operators', 'date' => $request->query('date')])->with('success', 'Operator row removed.');
    }
}
