@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h4 class="mb-4">إضافة مذكرة جديدة</h4>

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

        <form action="{{ route('minutes.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- عنوان المذكرة --}}
            <div class="mb-3">
                <label for="title" class="form-label">عنوان المذكرة *</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
            </div>

            {{-- تاريخ الاجتماع --}}
            <div class="mb-3">
                <label for="meeting_date" class="form-label">تاريخ الاجتماع *</label>
                <input type="date" class="form-control" id="meeting_date" name="meeting_date" value="{{ old('meeting_date') }}" required>
            </div>

            {{-- الجامعة --}}
            <div class="mb-3">
                <label for="university_filter" class="form-label">اختر الجامعة *</label>
                <select id="university_filter" name="university_id" class="form-select" required>
                    <option value="">اختر جامعة</option>
                    @foreach($universities as $university)
                        <option value="{{ $university->id }}">{{ $university->name_ar }}</option>
                    @endforeach
                </select>
            </div>

            {{-- الكلية --}}
            <div class="mb-3">
                <label for="faculty_filter" class="form-label">اختر الكلية *</label>
                <select id="faculty_filter" name="faculty_id" class="form-select" disabled required>
                    <option value="">اختر كلية</option>
                </select>
            </div>

            {{-- البرنامج + زر إضافة طلاب --}}
            <div class="mb-3 d-flex align-items-center justify-content-between">
                <div style="flex:1;">
                    <label for="program_filter" class="form-label">اختر البرنامج/البرامج *</label>
                    <select id="program_filter" name="program_ids[]" class="form-select" multiple disabled required>
                        <option value="">اختر برنامج</option>
                    </select>
                </div>
                <div class="ms-2" style="align-self:end;">
                    <a href="{{ route('students.create') }}" class="btn btn-success btn-sm">إضافة طلاب</a>
                </div>
            </div>

            {{-- رفع المذكرة --}}
            <div class="mb-3">
                <label for="file_path" class="form-label">رفع المذكرة *</label>
                <input type="file" class="form-control" id="file_path" name="file_path" required>
            </div>

            {{-- رقم المذكرة --}}
            <div class="mb-3">
                <label for="minute_id" class="form-label">رقم المذكرة</label>
                <input type="text" class="form-control" id="minute_id" name="minute_id" value="{{ old('minute_id') }}">
            </div>

            {{-- رقم الوارد --}}
            <div class="mb-3">
                <label for="incoming_id" class="form-label">رقم الوارد</label>
                <input type="text" class="form-control" id="incoming_id" name="incoming_id" value="{{ old('incoming_id') }}">
            </div>

            {{-- الجهة --}}
            <div class="mb-3">
                <label for="entity" class="form-label">الجهة</label>
                <input type="text" class="form-control" id="entity" name="entity" value="{{ old('entity') }}">
            </div>

            <button type="submit" class="btn btn-primary">حفظ المذكرة</button>
        </form>
    </div>
@endsection

@section('scripts')
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script>
        $(document).ready(function () {

            // عند تغيير الجامعة
            $('#university_filter').on('change', function () {
                let universityId = $(this).val();

                $('#faculty_filter').prop('disabled', true).html('<option>جار التحميل...</option>');
                $('#program_filter').prop('disabled', true).html('<option>اختر برنامج</option>');

                if(!universityId){
                    $('#faculty_filter').html('<option>اختر كلية</option>');
                    return;
                }

                $.get('/ajax/faculties/' + universityId, function(response){
                    let options = '<option value="">اختر كلية</option>';
                    response.data.forEach(fac => {
                        options += `<option value="${fac.id}">${fac.name_ar}</option>`;
                    });
                    $('#faculty_filter').html(options).prop('disabled', false);
                });
            });

            // عند تغيير الكلية
            $('#faculty_filter').on('change', function () {
                let facultyId = $(this).val();

                $('#program_filter').prop('disabled', true).html('<option>جار التحميل...</option>');

                if(!facultyId){
                    $('#program_filter').html('<option>اختر برنامج</option>');
                    return;
                }

                $.get('/ajax/programs/' + facultyId, function(response){
                    let options = '<option value="">اختر برنامج</option>';
                    response.data.forEach(prog => {
                        options += `<option value="${prog.id}">${prog.name_ar}</option>`;
                    });
                    $('#program_filter').html(options).prop('disabled', false);
                });
            });

        });
    </script>
@endsection
