@extends('layouts.app')

@section('content')
    <div class="container py-4">

        <!-- عنوان الصفحة + زر العودة -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">
                    <i class="fas fa-book-open text-primary me-2"></i>
                    بيانات البرنامج
                </h2>
                <p class="text-muted mb-0">عرض معلومات البرنامج بالكامل</p>
            </div>
        </div>

        <!-- بطاقة بيانات البرنامج -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row">
                    <!-- الاسم بالعربية -->
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">الاسم بالعربية:</h6>
                        <p class="fw-bold">{{ $program->name_ar }}</p>
                    </div>

                    <!-- الاسم بالإنجليزية -->
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">الاسم بالإنجليزية:</h6>
                        <p class="fw-bold">{{ $program->name_en ?? '-' }}</p>
                    </div>

                    <!-- الكلية -->
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">الكلية:</h6>
                        <p class="fw-bold">{{ $program->faculty->name_ar ?? '-' }}</p>
                    </div>

                    <!-- درجة البرنامج -->
                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">درجة البرنامج:</h6>
                        <p class="fw-bold">{{ $program->degree->name_ar ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a href="{{ route('programs.index') }}" class="btn btn-secondary">العودة للقائمة</a>

@endsection
