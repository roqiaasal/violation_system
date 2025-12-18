<?php

namespace App\Http\Controllers;

use App\Models\ExceptionRequest;
use App\Models\ViolationType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExceptionRequestController extends Controller
{
    // عرض قائمة الطلبات
    public function index()
    {
        $requests = ExceptionRequest::with('creator', 'violationType')->get();
        return view('exception_requests.index', compact('requests'));
    }

    // نموذج إنشاء طلب جديد
    public function create()
    {
        $violationTypes = ViolationType::where('is_active', 1)->get();
        return view('exception_requests.create', compact('violationTypes'));
    }

    // حفظ طلب جديد
    public function store(Request $request)
    {
        $request->validate([
            'violation_type_id' => 'required|exists:violation_types,id',
            'reason' => 'required|string',
            'request_attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $requestData = [
            'violation_type_id' => $request->violation_type_id,
            'reason' => $request->reason,
            'created_by' => Auth::id(),
            'status' => 'قيد المراجعة',
        ];

        if ($request->hasFile('request_attachment')) {
            $file = $request->file('request_attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/attachments'), $filename);
            $requestData['request_attachment'] = $filename;
        }

        ExceptionRequest::create($requestData);

        return redirect()->route('exception_requests.index')
            ->with('success', 'تم إنشاء طلب الاستثناء بنجاح.');
    }

    // عرض تفاصيل الطلب
    public function show($id)
    {
        $exceptionRequest = ExceptionRequest::with('creator', 'violationType')->findOrFail($id);
        return view('exception_requests.show', compact('exceptionRequest'));
    }

    // نموذج تعديل الطلب
    public function edit($id)
    {
        $exceptionRequest = ExceptionRequest::findOrFail($id);
        $violationTypes = ViolationType::where('is_active', 1)->get();

        return view('exception_requests.edit', compact('exceptionRequest', 'violationTypes'));
    }

    // تحديث بيانات الطلب
    public function update(Request $request, $id)
    {
        $request->validate([
            'violation_type_id' => 'required|exists:violation_types,id',
            'reason' => 'required|string',
            'status' => 'nullable|string',
        ]);

        $exceptionRequest = ExceptionRequest::findOrFail($id);

        $exceptionRequest->violation_type_id = $request->violation_type_id;
        $exceptionRequest->reason = $request->reason;
        $exceptionRequest->status = $request->status ?? $exceptionRequest->status;

        if ($request->hasFile('request_attachment')) {
            $file = $request->file('request_attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/attachments'), $filename);
            $exceptionRequest->request_attachment = $filename;
        }

        $exceptionRequest->save();

        return redirect()->route('exception_requests.index')
            ->with('success', 'تم تعديل طلب الاستثناء بنجاح.');
    }

    // حذف الطلب
    public function destroy($id)
    {
        $exceptionRequest = ExceptionRequest::findOrFail($id);
        $exceptionRequest->delete();

        return redirect()->route('exception_requests.index')
            ->with('success', 'تم حذف طلب الاستثناء بنجاح.');
    }
}
