@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-user me-2"></i>
                            تفاصيل المستخدم
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 100px; height: 100px;">
                                <i class="fas fa-user text-primary fa-3x"></i>
                            </div>
                            <h3>{{ $user->name }}</h3>
                            @if($user->role)
                                <span class="badge bg-info fs-6">{{ $user->role->name_ar ?? $user->role->name_en }}</span>
                            @endif
                        </div>

                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th class="bg-light" style="width: 30%;">الاسم</th>
                                    <td>{{ $user->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">اسم المستخدم</th>
                                    <td>
                                        <span class="badge bg-secondary">{{ $user->user_name ?? '-' }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="bg-light">البريد الإلكتروني</th>
                                    <td>{{ $user->email ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">الوظيفة</th>
                                    <td>{{ $user->job ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">الدور</th>
                                    <td>
                                        @if($user->role)
                                            <span
                                                class="badge bg-info">{{ $user->role->name_ar ?? $user->role->name_en }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th class="bg-light">تاريخ الإنشاء</th>
                                    <td>{{ $user->created_at?->format('Y-m-d H:i') ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">آخر تحديث</th>
                                    <td>{{ $user->updated_at?->format('Y-m-d H:i') ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- الأزرار -->
                        <div class="d-flex gap-2 mt-4">
                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>
                                تعديل
                            </a>
                            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right me-2"></i>
                                العودة للقائمة
                            </a>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="ms-auto">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">
                                        <i class="fas fa-trash me-2"></i>
                                        حذف
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection