@extends('layouts.app')

@section('title', 'تعديل طلب استثناء')

@section('content')
    <h2>تعديل طلب الاستثناء</h2>

    <form action="{{ route('exception_requests.update', $exceptionRequest->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">نوع المخالفة</label>
            <select name="violation_type_id" class="form-select" required>
                @foreach($violationTypes as $type)
                    <option value="{{ $type->id }}"
                        {{ old('violation_type_id', $exceptionRequest->violation_type_id) == $type->id ? 'selected' : '' }}>
                        {{ $type->name ?? $type->description ?? '---' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">سبب الطلب</label>
            <textarea name="reason" class="form-control" rows="3" required>
                {{ old('reason', $exceptionRequest->reason) }}
            </textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">المرفق الحالي</label>
            @if($exceptionRequest->request_attachment)
                <p>
                    <a href="{{ asset('uploads/attachments/' . $exceptionRequest->request_attachment) }}" target="_blank">
                        تحميل المرفق الحالي
                    </a>
                </p>
            @else
                <p>لا يوجد مرفق</p>
            @endif

            <label class="form-label">تعديل المرفق (اختياري)</label>
            <input type="file" name="request_attachment" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">تحديث</button>
        <a href="{{ route('exception_requests.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
@endsection
