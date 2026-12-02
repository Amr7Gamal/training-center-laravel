@extends('layouts.app')

@section('title', 'إدارة الكورسات التدريبية')

@section('header_title')
    <span class="text-brand-600">الكورسات التدريبية</span>
    <span class="text-xs px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-normal">Courses</span>
@endsection

@section('header_subtitle', 'عرض وإدارة جميع الدورات التدريبية المتاحة في المركز وتفاصيلها والطلاب المسجلين بها.')

@section('header_actions')
    <a href="{{ route('courses.create') }}" 
       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-600 text-white font-semibold text-sm hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 transition-all shadow-sm shadow-brand-500/20">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        <span>إضافة كورس جديد (New Course)</span>
    </a>
@endsection

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-slate-50/50">
            <div>
                <h2 class="text-lg font-bold text-slate-800">قائمة الدورات التدريبية (Courses List)</h2>
                <p class="text-xs text-slate-500 mt-0.5">إجمالي الدورات المسجلة في المركز: <span class="font-bold text-slate-700">{{ method_exists($courses, 'total') ? $courses->total() : count($courses) }}</span></p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <form action="{{ route('courses.index') }}" method="GET" class="flex items-center gap-2">
                    <label for="sort" class="text-xs font-bold text-slate-600 whitespace-nowrap">الترتيب:</label>
                    <select name="sort"
                            id="sort"
                            onchange="this.form.submit()"
                            class="px-3 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500">
                        <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>الأحدث</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>الأقل سعراً</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>الأعلى سعراً</option>
                        <option value="students_desc" {{ request('sort') === 'students_desc' ? 'selected' : '' }}>الأكثر طلاباً</option>
                    </select>
                </form>

                <a href="{{ route('courses.create') }}" 
                   class="sm:hidden inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <span>إضافة كورس جديد</span>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-600 text-xs font-bold uppercase tracking-wider border-b border-slate-200">
                        <th scope="col" class="py-3.5 px-6">#</th>
                        <th scope="col" class="py-3.5 px-6">اسم الكورس (Title)</th>
                        <th scope="col" class="py-3.5 px-6">السعر (Price)</th>
                        <th scope="col" class="py-3.5 px-6">المدة بالساعات (Duration)</th>
                        <th scope="col" class="py-3.5 px-6">عدد الطلاب (Students)</th>
                        <th scope="col" class="py-3.5 px-6 text-center">الإجراءات (Actions)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($courses as $index => $course)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-4 px-6 text-slate-400 font-mono text-xs">
                                {{ method_exists($courses, 'firstItem') ? ($courses->firstItem() + $index) : ($index + 1) }}
                            </td>

                            <td class="py-4 px-6">
                                <a href="{{ route('courses.show', $course) }}" class="font-bold text-slate-900 text-base hover:text-brand-600 transition-colors">
                                    {{ $course->title }}
                                </a>
                                @if (!empty($course->description))
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-1 max-w-md">
                                        {{ $course->description }}
                                    </p>
                                @endif
                            </td>

                            <td class="py-4 px-6 whitespace-nowrap">
                                <span class="inline-flex items-center font-bold text-emerald-700 bg-emerald-50 border border-emerald-200/80 px-2.5 py-1 rounded-lg">
                                    {{ number_format($course->price, 2) }} جنيه مصري
                                </span>
                            </td>

                            <td class="py-4 px-6 whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5 text-slate-700 font-medium">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>{{ $course->duration }} ساعة</span>
                                </div>
                            </td>

                            <td class="py-4 px-6 whitespace-nowrap">
                                @php
                                    $studentsCount = $course->students_count ?? ($course->students ? $course->students->count() : 0);
                                @endphp
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold {{ $studentsCount > 0 ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-slate-100 text-slate-500' }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    <span>{{ $studentsCount }} طالب</span>
                                </span>
                            </td>

                            <td class="py-4 px-6 whitespace-nowrap text-center">
                                <div class="inline-flex items-center justify-center gap-2">
                                    <a href="{{ route('courses.show', $course) }}"
                                       title="عرض تفاصيل الكورس"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 bg-white hover:bg-slate-50 hover:text-brand-600 hover:border-brand-300 text-xs font-semibold transition-all">
                                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <span>عرض</span>
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}" 
                                       title="تعديل بيانات الكورس"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-slate-700 bg-white hover:bg-slate-50 hover:text-brand-600 hover:border-brand-300 text-xs font-semibold transition-all">
                                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>تعديل</span>
                                    </a>

                                    <form action="{{ route('courses.destroy', $course) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('هل أنت متأكد من رغبتك في حذف كورس [{{ $course->title }}]؟ لا يمكن التراجع عن هذا الإجراء.');"
                                          class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                title="حذف الكورس"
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
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-800">لا توجد كورسات تدريبية مسجلة حالياً</h3>
                                    <p class="text-sm text-slate-500 mt-1 mb-5">ابدأ بإضافة أول كورس تدريبي ليتمكن الطلاب من التسجيل فيه.</p>
                                    <a href="{{ route('courses.create') }}" 
                                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-600 text-white font-semibold text-sm hover:bg-brand-700 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        <span>إضافة أول كورس تدريبي</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if (method_exists($courses, 'hasPages') && $courses->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $courses->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
