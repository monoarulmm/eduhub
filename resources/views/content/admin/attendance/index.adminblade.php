@extends('layouts.admin')

@section('title', 'Attendance Records')
@section('page-title', 'Attendance Records')

@section('content')
<div class="bg-white shadow rounded-lg p-4">

    @if(session('success'))
        <div class="alert alert-success mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>All Attendance Records</h5>
        <a href="{{ route('admin.attendance.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i> Mark New Attendance
        </a>
    </div>

    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Student</th>
                <th>Batch</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $key => $att)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $att->student->name ?? 'N/A' }}</td>
                <td>{{ $att->batch->name ?? 'N/A' }}</td>
                <td>{{ \Carbon\Carbon::parse($att->date)->format('d M Y') }}</td>
                <td>
                    @if($att->status == 'Present')
                        <span class="badge bg-success">Present</span>
                    @else
                        <span class="badge bg-danger">Absent</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">No attendance records found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $attendances->links() }}
    </div>
</div>
@endsection
