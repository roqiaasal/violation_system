@extends('layouts.app')

@section('content')


    @php
        $minute = session('minute_data');
    @endphp

    @if($minute)
        <div class="alert alert-info mb-4">
            <h5 class="mb-2">بيانات المذكرة</h5>
            <div><strong>العنوان:</strong> {{ $minute['title'] }}</div>
            <div><strong>تاريخ الاجتماع:</strong> {{ $minute['meeting_date'] }}</div>
            <div><strong>الجهة:</strong> {{ $minute['entity'] ?? '-' }}</div>
            <div><strong>رقم المذكرة:</strong> {{ $minute['minute_id'] ?? '-' }}</div>
            <div><strong>رقم الوارد:</strong> {{ $minute['incoming_id'] ?? '-' }}</div>

            @php
                // جلب جميع البرامج دفعة واحدة
                $programs = \App\Models\Program::whereIn('id', $minute['program_ids'] ?? [])->get();
            @endphp

            <div><strong>البرامج :</strong>
                @if($programs->count())
                    {{ $programs->pluck('name_ar')->join(', ') }}
                @else
                    -
                @endif
            </div>

        </div>
    @else
        <div class="alert alert-warning">
            لم يتم العثور على بيانات المذكرة، الرجاء العودة وإنشاؤها أولاً.
        </div>
    @endif

    <div class="container py-4">

        <h2 class="mb-4">إضافة طلاب جدد</h2>

        {{-- رسائل الخطأ --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('students.store_multiple') }}" method="POST">
            @csrf

            <div id="students-container">

                {{-- طالب افتراضي واحد --}}
                <div class="student-form border rounded p-3 mb-3">
                    <h5>الطالب 1</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">الاسم الكامل</label>
                            <input type="text" name="students[0][full_name]" class="form-control" placeholder="أدخل الاسم الكامل">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">رقم الجلوس *</label>
                            <input type="number" name="students[0][seating_no]" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">الرقم الوطني *</label>
                            <input type="text" name="students[0][national_id]" class="form-control" required minlength="11" maxlength="11" pattern="\d{11}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">المعدل الثانوي</label>
                            <input type="number" step="0.01" name="students[0][high_school_average]" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">العام الدراسي</label>
                            <input type="text" name="students[0][academic_year]" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">مجموع الطالب</label>
                            <input type="number" name="students[0][total_score]" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">النظام الدراسي *</label>
                            <select name="students[0][study_system_id]" class="form-select" required>
                                <option value="">اختر النظام</option>
                                @foreach($study_systems as $system)
                                    <option value="{{ $system->id }}">{{ $system->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                {{-- نهاية نموذج الطالب --}}
            </div>

            {{-- أزرار التحكم --}}
            <div class="d-flex justify-content-between mb-3">
                <button type="button" id="add-student" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i> إضافة طالب آخر
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i> حفظ جميع الطلاب
                </button>
            </div>

        </form>
    </div>
@endsection

@push('scripts')
    <script>
        let studentIndex = 1;

        document.getElementById('add-student').addEventListener('click', function() {
            const container = document.getElementById('students-container');

            const newStudent = document.createElement('div');
            newStudent.classList.add('student-form', 'border', 'rounded', 'p-3', 'mb-3');
            newStudent.innerHTML = `
        <h5>الطالب ${studentIndex + 1}</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">الاسم الكامل</label>
                <input type="text" name="students[${studentIndex}][full_name]" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">رقم الجلوس *</label>
                <input type="number" name="students[${studentIndex}][seating_no]" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">الرقم الوطني *</label>
                <input type="text" name="students[${studentIndex}][national_id]" class="form-control" required minlength="11" maxlength="11" pattern="\\d{11}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">المعدل الثانوي</label>
                <input type="number" step="0.01" name="students[${studentIndex}][high_school_average]" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">العام الدراسي</label>
                <input type="text" name="students[${studentIndex}][academic_year]" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">مجموع الطالب</label>
                <input type="number" name="students[${studentIndex}][total_score]" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">النظام الدراسي *</label>
                <select name="students[${studentIndex}][study_system_id]" class="form-select" required>
                    <option value="">اختر النظام</option>
                    @foreach($study_systems as $system)
            <option value="{{ $system->id }}">{{ $system->name }}</option>
                    @endforeach
            </select>
        </div>
    </div>
`;
            container.appendChild(newStudent);
            studentIndex++;
        });
    </script>
@endpush
