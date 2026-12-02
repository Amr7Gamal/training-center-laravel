<?php

use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('courses index displays courses and their details', function () {
    $course = Course::create([
        'title' => 'كورس برمجة الويب',
        'description' => 'دورة تدريبية متقدمة',
        'price' => 500,
        'duration' => 30,
    ]);

    $response = $this->get(route('courses.index'));

    $response->assertStatus(200);
    $response->assertSee('الكورسات التدريبية');
    $response->assertSee(route('courses.create'));
    $response->assertSee($course->title);
    $response->assertSee(number_format($course->price, 2));
    $response->assertSee((string) $course->duration);
    $response->assertSee(route('courses.edit', $course));
    $response->assertSee(route('courses.destroy', $course));
});

test('courses create page renders form with required fields', function () {
    $response = $this->get(route('courses.create'));

    $response->assertStatus(200);
    $response->assertSee('إضافة كورس تدريبي جديد');
    $response->assertSee('name="title"', false);
    $response->assertSee('name="description"', false);
    $response->assertSee('name="price"', false);
    $response->assertSee('name="duration"', false);
    $response->assertSee(route('courses.store'));
});

test('courses store validates and saves a new course', function () {
    $response = $this->post(route('courses.store'), [
        'title' => 'دورة تجريبية جديدة',
        'description' => 'وصف الدورة التجريبية',
        'price' => 350.50,
        'duration' => 20,
    ]);

    $response->assertRedirect(route('courses.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('courses', [
        'title' => 'دورة تجريبية جديدة',
        'price' => 350.50,
        'duration' => 20,
    ]);
});

test('courses edit page displays current course values', function () {
    $course = Course::create([
        'title' => 'كورس بايثون',
        'price' => 400,
        'duration' => 25,
    ]);

    $response = $this->get(route('courses.edit', $course));

    $response->assertStatus(200);
    $response->assertSee('تعديل كورس تدريبي');
    $response->assertSee($course->title);
    $response->assertSee(route('courses.update', $course));
    $response->assertSee('name="_method" value="PUT"', false);
});

test('courses update modifies course successfully', function () {
    $course = Course::create([
        'title' => 'كورس قديم',
        'price' => 200,
        'duration' => 15,
    ]);

    $response = $this->put(route('courses.update', $course), [
        'title' => 'عنوان محدث للكورس',
        'description' => 'وصف محدث',
        'price' => 999.00,
        'duration' => 50,
    ]);

    $response->assertRedirect(route('courses.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'title' => 'عنوان محدث للكورس',
        'price' => 999.00,
    ]);
});

test('courses destroy removes course', function () {
    $course = Course::create([
        'title' => 'كورس للحذف',
        'price' => 100,
        'duration' => 10,
    ]);

    $response = $this->delete(route('courses.destroy', $course));

    $response->assertRedirect(route('courses.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseMissing('courses', [
        'id' => $course->id,
    ]);
});

test('students index displays students list, search, and course filter', function () {
    $course = Course::create([
        'title' => 'كورس لارافيل',
        'price' => 300,
        'duration' => 20,
    ]);

    $student = Student::create([
        'name' => 'طالب تجريبي',
        'email' => 'student@test.com',
        'phone' => '0555555555',
        'course_id' => $course->id,
    ]);

    $response = $this->get(route('students.index'));

    $response->assertStatus(200);
    $response->assertSee('الطلاب المسجلين');
    $response->assertSee(route('students.create'));
    $response->assertSee($student->name);
    $response->assertSee($student->email);
    $response->assertSee($course->title);
    $response->assertSee('name="search"', false);
    $response->assertSee('name="course_id"', false);
    $response->assertSee(route('students.edit', $student));
    $response->assertSee(route('students.destroy', $student));
});

test('students index search filters students by name', function () {
    $course = Course::create([
        'title' => 'كورس فلاتر',
        'price' => 350,
        'duration' => 30,
    ]);

    $student = Student::create([
        'name' => 'سامي خالد',
        'email' => 'sami@test.com',
        'course_id' => $course->id,
    ]);

    $otherStudent = Student::create([
        'name' => 'ياسر فهد',
        'email' => 'yasser@test.com',
        'course_id' => $course->id,
    ]);

    $response = $this->get(route('students.index', ['search' => 'سامي']));

    $response->assertStatus(200);
    $response->assertSee('سامي خالد');
    $response->assertDontSee('ياسر فهد');
});

test('students create page renders form with courses dropdown', function () {
    $course = Course::create([
        'title' => 'كورس أمن معلومات',
        'price' => 500,
        'duration' => 40,
    ]);

    $response = $this->get(route('students.create'));

    $response->assertStatus(200);
    $response->assertSee('تسجيل طالب جديد');
    $response->assertSee('name="name"', false);
    $response->assertSee('name="email"', false);
    $response->assertSee('name="phone"', false);
    $response->assertSee('name="course_id"', false);
    $response->assertSee($course->title);
    $response->assertSee(route('students.store'));
});

test('students store validates and saves a new student', function () {
    $course = Course::create([
        'title' => 'كورس ذكاء اصطناعي',
        'price' => 800,
        'duration' => 60,
    ]);

    $response = $this->post(route('students.store'), [
        'name' => 'طالب اختبار جديد',
        'email' => 'test.student@example.com',
        'phone' => '+966500000000',
        'course_id' => $course->id,
    ]);

    $response->assertRedirect(route('students.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('students', [
        'name' => 'طالب اختبار جديد',
        'email' => 'test.student@example.com',
        'course_id' => $course->id,
    ]);
});

test('students edit page displays student info and selects current course', function () {
    $course = Course::create([
        'title' => 'كورس تصميم جرافيك',
        'price' => 250,
        'duration' => 15,
    ]);

    $student = Student::create([
        'name' => 'هند المحمد',
        'email' => 'hind@example.com',
        'course_id' => $course->id,
    ]);

    $response = $this->get(route('students.edit', $student));

    $response->assertStatus(200);
    $response->assertSee('تعديل بيانات الطالب');
    $response->assertSee($student->name);
    $response->assertSee($student->email);
    $response->assertSee(route('students.update', $student));
    $response->assertSee('name="_method" value="PUT"', false);
});

test('students update modifies student successfully', function () {
    $course = Course::create([
        'title' => 'كورس تسويق رقمي',
        'price' => 300,
        'duration' => 20,
    ]);

    $student = Student::create([
        'name' => 'ماجد ناصر',
        'email' => 'majed@example.com',
        'course_id' => $course->id,
    ]);

    $response = $this->put(route('students.update', $student), [
        'name' => 'ماجد ناصر السعد',
        'email' => 'majed.saad@example.com',
        'phone' => '+966511111111',
        'course_id' => $course->id,
    ]);

    $response->assertRedirect(route('students.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'ماجد ناصر السعد',
        'email' => 'majed.saad@example.com',
    ]);
});

test('students destroy removes student', function () {
    $course = Course::create([
        'title' => 'كورس شبكات',
        'price' => 450,
        'duration' => 35,
    ]);

    $student = Student::create([
        'name' => 'طالب للحذف',
        'email' => 'delete.me@example.com',
        'course_id' => $course->id,
    ]);

    $response = $this->delete(route('students.destroy', $student));

    $response->assertRedirect(route('students.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseMissing('students', [
        'id' => $student->id,
    ]);
});

test('courses destroy fails when course has enrolled students', function () {
    $course = Course::create([
        'title' => 'كورس به طلاب',
        'price' => 300,
        'duration' => 20,
    ]);

    Student::create([
        'name' => 'طالب مسجل',
        'email' => 'enrolled@example.com',
        'course_id' => $course->id,
    ]);

    $response = $this->delete(route('courses.destroy', $course));

    $response->assertRedirect(route('courses.index'));
    $response->assertSessionHas('error');

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
    ]);
});

test('students store rejects duplicate email', function () {
    $course = Course::create([
        'title' => 'كورس قواعد بيانات',
        'price' => 400,
        'duration' => 25,
    ]);

    Student::create([
        'name' => 'طالب أول',
        'email' => 'duplicate@example.com',
        'course_id' => $course->id,
    ]);

    $response = $this->post(route('students.store'), [
        'name' => 'طالب ثاني',
        'email' => 'duplicate@example.com',
        'course_id' => $course->id,
    ]);

    $response->assertSessionHasErrors('email');
});

test('students update ignores current student email uniqueness and rejects other duplicate email', function () {
    $course = Course::create([
        'title' => 'كورس برمجة',
        'price' => 500,
        'duration' => 30,
    ]);

    $studentA = Student::create([
        'name' => 'أحمد',
        'email' => 'ahmed@example.com',
        'course_id' => $course->id,
    ]);

    $studentB = Student::create([
        'name' => 'سارة',
        'email' => 'sara@example.com',
        'course_id' => $course->id,
    ]);

    $keepOwnEmailResponse = $this->put(route('students.update', $studentA), [
        'name' => 'أحمد المعدل',
        'email' => 'ahmed@example.com',
        'course_id' => $course->id,
    ]);

    $keepOwnEmailResponse->assertRedirect(route('students.index'));
    $keepOwnEmailResponse->assertSessionHas('success');

    $duplicateOtherEmailResponse = $this->put(route('students.update', $studentA), [
        'name' => 'أحمد المعدل',
        'email' => 'sara@example.com',
        'course_id' => $course->id,
    ]);

    $duplicateOtherEmailResponse->assertSessionHasErrors('email');
});

test('students index search filters students by email or phone while keeping course filter', function () {
    $courseA = Course::factory()->create(['title' => 'كورس أ']);
    $courseB = Course::factory()->create(['title' => 'كورس ب']);

    $studentA = Student::factory()->create([
        'name' => 'خالد علي',
        'email' => 'khaled.unique@example.com',
        'phone' => '01099887766',
        'course_id' => $courseA->id,
    ]);

    $studentB = Student::factory()->create([
        'name' => 'محمود حسن',
        'email' => 'mahmoud@example.com',
        'phone' => '01122334455',
        'course_id' => $courseB->id,
    ]);

    $emailSearch = $this->get(route('students.index', ['search' => 'khaled.unique']));
    $emailSearch->assertStatus(200);
    $emailSearch->assertSee($studentA->name);
    $emailSearch->assertDontSee($studentB->name);

    $phoneSearch = $this->get(route('students.index', ['search' => '01122334455', 'course_id' => $courseB->id]));
    $phoneSearch->assertStatus(200);
    $phoneSearch->assertSee($studentB->name);
    $phoneSearch->assertDontSee($studentA->name);
});

test('courses index supports sorting by price and students count', function () {
    $cheapCourse = Course::factory()->create(['title' => 'كورس اقتصادي', 'price' => 100]);
    $expensiveCourse = Course::factory()->create(['title' => 'كورس متقدم', 'price' => 2000]);

    Student::factory()->count(3)->create(['course_id' => $cheapCourse->id]);
    Student::factory()->count(1)->create(['course_id' => $expensiveCourse->id]);

    $priceAsc = $this->get(route('courses.index', ['sort' => 'price_asc']));
    $priceAsc->assertStatus(200);
    $priceAsc->assertSeeInOrder(['كورس اقتصادي', 'كورس متقدم']);

    $priceDesc = $this->get(route('courses.index', ['sort' => 'price_desc']));
    $priceDesc->assertStatus(200);
    $priceDesc->assertSeeInOrder(['كورس متقدم', 'كورس اقتصادي']);

    $studentsDesc = $this->get(route('courses.index', ['sort' => 'students_desc']));
    $studentsDesc->assertStatus(200);
    $studentsDesc->assertSeeInOrder(['كورس اقتصادي', 'كورس متقدم']);
});

test('courses show displays course details and enrolled students', function () {
    $course = Course::factory()->create([
        'title' => 'كورس الهندسة العكسية',
        'description' => 'وصف تفصيلي للكورس',
        'price' => 1500,
        'duration' => 40,
    ]);

    $student = Student::factory()->create([
        'name' => 'نور الدين',
        'email' => 'nour@example.com',
        'course_id' => $course->id,
    ]);

    $response = $this->get(route('courses.show', $course));

    $response->assertStatus(200);
    $response->assertSee('تفاصيل الكورس التدريبي');
    $response->assertSee($course->title);
    $response->assertSee($course->description);
    $response->assertSee($student->name);
    $response->assertSee($student->email);
});

test('students show displays student details and enrolled course', function () {
    $course = Course::factory()->create([
        'title' => 'كورس تطوير الواجهات',
        'price' => 1200,
        'duration' => 30,
    ]);

    $student = Student::factory()->create([
        'name' => 'ليلى عادل',
        'email' => 'laila@example.com',
        'phone' => '01234567890',
        'course_id' => $course->id,
    ]);

    $response = $this->get(route('students.show', $student));

    $response->assertStatus(200);
    $response->assertSee('تفاصيل الطالب');
    $response->assertSee($student->name);
    $response->assertSee($student->email);
    $response->assertSee($student->phone);
    $response->assertSee($course->title);
    $response->assertSee(route('courses.show', $course));
});

test('database seeder populates realistic courses and students using factories', function () {
    $this->seed();

    expect(Course::count())->toBe(6);
    expect(Student::count())->toBe(25);
});
