@extends('layouts.user')
<base href="/public">

@section('page-title','Exam Attempts')

@section('content')
<div class="container-fluid py-4">

    {{-- Back Button --}}
    <div class="mb-3">
        <a href="{{ route('exams.index') }}" class="btn btn-outline-secondary">
            ⬅️ Back to Exams
        </a>
    </div>

    {{-- Exam Info Card --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">📘 Exam Information</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-2"><strong>Title:</strong> {{ $exam->title }}</div>
                <div class="col-md-6 mb-2"><strong>Course:</strong> {{ $exam->course?->name ?? 'N/A' }}</div>
                <div class="col-md-6 mb-2"><strong>Batch:</strong> {{ $exam->batch?->name ?? 'N/A' }}</div>
                <div class="col-md-6 mb-2"><strong>Type:</strong> {{ ucfirst($exam->type) }}</div>
                <div class="col-md-6 mb-2"><strong>Date:</strong> {{ $exam->exam_date?->format('d M Y') ?? 'N/A' }}</div>
                <div class="col-md-6 mb-2"><strong>Total Marks:</strong> {{ $exam->total_marks }}</div>
                <div class="col-12">
                    <strong>Instructions:</strong>
                    <p>{{ $exam->instructions ?? 'No instructions provided.' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Attempts Table --}}
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">📝 Exam Attempts</h5>
        </div>
        <div class="card-body">
            @if($attempts->isEmpty())
                <p class="text-muted text-center py-3">No attempts recorded yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-warning">
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Score</th>
                                <th>Status</th>
                                <th>Attempted At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($attempts as $index => $attempt)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $attempt->student?->name ?? 'N/A' }}</td>
                                <td>{{ $attempt->score ?? '-' }}</td>
                                <td>
                                    @if($attempt->score >= ($exam->total_marks/2))
                                        <span class="badge bg-success">Passed</span>
                                    @else
                                        <span class="badge bg-danger">Failed</span>
                                    @endif
                                </td>
                                <td>{{ $attempt->created_at?->format('d M Y H:i') ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
