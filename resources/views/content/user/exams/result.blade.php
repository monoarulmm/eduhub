@extends('layouts.user')
@section('title', 'Exam Result')
<base href="/public">

@section('content')
@include('content.user.section.header')
@if(session('success'))
    <div class="alert alert-success text-center">
        {{ session('success') }}
    </div>
@endif

<div class="alert alert-info text-center">
    <strong>Exam ID:</strong> #{{ $attempt->id }}
</div>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4>Result: {{ $attempt->exam->title }}</h4>
            <small>Guest: {{ $attempt->guest_name }} | Email: {{ $attempt->guest_email }}</small>
        </div>
        <div class="card-body">
            <p><strong>Total Marks Obtained:</strong> {{ $totalMarks }}</p>

            <h5>Answers:</h5>
            @foreach($attempt->answers as $answer)
            <div class="mb-3 border p-2 rounded">
                <p><strong>Q:</strong> {{ $answer->question->question }}</p>
                <p><strong>Your Answer:</strong> {{ $answer->answer }}</p>
                @if($answer->question->type === 'mcq')
                <p><strong>Marks:</strong> {{ $answer->marks_awarded }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
