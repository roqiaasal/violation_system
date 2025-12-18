@extends('layouts.app')

@section('content')
    <div class="container mx-auto p-6 bg-white shadow rounded">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">إضافة مذكرة جديد</h1>
            <a href="{{ route('exception_requests.index') }}" class="text-blue-600 underline">الرجوع</a>
        </div>

        <form action="{{ route('exception_requests.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- المخالفة --}}
            <div class="mb-4">
                <label class="block font-semibold mb-1">المذكرة *</label>
                <select name="violation_type_id" class="w-full border rounded px-3 py-2 @error('violation_type_id') border-red-500 @enderror" required>
                    <option value="">-- اختر المذكرة --</option>

                    @forelse($violationTypes as $type)
                        <option value="{{ $type->id }}" {{ old('violation_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name_ar }}
                        </option>
                    @empty
                        <option disabled>لا توجد مخالفات متاحة</option>
                    @endforelse
                </select>

                @error('violation_type_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- سبب الطلب --}}
            <div class="mb-4">
                <label class="block font-semibold mb-1">وصف المذكرة *</label>
                <textarea name="reason"
                          class="w-full border rounded px-3 py-2 h-28 @error('reason') border-red-500 @enderror"
                          required>{{ old('reason') }}</textarea>

                @error('reason')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- المرفق --}}
            <div class="mb-4">
                <label class="block font-semibold mb-1">المرفق (اختياري)</label>
                <input type="file" name="request_attachment"
                       class="w-full border rounded px-3 py-2 @error('request_attachment') border-red-500 @enderror">

                @error('request_attachment')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- الأزرار --}}
            <div class="flex gap-4">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded">
                    إرسال الطلب
                </button>

                <a href="{{ route('exception_requests.index') }}"
                   class="bg-gray-300 hover:bg-gray-400 text-black font-semibold px-6 py-2 rounded">
                    إلغاء
                </a>
            </div>

        </form>

    </div>
@endsection
