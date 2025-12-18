<?php

namespace App\Http\Controllers;

use App\Models\Minute;
use App\Models\Program;
use App\Models\Student;
use App\Models\ViolationType;
use App\Models\University;
use App\Models\StudySystem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MinutesController extends Controller
{


    /* =========================
     | 1) عرض قائمة المذكرات
     ========================= */
    public function index()
    {
        $minutes = Minute::with('violations')
            ->latest()
            ->get();

        $universities = University::all();
        $study_systems  = StudySystem:: all();

        return view('minutes.index', compact('minutes', 'universities','study_systems'));
    }

    /* =========================
     | 2) صفحة إنشاء مذكرة
     ========================= */
    public function create()
    {
        $universities = University::with('faculties.programs')->get();
        $study_systems  = StudySystem:: all();
        $violationTypes = ViolationType::all();
        return view('minutes.create', compact('universities','study_systems','violationTypes'));
    }

    /* =========================
     | 3) حفظ مذكرة جديدة
     ========================= */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'meeting_date' => 'required|date',
            'program_ids'  => 'required|array|min:1',
            'program_ids.*'=> 'exists:programs,id',
            'file_path'    => 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'minute_id'    => 'nullable|string|max:50',
            'incoming_id'  => 'nullable|string|max:50',
            'entity'       => 'nullable|string|max:255',
        ]);

        /* رفع الملف */
        if ($request->hasFile('file_path')) {
            $fileName = time() . '_' . $request->file('file_path')->getClientOriginalName();
            $request->file('file_path')->move(public_path('uploads/attachments'), $fileName);
            $data['file_path'] = $fileName;
        }

        /* إنشاء المذكرة */
        $minute = Minute::create([
            'title'        => $data['title'],
            'meeting_date' => $data['meeting_date'],
            'program_id'   => json_encode($data['program_ids']),
            'minute_id'    => $data['minute_id'] ?? null,
            'incoming_id'  => $data['incoming_id'] ?? null,
            'entity'       => $data['entity'] ?? null,
            'file_path'    => $data['file_path'],
        ]);

        return redirect()
            ->route('minutes.students.create', $minute->id)
            ->with('success', 'تم إنشاء المذكرة بنجاح، يمكنك الآن إضافة الطلاب');
    }

    /* =========================
     | 4) صفحة إسناد الطلاب للمذكرة
     ========================= */
    public function showStudent($minuteId)
    {
        $minute = Minute::findOrFail($minuteId);

        $violations = ViolationType::where('is_active', 1)->get();
        $students   = Student::orderBy('full_name')->get();

        return view('violations.create', compact(
            'minute',
            'students',
            'violations'
        ));
    }

    /* =========================
     | 5) عرض تفاصيل المذكرة
     ========================= */
    public function show(Minute $minute)
    {
    $minute->load('violations.student', 'violations.violationType');

    $programs = [];
    if (!empty($minute->program_id)) {
        $programs = Program::whereIn(
            'id',
            json_decode($minute->program_id, true)
        )->pluck('name_ar')->toArray();
    }

    return view('minutes.show', compact('minute', 'programs'));
    }


    /* =========================
     | 6) تعديل مذكرة
     ========================= */
    public function edit(Minute $minute)
    {
        $universities = University::with('faculties.programs')->get();
        return view('minutes.edit', compact('minute', 'universities'));
    }

    /* =========================
     | 7) تحديث مذكرة
     ========================= */
    public function update(Request $request, Minute $minute)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'meeting_date' => 'required|date',
            'program_ids'  => 'required|array|min:1',
            'program_ids.*'=> 'exists:programs,id',
            'file_path'    => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
            'minute_id'    => 'nullable|string|max:50',
            'incoming_id'  => 'nullable|string|max:50',
            'entity'       => 'nullable|string|max:255',
        ]);

        /* تحديث الملف */
        if ($request->hasFile('file_path')) {
            if ($minute->file_path) {
                File::delete(public_path('uploads/attachments/' . $minute->file_path));
            }

            $fileName = time() . '_' . $request->file('file_path')->getClientOriginalName();
            $request->file('file_path')->move(public_path('uploads/attachments'), $fileName);
            $minute->file_path = $fileName;
        }

        $minute->update([
            'title'        => $data['title'],
            'meeting_date' => $data['meeting_date'],
            'program_id'   => json_encode($data['program_ids']),
            'minute_id'    => $data['minute_id'] ?? null,
            'incoming_id'  => $data['incoming_id'] ?? null,
            'entity'       => $data['entity'] ?? null,
        ]);

        return redirect()
            ->route('minutes.index')
            ->with('success', 'تم تحديث المذكرة بنجاح');
    }

    /* =========================
     | 8) حذف مذكرة
     ========================= */
    public function destroy(Minute $minute)
    {
        if ($minute->file_path) {
            File::delete(public_path('uploads/attachments/' . $minute->file_path));
        }

        $minute->delete();

        return redirect()
            ->route('minutes.index')
            ->with('success', 'تم حذف المذكرة بنجاح');
    }

    public function storeTemp(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'meeting_date' => 'required|date',
            'university_id' => 'required|exists:universities,id',
            'faculty_id' => 'required|exists:faculties,id',
            'program_ids' => 'required|array|min:1',
            'minute_id' => 'nullable|string',
            'incoming_id' => 'nullable|string',
            'entity' => 'nullable|string',
            'file_path' => 'required|file',
        ]);

        // رفع الملف مؤقتًا
        $data['file_path'] = $request->file('file_path')->store('temp/minutes');

        // تخزين بيانات المذكرة في Session
        session(['minute_data' => $data]);

        return redirect()->route('students.create');
    }

}
