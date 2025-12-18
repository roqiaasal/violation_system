@extends('layouts.app')

@section('title', 'عرض الجامعة')

@section('content')
    <h2>بيانات الجامعة</h2>

    <table class="table table-bordered">
        <tr>
            <th>الاسم بالعربية</th>
            <td>{{ $university->name_ar }}</td>
        </tr>
        <tr>
            <th>الاسم بالإنجليزية</th>
            <td>{{ $university->name_en }}</td>
        </tr>
        <tr>
            <th>البريد الإلكتروني</th>
            <td>{{ $university->email }}</td>
        </tr>
        <tr>
            <th>الهاتف</th>
            <td>{{ $university->phone }}</td>
        </tr>
        <tr>
            <th>الموقع الإلكتروني</th>
            <td><a href="{{ $university->website }}" target="_blank">{{ $university->website }}</a></td>
        </tr>
        <tr>
            <th>الشعار</th>
            <td>
                @if($university->logo_url)
                    <img src="{{ $university->logo_url }}" alt="Logo" width="100">
                @endif
            </td>
        </tr>
    </table>

    <a href="{{ route('universities.index') }}" class="btn btn-secondary">العودة للقائمة</a>
@endsection
