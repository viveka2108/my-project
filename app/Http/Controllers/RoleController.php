<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Support\RolePermissionMap;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Role::select(['id', 'name', 'status']);

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('status', function ($row) {
                    $checked      = ($row->status ?? 'Active') === 'Active' ? 'checked' : '';
                    $badgeClass   = ($row->status ?? 'Active') === 'Active' ? 'active' : 'inactive';
                    $badgeLabel   = ($row->status ?? 'Active');
                    return '
                        <div class="role-toggle-wrap">
                            <label class="role-toggle">
                                <input type="checkbox" class="role-status-toggle" data-id="' . $row->id . '" ' . $checked . '>
                                <span class="role-toggle-slider"></span>
                            </label>
                            <span class="role-badge ' . $badgeClass . '">' . $badgeLabel . '</span>
                            <span class="status-msg status_msg_' . $row->id . '"></span>
                        </div>';
                })
                ->addColumn('action', function ($row) {
                    $edit   = '<a href="' . url('roles/add/' . $row->id) . '" class="tbl-btn tbl-btn-edit">
                                    <i class="ri ri-edit-line"></i> Edit
                               </a>';
                    $delete = '<button type="button" class="tbl-btn tbl-btn-delete delete-role-btn" data-id="' . $row->id . '">
                                    <i class="ri ri-delete-bin-line"></i> Delete
                               </button>';
                    return $edit . $delete;
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        $roles = Role::withCount('permissions')->orderBy('name')->get();

        return view('roles.index', compact('roles'));
    }

    public function add(Request $request, $id = null)
    {
        RolePermissionMap::seedDefaults();

        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required|string|max:100|unique:roles,name,' . $id,
                'permissions' => 'nullable|array',
                'permissions.*' => 'string|exists:permissions,name',
            ]);

            $role = Role::updateOrCreate(
                ['id' => $id],
                ['name' => $request->name, 'guard_name' => 'web', 'status' => $request->input('status', 'Active')]
            );

            $role->syncPermissions($request->input('permissions', []));

            return redirect('roles')->with('success', 'Role saved successfully.');
        }

        $role            = $id ? Role::findOrFail($id) : new Role();
        $rolePermissions = $id ? $role->permissions->pluck('name')->toArray() : [];

        $moduleOrder = array_keys(RolePermissionMap::modules());
        $permissions = Permission::all()
            ->sortBy(function ($perm) use ($moduleOrder) {
                $parts = explode(' ', $perm->name, 2);
                $module = $parts[1] ?? $perm->name;
                $action = $parts[0] ?? '';
                $moduleIndex = array_search($module, $moduleOrder, true);
                $actionIndex = array_search($action, RolePermissionMap::modules()[$module]['actions'] ?? [], true);

                return sprintf('%03d-%03d', $moduleIndex === false ? 999 : $moduleIndex, $actionIndex === false ? 999 : $actionIndex);
            })
            ->map(function ($perm) {
                $parts = explode(' ', $perm->name, 2);
                $module = $parts[1] ?? $perm->name;
                return (object) [
                    'id'     => $perm->id,
                    'name'   => $perm->name,
                    'action' => $parts[0] ?? '',
                    'module' => $module,
                    'label'  => RolePermissionMap::modules()[$module]['label'] ?? ucwords(str_replace(['-', '_'], ' ', $module)),
                ];
            })
            ->groupBy('module');

        $moduleDefinitions = RolePermissionMap::modules();

        return view('roles.add', compact('role', 'permissions', 'rolePermissions', 'moduleDefinitions'));
    }

    public function delete(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        // Prevent deleting the admin role
        if (strtolower($role->name) === 'admin') {
            return response()->json(['success' => false, 'message' => 'Cannot delete the Admin role.'], 403);
        }

        $role->delete();

        return response()->json(['success' => true, 'message' => 'Role deleted successfully.']);
    }

    public function status(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        // Requires a 'status' column on the roles table.
        // Run: php artisan make:migration add_status_to_roles_table
        // Schema::table('roles', fn($t) => $t->string('status')->default('Active'));
        $role->status = $request->input('status', 'Active');
        $role->save();

        return response()->json(['success' => true]);
    }

    // ─── Private Helpers ──────────────────────────────────────────────────────

    private function seedPermissionsIfEmpty(): void
    {
        RolePermissionMap::seedDefaults();
    }
}
