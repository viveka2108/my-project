<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

trait HasBagVerificationController
{
    public function verifyBag(Request $request, $id)
    {
        $modelClass = static::MODEL_CLASS;
        $lot = $modelClass::findOrFail($id);
        
        $bagNo = $request->input('bag_no');
        $shiftCode = $request->input('shift_code');
        $shiftDate = $request->input('shift_date');
        $action = $request->input('action', 'verify'); // verify or unverify

        $shiftsData = $lot->bag_weights ?? $lot->bags_data;
        if (is_string($shiftsData)) {
            $shiftsData = json_decode($shiftsData, true);
        }

        $isLegacy = count($shiftsData) > 0 && !isset($shiftsData[0]['shift_code']);

        $updated = false;

        if ($isLegacy) {
            foreach ($shiftsData as &$bag) {
                if ($bag['bag_no'] == $bagNo) {
                    $bag['is_verified'] = ($action === 'verify');
                    $bag['verified_at'] = now()->toDateTimeString();
                    $updated = true;
                    break;
                }
            }
        } else {
            foreach ($shiftsData as &$shift) {
                if ($shift['shift_code'] == $shiftCode && $shift['shift_date'] == $shiftDate) {
                    foreach ($shift['bags'] as &$bag) {
                        if ($bag['bag_no'] == $bagNo) {
                            $bag['is_verified'] = ($action === 'verify');
                            $bag['verified_at'] = now()->toDateTimeString();
                            $updated = true;
                            break 2;
                        }
                    }
                }
            }
        }

        if ($updated) {
            if (array_key_exists('bag_weights', $lot->getAttributes())) {
                $lot->bag_weights = $shiftsData;
            } else {
                $lot->bags_data = $shiftsData;
            }
            $lot->save();
            
            if ($request->ajax()) {
                return response()->json(['success' => true]);
            }
            
            return back()->with('success', 'Bag verification updated successfully.');
        }

        if ($request->ajax()) {
            return response()->json(['success' => false, 'message' => 'Bag not found.']);
        }

        return back()->with('error', 'Bag not found.');
    }

    public function updateStatus(Request $request, $id)
    {
        $modelClass = static::MODEL_CLASS;
        $lot = $modelClass::findOrFail($id);

        $status = $request->input('status');
        $remarks = $request->input('hod_remarks');

        if (in_array($status, ['approved', 'rejected'])) {
            $lot->hod_approved_by = auth()->user() ? auth()->user()->name : 'HOD';
            $lot->hod_approved_at = now();
            if ($remarks) {
                $lot->hod_remarks = $remarks;
            }
        }

        $lot->status = $status;
        $lot->save();

        return back()->with('success', 'Lot status updated successfully.');
    }

    protected function ensureNotApproved($lot)
    {
        if ($lot->status === 'approved') {
            abort(403, 'This lot has already been approved and cannot be modified.');
        }
    }
}
