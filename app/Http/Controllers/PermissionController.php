<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::all();
        return view('permissions.index', compact('permissions'));
    }

    public function create()
    {
        return view('permissions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255|unique:permissions,name_ar',
            'name_en' => 'nullable|string|max:255|unique:permissions,name_en',
        ]);

        Permission::create($request->all());

        return redirect()->route('permissions.index')
            ->with('success', 'تم إنشاء الصلاحية بنجاح.');
    }

    public function show(Permission $permission)
    {
        $permission->load('roles');
        return view('permissions.show', compact('permission'));
    }

    public function edit(Permission $permission)
    {
        return view('permissions.edit', compact('permission'));
    }

    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255|unique:permissions,name_ar,' . $permission->id,
            'name_en' => 'nullable|string|max:255|unique:permissions,name_en,' . $permission->id,
        ]);

        $permission->update($request->all());

        return redirect()->route('permissions.index')
            ->with('success', 'تم تحديث الصلاحية بنجاح.');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();

        return redirect()->route('permissions.index')
            ->with('success', 'تم حذف الصلاحية بنجاح.');
    }
}
