@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-6">
        <h2 class="text-2xl font-bold mb-4">تعديل البرنامج</h2>

        <form action="{{ route('programs.update', $program->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>الاسم بالعربية</label>
                <input type="text" name="name_ar" class="form-control" value="{{ old('name_ar', $program->name_ar) }}" required>
            </div>
            <div class="mb-3">
                <label>الاسم بالإنجليزية</label>
                <input type="text" name="name_en" class="form-control" value="{{ old('name_en', $program->name_en) }}">
            </div>
            <div class="mb-3">
                <label>الكلية</label>
                <select name="faculty_id" class="form-control" required>
                    @foreach($faculties as $faculty)
                        <option value="{{ $faculty->id }}" {{ $program->faculty_id == $faculty->id ? 'selected' : '' }}>{{ $faculty->name_ar }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">تحديث</button>
        </form>
    </div>
@endsection
