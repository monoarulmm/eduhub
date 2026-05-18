<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\StudentId;
use App\Models\TeacherId;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a new user.
     */
    public function create(array $input): User
    {
        // Validation
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],

            'role' => ['required', Rule::in(['admin','student','teacher'])],

            // Student ID validation only if role = student
            'student_id' => [
                Rule::requiredIf(fn() => $input['role'] === 'student'),
                'nullable',
                Rule::exists('student_ids','student_id')->where(fn ($q) => $q->where('used', false)),
            ],

            // Teacher ID validation only if role = teacher
            'teacher_id' => [
                Rule::requiredIf(fn() => $input['role'] === 'teacher'),
                'nullable',
                Rule::exists('teacher_ids','teacher_id')->where(fn ($q) => $q->where('used', false)),
            ],

            'email' => ['required','email','max:255','unique:users,email'],
            'password' => $this->passwordRules(),

        ])->validate();

        // Create the user
        $user = User::create([
            'name'       => $input['name'],
            'role'       => $input['role'],
            'student_id' => $input['role'] === 'student' ? $input['student_id'] : null,
            'teacher_id' => $input['role'] === 'teacher' ? $input['teacher_id'] : null,
            'email'      => $input['email'],
            'password'   => Hash::make($input['password']),
        ]);

        // Mark the ID as used if student or teacher
        if ($user->role === 'student') {
            StudentId::where('student_id', $input['student_id'])->update(['used' => true]);
        } elseif ($user->role === 'teacher') {
            TeacherId::where('teacher_id', $input['teacher_id'])->update(['used' => true]);
        }

        return $user;
    }
}
