<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
        'name_en',
        'guard_name',
        'module',
        'description',
    ];

    /**
     * الأدوار المرتبطة بهذه الصلاحية
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permission')
            ->withPivot('assgin_date')
            ->withTimestamps();
    }

    /**
     * تصفية الصلاحيات حسب الوحدة
     */
    public function scopeModule($query, string $module)
    {
        return $query->where('module', $module);
    }

    /**
     * الحصول على اسم الوحدة بالعربية
     */
    public function getModuleNameAttribute(): string
    {
        $modules = [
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

        return $modules[$this->module] ?? $this->module ?? 'عام';
    }
}
