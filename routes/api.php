<?php
use Illuminate\Support\Facades\Route;
use App\Models\Employee;

Route::get('/debug-employees', function () {
    try {
        $data = Employee::select(['id', 'emp_id', 'name', 'email', 'phone', 'status', 'created_at']);
        return \Yajra\DataTables\Facades\DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('status', function ($row) {
                return 'Status HTML';
            })
            ->addColumn('action', function ($row) {
                return 'Action HTML';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    } catch (\Throwable $e) {
        return $e->getMessage() . "\n" . $e->getTraceAsString();
    }
});
