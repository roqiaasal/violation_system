<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MinuteStudentProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'minute_id',
        'exception_request_id',
        'program_id',
        'criteria_id',
        'violation_type_id',
        'actual_value',
        'status',
        'violation_date',
    ];

    protected $casts = [
        'violation_date' => 'date',
    ];


    public function minute()  { return $this->belongsTo(Minute::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function program() { return $this->belongsTo(Program::class); }

    /**
     * الطالب المرتبط بالمخالفة.
     */
   /* public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }*/

    /**
     * المذكرة المرتبطة بالمخالفة.
     */
    /*public function minute(): BelongsTo
    {
        return $this->belongsTo(Minute::class);
    }*/

    /**
     * البرنامج الأكاديمي المرتبط بالمخالفة.
     */
    /*public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
    */
    /**
     * معيار القبول الذي تم انتهاكه.
     */
    public function criterion(): BelongsTo
    {
        return $this->belongsTo(AdmissionCriterion::class, 'criteria_id');
    }

    /**
     * نوع المخالفة.
     */
    public function violationType(): BelongsTo
    {
        return $this->belongsTo(ViolationType::class, 'violation_type_id');
    }

    /**
     * طلب الاستثناء المرتبط بالمخالفة (إذا وُجد).
     */
    public function exceptionRequest(): BelongsTo
    {
        return $this->belongsTo(ExceptionRequest::class, 'exception_request_id');
    }
}
