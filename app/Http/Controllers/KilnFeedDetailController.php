<?php

namespace App\Http\Controllers;

use App\Models\KlFeed;
use Illuminate\Http\Request;

class KilnFeedDetailController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'kiln_id' => 'required|string|max:50',
            'date' => 'required|date',
            'shift' => 'required|string|max:50',
            'lot_no' => 'required|string|max:50',
            'bag_no' => 'required|array|min:1',
            'bag_no.*' => 'required|string|max:50',
            'qty' => 'required|array|min:1',
            'qty.*' => 'required|numeric|min:0',
            'remarks' => 'nullable|string|max:255',
        ]);

        $savedCount = 0;

        foreach ($data['bag_no'] as $index => $bagNo) {
            $qty = (float) ($data['qty'][$index] ?? 0);
            if ($qty <= 0) {
                continue;
            }

            KlFeed::create([
                'kiln_id' => $data['kiln_id'],
                'date' => $data['date'],
                'shift' => $data['shift'],
                'lot_no' => $data['lot_no'],
                'bag_no' => $bagNo,
                'qty' => $qty,
                'remarks' => $data['remarks'] ?? null,
            ]);

            $savedCount++;
        }

        $msg = $savedCount > 1
            ? "Kiln feed details saved ({$savedCount} bags)."
            : 'Kiln feed details saved.';

        $redirectDate = $data['date'] ?? $request->query('date');

        return redirect()->route('kiln.index', ['tab' => 'feed', 'date' => $redirectDate])->with('success', $msg);
    }

    public function update(Request $request, int $id)
    {
        $feed = KlFeed::findOrFail($id);
        
        $data = $request->validate([
            'kiln_id' => 'required|string|max:50',
            'date' => 'required|date',
            'shift' => 'required|string|max:50',
            'lot_no' => 'required|string|max:50',
            'remarks' => 'nullable|string|max:255',
        ]);

        $bagNo = $request->input('bag_no');
        if (is_array($bagNo)) $bagNo = $bagNo[0] ?? '';

        $qty = $request->input('qty');
        if (is_array($qty)) $qty = $qty[0] ?? 0;

        $feed->update([
            'kiln_id' => $data['kiln_id'],
            'date' => $data['date'],
            'shift' => $data['shift'],
            'lot_no' => $data['lot_no'],
            'bag_no' => $bagNo,
            'qty' => (float) $qty,
            'remarks' => $data['remarks'] ?? null,
        ]);

        return redirect()->route('kiln.index', ['tab' => 'feed', 'date' => $data['date'] ?? $request->query('date')])->with('success', 'Kiln feed row updated.');
    }

    public function destroy(Request $request, int $id)
    {
        $feed = KlFeed::findOrFail($id);
        $feed->delete();

        return redirect()->route('kiln.feed.index', ['date' => $request->query('date')])->with('success', 'Kiln feed row removed.');
    }
}
