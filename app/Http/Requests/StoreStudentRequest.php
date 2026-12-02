<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $this->uniqueEmailRule()],
            'phone' => ['nullable', 'string', 'max:50'],
            'course_id' => ['required', 'exists:courses,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'يرجى إدخال اسم الطالب بالكامل.',
            'name.max' => 'اسم الطالب يجب ألا يتجاوز 255 حرفاً.',
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صالح.',
            'email.unique' => 'البريد الإلكتروني مسجل لطالب آخر بالفعل.',
            'course_id.required' => 'يرجى اختيار الكورس المراد التسجيل به.',
            'course_id.exists' => 'الكورس المحدد غير موجود.',
        ];
    }

    protected function uniqueEmailRule(): Unique
    {
        return Rule::unique('students', 'email');
    }
}
