<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class UpdateStudentRequest extends StoreStudentRequest
{
    protected function uniqueEmailRule(): Unique
    {
        return Rule::unique('students', 'email')->ignore($this->route('student'));
    }
}
