<?php

namespace App\Http\Controllers;

use App\Models\ProgramNameHistory;
use App\Models\Program;
use Illuminate\Http\Request;

class ProgramNameHistoryController extends Controller
{
    public function index()
    {
        $histories = ProgramNameHistory::with('program')->get();
        return view('program_name_histories.index', compact('histories'));
    }

    public function create()
    {
        $programs = Program::all();
        return view('program_name_histories.create', compact('programs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'new_name' => 'required|string|max:255',
            'start_year' => 'nullable|date',
            'is_active' => 'boolean',
            'program_id' => 'required|exists:programs,id',
        ]);

        ProgramNameHistory::create($request->all());

        return redirect()->route('program_name_histories.index')
            ->with('success', 'تم إنشاء سجل اسم البرنامج بنجاح.');
    }

    public function show(ProgramNameHistory $programNameHistory)
    {
        $programNameHistory->load('program');
        return view('program_name_histories.show', compact('programNameHistory'));
    }

    public function edit(ProgramNameHistory $programNameHistory)
    {
        $programs = Program::all();
        return view('program_name_histories.edit', compact('programNameHistory', 'programs'));
    }

    public function update(Request $request, ProgramNameHistory $programNameHistory)
    {
        $request->validate([
            'new_name' => 'required|string|max:255',
            'start_year' => 'nullable|date',
            'is_active' => 'boolean',
            'program_id' => 'required|exists:programs,id',
        ]);

        $programNameHistory->update($request->all());

        return redirect()->route('program_name_histories.index')
            ->with('success', 'تم تحديث سجل اسم البرنامج بنجاح.');
    }

    public function destroy(ProgramNameHistory $programNameHistory)
    {
        $programNameHistory->delete();

        return redirect()->route('program_name_histories.index')
            ->with('success', 'تم حذف سجل اسم البرنامج بنجاح.');
    }
}
