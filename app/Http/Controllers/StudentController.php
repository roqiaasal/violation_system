<?php

namespace App\Http\Controllers;

use App\Models\Minute;
use App\Models\Student;
use App\Models\Violation;
use App\Models\ViolationType;
use App\Models\MinuteStudentProgram;
use App\Models\StudySystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * عرض جميع الطلاب
     */
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    /**
     * عرض نموذج إنشاء طالب جديد
     */
    public function create()
    {
        $study_systems = StudySystem::all();
        $violation_types = ViolationType::all();
        return view('students.create', compact('study_systems', 'violation_types'));
    }

    /**
     * تخزين طالب واحد
     */
    
    /**
     * تخزين عدة طلاب مرة واحدة
     */



    public function step1Store(Request $request)
{
    $data = $request->validate([
        'title' => 'required',
        'meeting_date' => 'required|date',
        'minute_id' => 'nullable',
        'incoming_id' => 'nullable',
        'entity' => 'nullable',
        'file_path' => 'required|file',
    ]);

    $data['file_path'] = $request->file('file_path')->store('minutes');

    session(['wizard.minute' => $data]);

    return redirect()->route('wizard.step2');
}

public function step2Store(Request $request)
{
    $request->validate([
        'program_ids' => 'required|array'
    ]);

    session(['wizard.programs' => $request->program_ids]);

    return redirect()->route('wizard.step3');
}

public function step3Store(Request $request)
{
    $request->validate([
        'students' => 'required|array'
    ]);

    session(['wizard.students' => $request->students]);

    return redirect()->route('wizard.review');
}

 public function store(Request $request)
{
    $data = $request->validate([

        'minute.title'        => 'required|string',
        'minute.entity'       => 'required|string',
        'minute.meeting_date' => 'required|date',
        'minute.incoming_id'  => 'nullable|numeric',
        'minute.minute_id'    => 'nullable|numeric',
        'minute.file_path'    => 'required|file|mimes:pdf',

        'program_ids'         => 'nullable|array',

        'students'                        => 'required|array|min:1',
        'students.*.full_name'            => 'required|string',
        'students.*.seating_no'            => 'required|numeric',
        'students.*.national_id'           => 'required|numeric',
        'students.*.gender'                => 'nullable|string',
        'students.*.academic_year'         => 'required|numeric',
        'students.*.high_school_average'   => 'required|numeric',
        'students.*.total_score'           => 'nullable|numeric',
        'students.*.study_system_id'       => 'required|numeric',
        'students.*.violation_type_id'     => 'required|numeric',
    ]);

    DB::transaction(function () use ($data, $request) {

        $filePath = $request->file('minute.file_path')->store('minutes');

        $minute = Minute::create([
            'title'        => $data['minute']['title'],
            'entity'       => $data['minute']['entity'],
            'meeting_date' => $data['minute']['meeting_date'],
            'incoming_id'  => $data['minute']['incoming_id'] ?? null,
            'minute_id'    => $data['minute']['minute_id'] ?? null,
            'file_path'    => $filePath,

            'program_id'   => json_encode($data['program_ids'] ?? []),
        ]);

        foreach ($data['students'] as $studentData) {

            $student = Student::create([
                'full_name'              => $studentData['full_name'],
                'seating_no'             => $studentData['seating_no'],
                'national_id'            => $studentData['national_id'],
                'gender'                 => $studentData['gender'] ?? null,
                'academic_year'          => $studentData['academic_year'],
                'high_school_average'    => $studentData['high_school_average'],
                'total_score'            => $studentData['total_score'] ?? null,
                'study_system_id'        => $studentData['study_system_id'],
            ]);

            MinuteStudentProgram::create([
                'minute_id'         => $minute->id,
                'student_id'        => $student->id,
                'violation_type_id' => $studentData['violation_type_id'],
                'program_id'        => null, 
                'status'            => 'active',
            ]);
        }
    });

    return redirect()
        ->route('minutes.index')
        ->with('success', 'تم حفظ المذكرة والطلاب وربطهم بنجاح');
}



    /**
     * عرض تفاصيل طالب محدد
     */
    public function show(Student $student)
    {
        $student->load('violations');
        return view('students.show', compact('student'));
    }

    /**
     * عرض نموذج تعديل طالب
     */
    public function edit(Student $student)
    {
        $study_systems = StudySystem::all();
        return view('students.edit', compact('student', 'study_systems'));
    }

    /**
     * تحديث بيانات طالب
     */
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'full_name' => 'nullable|string|max:255',
            'study_system_id' => 'required|integer|exists:study_systems,id',
            'national_id' => 'nullable|string|max:255',
            'high_school_average' => 'nullable|numeric',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'تم تحديث بيانات الطالب بنجاح.');
    }

    /**
     * حذف طالب
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'تم حذف الطالب بنجاح.');
    }
}
