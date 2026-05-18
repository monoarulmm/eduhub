@extends('layouts.user')

@section('title', 'Exams')
@section('page-title', 'Manage Exams')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">

        {{-- ✅ Back & Create Exam Buttons --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Back
            </a>

            <a href="{{ route('exams.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i> Create Exam
            </a>
        </div>

        {{-- ✅ Success Message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ✅ Table --}}
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Course</th>
                        <th>Batch</th>
                        <th>Type</th>
                        <th>Total Marks</th>
                        <th>Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $exam)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $exam->title }}</td>
                        <td>{{ $exam->course->name ?? '-' }}</td>
                        <td>{{ $exam->batch->name ?? '-' }}</td>
                        <td>{{ ucfirst($exam->type) }}</td>
                        <td class="text-center">{{ $exam->total_marks }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($exam->date)->format('d M Y') }}</td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('exams.attempts', $exam->id) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-list-check"></i> Attempts
                                </a>
                                <a href="{{ route('exams.show', $exam->id) }}" class="btn btn-sm btn-success">
                                    <i class="bi bi-eye"></i> Details
                                </a>
                                <a href="{{ route('exams.edit', $exam->id) }}" class="btn btn-sm btn-warning text-white">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('exams.destroy', $exam->id) }}" method="POST" onsubmit="return confirm('Are you sure?')" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">No exams found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ✅ Pagination --}}
        {{-- <div class="mt-3">
            {{ $exams->links('pagination::bootstrap-5') }}
        </div> --}}

    </div>
</div>
@endsection
