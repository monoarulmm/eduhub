@extends('layouts.user')
<base href="/public">

@section('content')

<div class="container py-5">
    <h3 class="text-center fw-bold text-primary mb-4">🎫 Access Your Exam</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('exam.access') }}" method="POST" class="mx-auto" style="max-width: 400px;">
        @csrf
        <input type="text" name="name" class="form-control mb-3" placeholder="Enter Your Name" required>
        <input type="text" name="admit_code" class="form-control mb-3" placeholder="Enter Admit Code" required>
        <button class="btn btn-primary w-100">🚀 Access Exam</button>
    </form>
</div>
@endsection
