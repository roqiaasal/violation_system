<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles; // مهم: لإضافة دعم الأدوار والصلاحيات
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * الحقول القابلة للملء.
     */
    protected $fillable = [
        'name',
        'job',
        'role_id',
        'user_name',
        'password',
        'email',
    ];

    /**
     * الحقول المخفية.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * نوع البيانات لبعض الحقول.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * علاقة المستخدم بالطلبات التي أنشأها.
     */
    public function createdExceptionRequests(): HasMany
    {
        return $this->hasMany(ExceptionRequest::class, 'created_by');
    }

    /**
     * علاقة المستخدم بالموافقات التي قام بها.
     */
    public function exceptionApprovals(): HasMany
    {
        return $this->hasMany(ExceptionApproval::class, 'approved_by');
    }

    /**
     * علاقة المستخدم بالدور.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * تحقق إن كان المستخدم أدمن.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin'); // يستخدم Spatie للتحقق
    }

    /**
     * تحقق إن كان المستخدم يمتلك صلاحية معينة.
     */
    public function hasPermission(string $permissionName): bool
    {
        if ($this->isAdmin()) {
            return true; // الأدمن يمتلك كل الصلاحيات
        }

        return $this->can($permissionName); // يستخدم Spatie للتحقق من الصلاحيات
    }
}
