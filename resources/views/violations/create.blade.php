@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">إضافة مخالفة للطلاب</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('violations.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">نوع المخالفة</label>
            <select name="violation_type" class="form-select" required>
                <option value="">-- اختر نوع المخالفة --</option>
                @foreach($violations as $violation)
                <option value="{{$violation->id}}">{{$violation->name_ar}}</option>
                @endforeach
            </select>
        </div>

        <h5 class="mt-4 mb-3">اختيار الطلاب</h5>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>اختيار</th>
                    <th>ID</th>
                    <th>اسم الطالب</th>
                    <th>النظام الدراسي</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                    <tr>
                        <td>
                            <input type="checkbox" name="students[]" value="{{ $student->id }}">
                        </td>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->full_name }}</td>
                        <td>{{ $student->studySystem->name ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <button class="btn btn-primary mt-3">حفظ المخالفات</button>
    </form>

</div>
@endsection
