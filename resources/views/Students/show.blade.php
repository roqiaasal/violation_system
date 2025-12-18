@extends('layouts.app')

@section('content')
    <div class="container py-4">

        <!-- عنوان الصفحة + زر العودة -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">
                    <i class="fas fa-user-graduate text-primary me-2"></i>
                    بيانات الطالب
                </h2>
                <p class="text-muted mb-0">عرض معلومات الطالب بالكامل</p>
            </div>
        </div>

        <!-- بطاقة بيانات الطالب -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">الاسم الكامل:</h6>
                        <p class="fw-bold">{{ $student->full_name }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">رقم الجلوس:</h6>
                        <p class="fw-bold">{{ $student->seating_no }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">الرقم الوطني:</h6>
                        <p class="fw-bold">{{ $student->national_id ?? '-' }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">المعدل الثانوي:</h6>
                        <p class="fw-bold">{{ $student->high_school_average ?? '-' }}%</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">النظام الدراسي:</h6>
                        <p class="fw-bold">{{ $student->study_system->name ?? '-' }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">العام الدراسي:</h6>
                        <p class="fw-bold">{{ $student->academic_year ?? '-' }}</p>
                    </div>

                    <div class="col-md-6 mb-3">
                        <h6 class="text-muted">مجموع الطالب :</h6>
                        <p class="fw-bold">{{ $student->total_score ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">العودة للقائمة</a>

@endsection




