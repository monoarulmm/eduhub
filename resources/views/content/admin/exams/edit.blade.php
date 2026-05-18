@extends('layouts.user')

<base href="/public">
@section('page-title','Edit Exam')

@section('content')
<div class="container py-4">

    <div class="card shadow-sm rounded-lg p-4">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-primary mb-0">✏️ Edit Exam: {{ $exam->title }}</h3>
            <a href="{{ route('exams.index') }}" class="btn btn-outline-secondary">⬅️ Back to Exams</a>
        </div>

        {{-- Success / Error Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Validation Errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Edit Form --}}
        <form action="{{ route('exams.update', $exam->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-bold">Title</label>
                <input type="text" name="title" value="{{ old('title',$exam->title) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Exam Instructions</label>
                <textarea name="instructions" class="form-control" rows="3">{{ old('instructions',$exam->instructions) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Online?</label>
                <select name="online" class="form-select">
                    <option value="1" {{ old('online',$exam->online) ? 'selected' : '' }}>Yes</option>
                    <option value="0" {{ old('online',$exam->online) === 0 ? 'selected' : '' }}>No</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Course</label>
                <select name="course_id" class="form-select" required>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ $exam->course_id == $course->id ? 'selected':'' }}>{{ $course->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Batch</label>
                <select name="batch_id" class="form-select" required>
                    @foreach($batches as $batch)
                        <option value="{{ $batch->id }}" {{ $exam->batch_id == $batch->id ? 'selected':'' }}>{{ $batch->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Type</label>
                <select name="type" class="form-select" required>
                    <option value="weekly" {{ $exam->type=='weekly'?'selected':'' }}>Weekly</option>
                    <option value="monthly" {{ $exam->type=='monthly'?'selected':'' }}>Monthly</option>
                    <option value="special" {{ $exam->type=='special'?'selected':'' }}>Special</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Total Marks</label>
                <input type="number" name="total_marks" value="{{ old('total_marks',$exam->total_marks) }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Date</label>
                <input type="date" name="date" value="{{ old('date',$exam->date ? $exam->date->format('Y-m-d') : '') }}" class="form-control" required>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save2 me-1"></i> Update Exam
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
