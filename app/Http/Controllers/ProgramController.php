<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Faculty;
use App\Models\AcademicDegree;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::with('faculty', 'degree')->get();
        return view('programs.index', compact('programs'));
    }

    public function create()
    {
        $faculties = Faculty::all();
        $degrees = AcademicDegree::all();
        return view('programs.create', compact('faculties', 'degrees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'faculty_id' => 'required|exists:faculties,id',
            //'degree_id' => 'required|exists:academic_degrees,id',
            'start_year' => 'nullable|date',
            'is_active' => 'boolean',
            'min_high_school_average' => 'nullable|numeric',
            'available_seats' => 'nullable|integer',
        ]);

        Program::create($request->all());

        return redirect()->route('programs.index')
            ->with('success', 'تم إنشاء البرنامج بنجاح.');
    }

    public function show(Program $program)
    {
        $program->load('faculty', 'degree', 'admissionCriteria', 'nameHistory', 'violations');
        return view('programs.show', compact('program'));
    }

    public function edit(Program $program)
    {
        $faculties = Faculty::all();
        $degrees = AcademicDegree::all();
        return view('programs.edit', compact('program', 'faculties', 'degrees'));
    }

    public function update(Request $request, Program $program)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'faculty_id' => 'required|exists:faculties,id',
            'degree_id' => 'required|exists:academic_degrees,id',
            'start_year' => 'nullable|date',
            'is_active' => 'boolean',
            'min_high_school_average' => 'nullable|numeric',
            'available_seats' => 'nullable|integer',
        ]);

        $program->update($request->all());

        return redirect()->route('programs.index')
            ->with('success', 'تم تحديث بيانات البرنامج بنجاح.');
    }

    public function destroy(Program $program)
    {
        $program->delete();

        return redirect()->route('programs.index')
            ->with('success', 'تم حذف البرنامج بنجاح.');
    }
}
