@extends('layouts.app')

@section('title', 'تعديل كلية')

@section('content')
    <h2>تعديل بيانات الكلية</h2>

    <form action="{{ route('faculties.update', $faculty->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">الاسم بالعربية</label>
            <input type="text" name="name_ar" class="form-control" value="{{ old('name_ar', $faculty->name_ar) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">الاسم بالإنجليزية</label>
            <input type="text" name="name_en" class="form-control" value="{{ old('name_en', $faculty->name_en) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">الجامعة</label>
            <select name="university_id" class="form-select" required>
                @foreach($universities as $university)
                    <option value="{{ $university->id }}" {{ old('university_id', $faculty->university_id) == $university->id ? 'selected' : '' }}>
                        {{ $university->name_ar }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">تحديث</button>
        <a href="{{ route('faculties.index') }}" class="btn btn-secondary">إلغاء</a>
    </form>
@endsection
