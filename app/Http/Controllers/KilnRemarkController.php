<?php

namespace App\Http\Controllers;

use App\Models\KlRemark;
use Illuminate\Http\Request;

class KilnRemarkController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'shift' => 'required|string|max:50',
            'notes' => 'required|string|max:5000',
        ]);

        KlRemark::create($data);

        return redirect()->route('kiln.index', ['tab' => 'remarks', 'date' => $data['date'] ?? $request->query('date')])->with('success', 'Remark saved.');
    }

    public function update(Request $request, int $id)
    {
        $remark = KlRemark::findOrFail($id);
        $data = $request->validate([
            'date' => 'required|date',
            'shift' => 'required|string|max:50',
            'notes' => 'required|string|max:5000',
        ]);

        $remark->update($data);

        return redirect()->route('kiln.index', ['tab' => 'remarks', 'date' => $data['date'] ?? $request->query('date')])->with('success', 'Remark updated.');
    }

    public function destroy(Request $request, int $id)
    {
        $remark = KlRemark::findOrFail($id);
        $remark->delete();

        return redirect()->route('kiln.index', ['tab' => 'remarks', 'date' => $request->query('date')])->with('success', 'Remark removed.');
    }
}
