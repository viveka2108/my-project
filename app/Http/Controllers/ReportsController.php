<?php

namespace App\Http\Controllers;

use App\Support\ErpData;

class ReportsController extends Controller
{
    public function index()
    {
        $data = ErpData::dashboardData();

        $reportCards = [
            ['title' => 'Daily Production', 'value' => '3,240 kg', 'detail' => 'Kiln-wise output and shift summary'],
            ['title' => 'Monthly Yield', 'value' => number_format($data['yield'], 1) . '%', 'detail' => 'Input vs output recovery'],
            ['title' => 'Pending QC', 'value' => (string) $data['pendingRerotation'], 'detail' => 'Bags in re-rotation or hold'],
            ['title' => 'Dispatch Ready', 'value' => number_format($data['dispatchWeight'] / 1000, 1) . ' MT', 'detail' => 'Planned for export containers'],
        ];

        $reports = [
            ['name' => 'GRN Report', 'filter' => 'Date range, supplier', 'purpose' => 'Raw material received lot-wise'],
            ['name' => 'Re-rotation Report', 'filter' => 'Month, lot no', 'purpose' => 'Carry-forward stock and cycle history'],
            ['name' => 'Destone Efficiency', 'filter' => 'Date, kiln, shift', 'purpose' => 'Input vs output and impurity removal'],
            ['name' => 'Quality Summary', 'filter' => 'Chemist, grade', 'purpose' => 'PSD, CTC, iodine and approval status'],
            ['name' => 'Inventory Status', 'filter' => 'Grade, lot', 'purpose' => 'Available bags, reserved stock and movement'],
            ['name' => 'Dispatch Report', 'filter' => 'Customer, period', 'purpose' => 'Container tracking and export summary'],
        ];

        return view('reports.index', array_merge($data, compact('reportCards', 'reports')));
    }
}
