@extends('layouts.admin')
@section('title','Publish Exam Result')
@section('content')

<div class="p-4 bg-white rounded shadow">
    @if(session('success'))
        <div class="bg-green-100 p-2 rounded mb-3">{{ session('success') }}</div>
    @endif

    <form action="{{ route('exam_results.store') }}" method="POST">
        @csrf
        <div class="mb-2">
            <label>Exam</label>
            <select name="exam_id" class="form-select" required>
                <option value="">--Select Exam--</option>
                @foreach($exams as $exam)
                    <option value="{{ $exam->id }}">{{ $exam->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-2">
            <label>Student</label>
            <select name="student_id" class="form-select" required>
                <option value="">--Select Student--</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-2">
            <label>Marks</label>
            <input type="number" name="marks" class="form-control" required>
        </div>
        <div class="mb-2">
            <label>Grade</label>
            <input type="text" name="grade" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary mt-2">Publish Result</button>
    </form>
</div>

@endsection
