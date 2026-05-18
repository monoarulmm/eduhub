@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="space-y-6 px-2 sm:px-6">

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded-xl shadow hover:shadow-lg transition-all duration-300">
                <h2 class="font-bold text-sm sm:text-base mb-1">Total Students</h2>
                <p class="text-gray-700 text-lg sm:text-2xl font-semibold">{{ $totalstudent }}</p>
            </div>

            <div class="bg-white p-4 rounded-xl shadow hover:shadow-lg transition-all duration-300">
                <h2 class="font-bold text-sm sm:text-base mb-1">Teachers & Staff</h2>
                <p class="text-gray-700 text-lg sm:text-2xl font-semibold">{{ $totalstaff }}</p>
            </div>
        </div>

        {{-- Success Alert --}}
        @if (session('success'))
            <div id="success-alert"
                class="flex justify-between items-center bg-green-100 border border-green-400 text-green-700 rounded-lg shadow p-3 text-xs sm:text-sm">
                <div>
                    <strong class="font-semibold">Success!</strong> {{ session('success') }}
                </div>
                <button type="button" class="font-bold text-lg"
                    onclick="document.getElementById('success-alert').remove()">×</button>
            </div>
            <script>
                setTimeout(() => {
                    const alert = document.getElementById('success-alert');
                    if (alert) alert.remove();
                }, 3000);
            </script>
        @endif

        <!-- Students Table -->
        <div class="bg-white rounded-xl shadow p-3 sm:p-6 overflow-x-auto">
            <h3 class="text-sm sm:text-lg font-semibold mb-2">All Students</h3>
            <input type="text" id="studentSearch" placeholder="Search students..."
                class="w-full border rounded-md px-2 py-1 text-xs sm:text-sm mb-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <div class="overflow-x-auto">
                <table id="studentTable" class="min-w-full text-xs sm:text-sm border border-gray-200">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-2 py-1 border text-left">#</th>
                            <th class="px-2 py-1 border text-left">Profile</th>
                            <th class="px-2 py-1 border text-left">Name</th>
                            <th class="px-2 py-1 border text-left">Email</th>
                            <th class="px-2 py-1 border text-left">Student ID</th>
                            <th class="px-2 py-1 border text-left">Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            @php
                                // স্টুডেন্টের ইমেজ রিলেশন থেকে খোঁজা হচ্ছে
                                $studentProfile = $student->studentAdmit; // আপনার মডেলে রিলেশনের নাম studentAdmit হলে

                                $studentPhoto =
                                    $studentProfile && $studentProfile->image
                                        ? asset('storage/' . $studentProfile->image)
                                        : asset('images/profile.jpg');

                                $studentName = $studentProfile?->name ?? ($student->name ?? 'N/A');
                                $studentID = $studentProfile?->stu_id ?? ($student->student_id ?? 'N/A');
                            @endphp

                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-2 py-1 border text-center">{{ $loop->iteration }}</td>
                                <td class="px-2 py-1 border text-center">
                                    <img src="{{ $studentPhoto }}"
                                        class="w-8 h-8 sm:w-10 sm:h-10 rounded-full object-cover mx-auto border shadow-sm">
                                </td>
                                <td class="px-2 py-1 border break-words">{{ $studentName }}</td>
                                <td class="px-2 py-1 border break-words">{{ $student->email ?? 'N/A' }}</td>
                                <td class="px-2 py-1 border text-center font-medium">{{ $studentID }}</td>
                                <td class="px-2 py-1 border text-center">
                                    <span class="px-2 py-0.5 bg-red-100 text-red-700 text-xs sm:text-sm rounded-full">
                                        {{ ucfirst($student->role) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Teachers Table -->
        <div class="bg-white rounded-xl shadow p-3 sm:p-6 overflow-x-auto">
            <h3 class="text-sm sm:text-lg font-semibold mb-2">Teachers & Staff</h3>
            <input type="text" id="staffSearch" placeholder="Search staff..."
                class="w-full border rounded-md px-2 py-1 text-xs sm:text-sm mb-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <div class="overflow-x-auto">
                <table id="staffTable" class="min-w-full text-xs sm:text-sm border border-gray-200">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-2 py-1 border text-left">#</th>
                            <th class="px-2 py-1 border text-left">Profile</th>
                            <th class="px-2 py-1 border text-left">Name</th>
                            <th class="px-2 py-1 border text-left">Email</th>
                            <th class="px-2 py-1 border text-left">Teacher ID</th>
                            <th class="px-2 py-1 border text-left">Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($staff as $teacher)
                            @php
                                $member = $teacher->member;
                                $photo =
                                    $member && $member->image
                                        ? asset('storage/' . $member->image)
                                        : $member?->profile_photo_url ?? asset('/images/default-avatar.png');
                                $name = $member?->name ?: $teacher->name ?: 'N/A';
                                $teacherId = $teacher->teacher_id ?? ($member?->th_id ?? 'N/A');
                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-2 py-1 border text-center">{{ $loop->iteration }}</td>
                                <td class="px-2 py-1 border text-center">
                                    <img src="{{ $photo }}"
                                        class="w-8 h-8 sm:w-10 sm:h-10 rounded-full object-cover mx-auto">
                                </td>
                                <td class="px-2 py-1 border break-words">{{ $name }}</td>
                                <td class="px-2 py-1 border break-words">{{ $teacher->email ?? 'N/A' }}</td>
                                <td class="px-2 py-1 border">{{ $teacherId }}</td>
                                <td class="px-2 py-1 border text-center">{{ ucfirst($teacher->role ?? 'N/A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-2 text-gray-500">No staff found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchTable = (inputId, tableId) => {
                const input = document.getElementById(inputId);
                const tbody = document.getElementById(tableId).getElementsByTagName('tbody')[0];
                input.addEventListener('keyup', function() {
                    const filter = this.value.toLowerCase();
                    Array.from(tbody.rows).forEach(row => {
                        row.style.display = Array.from(row.cells).some(cell =>
                            cell.textContent.toLowerCase().includes(filter)
                        ) ? '' : 'none';
                    });
                });
            };
            searchTable('studentSearch', 'studentTable');
            searchTable('staffSearch', 'staffTable');
        });
    </script>
@endsection
