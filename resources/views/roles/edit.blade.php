@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">
                            <i class="fas fa-user-edit me-2"></i>
                            تعديل الدور: {{ $role->name_ar }}
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('roles.update', $role->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- الاسم بالعربية -->
                                <div class="col-md-6 mb-3">
                                    <label for="name_ar" class="form-label">الاسم بالعربية <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('name_ar') is-invalid @enderror" 
                                           id="name_ar" 
                                           name="name_ar" 
                                           value="{{ old('name_ar', $role->name_ar) }}" 
                                           required>
                                    @error('name_ar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- الاسم بالإنجليزية -->
                                <div class="col-md-6 mb-3">
                                    <label for="name_en" class="form-label">الاسم بالإنجليزية</label>
                                    <input type="text" 
                                           class="form-control @error('name_en') is-invalid @enderror" 
                                           id="name_en" 
                                           name="name_en" 
                                           value="{{ old('name_en', $role->name_en) }}">
                                    @error('name_en')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- الوصف -->
                            <div class="mb-3">
                                <label for="description" class="form-label">الوصف</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" 
                                          name="description" 
                                          rows="2">{{ old('description', $role->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- الحالة -->
                            <div class="mb-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $role->is_active) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_active">دور نشط</label>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- الصلاحيات -->
                            <h5 class="mb-3">
                                <i class="fas fa-key me-2"></i>
                                الصلاحيات
                            </h5>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                    <label class="form-check-label fw-bold" for="selectAll">
                                        تحديد الكل
                                    </label>
                                </div>
                            </div>

                            <div class="row">
                                @foreach($permissionsByModule as $module => $permissions)
                                    <div class="col-md-6 col-lg-4 mb-4">
                                        <div class="card h-100 border">
                                            <div class="card-header bg-light py-2">
                                                <div class="form-check">
                                                    <input class="form-check-input module-checkbox" 
                                                           type="checkbox" 
                                                           id="module_{{ $module }}"
                                                           data-module="{{ $module }}">
                                                    <label class="form-check-label fw-bold" for="module_{{ $module }}">
                                                        <i class="fas fa-folder me-1"></i>
                                                        {{ $moduleNames[$module] ?? $module }}
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="card-body py-2">
                                                @foreach($permissions as $permission)
                                                    <div class="form-check mb-1">
                                                        <input class="form-check-input permission-checkbox permission-{{ $module }}" 
                                                               type="checkbox" 
                                                               name="permissions[]" 
                                                               value="{{ $permission->id }}"
                                                               id="permission_{{ $permission->id }}"
                                                               data-module="{{ $module }}"
                                                               {{ in_array($permission->id, old('permissions', $rolePermissions)) ? 'checked' : '' }}>
                                                        <label class="form-check-label small" for="permission_{{ $permission->id }}">
                                                            {{ $permission->name_ar }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- الأزرار -->
                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save me-2"></i>
                                    حفظ التعديلات
                                </button>
                                <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>
                                    إلغاء
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check modules based on permissions
            document.querySelectorAll('.module-checkbox').forEach(moduleCheckbox => {
                const module = moduleCheckbox.dataset.module;
                const modulePermissions = document.querySelectorAll(`.permission-${module}`);
                const checkedPermissions = document.querySelectorAll(`.permission-${module}:checked`);
                
                moduleCheckbox.checked = modulePermissions.length === checkedPermissions.length && modulePermissions.length > 0;
                moduleCheckbox.indeterminate = checkedPermissions.length > 0 && checkedPermissions.length < modulePermissions.length;
            });

            updateSelectAll();

            // تحديد الكل
            document.getElementById('selectAll').addEventListener('change', function() {
                document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = this.checked);
                document.querySelectorAll('.module-checkbox').forEach(cb => cb.checked = this.checked);
            });

            // تحديد كل صلاحيات الوحدة
            document.querySelectorAll('.module-checkbox').forEach(moduleCheckbox => {
                moduleCheckbox.addEventListener('change', function() {
                    const module = this.dataset.module;
                    document.querySelectorAll(`.permission-${module}`).forEach(cb => cb.checked = this.checked);
                    updateSelectAll();
                });
            });

            // تحديث حالة checkbox الوحدة عند تغيير الصلاحيات
            document.querySelectorAll('.permission-checkbox').forEach(permCheckbox => {
                permCheckbox.addEventListener('change', function() {
                    const module = this.dataset.module;
                    const moduleCheckbox = document.getElementById(`module_${module}`);
                    const modulePermissions = document.querySelectorAll(`.permission-${module}`);
                    const checkedPermissions = document.querySelectorAll(`.permission-${module}:checked`);
                    
                    moduleCheckbox.checked = modulePermissions.length === checkedPermissions.length;
                    moduleCheckbox.indeterminate = checkedPermissions.length > 0 && checkedPermissions.length < modulePermissions.length;
                    
                    updateSelectAll();
                });
            });

            function updateSelectAll() {
                const allCheckboxes = document.querySelectorAll('.permission-checkbox');
                const checkedCheckboxes = document.querySelectorAll('.permission-checkbox:checked');
                const selectAll = document.getElementById('selectAll');
                
                selectAll.checked = allCheckboxes.length > 0 && allCheckboxes.length === checkedCheckboxes.length;
                selectAll.indeterminate = checkedCheckboxes.length > 0 && checkedCheckboxes.length < allCheckboxes.length;
            }
        });
    </script>
    @endpush
@endsection