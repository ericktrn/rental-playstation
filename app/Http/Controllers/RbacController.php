<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RbacController extends Controller
{
    public function index(): View
    {
        $roles = Role::with(['permissions', 'users'])->orderBy('id')->get();
        $permissionsByModule = Permission::orderBy('module')->orderBy('id')->get()->groupBy('module');

        return view('rbac.index', compact('roles', 'permissionsByModule'));
    }

    public function storeRole(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:80', 'unique:roles,slug'],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $slug = ! empty($validated['slug'])
            ? Str::slug($validated['slug'], '_')
            : Str::slug($validated['name'], '_');

        if (Role::where('slug', $slug)->exists()) {
            return back()->withInput()->with('error', 'Kode/Slug role sudah digunakan.');
        }

        $role = Role::create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'is_system' => false,
        ]);

        if (! empty($validated['permissions'])) {
            $role->permissions()->sync($validated['permissions']);
        }

        return redirect()->route('rbac.index')
            ->with('success', 'Role "' . $role->name . '" berhasil ditambahkan beserta hak aksesnya.');
    }

    public function updateRole(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $role->update([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route('rbac.index')
            ->with('success', 'Informasi role "' . $role->name . '" berhasil diperbarui.');
    }

    public function syncPermissions(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $permissionIds = $validated['permissions'] ?? [];

        // Keep rbac.manage on super_admin so admin never locks themselves out
        if ($role->slug === 'super_admin') {
            $rbacPerm = Permission::where('slug', 'rbac.manage')->first();
            if ($rbacPerm && ! in_array($rbacPerm->id, $permissionIds)) {
                $permissionIds[] = $rbacPerm->id;
            }
        }

        $role->permissions()->sync($permissionIds);

        return redirect()->route('rbac.index')
            ->with('success', 'Matriks hak akses (RBAC) untuk role "' . $role->name . '" berhasil disimpan.');
    }

    public function destroyRole(Role $role): RedirectResponse
    {
        if ($role->is_system) {
            return redirect()->route('rbac.index')
                ->with('error', 'Role sistem utama ("' . $role->name . '") tidak dapat dihapus.');
        }

        if ($role->users()->count() > 0) {
            return redirect()->route('rbac.index')
                ->with('error', 'Role "' . $role->name . '" masih digunakan oleh ' . $role->users()->count() . ' pengguna. Pindahkan role pengguna terlebih dahulu.');
        }

        $name = $role->name;
        $role->permissions()->detach();
        $role->delete();

        return redirect()->route('rbac.index')
            ->with('success', 'Role "' . $name . '" berhasil dihapus.');
    }
}
