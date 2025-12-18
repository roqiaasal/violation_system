@extends('layouts.app')

@section('title', 'عرض الكلية')

@section('content')
    <h2>بيانات الكلية</h2>

    <table class="table table-bordered">
        <tr>
            <th>الاسم بالعربية</th>
            <td>{{ $faculty->name_ar }}</td>
        </tr>
        <tr>
            <th>الاسم بالإنجليزية</th>
            <td>{{ $faculty->name_en }}</td>
        </tr>
        <tr>
            <th>الجامعة</th>
            <td>{{ $faculty->university->name_ar ?? '-' }}</td>
        </tr>
    </table>

    <a href="{{ route('faculties.index') }}" class="btn btn-secondary">العودة للقائمة</a>
@endsection
