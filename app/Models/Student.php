<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'last_name',
        'seating_no',
        'graduation_year',
        'total_scores',
        'study_system_id',
        'gender',
        'national_id',
        'birth_date',
        'high_school_average',
        'admission_date',
        'status',
        'academic_year',
        'total_score',
    ];

    protected $casts = [
        'graduation_year' => 'date',
        'birth_date' => 'date',
        'admission_date' => 'date',
    ];

    /**
     * Get the violations for the student.
     */

    public function minutePrograms()
    {
        return $this->hasMany(MinuteStudentProgram::class);
    }

    public function violations(): HasMany
    {
        return $this->hasMany(MinuteStudentProgram::class);
    }

    public function studySystem(): BelongsTo
    {
        return $this->belongsTo(StudySystem::class);
    }
}
