@extends('layouts.app')

@section('title', 'قائمة المحاضر ')

@section('content')
    <div class="container mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold"> المذكرات </h2>
            <a href="{{ route('exception_requests.create') }}" class="btn btn-success m-2">إضافة  مذكرة </a>
        </div>

        @if($requests->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border rounded">
                    <thead class="bg-gray-200">
                    <tr class="text-center">
                        <th class="py-2 px-4 border">#</th>
                        <th class="py-2 px-4 border">المستخدم</th>
                        <th class="py-2 px-4 border">المذكرة</th>
                        <th class="py-2 px-4 border">سبب الطلب</th>
                        <th class="py-2 px-4 border">المرفق</th>
                        <th class="py-2 px-4 border">تاريخ الإنشاء</th>
                        <th class="py-2 px-4 border">الإجراءات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($requests as $index => $request)
                        <tr class="text-center">
                            <td class="py-2 px-4 border">{{ $index + 1 }}</td>
                            <td class="py-2 px-4 border">{{ $request->creator->name ?? '-' }}</td>
                            <td class="py-2 px-4 border">{{ $request->violation->description ?? '-' }}</td>
                            <td class="py-2 px-4 border">{{ $request->reason }}</td>
                            <td class="py-2 px-4 border">
                                @if($request->request_attachment)
                                    <a href="{{ $request->request_attachment }}" target="_blank" class="text-blue-500 hover:underline">عرض المرفق</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-2 px-4 border">{{ $request->created_at->format('Y-m-d') }}</td>
                            <td class="py-2 px-4 border space-x-2">
                                <a href="{{ route('exception_requests.show', $request->id) }}" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">عرض</a>
                                <a href="{{ route('exception_requests.edit', $request->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">تعديل</a>
                                <form action="{{ route('exception_requests.destroy', $request->id) }}" method="POST" class="inline-block" onsubmit="return confirm('هل أنت متأكد من حذف طلب الاستثناء؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">حذف</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center bg-yellow-100 text-yellow-800 p-4 rounded">لا توجد محاضر  .</p>
        @endif
    </div>
@endsection
