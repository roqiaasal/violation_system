<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Minute extends Model
{
    protected $fillable = ['title', 'meeting_date', 'file_path','program_id','minute_id','incoming_id','entity'];



    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class, 'minute_student_programs', 'minute_id', 'program_id');
    }

    public function violations()
    {
        return $this->hasMany(MinuteStudentProgram::class);
    }

    public function students()
    {
        return $this->hasManyThrough(Student::class, MinuteStudentProgram::class, 'minute_id', 'id', 'id', 'student_id');
    }

     public function minutePrograms()
    {
        return $this->hasMany(MinuteStudentProgram::class);
    }

    protected $casts = [
        'program' => 'array',
        'meeting_date' => 'date',
    ];
}
