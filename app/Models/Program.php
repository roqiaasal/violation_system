<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
        'name_en',
        'faculty_id',
        'start_year',
        'is_active',
        'degree_id',
        'min_high_school_average',
        'available_seats',
    ];

    protected $casts = [
        'start_year' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Get the faculty that owns the program.
     */
    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    /**
     * Get the academic degree for the program.
     */
    public function degree(): BelongsTo
    {
        return $this->belongsTo(AcademicDegree::class, 'degree_id');
    }

    /**
     * Get the admission criteria for the program.
     */
    public function admissionCriteria(): HasMany
    {
        return $this->hasMany(AdmissionCriterion::class);
    }

    /**
     * Get the name history for the program.
     */
    public function nameHistory(): HasMany
    {
        return $this->hasMany(ProgramNameHistory::class);
    }

    /**
     * Get the violations for the program.
     */
    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class);
    }
}
