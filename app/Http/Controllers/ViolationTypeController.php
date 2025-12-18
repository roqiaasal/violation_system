<?php

namespace App\Http\Controllers;

use App\Models\ViolationType;
use Illuminate\Http\Request;

class ViolationTypeController extends Controller
{
    public function index()
    {
        $types = ViolationType::all();
        return view('violation_types.index', compact('types'));
    }

    public function create()
    {
        return view('violation_types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        ViolationType::create($request->all());

        return redirect()->route('violation_types.index')
            ->with('success', 'تم إنشاء نوع المخالفة بنجاح.');
    }

    public function show(ViolationType $violationType)
    {
        $violationType->load('violations');
        return view('violation_types.show', compact('violationType'));
    }

    public function edit(ViolationType $violationType)
    {
        return view('violation_types.edit', compact('violationType'));
    }

    public function update(Request $request, ViolationType $violationType)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255',
            'name_en' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $violationType->update($request->all());

        return redirect()->route('violation_types.index')
            ->with('success', 'تم تحديث نوع المخالفة بنجاح.');
    }

    public function destroy(ViolationType $violationType)
    {
        $violationType->delete();

        return redirect()->route('violation_types.index')
            ->with('success', 'تم حذف نوع المخالفة بنجاح.');
    }
}
