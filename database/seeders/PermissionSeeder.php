<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // إدارة المستخدمين
            [
                'name_ar' => 'عرض المستخدمين',
                'name_en' => 'view_users',
                'module' => 'users',
                'description' => 'عرض قائمة المستخدمين وتفاصيلهم',
            ],
            [
                'name_ar' => 'إضافة مستخدم',
                'name_en' => 'create_users',
                'module' => 'users',
                'description' => 'إنشاء مستخدمين جدد في النظام',
            ],
            [
                'name_ar' => 'تعديل مستخدم',
                'name_en' => 'edit_users',
                'module' => 'users',
                'description' => 'تعديل بيانات المستخدمين',
            ],
            [
                'name_ar' => 'حذف مستخدم',
                'name_en' => 'delete_users',
                'module' => 'users',
                'description' => 'حذف المستخدمين من النظام',
            ],

            // إدارة الأدوار
            [
                'name_ar' => 'عرض الأدوار',
                'name_en' => 'view_roles',
                'module' => 'roles',
                'description' => 'عرض قائمة الأدوار وتفاصيلها',
            ],
            [
                'name_ar' => 'إضافة دور',
                'name_en' => 'create_roles',
                'module' => 'roles',
                'description' => 'إنشاء أدوار جديدة',
            ],
            [
                'name_ar' => 'تعديل دور',
                'name_en' => 'edit_roles',
                'module' => 'roles',
                'description' => 'تعديل الأدوار وصلاحياتها',
            ],
            [
                'name_ar' => 'حذف دور',
                'name_en' => 'delete_roles',
                'module' => 'roles',
                'description' => 'حذف الأدوار من النظام',
            ],

            // إدارة الجامعات
            [
                'name_ar' => 'عرض الجامعات',
                'name_en' => 'view_universities',
                'module' => 'universities',
                'description' => 'عرض قائمة الجامعات',
            ],
            [
                'name_ar' => 'إضافة جامعة',
                'name_en' => 'create_universities',
                'module' => 'universities',
                'description' => 'إضافة جامعات جديدة',
            ],
            [
                'name_ar' => 'تعديل جامعة',
                'name_en' => 'edit_universities',
                'module' => 'universities',
                'description' => 'تعديل بيانات الجامعات',
            ],
            [
                'name_ar' => 'حذف جامعة',
                'name_en' => 'delete_universities',
                'module' => 'universities',
                'description' => 'حذف الجامعات',
            ],

            // إدارة الكليات
            [
                'name_ar' => 'عرض الكليات',
                'name_en' => 'view_faculties',
                'module' => 'faculties',
                'description' => 'عرض قائمة الكليات',
            ],
            [
                'name_ar' => 'إضافة كلية',
                'name_en' => 'create_faculties',
                'module' => 'faculties',
                'description' => 'إضافة كليات جديدة',
            ],
            [
                'name_ar' => 'تعديل كلية',
                'name_en' => 'edit_faculties',
                'module' => 'faculties',
                'description' => 'تعديل بيانات الكليات',
            ],
            [
                'name_ar' => 'حذف كلية',
                'name_en' => 'delete_faculties',
                'module' => 'faculties',
                'description' => 'حذف الكليات',
            ],

            // إدارة البرامج
            [
                'name_ar' => 'عرض البرامج',
                'name_en' => 'view_programs',
                'module' => 'programs',
                'description' => 'عرض قائمة البرامج الدراسية',
            ],
            [
                'name_ar' => 'إضافة برنامج',
                'name_en' => 'create_programs',
                'module' => 'programs',
                'description' => 'إضافة برامج دراسية جديدة',
            ],
            [
                'name_ar' => 'تعديل برنامج',
                'name_en' => 'edit_programs',
                'module' => 'programs',
                'description' => 'تعديل بيانات البرامج',
            ],
            [
                'name_ar' => 'حذف برنامج',
                'name_en' => 'delete_programs',
                'module' => 'programs',
                'description' => 'حذف البرامج الدراسية',
            ],

            // إدارة الطلاب
            [
                'name_ar' => 'عرض الطلاب',
                'name_en' => 'view_students',
                'module' => 'students',
                'description' => 'عرض قائمة الطلاب وبياناتهم',
            ],
            [
                'name_ar' => 'إضافة طالب',
                'name_en' => 'create_students',
                'module' => 'students',
                'description' => 'إضافة طلاب جدد',
            ],
            [
                'name_ar' => 'تعديل طالب',
                'name_en' => 'edit_students',
                'module' => 'students',
                'description' => 'تعديل بيانات الطلاب',
            ],
            [
                'name_ar' => 'حذف طالب',
                'name_en' => 'delete_students',
                'module' => 'students',
                'description' => 'حذف الطلاب من النظام',
            ],

            // إدارة المذكرات
            [
                'name_ar' => 'عرض المذكرات',
                'name_en' => 'view_minutes',
                'module' => 'minutes',
                'description' => 'عرض قائمة المذكرات',
            ],
            [
                'name_ar' => 'إضافة مذكرة',
                'name_en' => 'create_minutes',
                'module' => 'minutes',
                'description' => 'إنشاء مذكرات جديدة',
            ],
            [
                'name_ar' => 'تعديل مذكرة',
                'name_en' => 'edit_minutes',
                'module' => 'minutes',
                'description' => 'تعديل المذكرات',
            ],
            [
                'name_ar' => 'حذف مذكرة',
                'name_en' => 'delete_minutes',
                'module' => 'minutes',
                'description' => 'حذف المذكرات',
            ],

            // إدارة المخالفات
            [
                'name_ar' => 'عرض المخالفات',
                'name_en' => 'view_violations',
                'module' => 'violations',
                'description' => 'عرض قائمة المخالفات',
            ],
            [
                'name_ar' => 'إضافة مخالفة',
                'name_en' => 'create_violations',
                'module' => 'violations',
                'description' => 'تسجيل مخالفات جديدة',
            ],
            [
                'name_ar' => 'تعديل مخالفة',
                'name_en' => 'edit_violations',
                'module' => 'violations',
                'description' => 'تعديل المخالفات',
            ],
            [
                'name_ar' => 'حذف مخالفة',
                'name_en' => 'delete_violations',
                'module' => 'violations',
                'description' => 'حذف المخالفات',
            ],

            // إدارة الطلبات الاستثنائية
            [
                'name_ar' => 'عرض الطلبات الاستثنائية',
                'name_en' => 'view_exception_requests',
                'module' => 'exception_requests',
                'description' => 'عرض الطلبات الاستثنائية',
            ],
            [
                'name_ar' => 'إضافة طلب استثنائي',
                'name_en' => 'create_exception_requests',
                'module' => 'exception_requests',
                'description' => 'تقديم طلبات استثنائية',
            ],
            [
                'name_ar' => 'تعديل طلب استثنائي',
                'name_en' => 'edit_exception_requests',
                'module' => 'exception_requests',
                'description' => 'تعديل الطلبات الاستثنائية',
            ],
            [
                'name_ar' => 'حذف طلب استثنائي',
                'name_en' => 'delete_exception_requests',
                'module' => 'exception_requests',
                'description' => 'حذف الطلبات الاستثنائية',
            ],
            [
                'name_ar' => 'الموافقة على الطلبات',
                'name_en' => 'approve_exception_requests',
                'module' => 'exception_requests',
                'description' => 'الموافقة أو الرفض على الطلبات الاستثنائية',
            ],

            // صلاحيات عامة
            [
                'name_ar' => 'الوصول للوحة التحكم',
                'name_en' => 'access_dashboard',
                'module' => 'dashboard',
                'description' => 'الوصول إلى لوحة التحكم الرئيسية',
            ],
            [
                'name_ar' => 'عرض التقارير',
                'name_en' => 'view_reports',
                'module' => 'reports',
                'description' => 'عرض التقارير والإحصائيات',
            ],
            [
                'name_ar' => 'تصدير التقارير',
                'name_en' => 'export_reports',
                'module' => 'reports',
                'description' => 'تصدير التقارير بصيغ مختلفة',
            ],
            [
                'name_ar' => 'إدارة الإعدادات',
                'name_en' => 'manage_settings',
                'module' => 'settings',
                'description' => 'تعديل إعدادات النظام',
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name_en' => $permission['name_en']],
                [
                    'name_ar' => $permission['name_ar'],
                    'module' => $permission['module'],
                    'description' => $permission['description'],
                    'guard_name' => 'web',
                ]
            );
        }

        $this->command->info('✅ تم إنشاء ' . count($permissions) . ' صلاحية بنجاح!');
    }
}
