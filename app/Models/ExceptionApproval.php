<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExceptionApproval extends Model
{
    use HasFactory;

    protected $fillable = [
        'exception_request_id',
        'authority_id',
        'approved_by',
        'decision',
        'approval_date',
        'notes',
        'attachment_type',
        'attachment_path',
    ];

    protected $casts = [
        'approval_date' => 'date',
    ];

    /**
     * Get the exception request that was approved.
     */
    public function exceptionRequest(): BelongsTo
    {
        return $this->belongsTo(ExceptionRequest::class);
    }

    /**
     * Get the authority that made the approval.
     */
    public function authority(): BelongsTo
    {
        return $this->belongsTo(ApprovalAuthority::class, 'authority_id');
    }

    /**
     * Get the user who made the approval.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
