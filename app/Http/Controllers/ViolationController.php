<?php

namespace App\Http\Controllers;

use App\Models\Violation;
use App\Models\Student;
use App\Models\Program;
use App\Models\AdmissionCriterion;
use App\Models\ViolationType;
use Illuminate\Http\Request;

class ViolationController extends Controller
{
    public function index()
    {
        $violations = Violation::with('student', 'program', 'criterion', 'violationType', 'exceptionRequest')->get();
        return view('violations.index', compact('violations'));
    }

    public function create()
    {
        $students = Student::all();
        $programs = Program::all();
        $criteria = AdmissionCriterion::all();
        $types = ViolationType::all();

        return view('violations.create', compact('students', 'programs', 'criteria', 'types'));
    }

   /* public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'program_id' => 'required|exists:programs,id',
            'criteria_id' => 'required|exists:admission_criteria,id',
            'violation_type_id' => 'required|exists:violation_types,id',
            'actual_value' => 'nullable|string',
            'status' => 'nullable|string',
            'violation_date' => 'nullable|date',
        ]);

        Violation::create($request->all());

        return redirect()->route('violations.index')
            ->with('success', 'تم إنشاء المخالفة بنجاح.');
    }*/


 public function store(Request $request)
    {
    $request->validate([
        'violation_type' => 'required',
        'students' => 'required|array',
    ]);

    foreach ($request->students as $student_id) {
        Violation::create([
            'student_id' => $student_id,
            'violation_type_id' => $request->violation_type,
        ]);
    }

    return redirect()->back()->with('success', 'تم تسجيل المخالفات بنجاح.');
    }


    public function show(Violation $violation)
    {
        $violation->load('student', 'program', 'criterion', 'violationType', 'exceptionRequest');
        return view('violations.show', compact('violation'));
    }

    public function edit(Violation $violation)
    {
        $students = Student::all();
        $programs = Program::all();
        $criteria = AdmissionCriterion::all();
        $types = ViolationType::all();

        return view('violations.edit', compact('violation', 'students', 'programs', 'criteria', 'types'));
    }

    public function update(Request $request, Violation $violation)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'program_id' => 'required|exists:programs,id',
            'criteria_id' => 'required|exists:admission_criteria,id',
            'violation_type_id' => 'required|exists:violation_types,id',
            'actual_value' => 'nullable|string',
            'status' => 'nullable|string',
            'violation_date' => 'nullable|date',
        ]);

        $violation->update($request->all());

        return redirect()->route('violations.index')
            ->with('success', 'تم تحديث المخالفة بنجاح.');
    }

    public function destroy(Violation $violation)
    {
        $violation->delete();

        return redirect()->route('violations.index')
            ->with('success', 'تم حذف المخالفة بنجاح.');
    }
}
