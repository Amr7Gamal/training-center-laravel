<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'يرجى إدخال اسم الكورس.',
            'title.max' => 'اسم الكورس يجب ألا يتجاوز 255 حرفاً.',
            'price.required' => 'يرجى إدخال سعر الكورس.',
            'price.numeric' => 'يجب أن يكون السعر قيمة عددية.',
            'price.min' => 'يجب أن يكون السعر صفراً أو أكثر.',
            'duration.required' => 'يرجى إدخال المدة بالساعات.',
            'duration.integer' => 'يجب أن تكون المدة عدداً صحيحاً.',
            'duration.min' => 'يجب أن تكون المدة ساعة واحدة على الأقل.',
        ];
    }
}
