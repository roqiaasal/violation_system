@extends('layouts.app')

@section('content')

    <div class="container mt-4">

        <!-- عنوان الصفحة + زر العودة للقائمة -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>بيانات المذكرة رقم: {{ $minute->id }}</h4>
            <a href="{{ route('minutes.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> العودة للقائمة
            </a>
        </div>

        <!-- بطاقة بيانات المذكرة -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5>تفاصيل المذكرة</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- عنوان المذكرة -->
                    <div class="col-md-6 mb-3">
                        <strong>عنوان المذكرة:</strong>
                        <p>{{ $minute->title }}</p>
                    </div>

                    <!-- تاريخ المذكرة -->
                    <div class="col-md-6 mb-3">
                        <strong>تاريخ المذكرة:</strong>
                        <p>{{ $minute->meeting_date ? \Carbon\Carbon::parse($minute->meeting_date)->format('Y-m-d') : '-' }}</p>
                    </div>

                    <!-- البرامج -->
                    <div class="col-md-6 mb-3">
                        <strong>البرامج:</strong>
                        <p>{{ count($programs) ? implode(', ', $programs) : '-' }}</p>
                    </div>


                    <!-- رقم المذكرة -->
                    <div class="col-md-6 mb-3">
                        <strong>رقم المذكرة:</strong>
                        <p>{{ $minute->minute_id ?? '-' }}</p>
                    </div>

                    <!-- رقم الوارد -->
                    <div class="col-md-6 mb-3">
                        <strong>رقم الوارد:</strong>
                        <p>{{ $minute->incoming_id ?? '-' }}</p>
                    </div>

                    <!-- الجهة -->
                    <div class="col-md-6 mb-3">
                        <strong>الجهة:</strong>
                        <p>{{ $minute->entity ?? '-' }}</p>
                    </div>

                    <!-- المرفق -->
                    @if($minute->file_path)
                        <div class="col-md-12 mb-3">
                            <strong>المرفق:</strong>
                            <p>
                                <a href="{{ asset('uploads/attachments/'.$minute->file_path) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i> عرض الملف
                                </a>
                            </p>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        <!-- بطاقة الطلاب والمخالفات -->
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5>الطلاب المضافون في هذه المذكرة</h5>
            </div>
            <div class="card-body">
                @if ($minute->violations && $minute->violations->count() > 0)
                    <table class="table table-bordered table-striped">
                        <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>اسم الطالب</th>
                            <th>الرقم الجامعي</th>
                            <th>نوع المخالفة</th>
                            <th>ملاحظات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($minute->violations as $index => $violation)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $violation->student->full_name ?? '-' }}</td>
                                <td>{{ $violation->student->seating_no ?? '-' }}</td>
                                <td>{{ $violation->violationType->name_ar ?? '-' }}</td>
                                <td>{{ $violation->actual_value ?? '-' }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted text-center">لا يوجد طلاب مضافون لهذه المذكرة.</p>
                @endif
            </div>
        </div>

    </div>

@endsection
