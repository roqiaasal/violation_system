<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * عرض قائمة الأدوار
     */
    public function index()
    {
        $roles = Role::withCount(['users', 'permissions'])->get();
        return view('roles.index', compact('roles'));
    }

    /**
     * عرض نموذج إنشاء دور جديد
     */
    public function create()
    {
        // تجميع الصلاحيات حسب الوحدة (module)
        $permissionsByModule = Permission::all()->groupBy('module');
        
        // أسماء الوحدات بالعربية
        $moduleNames = $this->getModuleNames();
        
        return view('roles.create', compact('permissionsByModule', 'moduleNames'));
    }

    /**
     * حفظ دور جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255|unique:roles,name_ar',
            'name_en' => 'nullable|string|max:255|unique:roles,name_en',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create([
            'name_ar' => $request->name_ar,
            'name_en' => $request->name_en,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true),
            'guard_name' => 'web',
        ]);

        // ربط الصلاحيات بالدور
        if ($request->has('permissions')) {
            $role->permissions()->attach($request->permissions, [
                'assgin_date' => now(),
            ]);
        }

        return redirect()->route('roles.index')
            ->with('success', 'تم إنشاء الدور بنجاح.');
    }

    /**
     * عرض تفاصيل دور
     */
    public function show(Role $role)
    {
        $role->load('users', 'permissions');
        
        // تجميع صلاحيات الدور حسب الوحدة
        $permissionsByModule = $role->permissions->groupBy('module');
        $moduleNames = $this->getModuleNames();
        
        return view('roles.show', compact('role', 'permissionsByModule', 'moduleNames'));
    }

    /**
     * عرض نموذج تعديل دور
     */
    public function edit(Role $role)
    {
        $permissionsByModule = Permission::all()->groupBy('module');
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        $moduleNames = $this->getModuleNames();
        
        return view('roles.edit', compact('role', 'permissionsByModule', 'rolePermissions', 'moduleNames'));
    }

    /**
     * تحديث دور
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255|unique:roles,name_ar,' . $role->id,
            'name_en' => 'nullable|string|max:255|unique:roles,name_en,' . $role->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update([
            'name_ar' => $request->name_ar,
            'name_en' => $request->name_en,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active', true),
        ]);

        // تحديث الصلاحيات
        $role->permissions()->detach();
        if ($request->has('permissions')) {
            $role->permissions()->attach($request->permissions, [
                'assgin_date' => now(),
            ]);
        }

        return redirect()->route('roles.index')
            ->with('success', 'تم تحديث الدور بنجاح.');
    }

    /**
     * حذف دور
     */
    public function destroy(Role $role)
    {
        // التحقق من عدم وجود مستخدمين مرتبطين
        if ($role->users()->count() > 0) {
            return redirect()->route('roles.index')
                ->with('error', 'لا يمكن حذف هذا الدور لأنه مرتبط بمستخدمين.');
        }

        $role->permissions()->detach();
        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'تم حذف الدور بنجاح.');
    }

    /**
     * الحصول على أسماء الوحدات بالعربية
     */
    private function getModuleNames(): array
    {
        return [
            'users' => 'المستخدمين',
            'roles' => 'الأدوار',
            'universities' => 'الجامعات',
            'faculties' => 'الكليات',
            'programs' => 'البرامج',
            'students' => 'الطلاب',
            'minutes' => 'المذكرات',
            'violations' => 'المخالفات',
            'exception_requests' => 'الطلبات الاستثنائية',
            'dashboard' => 'لوحة التحكم',
            'reports' => 'التقارير',
            'settings' => 'الإعدادات',
        ];
    }
}
