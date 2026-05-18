@extends('layouts.user')
<base href="/public">



@section('page-title', 'Manage Exams')

@section('content')
<div class="container py-4">

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            {{-- ✅ Header --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-primary mb-0">
                    <i class="bi bi-file-earmark-text me-2"></i>Exams List
                </h4>
                <div>
                    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm me-2">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                    <a href="{{ route('exams.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle"></i> Create Exam
                    </a>
                </div>
            </div>

            {{-- ✅ Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- ✅ Table --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle table-bordered mb-0 shadow-sm">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Course</th>
                            <th>Batch</th>
                            <th>Type</th>
                            <th>Total Marks</th>
                            <th>Date</th>
                            <th style="width: 200px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($exams as $exam)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $exam->title }}</td>
                            <td>{{ $exam->course->name ?? '-' }}</td>
                            <td>{{ $exam->batch->name ?? '-' }}</td>
                            <td>{{ ucfirst($exam->type) }}</td>
                            <td class="text-center">{{ $exam->total_marks }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($exam->date)->format('d M Y') }}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('exams.attempts', $exam->id) }}" class="btn btn-sm btn-info text-white">
                                        <i class="bi bi-list-check"></i>
                                    </a>
                                    <a href="{{ route('exams.show', $exam->id) }}" class="btn btn-sm btn-success">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('exams.edit', $exam->id) }}" class="btn btn-sm btn-warning text-white">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('exams.destroy', $exam->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="bi bi-exclamation-circle me-2"></i>No exams found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ✅ Pagination --}}
            <div class="mt-3">
                {{ $exams->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>
@endsection
