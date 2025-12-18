<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExceptionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_no',
        'violation_type_id',
        'created_by',
        'reason',
        'request_attachment',
        'request_date',
        'status',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    // من أنشأ الطلب
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // نوع المخالفة
    public function violationType(): BelongsTo
    {
        return $this->belongsTo(ViolationType::class, 'violation_type_id');
    }

    // الموافقات على الطلب
    public function approvals(): HasMany
    {
        return $this->hasMany(ExceptionApproval::class);
    }
}
