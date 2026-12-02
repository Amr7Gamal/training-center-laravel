@extends('layouts.app')

@section('title', 'تفاصيل الكورس: ' . $course->title)

@section('header_title')
    <span class="text-brand-600">تفاصيل الكورس التدريبي</span>
    <span class="text-xs px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-normal">Course Details</span>
@endsection

@section('header_subtitle')
    عرض بيانات كورس <span class="font-bold text-slate-800">{{ $course->title }}</span> وقائمة الطلاب المسجلين به.
@endsection

@section('header_actions')
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('courses.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 font-semibold text-sm hover:bg-slate-50 transition-all">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
            <span>العودة لقائمة الكورسات</span>
        </a>

        <a href="{{ route('courses.edit', $course) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-600 text-white font-semibold text-sm hover:bg-brand-700 transition-all shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            <span>تعديل الكورس</span>
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">{{ $course->title }}</h2>
                <p class="text-xs text-slate-500 mt-1">
                    تاريخ الإنشاء: {{ $course->created_at?->format('Y-m-d') ?? '-' }}
                </p>
            </div>
            <span class="text-xs font-mono bg-slate-100 text-slate-600 px-3 py-1 rounded-lg border border-slate-200 self-start sm:self-auto">
                Course #{{ $course->id }}
            </span>
        </div>

        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/60 p-4">
                    <span class="text-xs font-bold text-emerald-700 block">السعر (Price)</span>
                    <span class="text-xl font-extrabold text-emerald-800 mt-1 block">
                        {{ number_format($course->price, 2) }} جنيه مصري
                    </span>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
                    <span class="text-xs font-bold text-slate-600 block">المدة بالساعات (Duration)</span>
                    <span class="text-xl font-extrabold text-slate-800 mt-1 block">
                        {{ $course->duration }} ساعة
                    </span>
                </div>

                <div class="rounded-xl border border-indigo-200/80 bg-indigo-50/60 p-4">
                    <span class="text-xs font-bold text-indigo-700 block">عدد الطلاب المسجلين (Students)</span>
                    <span class="text-xl font-extrabold text-indigo-800 mt-1 block">
                        {{ $course->students_count }} طالب
                    </span>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-bold text-slate-700 mb-2">وصف الكورس (Description)</h3>
                <div class="rounded-xl border border-slate-200 bg-slate-50/40 p-4 text-sm text-slate-700 leading-relaxed">
                    {{ $course->description ?: 'لا يوجد وصف مسجل لهذا الكورس.' }}
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('students.create', ['course_id' => $course->id]) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    <span>تسجيل طالب جديد في هذا الكورس</span>
                </a>

                <form action="{{ route('courses.destroy', $course) }}"
                      method="POST"
                      onsubmit="return confirm('هل أنت متأكد من رغبتك في حذف كورس [{{ $course->title }}]؟ لا يمكن التراجع عن هذا الإجراء.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-red-200 text-red-600 bg-red-50/60 hover:bg-red-600 hover:text-white hover:border-red-600 text-sm font-semibold transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span>حذف الكورس</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800">الطلاب المسجلون في الكورس (Enrolled Students)</h2>
                <p class="text-xs text-slate-500 mt-0.5">إجمالي الطلاب المسجلين: <span class="font-bold text-slate-700">{{ $students->total() }}</span></p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-xs font-bold uppercase tracking-wider border-b border-slate-200">
                        <th scope="col" class="py-3.5 px-6">#</th>
                        <th scope="col" class="py-3.5 px-6">اسم الطالب (Name)</th>
                        <th scope="col" class="py-3.5 px-6">البريد الإلكتروني (Email)</th>
                        <th scope="col" class="py-3.5 px-6">رقم الهاتف (Phone)</th>
                        <th scope="col" class="py-3.5 px-6 text-center">الإجراءات (Actions)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($students as $index => $student)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6 text-slate-400 font-mono text-xs">
                                {{ $students->firstItem() + $index }}
                            </td>
                            <td class="py-4 px-6 font-bold text-slate-900">
                                <a href="{{ route('students.show', $student) }}" class="hover:text-brand-600 transition-colors">
                                    {{ $student->name }}
                                </a>
                            </td>
                            <td class="py-4 px-6 font-mono text-xs text-slate-600" dir="ltr">
                                {{ $student->email }}
                            </td>
                            <td class="py-4 px-6 font-mono text-xs text-slate-600" dir="ltr">
                                {{ $student->phone ?: 'غير محدد' }}
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap text-center">
                                <div class="inline-flex items-center justify-center gap-2">
                                    <a href="{{ route('students.show', $student) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 bg-white hover:bg-slate-50 hover:text-brand-600 text-xs font-semibold transition-all">
                                        عرض
                                    </a>
                                    <a href="{{ route('students.edit', $student) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 bg-white hover:bg-slate-50 hover:text-brand-600 text-xs font-semibold transition-all">
                                        تعديل
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 px-6 text-center text-sm text-slate-500">
                                لا يوجد طلاب مسجلون في هذا الكورس حتى الآن.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($students->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $students->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
