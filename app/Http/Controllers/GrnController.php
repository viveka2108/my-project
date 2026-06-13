<?php

namespace App\Http\Controllers;

use App\Support\ErpData;
use Illuminate\Http\Request;
use App\Models\GrnEntry;

class GrnController extends Controller
{
    /**
     * Display the Coconut Shell GRN list and interactive sheet.
     */
    public function index()
    {
        return redirect()->route('grn.own.index');
    }

    /**
     * Show the form for creating a new GRN entry or edit existing.
     */
    public function add(Request $request, $id = null)
    {
        // Try DB first, fallback to session
        $entry = null;
        if ($id) {
            try {
                $entry = GrnEntry::findOrFail($id);
            } catch (\Exception $e) {
                // Check session
                $sessionEntries = session('grn_entries', []);
                $found = array_filter($sessionEntries, fn($e) => $e['id'] == $id);
                if (!empty($found)) {
                    // Convert to object-like behavior for the view if needed, or we can just pass array.
                    // The view will handle array/object conditionally or we cast it to object.
                    $entry = (object) array_values($found)[0];
                }
            }
        }

        if ($request->isMethod('post')) {
            $request->validate([
                'date' => 'required|date',
                'lot_no' => 'required|string',
                'supplier' => 'nullable|string',
                'vehicle_no' => 'nullable|string',
                'supervisor' => 'required|string|max:150',
                'raw_weight' => 'nullable|numeric|min:0',
                'underboiled_weight' => 'nullable|numeric|min:0',
                're_rotation_used' => 'nullable|numeric|min:0',
            ]);

            $raw = (double) ($request->raw_weight ?? 0);
            $underboiled = (double) ($request->underboiled_weight ?? 0);
            $reRotationUsed = (double) ($request->re_rotation_used ?? 0.0);
            
            // Net charcoal weight produced = raw - underboiled
            $net = $raw - $underboiled;

            // Save to database
            try {
                GrnEntry::updateOrCreate(
                    ['id' => $id],
                    [
                    'date' => $request->date,
                    'lot_no' => $request->lot_no,
                    'supplier' => $request->supplier ?? 'Austro Self-Source',
                    'vehicle_no' => $request->vehicle_no,
                    'supervisor_name' => $request->supervisor,
                    'raw_weight' => $raw,
                    'underboiled_weight' => $underboiled,
                    'net_weight' => $net,
                    're_rotation_used' => $reRotationUsed,
                ]);
            } catch (\Exception $e) {
                // DB fail fallback
            }

            // Save/Sync in Session mock database
            $entries = session('grn_entries', []);
            
            $newEntry = [
                'id' => $id ?? (count($entries) > 0 ? max(array_column($entries, 'id')) + 1 : 101),
                'date' => $request->date,
                'lot_no' => $request->lot_no,
                'supplier' => $request->supplier ?? 'Austro Self-Source',
                'vehicle_no' => $request->vehicle_no,
                'supervisor_name' => $request->supervisor,
                'raw_weight' => $raw,
                'underboiled_weight' => $underboiled,
                'net_weight' => $net,
                're_rotation_used' => $reRotationUsed,
            ];

            if ($id) {
                // Update
                foreach ($entries as $k => $e) {
                    if ($e['id'] == $id) {
                        $entries[$k] = $newEntry;
                        break;
                    }
                }
            } else {
                // Create
                array_unshift($entries, $newEntry);
            }
            session(['grn_entries' => $entries]);

            // Calculate and update re-rotation pool balance
            $oldBalance = session('re_rotation_balance', 80.0);
            $newBalance = max(0.0, ($oldBalance + $underboiled) - $reRotationUsed);
            session(['re_rotation_balance' => $newBalance]);

            return redirect()->route('grn.index')->with('success', 'GRN Entry saved successfully! Net weight calculated: ' . $net . ' kg.');
        }

        $sessionEntries = session('grn_entries', []);
        $supervisors = \App\Models\Employee::supervisors()->orderBy('name', 'asc')->get();
        return view('grn.add', compact('entry', 'sessionEntries', 'supervisors'));
    }

    /**
     * View a GRN entry (QR Code).
     */
    public function view($id)
    {
        $entry = null;
        try {
            $entry = GrnEntry::findOrFail($id);
        } catch (\Exception $e) {
            $sessionEntries = session('grn_entries', []);
            $found = array_filter($sessionEntries, fn($e) => $e['id'] == $id);
            if (!empty($found)) {
                $entry = (object) array_values($found)[0];
            }
        }

        if (!$entry) {
            return redirect()->route('grn.index')->with('error', 'Entry not found');
        }

        return view('grn.view', compact('entry'));
    }

    /**
     * Delete a GRN entry.
     */
    public function destroy($id)
    {
        try {
            GrnEntry::destroy($id);
        } catch (\Exception $e) {}

        // Remove from session
        $entries = session('grn_entries', []);
        $updatedEntries = array_filter($entries, function ($entry) use ($id) {
            return $entry['id'] != $id;
        });

        // If we deleted the first entry, we can adjust re-rotation balance back
        session(['grn_entries' => array_values($updatedEntries)]);

        return redirect()->route('grn.index')->with('success', 'GRN Entry removed.');
    }
}
