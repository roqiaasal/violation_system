<?php

namespace App\Http\Controllers;

use App\Models\ApprovalAuthority;
use Illuminate\Http\Request;

class ApprovalAuthorityController extends Controller
{
    public function index()
    {
        $authorities = ApprovalAuthority::all();
        return view('approval_authorities.index', compact('authorities'));
    }

    public function create()
    {
        return view('approval_authorities.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255|unique:approval_authorities,name_ar',
            'name_en' => 'nullable|string|max:255|unique:approval_authorities,name_en',
            'level_order' => 'required|integer',
        ]);

        ApprovalAuthority::create($request->all());

        return redirect()->route('approval_authorities.index')
            ->with('success', 'تم إنشاء سلطة الموافقة بنجاح.');
    }

    public function show(ApprovalAuthority $approvalAuthority)
    {
        $approvalAuthority->load('exceptionApprovals');
        return view('approval_authorities.show', compact('approvalAuthority'));
    }

    public function edit(ApprovalAuthority $approvalAuthority)
    {
        return view('approval_authorities.edit', compact('approvalAuthority'));
    }

    public function update(Request $request, ApprovalAuthority $approvalAuthority)
    {
        $request->validate([
            'name_ar' => 'required|string|max:255|unique:approval_authorities,name_ar,' . $approvalAuthority->id,
            'name_en' => 'nullable|string|max:255|unique:approval_authorities,name_en,' . $approvalAuthority->id,
            'level_order' => 'required|integer',
        ]);

        $approvalAuthority->update($request->all());

        return redirect()->route('approval_authorities.index')
            ->with('success', 'تم تحديث سلطة الموافقة بنجاح.');
    }

    public function destroy(ApprovalAuthority $approvalAuthority)
    {
        $approvalAuthority->delete();

        return redirect()->route('approval_authorities.index')
            ->with('success', 'تم حذف سلطة الموافقة بنجاح.');
    }
}
