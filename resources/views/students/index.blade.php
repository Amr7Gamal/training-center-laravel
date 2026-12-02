@extends('layouts.app')

@section('title', 'إدارة الطلاب المسجلين')

@section('header_title')
    <span class="text-brand-600">الطلاب المسجلين</span>
    <span class="text-xs px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-normal">Students</span>
@endsection

@section('header_subtitle', 'عرض وإدارة بيانات الطلاب المسجلين في المركز، وتتبع الكورسات الملتحقين بها وتعديلها.')

@section('header_actions')
    <a href="{{ route('students.create') }}" 
       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-600 text-white font-semibold text-sm hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 transition-all shadow-sm shadow-brand-500/20">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
        </svg>
        <span>تسجيل طالب جديد (Register Student)</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5">
        <form action="{{ route('students.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
            
            <div class="sm:col-span-5">
                <label for="search" class="block text-xs font-bold text-slate-700 mb-1.5">
                    البحث (الاسم / البريد / الهاتف)
                </label>
                <div class="relative">
                    <input type="text" 
                           name="search" 
                           id="search" 
                           value="{{ request('search') }}" 
                           placeholder="ابحث بالاسم أو البريد الإلكتروني أو رقم الهاتف..."
                           class="w-full pl-4 pr-10 py-2.5 rounded-xl border border-slate-300 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors">
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="sm:col-span-4">
                <label for="course_id" class="block text-xs font-bold text-slate-700 mb-1.5">
                    تصفية حسب الكورس (Filter by Course)
                </label>
                <select name="course_id" 
                        id="course_id" 
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-800 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors">
                    <option value="">-- جميع الكورسات (All Courses) --</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" {{ (string) request('course_id') === (string) $course->id ? 'selected' : '' }}>
                            {{ $course->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-3 flex items-center gap-2">
                <button type="submit" 
                        class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    <span>تصفية (Filter)</span>
                </button>

                @if (request()->filled('search') || request()->filled('course_id'))
                    <a href="{{ route('students.index') }}" 
                       title="إعادة ضبط الفلاتر"
                       class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-600 bg-white hover:bg-slate-50 text-sm font-medium transition-all"
                       aria-label="إعادة ضبط البحث">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </a>
                @endif
            </div>

        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-50/50">
            <div>
                <h2 class="text-lg font-bold text-slate-800">قائمة الطلاب (Students List)</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    إجمالي النتائج: <span class="font-bold text-slate-700">{{ method_exists($students, 'total') ? $students->total() : count($students) }}</span> طالب
                </p>
            </div>
            
            <a href="{{ route('students.create') }}" 
               class="sm:hidden inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                <span>تسجيل طالب جديد</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-xs font-bold uppercase tracking-wider border-b border-slate-200">
                        <th scope="col" class="py-3.5 px-6">#</th>
                        <th scope="col" class="py-3.5 px-6">اسم الطالب (Name)</th>
                        <th scope="col" class="py-3.5 px-6">البريد الإلكتروني (Email)</th>
                        <th scope="col" class="py-3.5 px-6">رقم الهاتف (Phone)</th>
                        <th scope="col" class="py-3.5 px-6">الكورس المسجل فيه (Course)</th>
                        <th scope="col" class="py-3.5 px-6 text-center">الإجراءات (Actions)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($students as $index => $student)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6 text-slate-400 font-mono text-xs">
                                {{ method_exists($students, 'firstItem') ? ($students->firstItem() + $index) : ($index + 1) }}
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-brand-100 text-brand-700 font-bold flex items-center justify-center text-sm flex-shrink-0">
                                        {{ mb_substr($student->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('students.show', $student) }}" class="font-bold text-slate-900 block hover:text-brand-600 transition-colors">{{ $student->name }}</a>
                                        <span class="text-xs text-slate-400">طالب مسجل</span>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-6 whitespace-nowrap">
                                <a href="mailto:{{ $student->email }}" class="inline-flex items-center gap-1.5 text-slate-600 hover:text-brand-600 transition-colors font-mono text-xs">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <span dir="ltr">{{ $student->email }}</span>
                                </a>
                            </td>

                            <td class="py-4 px-6 whitespace-nowrap">
                                @if (!empty($student->phone))
                                    <span class="inline-flex items-center gap-1.5 text-slate-700 font-mono text-xs" dir="ltr">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        {{ $student->phone }}
                                    </span>
                                @else
                                    <span class="text-slate-400 text-xs italic">غير محدد</span>
                                @endif
                            </td>

                            <td class="py-4 px-6 whitespace-nowrap">
                                @if ($student->course)
                                    <a href="{{ route('courses.show', $student->course) }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold bg-brand-50 text-brand-700 border border-brand-200 hover:bg-brand-100 transition-colors">
                                        <svg class="w-3.5 h-3.5 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        {{ $student->course->title }}
                                    </a>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                        غير مسجل في كورس
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-6 whitespace-nowrap text-center">
                                <div class="inline-flex items-center justify-center gap-2">
                                    <a href="{{ route('students.show', $student) }}"
                                       title="عرض تفاصيل الطالب"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 bg-white hover:bg-slate-50 hover:text-brand-600 hover:border-brand-300 text-xs font-semibold transition-all">
                                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span>عرض</span>
                                    </a>

                                    <a href="{{ route('students.edit', $student) }}" 
                                       title="تعديل بيانات الطالب"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 bg-white hover:bg-slate-50 hover:text-brand-600 hover:border-brand-300 text-xs font-semibold transition-all">
                                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>تعديل</span>
                                    </a>

                                    <form action="{{ route('students.destroy', $student) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('هل أنت متأكد من رغبتك في حذف الطالب [{{ $student->name }}]؟ لا يمكن التراجع عن هذا الإجراء.');"
                                          class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                title="حذف الطالب"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-red-200 text-red-600 bg-red-50/60 hover:bg-red-600 hover:text-white hover:border-red-600 text-xs font-semibold transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <span>حذف</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-6 text-center">
                                <div class="max-w-sm mx-auto flex flex-col items-center">
                                    <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-800">
                                        @if (request()->filled('search') || request()->filled('course_id'))
                                            لم يتم العثور على نتائج مطابقة للبحث
                                        @else
                                            لا يوجد طلاب مسجلين حالياً
                                        @endif
                                    </h3>
                                    <p class="text-sm text-slate-500 mt-1 mb-5">
                                        @if (request()->filled('search') || request()->filled('course_id'))
                                            جرب تغيير معايير البحث أو تصفية الكورسات لإظهار النتائج.
                                        @else
                                            ابدأ بتسجيل أول طالب في المركز وربطه بالكورس التدريبي المناسب.
                                        @endif
                                    </p>

                                    @if (request()->filled('search') || request()->filled('course_id'))
                                        <a href="{{ route('students.index') }}" 
                                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 font-semibold text-sm hover:bg-slate-50 transition-all">
                                            <span>إلغاء التصفية وعرض الكل</span>
                                        </a>
                                    @else
                                        <a href="{{ route('students.create') }}" 
                                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-600 text-white font-semibold text-sm hover:bg-brand-700 transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                            </svg>
                                            <span>تسجيل طالب جديد</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($students, 'hasPages') && $students->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $students->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
