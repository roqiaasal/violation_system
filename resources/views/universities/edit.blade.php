@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <!-- عنوان الصفحة + زر العودة -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">
                    <i class="fas fa-university text-primary me-2"></i>
                    تعديل بيانات الجامعة
                </h2>
                <p class="text-muted mb-0">تعديل معلومات الجامعة الحالية</p>
            </div>
            <a href="{{ route('universities.index') }}" class="btn btn-outline-secondary mt-3 mt-md-0">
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

                <form action="{{ route('universities.update', $university->id) }}"
                      method="POST"
                      class="needs-validation"
                      novalidate>
                    @csrf
                    @method('PUT')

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
                                       value="{{ old('name_ar', $university->name_ar) }}"
                                       required
                                       placeholder="أدخل اسم الجامعة باللغة العربية">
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
                                       value="{{ old('name_en', $university->name_en) }}"
                                       placeholder="أدخل اسم الجامعة باللغة الإنجليزية">
                                @error('name_en')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- البريد الإلكتروني -->
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label fw-bold">
                                البريد الإلكتروني
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email', $university->email) }}"
                                       placeholder="example@university.edu">
                                @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- الهاتف -->
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label fw-bold">
                                الهاتف
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-phone"></i>
                                </span>
                                <input type="text"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       id="phone"
                                       name="phone"
                                       value="{{ old('phone', $university->phone) }}"
                                       placeholder="+966XXXXXXXXX">
                                @error('phone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- الموقع الإلكتروني -->
                        <div class="col-md-6 mb-3">
                            <label for="website" class="form-label fw-bold">
                                الموقع الإلكتروني
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-globe"></i>
                                </span>
                                <input type="url"
                                       class="form-control @error('website') is-invalid @enderror"
                                       id="website"
                                       name="website"
                                       value="{{ old('website', $university->website) }}"
                                       placeholder="https://www.university.edu">
                                @error('website')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <!-- رابط الشعار -->
                        <div class="col-md-6 mb-3">
                            <label for="logo_url" class="form-label fw-bold">
                                رابط الشعار
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-image"></i>
                                </span>
                                <input type="url"
                                       class="form-control @error('logo_url') is-invalid @enderror"
                                       id="logo_url"
                                       name="logo_url"
                                       value="{{ old('logo_url', $university->logo_url) }}"
                                       placeholder="https://example.com/logo.png">
                                @error('logo_url')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <small class="text-muted">
                                أدخل رابط صورة الشعار (يفضل أن تكون بصيغة PNG أو JPG)
                            </small>

                            <!-- معاينة الشعار الحالي -->
                            @if($university->logo_url)
                                <div class="mt-2">
                                    <p class="text-muted mb-1">الشعار الحالي:</p>
                                    <img src="{{ $university->logo_url }}"
                                         alt="شعار الجامعة"
                                         class="img-thumbnail"
                                         style="max-width: 150px; max-height: 80px;">
                                    <a href="{{ $university->logo_url }}"
                                       target="_blank"
                                       class="btn btn-outline-primary btn-sm ms-2">
                                        <i class="fas fa-external-link-alt me-1"></i>
                                        عرض الشعار
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- أزرار التحكم -->
                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            تحديث البيانات
                        </button>
                        <a href="{{ route('universities.index') }}" class="btn btn-outline-secondary">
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

        // معاينة الشعار إذا تم تغيير الرابط
        document.getElementById('logo_url').addEventListener('change', function() {
            const logoUrl = this.value;
            const previewContainer = document.getElementById('logo-preview-container');

            if (logoUrl && (logoUrl.endsWith('.png') || logoUrl.endsWith('.jpg') || logoUrl.endsWith('.jpeg') || logoUrl.endsWith('.gif'))) {
                if (!previewContainer) {
                    const container = document.createElement('div');
                    container.id = 'logo-preview-container';
                    container.className = 'mt-2';

                    const label = document.createElement('p');
                    label.className = 'text-muted mb-1';
                    label.textContent = 'معاينة الشعار الجديد:';

                    const img = document.createElement('img');
                    img.id = 'logo-preview';
                    img.src = logoUrl;
                    img.alt = 'معاينة شعار الجامعة الجديد';
                    img.className = 'img-thumbnail';
                    img.style.maxWidth = '150px';
                    img.style.maxHeight = '80px';

                    container.appendChild(label);
                    container.appendChild(img);

                    this.parentNode.parentNode.appendChild(container);
                } else {
                    document.getElementById('logo-preview').src = logoUrl;
                    document.querySelector('#logo-preview-container p').textContent = 'معاينة الشعار الجديد:';
                }
            }
        });
    </script>
@endpush
