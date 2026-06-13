<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Support\ErpData;
use App\Support\RolePermissionMap;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        RolePermissionMap::seedDefaults();

        // Auto-seed a default employee if database is empty
        if (Employee::count() === 0) {
            $role = Role::where('name', 'Super Admin / MD')->first();
            if ($role) {
                Employee::create([
                    'name' => 'Rajesh Kumar',
                    'email' => 'rajesh@gmail.com',
                    'emp_id' => 'EMP001',
                    'role_id' => $role->id,
                    'phone' => '1234567890',
                    'password' => Hash::make('123456'), // Default PIN
                    'status' => 'Active',
                ]);
            }
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        RolePermissionMap::seedDefaults();

        $request->validate([
            'username' => 'required|string|min:2',
            'password' => 'required|string',
        ]);

        $employee = Employee::query()
            ->where('status', 'Active')
            ->where(function ($query) use ($request) {
                $query->where('email', $request->username)
                    ->orWhere('emp_id', $request->username)
                    ->orWhere('name', $request->username);
            })
            ->first();

        if (!$employee || !Hash::check($request->password, (string) $employee->password)) {
            return back()->withInput($request->only('username'))->withErrors([
                'username' => 'Invalid username or password.',
            ]);
        }

        $role = $employee->role;

        if (!$role || ($role->status ?? 'Active') !== 'Active') {
            return back()->withInput($request->only('username'))->withErrors([
                'username' => 'The role assigned to this employee is not active or does not exist.',
            ]);
        }

        session([
            'active_role' => $role->name,
            'user_name' => $employee->name,
            'employee_id' => $employee->id,
            'logged_in' => true,
        ]);

        ErpData::seedSessionData();

        return redirect()->route('admin.dashboard');
    }

    public function checkRole(Request $request)
    {
        $username = $request->query('username');
        if (!$username) {
            return response()->json(['role' => null]);
        }

        $employee = Employee::query()
            ->where('status', 'Active')
            ->where(function ($query) use ($username) {
                $query->where('email', $username)
                    ->orWhere('emp_id', $username)
                    ->orWhere('name', $username);
            })
            ->first();

        if ($employee && $employee->role) {
            return response()->json(['role' => strtolower($employee->role->name)]);
        }

        return response()->json(['role' => null]);
    }

    public function switchRole(Request $request)
    {
        $request->validate([
            'role' => 'required|string',
        ]);

        session(['active_role' => $request->role]);

        return response()->json(['success' => true]);
    }

    public function logout()
    {
        session()->flush();

        return redirect()->route('login');
    }
}
