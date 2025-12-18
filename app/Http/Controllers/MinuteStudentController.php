<?php

namespace App\Http\Controllers;

use App\Models\Minute;
use App\Models\Student;
use App\Models\Violation;
use App\Models\Program;
use App\Models\ViolationType;
use App\Models\AdmissionCriterion;
use Illuminate\Http\Request;

class MinuteStudentController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(Minute $minute)
    {
        $students = Student::all();
        $programs = Program::all();
        $violationTypes = ViolationType::all();
        $criteria = AdmissionCriterion::all();

        return view('minutes.students.create', compact('minute', 'students', 'programs', 'violationTypes', 'criteria'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Minute $minute)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'violation_type_id' => 'required|exists:violation_types,id',
            'program_id' => 'required|exists:programs,id',
            'criteria_id' => 'required|exists:admission_criteria,id',
            'violation_date' => 'required|date',
        ]);

        // Create a new violation linked to the minute
        $violation = new Violation();
        $violation->minute_id = $minute->id;
        $violation->student_id = $request->student_id;
        $violation->violation_type_id = $request->violation_type_id;
        $violation->program_id = $request->program_id;
        $violation->criteria_id = $request->criteria_id;
        $violation->violation_date = $request->violation_date;
        $violation->status = 'pending'; // Default status
        $violation->save();

        return redirect()->route('minutes.show', $minute->id)
            ->with('success', 'تم إضافة الطالب للمذكرة وتوسجيل المخالفة بنجاح.');
    }
}
