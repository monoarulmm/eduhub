@extends('layouts.admin')
@section('title', 'Add User')

@section('content')
<div class="max-w-4xl mx-auto py-6 px-4">

    {{-- Success Alert --}}
    @if (session('success'))
        <div id="success-alert" class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow flex justify-between items-center">
            <div>
                <strong class="font-semibold">Success!</strong> {{ session('success') }}
            </div>
            <button type="button" class="text-green-700 font-bold text-lg" onclick="document.getElementById('success-alert').remove()">×</button>
        </div>

        <script>
            setTimeout(() => {
                const alert = document.getElementById('success-alert');
                if (alert) alert.remove();
            }, 3000);
        </script>
    @endif

    {{-- Add User Form --}}
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-bold mb-6">Add New User</h2>
        <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">Name</label>
                <input type="text" name="name" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Role</label>
                <select name="role" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                    <option value="student">Student</option>
                    <option value="teacher">Teacher</option>
                </select>
            </div>

            <div id="student_field">
                <label class="block text-sm font-medium mb-1">Student ID</label>
                <input type="text" name="student_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div id="teacher_field" class="hidden">
                <label class="block text-sm font-medium mb-1">Teacher ID</label>
                <input type="text" name="teacher_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition-colors shadow">Save User</button>
        </form>
    </div>

    {{-- Not Yet Registered Users Table --}}
    <div class="bg-white rounded-lg shadow-md p-6 overflow-x-auto">
        <h2 class="text-xl font-bold mb-4">Users Not Yet Registered / Logged In</h2>
        <table class="min-w-full table-auto border-collapse text-sm sm:text-base">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-3 py-2 border text-left">#</th>
                    <th class="px-3 py-2 border text-left">Profile</th>
                    <th class="px-3 py-2 border text-left">Name</th>
                    <th class="px-3 py-2 border text-left">Phone</th>
                    <th class="px-3 py-2 border text-left">Email</th>
                    <th class="px-3 py-2 border text-left">Role</th>
                    <th class="px-3 py-2 border text-left">ID</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($notLoggedInStudents as $student)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 border">{{ $loop->iteration }}</td>
                        <td class="px-3 py-2 border">
                                <img src="{{ $student->image ?? '/images/default-avatar.png' }}"
                                    class="w-8 h-8 sm:w-10 sm:h-10 rounded-full object-cover">                        </td>
                        <td class="px-3 py-2 border">{{ $student->name ?? 'N/A' }}</td>
                        <td class="px-3 py-2 border">{{ $student->phone ?? 'N/A' }}</td>
                        <td class="px-3 py-2 border">{{ $student->email ?? 'N/A' }}</td>
                        <td class="px-3 py-2 border">Student</td>
                        <td class="px-3 py-2 border">{{ $student->stu_id ?? 'N/A' }}</td>
                    </tr>
                @endforeach

                @foreach ($notLoggedInStaff as $staff)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 border">{{ $loop->iteration + count($notLoggedInStudents) }}</td>
                        <td class="px-3 py-2 border">
                            <img src="{{ $staff->profile_photo_url ?? '/images/default-avatar.png' }}" class="w-10 h-10 rounded-full object-cover">
                        </td>
                        <td class="px-3 py-2 border">{{ $staff->name ?? 'N/A' }}</td>
                        <td class="px-3 py-2 border">{{ $staff->email ?? 'N/A' }}</td>
                        <td class="px-3 py-2 border">Teacher</td>
                        <td class="px-3 py-2 border">{{ $staff->th_id ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

<script>
    const roleSelect = document.querySelector('select[name="role"]');
    const studentField = document.getElementById('student_field');
    const teacherField = document.getElementById('teacher_field');

    roleSelect.addEventListener('change', function () {
        if (this.value === 'teacher') {
            studentField.classList.add('hidden');
            teacherField.classList.remove('hidden');
        } else {
            teacherField.classList.add('hidden');
            studentField.classList.remove('hidden');
        }
    });
</script>
@endsection
