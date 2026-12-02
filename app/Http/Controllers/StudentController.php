<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::orderBy('title')->get();

        $query = Student::with('course');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->input('course_id'));
        }

        $students = $query->latest()->paginate(10)->withQueryString();

        return view('students.index', compact('students', 'courses'));
    }

    public function create(): View
    {
        $courses = Course::orderBy('title')->get();

        return view('students.create', compact('courses'));
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        Student::create($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', 'تم تسجيل الطالب بنجاح.');
    }

    public function show(Student $student): View
    {
        $student->load('course');

        return view('students.show', compact('student'));
    }

    public function edit(Student $student): View
    {
        $courses = Course::orderBy('title')->get();

        return view('students.edit', compact('student', 'courses'));
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', 'تم تحديث بيانات الطالب بنجاح.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'تم حذف الطالب بنجاح.');
    }
}
