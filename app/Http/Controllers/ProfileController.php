<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class ProfileController extends Controller
{
    public function index()
    {
        $employeeId = session('employee_id');
        if (!$employeeId) {
            return redirect()->route('login')->with('error', 'Please login to view your profile.');
        }

        $employee = Employee::with('role')->findOrFail($employeeId);

        // Fetch placeholder stats for now. In a real app, these would query related tables.
        $stats = [
            'projects' => 24,
            'tasks_completed' => 156,
            'last_login' => session('last_login') ?? now()->format('d M Y H:i A'),
            'status' => $employee->status,
        ];

        return view('profile.index', compact('employee', 'stats'));
    }

    public function edit()
    {
        $employeeId = session('employee_id');
        if (!$employeeId) {
            return redirect()->route('login')->with('error', 'Please login to view your profile.');
        }

        $employee = Employee::with('role')->findOrFail($employeeId);
        $roles = Role::all();

        return view('profile.edit', compact('employee', 'roles'));
    }

    public function update(Request $request)
    {
        $employeeId = session('employee_id');
        if (!$employeeId) {
            return redirect()->route('login')->with('error', 'Please login to view your profile.');
        }

        $employee = Employee::findOrFail($employeeId);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email,' . $employee->id,
            'phone' => 'required|string|max:20',
            'password' => 'nullable|string|min:6',
            'address_line1' => 'nullable|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $employee->name = $validated['name'];
        $employee->email = $validated['email'];
        $employee->phone = $validated['phone'];
        $employee->address_line1 = $validated['address_line1'] ?? '';

        if (!empty($validated['password'])) {
            $employee->password = Hash::make($validated['password']);
        }

        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/profiles'), $filename);
            $employee->profile_image = 'uploads/profiles/' . $filename;
        }

        $employee->save();

        return redirect()->route('profile.index')->with('success', 'Profile updated successfully.');
    }
}
