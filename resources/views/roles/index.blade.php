@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <!-- عنوان الصفحة + زر الإضافة -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <h2 class="mb-3 mb-md-0">إدارة الأدوار</h2>
            <a href="{{ route('roles.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>
                إضافة دور جديد
            </a>
        </div>

        <!-- رسائل النجاح والخطأ -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($roles->count() > 0)
            <!-- الجدول -->
            <div class="table-responsive rounded shadow">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr class="text-end">
                            <th>#</th>
                            <th>الاسم بالعربية</th>
                            <th>الاسم بالإنجليزية</th>
                            <th>الحالة</th>
                            <th>عدد المستخدمين</th>
                            <th>عدد الصلاحيات</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $index => $role)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>

                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-info bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-user-shield text-info"></i>
                                        </div>
                                        <span class="fw-bold">{{ $role->name_ar ?? '-' }}</span>
                                    </div>
                                </td>

                                <td>
                                    <span class="badge bg-secondary">{{ $role->name_en ?? '-' }}</span>
                                </td>

                                <td>
                                    @if($role->is_active)
                                        <span class="badge bg-success">نشط</span>
                                    @else
                                        <span class="badge bg-danger">غير نشط</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-primary">{{ $role->users_count ?? $role->users->count() }}</span>
                                </td>

                                <td>
                                    <span class="badge bg-info">{{ $role->permissions_count ?? $role->permissions->count() }}</span>
                                </td>

                                <td>
                                    <div class="d-flex gap-2">
                                        <!-- عرض -->
                                        <a href="{{ route('roles.show', $role->id) }}" class="btn btn-info btn-sm"
                                            title="عرض التفاصيل">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <!-- تعديل -->
                                        <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-warning btn-sm" title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <!-- حذف -->
                                        <form action="{{ route('roles.destroy', $role->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('هل أنت متأكد من حذف هذا الدور؟')" 
                                                title="حذف"
                                                {{ ($role->users_count ?? $role->users->count()) > 0 ? 'disabled' : '' }}>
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
                <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                    style="width: 80px; height: 80px;">
                    <i class="fas fa-user-shield text-info fa-2x"></i>
                </div>
                <h3 class="mb-3">لا توجد أدوار</h3>
                <p class="text-muted mb-4">ابدأ بإضافة أول دور إلى النظام</p>
                <a href="{{ route('roles.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>
                    إضافة أول دور
                </a>
            </div>
        @endif
    </div>
@endsection