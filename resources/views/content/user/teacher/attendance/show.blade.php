@extends('layouts.user')
<base href="/public">

@section('title','Teacher Dashboard')

@section('content')

<div class="d-flex" id="wrapper">

    {{-- Sidebar --}}
    <div class="bg-dark border-end text-white" id="sidebar-wrapper">
        <div class="sidebar-heading text-center py-3 border-bottom bg-primary">
            <h5 class="mb-0">🎓 Teacher Panel</h5>
        </div>
        <div class="list-group list-group-flush">
            <a href="{{ route('teacher.dashboard') }}" class="list-group-item list-group-item-action bg-dark text-white">🏠 Dashboard</a>
            <a href="{{ url('/teacher/exams/teacher') }}" class="list-group-item list-group-item-action bg-dark text-white">📝 Exams</a>
            <a href="{{ route('education.index') }}" class="list-group-item list-group-item-action bg-dark text-white">📊 Education</a>
            <a href="{{ route('admin.attendance.create') }}" class="list-group-item list-group-item-action bg-dark text-white">🕒 Attendance</a>
            <a href="{{ route('notices.create') }}" class="list-group-item list-group-item-action bg-dark text-white">📢 Notices</a>
        </div>
    </div>

    {{-- Page Content --}}
    <div id="page-content-wrapper" class="flex-grow-1">

        {{-- Fixed Top Navbar --}}
        <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm fixed-top">
            <div class="container-fluid">
                <button class="btn btn-outline-primary me-2" id="menu-toggle">☰</button>
                <h5 class="mb-0 fw-bold d-none d-md-block">teacher Dashboard</h5>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown me-3">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ $teacher->image ? asset('storage/'.$teacher->image) : asset('assets/images/default-avatar.png') }}"
     alt="Profile"
                                 class="rounded-circle border me-2" style="width:35px; height:35px; object-fit:cover;">
                            {{ $teacher->name ?? 'teacher' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ route('teacher.profile') }}">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

            {{-- Main Content --}}
            <div class="container-fluid py-4">

    {{-- ===== Header ===== --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-3 mb-md-0">
            🕒 Attendance for {{ $batch->name ?? 'Batch' }} —
            {{ \Carbon\Carbon::parse($date)->format('d M, Y') }}
        </h3>
        <a href="{{ route('admin.attendance.index') }}" class="btn btn-outline-secondary">
            ← Back to Attendance List
        </a>
    </div>

    {{-- ===== Batch Info ===== --}}
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body">
            <div class="row gy-3 text-center text-md-start">
                <div class="col-12 col-md-4">
                    <strong>Batch Name:</strong> {{ $batch->name ?? '-' }}
                </div>
                <div class="col-12 col-md-4">
                    <strong>Total Students:</strong> {{ $batch->students->count() ?? 0 }}
                </div>
                <div class="col-12 col-md-4">
                    <strong>Date:</strong> {{ \Carbon\Carbon::parse($date)->format('d M Y') }}
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Attendance Table ===== --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">📋 Attendance Records</h5>
        </div>

        <div class="card-body p-0">
   <form action="{{ route('admin.attendance.update', ['batch_id' => $batch->id, 'date' => $date]) }}" method="POST">
    @csrf
                <div class="table-responsive">
                    <table class="table table-striped align-middle text-center mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Edit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($batch->students as $index => $student)
                                @php
                                    $record = $records->firstWhere('student_id', $student->id);
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $student->stu_id ?? '-' }}</td>
                                    <td class="text-start">{{ $student->name ?? '-' }}</td>
                                    <td>
                                        @if ($record && $record->status == 'Present')
                                            <span class="badge bg-success">Present</span>
                                        @elseif($record && $record->status == 'Absent')
                                            <span class="badge bg-danger">Absent</span>
                                        @else
                                            <span class="badge bg-secondary">Not Marked</span>
                                        @endif
                                    </td>
                                    <td>
                                        <select name="students[{{ $student->id }}]" class="form-select form-select-sm">
                                            <option value="Present" {{ $record && $record->status == 'Present' ? 'selected' : '' }}>
                                                Present
                                            </option>
                                            <option value="Absent" {{ $record && $record->status == 'Absent' ? 'selected' : '' }}>
                                                Absent
                                            </option>
                                            <option value="Not Marked" {{ !$record ? 'selected' : '' }}>
                                                Not Marked
                                            </option>
                                        </select>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-muted text-center py-4">
                                        No students found in this batch
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Submit Button --}}
                <div class="text-end p-3 border-top bg-light">
                    <button type="submit" class="btn btn-primary px-4">
                        ✅ Update Attendance
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
        </div>



    @endsection
