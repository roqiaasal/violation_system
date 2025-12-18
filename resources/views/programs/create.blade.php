@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <!-- عنوان الصفحة + زر العودة -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">
                    <i class="fas fa-book-open text-primary me-2"></i>
                    {{ isset($program) ? 'تعديل بيانات البرنامج' : 'إضافة برنامج جديد' }}
                </h2>
                <p class="text-muted mb-0">{{ isset($program) ? 'تعديل معلومات البرنامج الحالية' : 'املأ البيانات التالية لإضافة برنامج جديد للنظام' }}</p>
            </div>
            <a href="{{ route('programs.index') }}" class="btn btn-outline-secondary mt-3 mt-md-0">
                <i class="fas fa-arrow-right me-2"></i>
                العودة للقائمة
            </a>
        </div>

        <!-- بطاقة النموذج -->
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
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ isset($program) ? route('programs.update', $program->id) : route('programs.store') }}"
                      method="POST"
                      class="needs-validation"
                      novalidate>
                    @csrf
                    @if(isset($program))
                        @method('PUT')
                    @endif

                    <div class="row">
                        <!-- الاسم بالعربية -->
                        <div class="col-md-6 mb-3">
                            <label for="name_ar" class="form-label fw-bold">
                                الاسم بالعربية
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-font"></i>
                                </span>
                                <input type="text"
                                       class="form-control @error('name_ar') is-invalid @enderror"
                                       id="name_ar"
                                       name="name_ar"
                                       value="{{ old('name_ar', $program->name_ar ?? '') }}"
                                       required
                                       placeholder="أدخل اسم البرنامج باللغة العربية">
                                @error('name_ar')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- الاسم بالإنجليزية -->
                        <div class="col-md-6 mb-3">
                            <label for="name_en" class="form-label fw-bold">
                                الاسم بالإنجليزية
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-language"></i>
                                </span>
                                <input type="text"
                                       class="form-control @error('name_en') is-invalid @enderror"
                                       id="name_en"
                                       name="name_en"
                                       value="{{ old('name_en', $program->name_en ?? '') }}"
                                       placeholder="أدخل اسم البرنامج باللغة الإنجليزية">
                                @error('name_en')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- الكلية -->
                        <div class="col-md-6 mb-3">
                            <label for="faculty_id" class="form-label fw-bold">
                                الكلية
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-graduation-cap"></i>
                                </span>
                                <select class="form-select @error('faculty_id') is-invalid @enderror"
                                        id="faculty_id"
                                        name="faculty_id"
                                        required>
                                    <option value="">اختر الكلية</option>
                                    @foreach($faculties as $faculty)
                                        <option value="{{ $faculty->id }}"
                                            {{ old('faculty_id', $program->faculty_id ?? '') == $faculty->id ? 'selected' : '' }}>
                                            {{ $faculty->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('faculty_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- درجة البرنامج -->
                        <div class="col-md-6 mb-3">
                            <label for="degree_id" class="form-label fw-bold">
                                درجة البرنامج
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-award"></i>
                                </span>
                                <select class="form-select @error('degree_id') is-invalid @enderror"
                                        id="degree_id"
                                        name="degree_id"
                                        required>
                                    <option value="">اختر درجة البرنامج</option>
                                    @foreach($degrees as $degree)
                                        <option value="{{ $degree->id }}"
                                            {{ old('degree_id', $program->degree_id ?? '') == $degree->id ? 'selected' : '' }}>
                                            {{ $degree->name_ar }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('degree_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- أزرار التحكم -->
                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                        <a href="{{ route('programs.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>
                            إلغاء
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            {{ isset($program) ? 'تحديث البيانات' : 'حفظ البرنامج' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // تفعيل التحقق من النموذج باستخدام Bootstrap
        (function () {
            'use strict'

            // استرجاع جميع النماذج التي تحتاج للتحقق
            var forms = document.querySelectorAll('.needs-validation')

            // التحقق من كل نموذج عند الإرسال
            Array.prototype.slice.call(forms)
                .forEach(function (form) {
                    form.addEventListener('submit', function (event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }

                        form.classList.add('was-validated')
                    }, false)
                })
        })()
    </script>
@endpush
