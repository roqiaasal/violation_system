@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>تفاصيل طلب الاستثناء</h3>

        <p><strong>رقم الطلب:</strong> {{ $exceptionRequest->id }}</p>
        <p><strong>نوع المخالفة:</strong>
            {{ $exceptionRequest->violationType->violation_type_name ?? '-' }}
        </p>
        <p><strong>سبب الطلب:</strong> {{ $exceptionRequest->reason }}</p>
        <p><strong>الحالة:</strong> {{ $exceptionRequest->status }}</p>

        @if($exceptionRequest->request_attachment)
            <p><strong>المرفق:</strong></p>
            <a href="{{ asset('uploads/attachments/' . $exceptionRequest->request_attachment) }}" target="_blank">
                عرض المرفق
            </a>
        @endif

        <br><br>
        <a href="{{ route('exception_requests.index') }}" class="btn btn-secondary">رجوع</a>
    </div>
@endsection
