@extends('layouts.app')

@section('title', 'تفاصيل الطالب: ' . $student->name)

@section('header_title')
    <span class="text-brand-600">تفاصيل الطالب</span>
    <span class="text-xs px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-normal">Student Details</span>
@endsection

@section('header_subtitle')
    عرض البيانات الكاملة للطالب <span class="font-bold text-slate-800">{{ $student->name }}</span> والكورس المسجل به.
@endsection

@section('header_actions')
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('students.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 font-semibold text-sm hover:bg-slate-50 transition-all">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
            <span>العودة لقائمة الطلاب</span>
        </a>

        <a href="{{ route('students.edit', $student) }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-600 text-white font-semibold text-sm hover:bg-brand-700 transition-all shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            <span>تعديل بيانات الطالب</span>
        </a>
    </div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-brand-100 text-brand-700 font-extrabold flex items-center justify-center text-lg">
                    {{ mb_substr($student->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900">{{ $student->name }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        تاريخ التسجيل: {{ $student->created_at?->format('Y-m-d') ?? '-' }}
                    </p>
                </div>
            </div>
            <span class="text-xs font-mono bg-slate-100 text-slate-600 px-3 py-1 rounded-lg border border-slate-200">
                Student #{{ $student->id }}
            </span>
        </div>

        <div class="p-6 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                    <span class="text-xs font-bold text-slate-500 block">البريد الإلكتروني (Email)</span>
                    <a href="mailto:{{ $student->email }}" class="text-sm font-bold text-brand-600 hover:underline mt-1 inline-block font-mono" dir="ltr">
                        {{ $student->email }}
                    </a>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                    <span class="text-xs font-bold text-slate-500 block">رقم الهاتف (Phone)</span>
                    <span class="text-sm font-bold text-slate-800 mt-1 inline-block font-mono" dir="ltr">
                        {{ $student->phone ?: 'غير محدد' }}
                    </span>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <form action="{{ route('students.destroy', $student) }}"
                      method="POST"
                      onsubmit="return confirm('هل أنت متأكد من رغبتك في حذف الطالب [{{ $student->name }}]؟ لا يمكن التراجع عن هذا الإجراء.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-red-200 text-red-600 bg-red-50/60 hover:bg-red-600 hover:text-white hover:border-red-600 text-sm font-semibold transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        <span>حذف الطالب</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-800">الكورس التدريبي المسجل به (Enrolled Course)</h3>
                <p class="text-xs text-slate-500 mt-0.5">تفاصيل الدورة التدريبية المرتبطة بالطالب.</p>
            </div>
            @if ($student->course)
                <a href="{{ route('courses.show', $student->course) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg border border-brand-200 bg-brand-50 text-brand-700 hover:bg-brand-100 text-xs font-semibold transition-all">
                    <span>عرض صفحة الكورس</span>
                </a>
            @endif
        </div>

        <div class="p-6">
            @if ($student->course)
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-3">
                        <span class="text-xs font-bold text-slate-500 block">اسم الكورس (Title)</span>
                        <p class="text-base font-bold text-slate-900 mt-1">{{ $student->course->title }}</p>
                        @if ($student->course->description)
                            <p class="text-sm text-slate-600 mt-2 leading-relaxed">{{ $student->course->description }}</p>
                        @endif
                    </div>

                    <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/60 p-4">
                        <span class="text-xs font-bold text-emerald-700 block">السعر (Price)</span>
                        <span class="text-base font-extrabold text-emerald-800 mt-1 block">
                            {{ number_format($student->course->price, 2) }} جنيه مصري
                        </span>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-4">
                        <span class="text-xs font-bold text-slate-600 block">المدة بالساعات (Duration)</span>
                        <span class="text-base font-extrabold text-slate-800 mt-1 block">
                            {{ $student->course->duration }} ساعة
                        </span>
                    </div>
                </div>
            @else
                <p class="text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded-xl p-4">
                    هذا الطالب غير مرتبط بأي كورس تدريبي حالياً.
                </p>
            @endif
        </div>
    </div>

</div>
@endsection
