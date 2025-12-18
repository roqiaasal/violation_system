<?php

namespace App\Http\Controllers;

use App\Models\AcademicDegree;
use Illuminate\Http\Request;

class AcademicDegreeController extends Controller
{
    public function index()
    {
        $degrees = AcademicDegree::all();
        return view('academic_degrees.index', compact('degrees'));
    }

    public function create()
    {
        return view('academic_degrees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255|unique:academic_degrees,name_ar',
            'name_en' => 'nullable|string|max:255|unique:academic_degrees,name_en',
            'description' => 'nullable|string',
        ]);

        AcademicDegree::create($request->all());

        return redirect()->route('academic_degrees.index')
            ->with('success', 'تم إنشاء الدرجة الأكاديمية بنجاح.');
    }

    public function show(AcademicDegree $academicDegree)
    {
        $academicDegree->load('programs');
        return view('academic_degrees.show', compact('academicDegree'));
    }

    public function edit(AcademicDegree $academicDegree)
    {
        return view('academic_degrees.edit', compact('academicDegree'));
    }

    public function update(Request $request, AcademicDegree $academicDegree)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255|unique:academic_degrees,name_ar,' . $academicDegree->id,
            'name_en' => 'nullable|string|max:255|unique:academic_degrees,name_en,' . $academicDegree->id,
            'description' => 'nullable|string',
        ]);

        $academicDegree->update($request->all());

        return redirect()->route('academic_degrees.index')
            ->with('success', 'تم تحديث بيانات الدرجة الأكاديمية بنجاح.');
    }

    public function destroy(AcademicDegree $academicDegree)
    {
        $academicDegree->delete();

        return redirect()->route('academic_degrees.index')
            ->with('success', 'تم حذف الدرجة الأكاديمية بنجاح.');
    }
}
