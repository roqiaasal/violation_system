@extends('layouts.app')

@section('content')
    <div class="container py-4">

        <!-- عنوان الصفحة -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">
                    <i class="fas fa-user-edit text-primary me-2"></i>
                    تعديل بيانات الطالب
                </h2>
                <p class="text-muted mb-0">قم بتحديث بيانات الطالب الحالية</p>
            </div>
            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary mt-3 mt-md-0">
                <i class="fas fa-arrow-right me-2"></i>
                العودة للقائمة
            </a>
        </div>

        <!-- بطاقة التعديل -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h5 class="alert-heading mb-3">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            يوجد أخطاء في البيانات المدخلة
                        </h5>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('students.update', $student->id) }}" method="POST" class="needs-validation" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="row">

                        <!-- الاسم الكامل -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">الاسم الكامل</label>
                            <input type="text"
                                   name="full_name"
                                   value="{{ old('full_name', $student->full_name) }}"
                                   class="form-control"
                                   placeholder="أدخل الاسم الكامل للطالب">
                        </div>

                        <!-- رقم الجلوس -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">
                                رقم الجلوس <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   name="seating_no"
                                   value="{{ old('seating_no', $student->seating_no) }}"
                                   class="form-control"
                                   required
                                   placeholder="أدخل رقم الجلوس">
                        </div>

                        <!-- الرقم الوطني -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">الرقم الوطني</label>
                            <input type="text"
                                   name="national_id"
                                   id="national_id"
                                   minlength="11"
                                   maxlength="11"
                                   pattern="\d{11}"
                                   value="{{ old('national_id', $student->national_id) }}"
                                   class="form-control"
                                   placeholder="أدخل الرقم الوطني المكون من 11 رقماً">
                        </div>

                        <!-- المعدل الثانوي -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">المعدل الثانوي</label>
                            <div class="input-group">
                                <input type="number"
                                       step="0.01"
                                       name="high_school_average"
                                       value="{{ old('high_school_average', $student->high_school_average) }}"
                                       class="form-control"
                                       placeholder="أدخل المعدل الثانوي">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>

                        <!-- النظام الدراسي -->
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold">النظام الدراسي</label>
                            <select name="study_system_id" class="form-select" required>
                                <option value="">اختر النظام الدراسي</option>
                                @foreach($study_systems as $system)
                                    <option value="{{ $system->id }}"
                                        {{ $student->study_system_id == $system->id ? 'selected' : '' }}>
                                        {{ $system->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <!-- أزرار التحكم -->
                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            تحديث البيانات
                        </button>
                        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>
                            إلغاء
                        </a>

                    </div>

                </form>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        /// السماح فقط بـ 11 رقم للرقم الوطني
        document.getElementById('national_id').addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').substring(0, 11);
        });
    </script>
@endpush
