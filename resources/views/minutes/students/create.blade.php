@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-user-plus me-2"></i>
                            إسناد طالب للمذكرة: {{ $minute->title }}
                        </h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('minutes.students.store', $minute->id) }}" method="POST">
                            @csrf

                            {{-- الطالب --}}
                            <div class="mb-3">
                                <label for="student_id" class="form-label">الطالب <span class="text-danger">*</span></label>
                                <select class="form-select @error('student_id') is-invalid @enderror" id="student_id" name="student_id" required>
                                    <option value="">اختر الطالب...</option>
                                    @foreach($students as $student)
                                        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                            {{ $student->name }} ({{ $student->university_id }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('student_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- البرنامج --}}
                            <div class="mb-3">
                                <label for="program_id" class="form-label">البرنامج <span class="text-danger">*</span></label>
                                <select class="form-select @error('program_id') is-invalid @enderror" id="program_id" name="program_id" required>
                                    <option value="">اختر البرنامج...</option>
                                    @foreach($programs as $program)
                                        <option value="{{ $program->id }}" {{ old('program_id') == $program->id ? 'selected' : '' }}>
                                            {{ $program->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('program_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                             {{-- نوع المخالفة --}}
                             <div class="mb-3">
                                <label for="violation_type_id" class="form-label">نوع المخالفة <span class="text-danger">*</span></label>
                                <select class="form-select @error('violation_type_id') is-invalid @enderror" id="violation_type_id" name="violation_type_id" required>
                                    <option value="">اختر نوع المخالفة...</option>
                                    @foreach($violationTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('violation_type_id') == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('violation_type_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- معيار القبول --}}
                            <div class="mb-3">
                                <label for="criteria_id" class="form-label">معيار القبول المخالف <span class="text-danger">*</span></label>
                                <select class="form-select @error('criteria_id') is-invalid @enderror" id="criteria_id" name="criteria_id" required>
                                    <option value="">اختر المعيار...</option>
                                    @foreach($criteria as $criterion)
                                        <option value="{{ $criterion->id }}" {{ old('criteria_id') == $criterion->id ? 'selected' : '' }}>
                                            {{ $criterion->criterion_text }} (Min: {{ $criterion->min_value }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('criteria_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- تاريخ المخالفة --}}
                            <div class="mb-3">
                                <label for="violation_date" class="form-label">تاريخ المخالفة <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('violation_date') is-invalid @enderror" 
                                       id="violation_date" name="violation_date" value="{{ old('violation_date', date('Y-m-d')) }}" required>
                                @error('violation_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="{{ route('minutes.index') }}" class="btn btn-secondary">إلغاء</a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-2"></i>
                                    حفظ وإسناد
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
