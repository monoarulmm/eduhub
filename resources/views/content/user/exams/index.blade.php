@extends('layouts.user')
@section('title', 'Available Exams')
<base href="/public">

@section('content')
    @include('content.user.section.header')

<div class="container mt-7 pt-5">
    <h3 class="mb-4">📝 Available Exams</h3>

    <div class="row">
        @forelse($exams as $exam)
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5>{{ $exam->title }}</h5>
                </div>
                <div class="card-body">
                    <p><strong>Course:</strong> {{ $exam->course->name ?? '-' }}</p>
                    {{-- <p><strong>Batch:</strong> {{ $exam->batch->name ?? '-' }}</p> --}}
                    <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($exam->exam_date)->format('d M Y') }}</p>
                    <p><strong>Total Marks:</strong> {{ $exam->total_marks }}</p>
                    @if(auth()->check())
                        <a href="{{ route('student.exam.take', $exam->id) }}" class="btn btn-success">
                            ▶️ Start Exam
                        </a>
                    @else
                        <a href="{{ route('guest.exam.take', $exam->id) }}" class="btn btn-success">
                            ▶️ Start Exam (Guest)
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
            <p class="text-muted">No exams available at the moment 😅</p>
        @endforelse
    </div>
</div>
@endsection
