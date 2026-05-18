@extends('layouts.app')

@section('content')
    <style>
        /* ফুল ব্যাকগ্রাউন্ড ইমেজ */
        .register-bg {
            background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 0;
            /* মোবাইল স্ক্রিনের জন্য স্পেসিং */
        }

        /* গ্লাস কার্ড ডিজাইন */
        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .form-input {
            transition: all 0.3s ease;
        }

        .form-input:focus {
            transform: translateY(-2px);
        }
    </style>

    <div class="register-bg">
        <div class="max-w-lg w-full mx-4 register-card p-8 lg:p-10">

            {{-- Header Section --}}
            <div class="text-center mb-8">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Create Account</h2>
                <p class="text-gray-500 mt-2 font-medium">Join our educational community today</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Name --}}
                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="name"
                            class="form-input w-full border-gray-300 rounded-xl p-3 bg-gray-50 focus:ring-2 focus:ring-green-500 focus:border-transparent"
                            value="{{ old('name') }}" required placeholder="John Doe">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Role --}}
                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Register As</label>
                        <select name="role" id="role-select"
                            class="form-input w-full border-gray-300 rounded-xl p-3 bg-gray-50 focus:ring-2 focus:ring-green-500 cursor-pointer"
                            required>
                            <option value="">Select your role</option>
                            <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>🎓 Student</option>
                            <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>👨‍🏫 Teacher</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>🛡️ Admin</option>
                        </select>
                    </div>

                    {{-- Student ID (Dynamic) --}}
                    <div id="student-field" class="col-span-1 md:col-span-2 hidden">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Student ID</label>
                        <input type="text" name="student_id"
                            class="form-input w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-green-500"
                            value="{{ old('student_id') }}" placeholder="e.g. STU-2024">
                    </div>

                    {{-- Teacher ID (Dynamic) --}}
                    <div id="teacher-field" class="col-span-1 md:col-span-2 hidden">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Teacher ID</label>
                        <input type="text" name="teacher_id"
                            class="form-input w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-green-500"
                            value="{{ old('teacher_id') }}" placeholder="e.g. TEA-990">
                    </div>

                    {{-- Email --}}
                    <div class="col-span-1 md:col-span-2">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email"
                            class="form-input w-full border-gray-300 rounded-xl p-3 bg-gray-50 focus:ring-2 focus:ring-green-500"
                            value="{{ old('email') }}" required placeholder="example@mail.com">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="col-span-1">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Password</label>
                        <input type="password" name="password"
                            class="form-input w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-green-500"
                            required placeholder="••••••••">
                    </div>

                    {{-- Confirm Password --}}
                    <div class="col-span-1">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Confirm</label>
                        <input type="password" name="password_confirmation"
                            class="form-input w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-green-500"
                            required placeholder="••••••••">
                    </div>
                </div>

                {{-- Submit --}}
                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3.5 rounded-xl shadow-lg transition-all transform active:scale-95 flex justify-center items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                            </path>
                        </svg>
                        Create Free Account
                    </button>
                </div>
            </form>

            <div class="text-center mt-6">
                <p class="text-gray-600">Already a member?
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-bold transition-colors">Login
                        Here</a>
                </p>
            </div>
        </div>
    </div>

    {{-- Script updated for better field management --}}
    <script>
        const roleSelect = document.getElementById('role-select');
        const studentField = document.getElementById('student-field');
        const teacherField = document.getElementById('teacher-field');

        function toggleFields() {
            const role = roleSelect.value;

            // Hide all first
            studentField.classList.add('hidden');
            teacherField.classList.add('hidden');

            // Show specific
            if (role === 'student') {
                studentField.classList.remove('hidden');
            } else if (role === 'teacher') {
                teacherField.classList.remove('hidden');
            }
        }

        roleSelect.addEventListener('change', toggleFields);
        window.addEventListener('load', toggleFields);
    </script>
@endsection
