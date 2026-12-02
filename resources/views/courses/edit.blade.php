@extends('layouts.app')

@section('title', 'تعديل كورس تدريبي: ' . $course->title)

@section('header_title')
    <span class="text-brand-600">تعديل كورس تدريبي</span>
    <span class="text-xs px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-normal">Edit Course</span>
@endsection

@section('header_subtitle')
    تعديل بيانات الدورة التدريبية: <span class="font-bold text-slate-800">{{ $course->title }}</span>
@endsection

@section('header_actions')
    <a href="{{ route('courses.index') }}" 
       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 font-semibold text-sm hover:bg-slate-50 focus:outline-none transition-all">
        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
        </svg>
        <span>العودة لقائمة الكورسات (Back to List)</span>
    </a>
@endsection

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        
        <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-900">تحديث بيانات الكورس (Update Course Details)</h2>
                <p class="text-xs text-slate-500 mt-1">قم بتعديل الحقول المطلوبة ثم اضغط على زر حفظ التعديلات.</p>
            </div>
            <span class="text-xs font-mono bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg border border-slate-200">
                Course #{{ $course->id }}
            </span>
        </div>

        <form action="{{ route('courses.update', $course) }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-bold text-slate-700 mb-1.5">
                    اسم الكورس (Course Title) <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input type="text" 
                           name="title" 
                           id="title" 
                           value="{{ old('title', $course->title) }}" 
                           required 
                           placeholder="مثال: دورة تطوير تطبيقات الويب باستخدام Laravel"
                           class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors {{ $errors->has('title') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }}">
                </div>
                @error('title')
                    <p class="mt-1.5 text-xs font-semibold text-red-600 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-bold text-slate-700 mb-1.5">
                    وصف الكورس (Course Description) <span class="text-xs font-normal text-slate-400">(اختياري)</span>
                </label>
                <textarea name="description" 
                          id="description" 
                          rows="4" 
                          placeholder="اكتب نبذة مختصرة عن محتوى الكورس والأهداف التعليمية..."
                          class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors {{ $errors->has('description') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }}">{{ old('description', $course->description) }}</textarea>
                @error('description')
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
                    <label for="price" class="block text-sm font-bold text-slate-700 mb-1.5">
                        السعر بالجنيه المصري (Price) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" 
                               step="0.01" 
                               min="0" 
                               name="price" 
                               id="price" 
                               value="{{ old('price', $course->price) }}" 
                               required 
                               placeholder="0.00"
                               class="w-full pr-4 pl-20 py-2.5 rounded-xl border text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors {{ $errors->has('price') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }}">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-bold text-slate-400">
                            جنيه مصري
                        </div>
                    </div>
                    <span class="text-xs text-slate-400 mt-1 block">يجب أن يكون رقماً أكبر من أو يساوي الصفر.</span>
                    @error('price')
                        <p class="mt-1.5 text-xs font-semibold text-red-600 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="duration" class="block text-sm font-bold text-slate-700 mb-1.5">
                        المدة بالساعات (Duration in Hours) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" 
                               step="1" 
                               min="1" 
                               name="duration" 
                               id="duration" 
                               value="{{ old('duration', $course->duration) }}" 
                               required 
                               placeholder="مثال: 30"
                               class="w-full px-4 py-2.5 rounded-xl border text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-colors {{ $errors->has('duration') ? 'border-red-400 bg-red-50/30' : 'border-slate-300 bg-white' }}">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-xs font-bold text-slate-400">
                            ساعة
                        </div>
                    </div>
                    <span class="text-xs text-slate-400 mt-1 block">يجب أن يكون رقماً صحيحاً موجباً (ساعة واحدة فأكثر).</span>
                    @error('duration')
                        <p class="mt-1.5 text-xs font-semibold text-red-600 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

            </div>

            <div class="pt-6 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-center justify-end gap-3">
                <a href="{{ route('courses.index') }}" 
                   class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 bg-white hover:bg-slate-50 text-sm font-semibold text-center transition-all">
                    إلغاء (Cancel)
                </a>
                <button type="submit" 
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-sm shadow-brand-500/25 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>تحديث بيانات الكورس (Update Course)</span>
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
