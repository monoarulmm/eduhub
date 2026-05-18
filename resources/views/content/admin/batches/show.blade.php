@extends('layouts.admin')

@section('title', 'Batches')
@section('page-title', 'Manage Batches')

@section('content')
<div class="container mx-auto p-6">

    <h2 class="text-2xl font-bold mb-4">Batch Details</h2>
    <p><strong>Batch Name:</strong> {{ $batch->name }}</p>
    <p><strong>Max Students:</strong> {{ $batch->max_students }}</p>
    <p><strong>Currently Enrolled:</strong> {{ $enrolledStudents->count() }}</p>

    @if(session('success'))
        <div class="text-green-600 my-2">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="text-red-600 my-2">{{ session('error') }}</div>
    @endif
    @if(session('info'))
        <div class="text-blue-600 my-2">{{ session('info') }}</div>
    @endif

    <hr class="my-4">

    <h3 class="text-xl font-semibold mb-2">Enroll Student</h3>
    <form action="{{ route('admin.batch.enroll', $batch->id) }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block font-medium mb-1">Select Student:</label>
            <select name="student_id" required class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->stu_id }})</option>
                @endforeach
            </select>
        </div>

        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition duration-200">
            Enroll Student
        </button>
    </form>

    <hr class="my-6">

    <h3 class="text-xl font-semibold mb-2">Enrolled Students</h3>
    <div class="overflow-x-auto">
        <table class="table-auto border-collapse border w-full text-left">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border px-4 py-2">Name</th>
                    <th class="border px-4 py-2">Student ID</th>
                </tr>
            </thead>
            <tbody>
                @foreach($enrolledStudents as $student)
                    <tr>
                        <td class="border px-4 py-2">{{ $student->name }}</td>
                        <td class="border px-4 py-2">{{ $student->stu_id }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
