<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\ShiftMaster;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::orderBy('id', 'desc')->get();
        return view('employees.index', compact('employees'));
    }

    public function add(Request $request, $id = null)
    {
        $employee = $id ? Employee::findOrFail($id) : null;

        if ($request->isMethod('post')) {
            $rules = [
                'name' => 'required',
                'email' => 'required|email|unique:employees,email,' . $id,
                'emp_id' => 'required|unique:employees,emp_id,' . $id,
                'role_id' => 'required',
                'phone' => 'required',
                'shift_id' => 'nullable|exists:shift_masters,id',
                'address_line1' => 'required',
            ];

            if (!$id) {
                $rules['password'] = 'required';
            }

            $request->validate($rules);

            $data = $request->except(['_token']);

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            } else {
                unset($data['password']);
            }

            if ($request->hasFile('profile_image')) {
                $imageName = time() . '.' . $request->profile_image->extension();
                $request->profile_image->move(public_path('images/profiles'), $imageName);
                $data['profile_image'] = 'images/profiles/' . $imageName;
            }

            $empRecord = Employee::updateOrCreate(['id' => $id], $data);

            return redirect('employees')->with('success', 'Employee saved successfully.');
        }

        // Mock lookup data (Ideally these come from your respective models)


        $roles = Role::all();
        $shifts = ShiftMaster::all();

        return view('employees.add', compact('employee', 'roles', 'shifts'));
    }

    public function status(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->status = $request->status;
        $employee->save();

        return response()->json(['success' => true]);
    }

    public function destroy(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect('employees')->with('success', 'Employee deleted successfully.');
    }
}
