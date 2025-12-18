@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <!-- عنوان الصفحة + زر الإضافة -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <h2 class="mb-3 mb-md-0">إدارة المستخدمين</h2>
            <a href="{{ route('users.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus me-2"></i>
                إضافة مستخدم جديد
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

        @if($users->count() > 0)
            <!-- الجدول -->
            <div class="table-responsive rounded shadow">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                    <tr class="text-end">
                        <th>#</th>
                        <th>الاسم</th>
                        <th>اسم المستخدم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الوظيفة</th>
                        <th>الدور</th>
                        <th>الإجراءات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $index => $user)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>

                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded">
                                        <i class="fas fa-user text-primary"></i>
                                    </div>
                                    <span class="fw-bold">{{ $user->name ?? '-' }}</span>
                                </div>
                            </td>

                            <td>
                                <span class="badge bg-secondary">{{ $user->user_name ?? '-' }}</span>
                            </td>

                            <td>{{ $user->email ?? '-' }}</td>

                            <td>{{ $user->job ?? '-' }}</td>

                            <td>
                                @if($user->role)
                                    <span class="badge bg-info">{{ $user->role->name_ar ?? $user->role->name_en }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <!-- عرض -->
                                    <a href="{{ route('users.show', $user->id) }}"
                                       class="btn btn-info btn-sm"
                                       title="عرض التفاصيل">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <!-- تعديل -->
                                    <a href="{{ route('users.edit', $user->id) }}"
                                       class="btn btn-warning btn-sm"
                                       title="تعديل">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <!-- حذف -->
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user->id) }}"
                                              method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')"
                                                    title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <!-- الترقيم -->
            <div class="d-flex justify-content-center mt-4">
                {{ $users->links() }}
            </div>
        @else
            <!-- حالة عدم وجود بيانات -->
            <div class="text-center py-5">
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                     style="width: 80px; height: 80px;">
                    <i class="fas fa-users text-primary fa-2x"></i>
                </div>
                <h3 class="mb-3">لا يوجد مستخدمين</h3>
                <p class="text-muted mb-4">ابدأ بإضافة أول مستخدم إلى النظام</p>
                <a href="{{ route('users.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>
                    إضافة أول مستخدم
                </a>
            </div>
        @endif
    </div>
@endsection
