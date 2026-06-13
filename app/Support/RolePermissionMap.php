<?php

namespace App\Support;

use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionMap
{
    public static function modules(): array
    {
        return [
            'dashboard' => ['label' => 'Dashboard', 'actions' => ['full', 'view', 'own']],
            'raw-materials' => ['label' => 'Raw Materials', 'actions' => ['full', 'view', 'create', 'edit', 'delete']],
            'kiln-log-add-bag-row' => ['label' => 'Kiln Log - Add Bag Row', 'actions' => ['full', 'view', 'create', 'edit', 'delete']],
            'kiln-log-mbd-ctc' => ['label' => 'Kiln Log - MBD/CTC', 'actions' => ['full', 'view', 'enter', 'edit']],
            'destone' => ['label' => 'Destone', 'actions' => ['full', 'view', 'create', 'edit', 'delete']],
            'granulation' => ['label' => 'Granulation', 'actions' => ['full', 'view', 'create', 'edit', 'delete']],
            'lab-test-enter-values' => ['label' => 'Lab Test - Enter Values', 'actions' => ['full', 'view', 'enter', 'edit']],
            'lab-test-approve' => ['label' => 'Lab Test - Approve', 'actions' => ['full', 'view', 'approve']],
            'grade-distribution' => ['label' => 'Grade Distribution', 'actions' => ['full', 'view', 'enter', 'edit']],
            'coa-create-fill' => ['label' => 'COA - Create/Fill', 'actions' => ['full', 'view', 'create', 'edit']],
            'coa-authorize' => ['label' => 'COA - Authorize', 'actions' => ['full', 'view', 'authorize']],
            'dispatch' => ['label' => 'Dispatch', 'actions' => ['full', 'view', 'create', 'edit', 'delete']],
            'user-management' => ['label' => 'User Management', 'actions' => ['full', 'view', 'create', 'edit', 'delete']],
            'master-menu' => ['label' => 'Master Menu', 'actions' => ['full', 'view', 'create', 'edit', 'delete']],
            'employees' => ['label' => 'Employees', 'actions' => ['full', 'view', 'create', 'edit', 'delete']],
            'reports' => ['label' => 'Reports', 'actions' => ['full', 'view']],
        ];
    }

    public static function defaultRoles(): array
    {
        return [
            'Super Admin / MD' => [
                'full dashboard', 'full raw-materials', 'full kiln-log-add-bag-row', 'full kiln-log-mbd-ctc',
                'full destone', 'full granulation', 'full lab-test-enter-values', 'full lab-test-approve',
                'full grade-distribution', 'full coa-create-fill', 'full coa-authorize', 'full dispatch',
                'full user-management', 'full master-menu', 'full employees', 'full reports',
            ],
            'Plant Manager' => [
                'view dashboard', 'view raw-materials', 'view kiln-log-add-bag-row', 'view destone',
                'view granulation', 'approve lab-test-approve', 'view grade-distribution',
                'authorize coa-authorize', 'view dispatch', 'view master-menu', 'view employees', 'view reports',
            ],
            'Supervisor' => [
                'view dashboard', 'view raw-materials', 'view kiln-log-add-bag-row', 'view destone',
                'view granulation', 'approve lab-test-approve', 'view grade-distribution', 'view dispatch',
            ],
            'Lab Chemist' => [
                'own dashboard', 'view raw-materials', 'enter kiln-log-mbd-ctc', 'view destone',
                'view granulation', 'enter lab-test-enter-values', 'enter grade-distribution',
                'create coa-create-fill',
            ],
            'Kiln Operator' => [
                'own dashboard', 'create kiln-log-add-bag-row',
            ],
            'Destone Operator' => [
                'own dashboard', 'full destone', 'view grade-distribution',
            ],
            'Granulation Operator' => [
                'own dashboard', 'full granulation',
            ],
            'Entry Operator' => [
                'own dashboard', 'full raw-materials',
            ],
            'Dispatch / Commercial Staff' => [
                'view dashboard', 'view grade-distribution', 'view coa-create-fill', 'full dispatch',
            ],
        ];
    }

    public static function seedDefaults(bool $syncRolePermissions = false): void
    {
        foreach (self::modules() as $module => $definition) {
            foreach ($definition['actions'] as $action) {
                Permission::firstOrCreate([
                    'name' => $action . ' ' . $module,
                    'guard_name' => 'web',
                ]);
            }
        }

        foreach (self::defaultRoles() as $roleName => $permissionNames) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            if ($syncRolePermissions || $role->permissions()->count() === 0) {
                $role->syncPermissions($permissionNames);
            }
        }
    }

    public static function permissionsForRole(?string $roleName): array
    {
        self::seedDefaults();

        $role = self::findRole($roleName);

        return $role ? $role->permissions()->pluck('name')->all() : [];
    }

    public static function roleCan(?string $roleName, string $module, array|string $actions = ['view', 'full']): bool
    {
        $actions = (array) $actions;
        $permissions = self::permissionsForRole($roleName);

        foreach ($actions as $action) {
            if (in_array($action . ' ' . $module, $permissions, true) || in_array('full ' . $module, $permissions, true)) {
                return true;
            }
        }

        return false;
    }

    public static function findRole(?string $roleName): ?Role
    {
        if (!$roleName) {
            return null;
        }

        $roles = Role::all();
        $normalized = self::normalizeRoleName($roleName);

        return $roles->first(fn ($role) => self::normalizeRoleName($role->name) === $normalized)
            ?? $roles->first(fn ($role) => Str::contains(self::normalizeRoleName($role->name), $normalized));
    }

    public static function normalizeRoleName(string $roleName): string
    {
        $aliases = [
            'admin' => 'plant-manager',
            'super-admin' => 'super-admin-md',
            'md' => 'super-admin-md',
            'chemist' => 'lab-chemist',
            'qc' => 'lab-chemist',
            'destone' => 'destone-operator',
            'granulation' => 'granulation-operator',
            'kiln' => 'kiln-operator',
            'dispatch' => 'dispatch-commercial-staff',
        ];

        $slug = Str::slug($roleName);

        return $aliases[$slug] ?? $slug;
    }
}
