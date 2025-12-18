@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <!-- عنوان الصفحة + زر الإضافة -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <h2 class="mb-3 mb-md-0">قائمة الجامعات</h2>
            <a href="{{ route('universities.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>
                إضافة جامعة جديدة
            </a>
        </div>

        @if($universities->count() > 0)
            <!-- الجدول -->
            <div class="table-responsive rounded shadow">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                    <tr class="text-end">
                        <th>#</th>
                        <th>الاسم بالعربية</th>
                        <th>الاسم بالإنجليزية</th>
                        <th>البريد الإلكتروني</th>
                        <th>الهاتف</th>
                        <th>الموقع</th>
                        <th>الإجراءات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($universities as $index => $university)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>

                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded">
                                        <i class="fas fa-university text-primary"></i>
                                    </div>
                                    <span class="fw-bold">{{ $university->name_ar }}</span>
                                </div>
                            </td>

                            <td>{{ $university->name_en ?: '-' }}</td>

                            <td>
                                @if($university->email)
                                    <a href="mailto:{{ $university->email }}" class="text-primary text-decoration-none">
                                        {{ $university->email }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>{{ $university->phone ?: '-' }}</td>

                            <td>
                                @if($university->website)
                                    <a href="{{ $university->website }}" target="_blank" class="text-primary text-decoration-none">
                                        <i class="fas fa-external-link-alt me-1"></i>
                                        الموقع
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('universities.show', $university->id) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('universities.edit', $university->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('universities.destroy', $university->id) }}" method="POST">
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
                    <i class="fas fa-university text-primary fa-2x"></i>
                </div>
                <h3 class="mb-3">لا توجد جامعات مسجلة</h3>
                <p class="text-muted mb-4">ابدأ بإضافة أول جامعة إلى النظام</p>
                <a href="{{ route('universities.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>
                    إضافة أول جامعة
                </a>
            </div>
        @endif
    </div>
@endsection
