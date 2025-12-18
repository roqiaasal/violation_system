@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <!-- عنوان الصفحة + زر الإضافة -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <h2 class="mb-3 mb-md-0">قائمة البرامج</h2>
            <a href="{{ route('programs.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>
                إضافة برنامج جديد
            </a>
        </div>

        @if($programs->count() > 0)
            <!-- الجدول -->
            <div class="table-responsive rounded shadow">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                    <tr class="text-end">
                        <th>#</th>
                        <th>الاسم بالعربية</th>
                        <th>الاسم بالإنجليزية</th>
                        <th>الكلية</th>
                        <th>الإجراءات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($programs as $index => $program)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>

                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded">
                                        <i class="fas fa-book-open text-primary"></i>
                                    </div>
                                    <span class="fw-bold">{{ $program->name_ar }}</span>
                                </div>
                            </td>

                            <td>{{ $program->name_en ?: '-' }}</td>

                            <td>
                                @if($program->faculty)
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-info bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-graduation-cap text-info"></i>
                                        </div>
                                        <span class="fw-bold">{{ $program->faculty->name_ar }}</span>
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('programs.show', $program->id) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('programs.edit', $program->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('programs.destroy', $program->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد؟')">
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
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px;">
                    <i class="fas fa-book-open text-primary fa-2x"></i>
                </div>
                <h3 class="mb-3">لا توجد برامج مسجلة</h3>
                <p class="text-muted mb-4">ابدأ بإضافة أول برنامج إلى النظام</p>
                <a href="{{ route('programs.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>
                    إضافة أول برنامج
                </a>
            </div>
        @endif
    </div>
@endsection
