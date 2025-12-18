<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. تقليل طول الأعمدة القديمة لتناسب الـ Index
        // نستخدم try-catch لتجنب الأخطاء إذا كانت الأعمدة غير موجودة أو مختلفة
        try {
            DB::statement('ALTER TABLE roles MODIFY name_en VARCHAR(125)');
            DB::statement('ALTER TABLE permissions MODIFY name_en VARCHAR(125)');
        } catch (\Exception $e) {
            // تجاهل الخطأ في حال لم ينجح التعديل (مثلاً الجدول غير موجود)
        }

        // تحسين جدول الأدوار
        Schema::table('roles', function (Blueprint $table) {
            // تنظيف الأعمدة إذا كانت موجودة (من محاولة فاشلة سابقة) لإعادة إنشائها بشكل صحيح
            if (Schema::hasColumn('roles', 'guard_name')) {
                $table->dropColumn('guard_name');
            }
            // إنشاء العمود بطول 50 فقط لتوفير المساحة في الفهرس
            $table->string('guard_name', 50)->default('web')->after('name_en');

            if (!Schema::hasColumn('roles', 'description')) {
                $table->text('description')->nullable()->after('guard_name');
            }
            if (!Schema::hasColumn('roles', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('description');
            }
            
            // إضافة فهارس للبحث السريع
            // نتأكد أولاً من عدم وجود الفهرس
            // try {
            //     $table->dropUnique('roles_name_en_guard_name_unique');
            // } catch (\Exception $e) {}

            // $table->unique(['name_en', 'guard_name'], 'roles_name_en_guard_name_unique');
        });

        // تحسين جدول الصلاحيات
        Schema::table('permissions', function (Blueprint $table) {
            if (Schema::hasColumn('permissions', 'guard_name')) {
                $table->dropColumn('guard_name');
            }
            $table->string('guard_name', 50)->default('web')->after('name_en');

            if (Schema::hasColumn('permissions', 'module')) {
                $table->dropColumn('module');
            }
            $table->string('module', 50)->nullable()->after('guard_name');

            if (!Schema::hasColumn('permissions', 'description')) {
                $table->text('description')->nullable()->after('module');
            }
            
            // إضافة فهارس للبحث السريع
            // try {
            //     $table->dropUnique('permissions_name_en_guard_name_unique');
            // } catch (\Exception $e) {}
            
            // $table->unique(['name_en', 'guard_name'], 'permissions_name_en_guard_name_unique');
            
            if (!Schema::hasIndex('permissions', 'permissions_module_index')) {
                $table->index('module', 'permissions_module_index');
            }
        });

        // تحسين جدول العلاقة بين الأدوار والصلاحيات
        Schema::table('role_permission', function (Blueprint $table) {
            // إضافة فهرس فريد لمنع التكرار
            if (!Schema::hasIndex('role_permission', 'role_permission_unique')) {
                $table->unique(['role_id', 'permission_id'], 'role_permission_unique');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('roles', function (Blueprint $table) {
        //     try {
        //         $table->dropIndex('roles_name_en_guard_name_unique');
        //     } catch (\Exception $e) {}
        //     $table->dropColumn(['guard_name', 'description', 'is_active']);
        // });

        // Schema::table('permissions', function (Blueprint $table) {
        //     try {
        //         $table->dropIndex('permissions_name_en_guard_name_unique');
        //         $table->dropIndex('permissions_module_index');
        //     } catch (\Exception $e) {}
        //     $table->dropColumn(['guard_name', 'module', 'description']);
        // });

        Schema::table('role_permission', function (Blueprint $table) {
            try {
                $table->dropIndex('role_permission_unique');
            } catch (\Exception $e) {}
        });
    }
};
