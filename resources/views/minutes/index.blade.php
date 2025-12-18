@extends('layouts.app')

@section('content')
    <div class="container py-4">

        <!-- عنوان الصفحة -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <h2 class="mb-3 mb-md-0 fw-bold text-primary">قائمة المذكرات</h2>
        </div>

        <!-- فلترة حسب الجامعة → الكلية → البرنامج + زر إضافة مذكرة -->
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h5 class="mb-4 fw-bold text-primary">تصفية حسب الجامعات والكليات والبرامج</h5>

            <div class="row g-3 align-items-end">
                <!-- الجامعات -->
                <div class="col-md-4">
                    <label class="fw-semibold mb-2">الجامعة</label>
                    <select id="university_filter" class="form-select">
                        <option value="">اختر جامعة</option>
                        @foreach($universities as $university)
                            <option value="{{ $university->id }}">{{ $university->name_ar }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- الكليات -->
                <div class="col-md-4">
                    <label class="fw-semibold mb-2">الكلية</label>
                    <select id="faculty_filter" class="form-select" disabled>
                        <option value="">اختر كلية</option>
                    </select>
                </div>

                <!-- البرامج -->
                <div class="col-md-4">
                    <label class="fw-semibold mb-2">البرنامج</label>
                    <select id="program_filter" class="form-select" disabled>
                        <option value="">اختر برنامج</option>
                    </select>
                </div>

                <!-- زر إضافة مذكرة -->
                <div class="col-md-12 mt-3 text-start">
                    <a href="{{ route('minutes.create') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-plus me-2"></i> إضافة مذكرة جديدة
                    </a>
                </div>
            </div>
        </div>

        <!-- جدول المذكرات -->
        <div class="table-responsive rounded shadow">
            <table class="table table-hover mb-0 text-center align-middle">
                <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>عنوان المذكرة</th>
                    <th>تاريخ المذكرة</th>
                    <th>رقم المذكرة</th>
                    <th>رقم الوارد</th>
                    <th>الجهة</th>
                    <th>المرفق</th>
                    <th>الإجراءات</th>
                </tr>
                </thead>
                <tbody id="minutes_body">
                @foreach($minutes as $index => $minute)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold text-primary">{{ $minute->title }}</td>
                        <td>{{ $minute->meeting_date ?: '-' }}</td>
                        <td>{{ $minute->minute_id ?: '-' }}</td>
                        <td>{{ $minute->incoming_id ?: '-' }}</td>
                        <td>{{ $minute->entity ?: '-' }}</td>
                        <td>
                            @if($minute->file_path)
                                <a href="{{ asset('uploads/attachments/' . $minute->file_path) }}" class="btn btn-sm btn-outline-primary" target="_blank">عرض</a>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <!-- زر إسناد الطلاب -->
                                <a href="{{ route('minutes.students.create', $minute->id) }}" class="btn btn-success btn-sm">
                                    <i class="fas fa-user-plus"></i> إسناد
                                </a>

                                <!-- زر عرض المذكرة -->
                                <a href="{{ route('minutes.show', $minute->id) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <!-- زر تعديل المذكرة -->
                                <a href="{{ route('minutes.edit', $minute->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- زر حذف المذكرة -->
                                <form action="{{ route('minutes.destroy', $minute->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف المذكرة؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- AJAX فلاتر الجامعة / الكلية / البرنامج -->
    <script>
        $(document).ready(function () {

            // عند اختيار الجامعة
            $('#university_filter').on('change', function () {
                let uni_id = $(this).val();
                $('#faculty_filter').prop('disabled', true).html('<option value="">اختر كلية</option>');
                $('#program_filter').prop('disabled', true).html('<option value="">اختر برنامج</option>');

                if (!uni_id) return;

                $.get('/ajax/get-faculties/' + uni_id, function (data) {
                    $('#faculty_filter').prop('disabled', false);
                    $.each(data, function(i, faculty){
                        $('#faculty_filter').append(`<option value="${faculty.id}">${faculty.name_ar}</option>`);
                    });
                });
            });

            // عند اختيار الكلية
            $('#faculty_filter').on('change', function () {
                let faculty_id = $(this).val();
                $('#program_filter').prop('disabled', true).html('<option value="">اختر برنامج</option>');

                if (!faculty_id) return;

                $.get('/ajax/get-programs/' + faculty_id, function (data) {
                    $('#program_filter').prop('disabled', false);
                    $.each(data, function(i, program){
                        $('#program_filter').append(`<option value="${program.id}">${program.name_ar}</option>`);
                    });
                });
            });

            // عند اختيار البرنامج → عرض المذكرات لذلك البرنامج فقط
            $('#program_filter').on('change', function () {
                let program_id = $(this).val();
                if (!program_id) return;

                $.get('/ajax/get-minutes/' + program_id, function (data) {
                    let tbody = $('#minutes_body');
                    tbody.empty();

                    $.each(data, function(index, minute){
                        tbody.append(`
                        <tr>
                            <td>${index + 1}</td>
                            <td class="fw-bold text-primary">${minute.title}</td>
                            <td>${minute.meeting_date ?? '-'}</td>
                            <td>${minute.minute_id ?? '-'}</td>
                            <td>${minute.incoming_id ?? '-'}</td>
                            <td>${minute.entity ?? '-'}</td>
                            <td>
                                ${minute.file_path ? `<a href="/uploads/attachments/${minute.file_path}" class="btn btn-sm btn-outline-primary" target="_blank">عرض</a>` : '-'}
                            </td>
                            <td>
                                <a href="/minutes/${minute.id}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                <a href="/minutes/${minute.id}/students" class="btn btn-success btn-sm"><i class="fas fa-user-plus"></i> إسناد</a>
                            </td>
                        </tr>

                    `);
                    });
                });
            });

        });
    </script>
@endsection
