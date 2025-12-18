<?php

namespace App\Http\Controllers;

use App\Models\AdmissionCriterion;
use App\Models\Program;
use Illuminate\Http\Request;

class AdmissionCriterionController extends Controller
{
    public function index()
    {
        $criteria = AdmissionCriterion::with('program')->get();
        return view('admission_criteria.index', compact('criteria'));
    }

    public function create()
    {
        $programs = Program::all();
        return view('admission_criteria.create', compact('programs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'program_id' => 'required|exists:programs,id',
            'criteria_name' => 'required|string|max:255',
            'required_value' => 'nullable|string|max:255',
            'dedcription' => 'nullable|string',
            'is_mandatory' => 'boolean',
            'start_year' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        AdmissionCriterion::create($request->all());

        return redirect()->route('admission_criteria.index')
            ->with('success', 'تم إنشاء معيار القبول بنجاح.');
    }

    public function show(AdmissionCriterion $admissionCriterion)
    {
        $admissionCriterion->load('program', 'violations');
        return view('admission_criteria.show', compact('admissionCriterion'));
    }

    public function edit(AdmissionCriterion $admissionCriterion)
    {
        $programs = Program::all();
        return view('admission_criteria.edit', compact('admissionCriterion', 'programs'));
    }

    public function update(Request $request, AdmissionCriterion $admissionCriterion)
    {
        $request->validate([
            'program_id' => 'required|exists:programs,id',
            'criteria_name' => 'required|string|max:255',
            'required_value' => 'nullable|string|max:255',
            'dedcription' => 'nullable|string',
            'is_mandatory' => 'boolean',
            'start_year' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        $admissionCriterion->update($request->all());

        return redirect()->route('admission_criteria.index')
            ->with('success', 'تم تحديث معيار القبول بنجاح.');
    }

    public function destroy(AdmissionCriterion $admissionCriterion)
    {
        $admissionCriterion->delete();

        return redirect()->route('admission_criteria.index')
            ->with('success', 'تم حذف معيار القبول بنجاح.');
    }
}
