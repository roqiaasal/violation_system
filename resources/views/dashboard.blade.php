@extends('layouts.app')

@section('content')
    <div class="container-fluid px-4 py-4">

        {{-- العنوان --}}
        <div class="text-center mb-5">
            <h2 class="text-3xl fw-bold text-gray-900 mb-2">إحصائيات النظام</h2>
            <p class="text-secondary">نظرة عامة على البيانات الرئيسية</p>
        </div>

        <div class="row g-4 justify-content-center">

            {{-- الجامعات --}}
            <div class="col-6 col-md-4 col-lg-4 col-xl-2">
                <div class="dashboard-card text-center p-3 rounded shadow-sm bg-white">
                    <div class="card-icon bg-primary bg-opacity-25 mx-auto mb-3" style="color: #0d6efd; font-size: 2rem; width:60px; height:60px; display:flex; align-items:center; justify-content:center; border-radius:50%;">
                        <i class="fas fa-university"></i>
                    </div>
                    <h3 class="h6 fw-bold text-secondary mb-1">الجامعات</h3>
                    <p class="h2 fw-bolder text-dark">{{ \App\Models\University::count() }}</p>
                    <small class="text-muted d-block mt-1">جامعة مسجلة</small>
                </div>
            </div>

            {{-- الكليات --}}
            <div class="col-6 col-md-4 col-lg-4 col-xl-2">
                <div class="dashboard-card text-center p-3 rounded shadow-sm bg-white">
                    <div class="card-icon bg-success bg-opacity-25 mx-auto mb-3" style="color: #059669; font-size: 2rem; width:60px; height:60px; display:flex; align-items:center; justify-content:center; border-radius:50%;">
                        <i class="fas fa-building"></i>
                    </div>
                    <h3 class="h6 fw-bold text-secondary mb-1">الكليات</h3>
                    <p class="h2 fw-bolder text-dark">{{ \App\Models\Faculty::count() }}</p>
                    <small class="text-muted d-block mt-1">إجمالي الكليات</small>
                </div>
            </div>

            {{-- البرامج --}}
            <div class="col-6 col-md-4 col-lg-4 col-xl-2">
                <div class="dashboard-card text-center p-3 rounded shadow-sm bg-white">
                    <div class="card-icon bg-warning bg-opacity-25 mx-auto mb-3" style="color: #d97706; font-size: 2rem; width:60px; height:60px; display:flex; align-items:center; justify-content:center; border-radius:50%;">
                        <i class="fas fa-desktop"></i>
                    </div>
                    <h3 class="h6 fw-bold text-secondary mb-1">البرامج</h3>
                    <p class="h2 fw-bolder text-dark">{{ \App\Models\Program::count() }}</p>
                    <small class="text-muted d-block mt-1">برنامج متاح</small>
                </div>
            </div>

            {{-- الطلاب --}}
            <div class="col-6 col-md-6 col-lg-6 col-xl-2">
                <div class="dashboard-card text-center p-3 rounded shadow-sm bg-white">
                    <div class="card-icon bg-purple bg-opacity-25 mx-auto mb-3" style="color: #9333ea; font-size: 2rem; width:60px; height:60px; display:flex; align-items:center; justify-content:center; border-radius:50%;">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3 class="h6 fw-bold text-secondary mb-1">الطلاب</h3>
                    <p class="h2 fw-bolder text-dark">{{ \App\Models\Student::count() }}</p>
                    <small class="text-muted d-block mt-1">طالب مسجل</small>
                </div>
            </div>

            {{-- المذكرات --}}
            <div class="col-6 col-md-6 col-lg-6 col-xl-2">
                <div class="dashboard-card text-center p-3 rounded shadow-sm bg-white">
                    <div class="card-icon bg-danger bg-opacity-25 mx-auto mb-3" style="color: #b91c1c; font-size: 2rem; width:60px; height:60px; display:flex; align-items:center; justify-content:center; border-radius:50%;">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <h3 class="h6 fw-bold text-secondary mb-1">المذكرات</h3>
                    <p class="h2 fw-bolder text-dark">{{ \App\Models\Minute::count() }}</p>
                    <small class="text-muted d-block mt-1">طلبات استثناء</small>
                </div>
            </div>

        </div>

    </div>
@endsection
