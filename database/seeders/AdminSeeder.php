<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // 1. إنشاء دور مدير النظام
        $adminRole = Role::updateOrCreate(
            ['name_en' => 'Admin'],
            [
                'name_ar' => 'مدير النظام',
                'description' => 'المدير المسؤول عن النظام بالكامل',
                'is_active' => true,
                'guard_name' => 'web',
            ]
        );

        // 2. منح كافة الصلاحيات للمدير
        $allPermissions = Permission::all(); // يجب تشغيل PermissionSeeder أولاً
        
        if ($allPermissions->count() > 0) {
            $adminRole->permissions()->sync($allPermissions->pluck('id'));
        }

        // 3. إنشاء حساب المدير
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'job' => 'مدير النظام',
                'role_id' => $adminRole->id, // استخدام ID الدور المنشأ
                'user_name' => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );
        
        $this->command->info('✅ تم إنشاء حساب المدير (admin@gmail.com / admin123) مع الصلاحيات الكاملة.');
    }
}
