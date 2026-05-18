@extends('layouts.user')
<base href="/public">

@section('title', 'Attendance Records')
@section('page-title', 'Attendance Records')

@section('content')
    <div class="container py-4">

        {{-- ✅ Card Wrapper --}}
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            <div
                class="card-header bg-gradient-primary text-white py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-clipboard-check me-2"></i>Attendance Records
                </h5>
                <a href="{{ route('admin.attendance.create') }}" class="btn btn-light btn-sm fw-semibold shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i> Mark New Attendance
                </a>
            </div>

            <div class="card-body bg-light p-4">

                {{-- ✅ Success Message --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- 📋 Table --}}
                <div class="table-responsive">
                    <table class="table table-hover align-middle table-bordered bg-white shadow-sm rounded-3">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>#</th>
                                <th>Student</th>
                                <th>Batch</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $att)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $att->student->name ?? 'N/A' }}</td>
                                    <td>{{ $att->batch->name ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($att->date)->format('d M Y') }}</td>
                                    <td class="text-center">
                                        @if ($att->status === 'Present')
                                            <span class="badge bg-success px-3 py-2">Present</span>
                                        @else
                                            <span class="badge bg-danger px-3 py-2">Absent</span>
                                        @endif
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.attendance.show', ['batch_id' => $att->batch_id, 'date' => $att->date]) }}"
                                            class="btn btn-sm btn-primary">
                                            View
                                        </a>
                                    </td>


                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="bi bi-emoji-frown fs-4 d-block mb-1"></i>
                                        No attendance records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- 📄 Pagination --}}
                @if ($attendances->hasPages())
                    <div class="mt-3">
                        {{ $attendances->links('pagination::bootstrap-5') }}
                    </div>
                @endif

            </div>

            {{-- 🔙 Back Button (optional) --}}
            <div class="card-footer bg-white text-end">
                <a href="{{ url()->previous() }}" class="btn btn-outline-primary btn-sm fw-semibold">
                    <i class="bi bi-arrow-left-circle me-1"></i> Back
                </a>
            </div>
        </div>
    </div>
@endsection
