@extends('layouts.app')

@section('title', 'تسجيل طالب جديد')

@section('header_title')
    <span class="text-brand-600">تسجيل طالب جديد</span>
    <span class="text-xs px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-normal">Register Student</span>
@endsection

@section('header_subtitle', 'قم بإدخال بيانات الطالب واختيار الكورس التدريبي المراد الالتحاق به.')

@section('header_actions')
    <a href="{{ route('students.index') }}" 
       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 font-semibold text-sm hover:bg-slate-50 focus:outline-none transition-all">
        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
        </svg>
        <span>العودة لقائمة الطلاب (Back to List)</span>
    </a>
@endsection

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <h2 class="text-lg font-bold text-slate-900">بيانات الطالب الشخصية والأكاديمية (Student Information)</h2>
            <p class="text-xs text-slate-500 mt-1">الحقول المشار إليها بعلامة النجمة (<span class="text-red-500 font-bold">*</span>) مطلوبة لإتمام التسجيل.</p>
        </div>

        <form action="{{ route('students.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf

            <div>
                <label for="name" class="block text-sm font-bold text-slate-700 mb-1.5">
                    الاسم الكامل للطالب (Full Name) <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="text" 
                           name="name" 
                           id="name" 
                           value="{{ old('name') }}" 
                           required 
                           placeholder="مثال: أحمد محمد عبد الله"
                           class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors {{ $errors->has('name') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }}">
                </div>
                @error('name')
                    <p class="mt-1.5 text-xs font-semibold text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700 mb-1.5">
                        البريد الإلكتروني (Email Address) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="email" 
                               name="email" 
                               id="email" 
                               value="{{ old('email') }}" 
                               required 
                               dir="ltr"
                               placeholder="student@example.com"
                               class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-900 placeholder-slate-400 text-left focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors {{ $errors->has('email') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }}">
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs font-semibold text-red-600 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-bold text-slate-700 mb-1.5">
                        رقم الهاتف (Phone Number) <span class="text-xs font-normal text-slate-400">(اختياري)</span>
                    </label>
                    <div class="relative">
                        <input type="tel" 
                               name="phone" 
                               id="phone" 
                               value="{{ old('phone') }}" 
                               dir="ltr"
                               placeholder="+966 50 123 4567"
                               class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-900 placeholder-slate-400 text-left focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors {{ $errors->has('phone') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }}">
                    </div>
                    @error('phone')
                        <p class="mt-1.5 text-xs font-semibold text-red-600 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

            </div>

            <div>
                <label for="course_id" class="block text-sm font-bold text-slate-700 mb-1.5">
                    الكورس التدريبي المراد التسجيل فيه (Enrolled Course) <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <select name="course_id" 
                            id="course_id" 
                            required
                            class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors {{ $errors->has('course_id') ? 'border-red-400 bg-red-50/30' : 'border-slate-300' }}">
                        <option value="">-- اختر الكورس التدريبي من القائمة --</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" {{ (string) old('course_id', request('course_id')) === (string) $course->id ? 'selected' : '' }}>
                                {{ $course->title }} ({{ $course->duration }} ساعة — {{ number_format($course->price, 2) }} جنيه مصري)
                            </option>
                        @endforeach
                    </select>
                </div>
                
                @if ($courses->isEmpty())
                    <p class="mt-2 text-xs text-amber-600 bg-amber-50 p-2.5 rounded-lg border border-amber-200">
                        تنبيه: لا يوجد كورسات متاحة حالياً. يرجى <a href="{{ route('courses.create') }}" class="font-bold underline">إضافة كورس أولاً</a> قبل تسجيل الطلاب.
                    </p>
                @endif

                @error('course_id')
                    <p class="mt-1.5 text-xs font-semibold text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div class="pt-6 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-center justify-end gap-3">
                <a href="{{ route('students.index') }}" 
                   class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 bg-white hover:bg-slate-50 text-sm font-semibold text-center transition-all">
                    إلغاء (Cancel)
                </a>
                <button type="submit" 
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-sm shadow-brand-500/25 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    <span>تسجيل الطالب (Save Student)</span>
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
