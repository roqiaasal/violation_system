<?php

namespace App\Http\Controllers;

use App\Models\University;
use Illuminate\Http\Request;

class UniversityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $universities = University::all();
        return view('universities.index', compact('universities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('universities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255|unique:universities,name_ar',
            'name_en' => 'nullable|string|max:255|unique:universities,name_en',
            'email' => 'nullable|email|unique:universities,email',
            'phone' => 'nullable|string|max:10',
            'website' => 'nullable|url',
            'logo_url' => 'nullable|url',
        ]);

        University::create($request->all());

        return redirect()->route('universities.index')
            ->with('success', 'تم إنشاء الجامعة بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(University $university)
    {
        return view('universities.show', compact('university'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(University $university)
    {
        return view('universities.edit', compact('university'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, University $university)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255|unique:universities,name_ar,' . $university->id,
            'name_en' => 'nullable|string|max:255|unique:universities,name_en,' . $university->id,
            'email' => 'nullable|email|unique:universities,email,' . $university->id,
            'phone' => 'nullable|string|max:10',
            'website' => 'nullable|url',
            'logo_url' => 'nullable|url',
        ]);

        $university->update($request->all());

        return redirect()->route('universities.index')
            ->with('success', 'تم تحديث بيانات الجامعة بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(University $university)
    {
        $university->delete();

        return redirect()->route('universities.index')
            ->with('success', 'تم حذف الجامعة بنجاح.');
    }
}
