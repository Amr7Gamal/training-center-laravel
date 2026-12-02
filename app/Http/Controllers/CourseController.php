<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $query = Course::withCount('students');

        match ($request->input('sort')) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'students_desc' => $query->orderBy('students_count', 'desc'),
            default => $query->latest(),
        };

        $courses = $query->paginate(10)->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function create(): View
    {
        return view('courses.create');
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        Course::create($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', 'تمت إضافة الكورس التدريبي بنجاح.');
    }

    public function show(Course $course): View
    {
        $course->loadCount('students');
        $students = $course->students()->latest()->paginate(10);

        return view('courses.show', compact('course', 'students'));
    }

    public function edit(Course $course): View
    {
        return view('courses.edit', compact('course'));
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        $course->update($request->validated());

        return redirect()
            ->route('courses.index')
            ->with('success', 'تم تحديث بيانات الكورس التدريبي بنجاح.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->students()->exists()) {
            return redirect()
                ->route('courses.index')
                ->with('error', 'لا يمكن حذف هذا الكورس لوجود طلاب مسجلين به.');
        }

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'تم حذف الكورس التدريبي بنجاح.');
    }
}
