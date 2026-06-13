<?php

namespace App\Http\Middleware;

use App\Support\RolePermissionMap;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckLogin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('logged_in')) {
            return redirect()->route('login');
        }

        $routeName = $request->route()?->getName();
        $required = $this->requiredPermission($routeName, $request->path());

        if ($required && !$this->isAllowed(session('active_role'), $required)) {
            if ($routeName === 'admin.dashboard') {
                abort(403, 'You do not have permission to access this page.');
            }

            return redirect()->route('admin.dashboard')
                ->with('error', 'You do not have permission to access that page.');
        }

        return $next($request);
    }

    private function isAllowed(?string $role, array $required): bool
    {
        foreach ($required as $module => $actions) {
            if (RolePermissionMap::roleCan($role, $module, $actions)) {
                return true;
            }
        }

        return false;
    }

    private function requiredPermission(?string $routeName, string $path): ?array
    {
        if (str_starts_with($path, 'roles')) {
            return ['user-management' => ['full', 'view', 'create', 'edit', 'delete']];
        }

        if (str_starts_with($path, 'employees')) {
            return ['employees' => ['full', 'view', 'create', 'edit', 'delete']];
        }

        if (!$routeName) {
            return null;
        }

        return match (true) {
            $routeName === 'admin.dashboard' => ['dashboard' => ['full', 'view', 'own']],
            str_starts_with($routeName, 'grn.') || $routeName === 'grn.index' => ['raw-materials' => ['full', 'view', 'create', 'edit', 'delete']],
            str_starts_with($routeName, 'kiln.discharge.store') => ['kiln-log-add-bag-row' => ['full', 'create']],
            str_starts_with($routeName, 'kiln.discharge.destroy') => ['kiln-log-add-bag-row' => ['full', 'delete']],
            str_starts_with($routeName, 'kiln.discharge.quality') => ['kiln-log-mbd-ctc' => ['full', 'enter', 'edit']],
            str_starts_with($routeName, 'kiln.') => [
                'kiln-log-add-bag-row' => ['full', 'view', 'create', 'own'],
                'kiln-log-mbd-ctc' => ['full', 'view', 'enter', 'edit'],
            ],
            str_starts_with($routeName, 'destone.') => ['destone' => ['full', 'view', 'create', 'edit', 'delete']],
            str_starts_with($routeName, 'granulation.') => ['granulation' => ['full', 'view', 'create', 'edit', 'delete']],
            str_starts_with($routeName, 'qc.coa') => [
                'coa-create-fill' => ['full', 'view', 'create', 'edit'],
                'coa-authorize' => ['full', 'view', 'authorize'],
            ],
            str_starts_with($routeName, 'qc.kiln-lab') => ['kiln-log-mbd-ctc' => ['full', 'enter', 'edit']],
            str_starts_with($routeName, 'qc.') || $routeName === 'qc.index' => [
                'lab-test-enter-values' => ['full', 'view', 'enter', 'edit'],
                'lab-test-approve' => ['full', 'view', 'approve'],
                'kiln-log-mbd-ctc' => ['full', 'view', 'enter', 'edit'],
            ],
            $routeName === 'dispatch.index' || str_starts_with($routeName, 'dispatch.') => [
                'dispatch' => ['full', 'view', 'create', 'edit', 'delete'],
                'grade-distribution' => ['full', 'view', 'enter', 'edit'],
            ],
            $routeName === 'reports.index' => ['reports' => ['full', 'view']],
            str_starts_with($routeName, 'masters.') => ['master-menu' => ['full', 'view', 'create', 'edit', 'delete']],
            default => null,
        };
    }
}
