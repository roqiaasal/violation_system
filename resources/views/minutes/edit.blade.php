@extends('layouts.app')

@section('content')
    <div class="container py-4">

        <!-- عنوان الصفحة + زر العودة -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">
                    <i class="fas {{ isset($violationRecord) ? 'fa-edit' : 'fa-plus-circle' }} text-primary me-2"></i>
                    {{ isset($violationRecord) ? 'تعديل بيانات المخالفة' : 'إضافة مخالفة جديدة' }}
                </h2>

                <p class="text-muted mb-0">
                    {{ isset($violationRecord) ? 'قم بتعديل البيانات المطلوبة كما ترغب' : 'قم بتحديد نوع المخالفة ثم حدد الطلاب المستهدفين' }}
                </p>
            </div>

            <a href="{{ route('minutes.index') }}" class="btn btn-outline-secondary mt-3 mt-md-0">
                <i class="fas fa-arrow-right me-2"></i>
                العودة لصفحة المذكرات
            </a>
        </div>

        <!-- بطاقة النموذج -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- عند وجود تعديل استخدم update -->
                <form action="{{ isset($violationRecord) ? route('violations.update', $violationRecord->id) : route('violations.store') }}"
                      method="POST">
                    @csrf

                    @if(isset($violationRecord))
                        @method('PUT')
                    @endif

                    <!-- تمرير رقم المذكرة -->
                    <input type="hidden" name="minute_id" value="{{ request()->minute_id ?? ($violationRecord->minute_id ?? '') }}">

                    <div class="row">

                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-bold">
                                نوع المخالفة <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-ban"></i></span>

                                <select name="violation_type" class="form-select" required>
                                    <option value="">-- اختر نوع المخالفة --</option>

                                    @foreach($violations as $violation)
                                        <option value="{{ $violation->id }}"
                                            {{ isset($violationRecord) && $violationRecord->violation_type == $violation->id ? 'selected' : '' }}>
                                            {{ $violation->name_ar }}
                                        </option>
                                    @endforeach
                                </select>

                            </div>
                        </div>

                    </div>

                    <h5 class="fw-bold mt-4 mb-3">
                        <i class="fas fa-users text-primary me-2"></i>
                        {{ isset($violationRecord) ? 'الطلاب المرتبطون' : 'اختيار الطلاب' }}
                    </h5>

                    <!-- جدول الطلاب -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-primary">
                            <tr class="text-center">
                                <th width="70">اختيار</th>
                                <th>ID</th>
                                <th>اسم الطالب</th>
                                <th>النظام الدراسي</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($students as $student)
                                <tr>
                                    <td class="text-center">

                                        @php
                                            $checked = false;
                                            if (isset($violationRecord)) {
                                                $checked = in_array($student->id, $violationRecord->students->pluck('id')->toArray());
                                            }
                                        @endphp

                                        <input type="checkbox"
                                               name="students[]"
                                               value="{{ $student->id }}"
                                            {{ $checked ? 'checked' : '' }}>
                                    </td>

                                    <td>{{ $student->id }}</td>
                                    <td>{{ $student->full_name }}</td>
                                    <td>{{ $student->studySystem->name ?? '-' }}</td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>

                    <!-- الأزرار -->
                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            {{ isset($violationRecord) ? 'تحديث المخالفة' : 'حفظ المخالفة' }}
                        </button>

                        <a href="{{ route('minutes.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>
                            إلغاء
                        </a>

                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
