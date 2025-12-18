<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdmissionCriterion extends Model
{
    use HasFactory;

    protected $table = 'admission_criteria';

    protected $fillable = [
        'program_id',
        'criteria_name',
        'required_value',
        'dedcription',
        'is_mandatory',
        'start_year',
        'is_active',
    ];

    protected $casts = [
        'is_mandatory' => 'boolean',
        'start_year' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the program that owns the criterion.
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Get the violations that are based on this criterion.
     */
    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class, 'criteria_id');
    }
}

