<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApprovalAuthority extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
        'name_en',
        'level_order',
    ];

    /**
     * Get the exception approvals made by this authority.
     */
    public function exceptionApprovals(): HasMany
    {
        return $this->hasMany(ExceptionApproval::class, 'authority_id');
    }
}

