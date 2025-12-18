@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-user-shield me-2"></i>
                            تفاصيل الدور
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                 style="width: 100px; height: 100px;">
                                <i class="fas fa-user-shield text-info fa-3x"></i>
                            </div>
                            <h3>{{ $role->name_ar }}</h3>
                            <div class="d-flex justify-content-center gap-2 mb-2">
                                @if($role->name_en)
                                    <span class="badge bg-secondary fs-6">{{ $role->name_en }}</span>
                                @endif
                                <span class="badge bg-{{ $role->is_active ? 'success' : 'danger' }} fs-6">
                                    {{ $role->is_active ? 'نشط' : 'غير نشط' }}
                                </span>
                            </div>
                            @if($role->description)
                                <p class="text-muted">{{ $role->description }}</p>
                            @endif
                        </div>

                        <div class="row g-4">
                            <!-- معلومات الدور -->
                            <div class="col-md-12">
                                <div class="card h-100 border-0 shadow-sm bg-light">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary mb-3">
                                            <i class="fas fa-info-circle me-2"></i>
                                            معلومات عامة
                                        </h5>
                                        <div class="row">
                                            <div class="col-md-4 mb-2">
                                                <strong>تاريخ الإنشاء:</strong>
                                                <div class="text-muted">{{ $role->created_at?->format('Y-m-d H:i') ?? '-' }}</div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <strong>آخر تحديث:</strong>
                                                <div class="text-muted">{{ $role->updated_at?->format('Y-m-d H:i') ?? '-' }}</div>
                                            </div>
                                            <div class="col-md-4 mb-2">
                                                <strong>عدد المستخدمين:</strong>
                                                <div><span class="badge bg-primary rounded-pill">{{ $role->users->count() }}</span></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- الصلاحيات -->
                            <div class="col-12">
                                <h5 class="mb-3 border-bottom pb-2">
                                    <i class="fas fa-key me-2 text-primary"></i>
                                    الصلاحيات الممنوحة
                                </h5>
                                
                                <div class="row">
                                    @forelse($permissionsByModule as $module => $permissions)
                                        <div class="col-md-6 col-lg-4 mb-4">
                                            <div class="card h-100 border shadow-sm">
                                                <div class="card-header bg-light py-2 fw-bold">
                                                    <i class="fas fa-folder me-2 text-secondary"></i>
                                                    {{ $moduleNames[$module] ?? $module }}
                                                    <span class="badge bg-secondary float-end">{{ $permissions->count() }}</span>
                                                </div>
                                                <div class="card-body py-2">
                                                    <ul class="list-unstyled mb-0">
                                                        @foreach($permissions as $permission)
                                                            <li class="mb-1">
                                                                <i class="fas fa-check text-success me-2 small"></i>
                                                                {{ $permission->name_ar }}
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12 text-center py-4">
                                            <p class="text-muted">لا توجد صلاحيات ممنوحة لهذا الدور</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- المستخدمين -->
                            @if($role->users->count() > 0)
                                <div class="col-12">
                                    <h5 class="mb-3 border-bottom pb-2">
                                        <i class="fas fa-users me-2 text-primary"></i>
                                        المستخدمين في هذا الدور
                                    </h5>
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th width="50">#</th>
                                                    <th>الاسم</th>
                                                    <th>البريد الإلكتروني</th>
                                                    <th>تاريخ الانضمام</th>
                                                    <th>الإجراءات</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($role->users as $index => $user)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold me-2" style="width: 32px; height: 32px;">
                                                                    {{ substr($user->name, 0, 1) }}
                                                                </div>
                                                                {{ $user->name }}
                                                            </div>
                                                        </td>
                                                        <td>{{ $user->email }}</td>
                                                        <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                                        <td>
                                                            <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-outline-info">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- الأزرار -->
                        <div class="d-flex gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('roles.edit', $role->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>
                                تعديل
                            </a>
                            <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right me-2"></i>
                                العودة للقائمة
                            </a>
                            <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="ms-auto">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-danger"
                                        onclick="return confirm('هل أنت متأكد من حذف هذا الدور؟')"
                                        {{ $role->users->count() > 0 ? 'disabled' : '' }}
                                        title="{{ $role->users->count() > 0 ? 'لا يمكن حذف دور مرتبط بمستخدمين' : 'حذف الدور' }}">
                                    <i class="fas fa-trash me-2"></i>
                                    حذف
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection