<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
        'name_en',
        'guard_name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * المستخدمون المرتبطون بهذا الدور
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * الصلاحيات المرتبطة بهذا الدور
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permission')
            ->withPivot('assgin_date')
            ->withTimestamps();
    }

    /**
     * التحقق من امتلاك صلاحية معينة
     */
    public function hasPermission(string $permissionName): bool
    {
        return $this->permissions->contains('name_en', $permissionName);
    }

    /**
     * الحصول على الأدوار النشطة فقط
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
