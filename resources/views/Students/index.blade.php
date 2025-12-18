@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <!-- عنوان الصفحة + زر الإضافة -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <h2 class="mb-3 mb-md-0">قائمة الطلاب</h2>
            <a href="{{ route('students.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>
                إضافة طالب جديد
            </a>
        </div>

        @if($students->count() > 0)
            <!-- الجدول -->
            <div class="table-responsive rounded shadow">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                    <tr class="text-end">
                        <th>#</th>
                        <th>الاسم الأول</th>
                        <th>رقم الجلوس</th>
                        <th>النظام الدراسي</th>
                        <th>الإجراءات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($students as $index => $student)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>

                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded">
                                        <i class="fas fa-user-graduate text-primary"></i>
                                    </div>
                                    <span class="fw-bold">{{ $student->full_name ?? '-' }}</span>
                                </div>
                            </td>

                            <td>
                                @if($student->seating_no)
                                    <span class="badge bg-info text-dark">
                                        {{ $student->seating_no }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                @if($student->studySystem)
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-success bg-opacity-10 p-1 rounded">
                                            <i class="fas fa-book text-success small"></i>
                                        </div>
                                        <span>{{ $student->studySystem->name }}</span>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <!-- عرض -->
                                    <a href="{{ route('students.show', $student->id) }}"
                                       class="btn btn-info btn-sm"
                                       title="عرض التفاصيل">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <!-- تعديل -->
                                    <a href="{{ route('students.edit', $student->id) }}"
                                       class="btn btn-warning btn-sm"
                                       title="تعديل">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <!-- حذف -->
                                    <form action="{{ route('students.destroy', $student->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('هل أنت متأكد من حذف الطالب؟')"
                                                title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <!-- حالة عدم وجود بيانات -->
            <div class="text-center py-5">
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                     style="width: 80px; height: 80px;">
                    <i class="fas fa-user-graduate text-primary fa-2x"></i>
                </div>
                <h3 class="mb-3">لا توجد طلاب مسجلين</h3>
                <p class="text-muted mb-4">ابدأ بإضافة أول طالب إلى النظام</p>
                <a href="{{ route('students.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>
                    إضافة أول طالب
                </a>
            </div>
        @endif
    </div>
@endsection
