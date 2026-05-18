@extends('layouts.user')
@section('content')
<div class="container py-5">
    <h3 class="text-center text-success fw-bold mb-4">Welcome, {{ $guest->name }}</h3>
    <p class="text-center">Admit Code: <strong>{{ $guest->admit_code }}</strong></p>

    <div class="card shadow-lg border-0 p-4 mx-auto" style="max-width: 600px;">
        <h5 class="fw-bold mb-3">Your Available Exams:</h5>
        <ul class="list-group mb-4">
            @foreach($exams as $exam)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $exam->title }}
                    <a href="{{ route('guest.exam.take', $exam->id) }}" class="btn btn-sm btn-success">Start Exam</a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
