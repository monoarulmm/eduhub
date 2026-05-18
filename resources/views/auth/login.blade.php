@extends('layouts.app')

@section('content')
    <style>
        /* ফুল ব্যাকগ্রাউন্ড ইমেজ সেটআপ */
        .login-bg {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
                url('https://images.unsplash.com/photo-1541339907198-e08759dfc3f0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            /* ইমেজটি ফিক্সড থাকবে */
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* গ্লাস ইফেক্ট কার্ড */
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .animate-in {
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <div class="login-bg">
        <div class="max-w-md w-full mx-4 login-card p-8 animate-in">

            {{-- Brand Logo/Icon --}}
            <div class="text-center mb-6">
                <div
                    class="inline-flex items-center justify-center w-20 h-20 bg-blue-600 rounded-2xl shadow-lg mb-4 transform rotate-3">
                    <svg class="w-10 h-10 text-white -rotate-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                </div>
                <h2 class="text-3xl font-extrabold text-gray-900">EduPortal Login</h2>
                <p class="text-gray-500 font-medium">Empowering your learning journey</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-50 border-l-4 border-red-500 text-red-700 rounded text-sm">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                {{-- Role Selection --}}
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Access Type</label>
                    <select name="role" id="role-select"
                        class="w-full border-gray-300 rounded-xl p-3 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        required>
                        <option value="">Select your role</option>
                        <option value="student">🎓 Student Account</option>
                        <option value="teacher">👨‍🏫 Teacher Faculty</option>
                        <option value="admin">🛡️ System Administrator</option>
                    </select>
                </div>

                {{-- Dynamic Fields --}}
                <div id="student-field" class="hidden space-y-1">
                    <label class="block text-sm font-bold text-gray-700">Student ID</label>
                    <input type="text" name="student_id" id="student_id"
                        class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. 2024-001">
                </div>

                <div id="teacher-field" class="hidden space-y-1">
                    <label class="block text-sm font-bold text-gray-700">Teacher ID</label>
                    <input type="text" name="teacher_id" id="teacher_id"
                        class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g. T-556">
                </div>

                <div id="email-field" class="hidden space-y-1">
                    <label class="block text-sm font-bold text-gray-700">Admin Email</label>
                    <input type="email" name="email" id="email"
                        class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500"
                        placeholder="admin@domain.com">
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-1">Security Password</label>
                    <input type="password" name="password"
                        class="w-full border-gray-300 rounded-xl p-3 focus:ring-2 focus:ring-blue-500"
                        placeholder="••••••••" required>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center text-sm text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-blue-600 mr-2">
                        Stay logged in
                    </label>
                    <a href="{{ route('password.request') }}"
                        class="text-sm text-blue-600 hover:text-blue-800 font-semibold">Lost Password?</a>
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-xl shadow-lg transition-all active:scale-95 flex justify-center items-center gap-2">
                    <span>Sign In Now</span>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6">
                        </path>
                    </svg>
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <p class="text-gray-400 text-xs font-semibold tracking-widest uppercase">
                    © {{ date('Y') }} Education Management System
                </p>
            </div>
        </div>
    </div>

    <script>
        const roleSelect = document.getElementById('role-select');
        const fields = {
            student: document.getElementById('student-field'),
            teacher: document.getElementById('teacher-field'),
            admin: document.getElementById('email-field')
        };

        const inputs = {
            student: document.getElementById('student_id'),
            teacher: document.getElementById('teacher_id'),
            admin: document.getElementById('email')
        };

        roleSelect.addEventListener('change', function() {
            Object.values(fields).forEach(f => f.classList.add('hidden'));
            Object.values(inputs).forEach(i => i.required = false);

            if (this.value && fields[this.value]) {
                fields[this.value].classList.remove('hidden');
                inputs[this.value].required = true;
            }
        });
    </script>
@endsection
