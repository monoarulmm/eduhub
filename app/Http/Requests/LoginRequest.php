<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules(): array
    {
        return [
            'role' => 'required|in:admin,student,teacher',
            'password' => 'required|string',
            'student_id' => 'required_if:role,student',
            'teacher_id' => 'required_if:role,teacher',
        ];
    }

}
