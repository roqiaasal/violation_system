<?php

namespace App\Http\Controllers;

use App\Models\ExceptionApproval;
use App\Models\ExceptionRequest;
use App\Models\ApprovalAuthority;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExceptionApprovalController extends Controller
{
    public function index()
    {
        $approvals = ExceptionApproval::with('exceptionRequest', 'authority', 'approver')->get();
        return view('exception_approvals.index', compact('approvals'));
    }

    public function create()
    {
        $requests = ExceptionRequest::all();
        $authorities = ApprovalAuthority::all();
        $users = User::all();

        return view('exception_approvals.create', compact('requests', 'authorities', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'exception_request_id' => 'required|exists:exception_requests,id',
            'authority_id' => 'required|exists:approval_authorities,id',
            'approved_by' => 'required|exists:users,id',
            'decision' => 'required|string',
            'approval_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'attachment_type' => 'nullable|string',
            'attachment_path' => 'nullable|string',
        ]);

        ExceptionApproval::create($request->all());

        return redirect()->route('exception_approvals.index')
            ->with('success', 'تم إنشاء الموافقة بنجاح.');
    }

    public function show(ExceptionApproval $exceptionApproval)
    {
        $exceptionApproval->load('exceptionRequest', 'authority', 'approver');
        return view('exception_approvals.show', compact('exceptionApproval'));
    }

    public function edit(ExceptionApproval $exceptionApproval)
    {
        $requests = ExceptionRequest::all();
        $authorities = ApprovalAuthority::all();
        $users = User::all();

        return view('exception_approvals.edit', compact('exceptionApproval', 'requests', 'authorities', 'users'));
    }

    public function update(Request $request, ExceptionApproval $exceptionApproval)
    {
        $request->validate([
            'exception_request_id' => 'required|exists:exception_requests,id',
            'authority_id' => 'required|exists:approval_authorities,id',
            'approved_by' => 'required|exists:users,id',
            'decision' => 'required|string',
            'approval_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'attachment_type' => 'nullable|string',
            'attachment_path' => 'nullable|string',
        ]);

        $exceptionApproval->update($request->all());

        return redirect()->route('exception_approvals.index')
            ->with('success', 'تم تحديث الموافقة بنجاح.');
    }

    public function destroy(ExceptionApproval $exceptionApproval)
    {
        $exceptionApproval->delete();

        return redirect()->route('exception_approvals.index')
            ->with('success', 'تم حذف الموافقة بنجاح.');
    }
}
