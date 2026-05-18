@extends('layouts.user')
<base href="/public">
@section('title', 'Teacher Dashboard')

@section('content')

    <div class="d-flex" id="wrapper">

        {{-- Sidebar --}}
        <div class="bg-dark border-end text-white" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-3 border-bottom bg-primary">
                <h5 class="mb-0">🎓 Teacher Panel</h5>
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('teacher.dashboard') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">🏠 Dashboard</a>
                <a href="{{ url('/teacher/exams/teacher') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">📝 Exams</a>
                <a href="{{ route('education.index') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">📊 Education</a>
                <a href="{{ route('admin.attendance.create') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">🕒 Attendance</a>
                <a href="{{ route('notices.index') }}" class="list-group-item list-group-item-action bg-dark text-white">📢
                    Notices</a>
            </div>
        </div>

        {{-- Page Content --}}
        <div id="page-content-wrapper" class="flex-grow-1">

            {{-- Fixed Top Navbar --}}
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm fixed-top">
                <div class="container-fluid">
                    <button class="btn btn-outline-primary me-2" id="menu-toggle">☰</button>
                    <h5 class="mb-0 fw-bold d-none d-md-block">Teacher Dashboard</h5>

                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown me-3">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{-- Profile Image --}}
                                <img src="{{ $teacher->image ? asset('storage/' . $teacher->image) : asset('assets/images/default-avatar.png') }}"
                                    class="rounded-circle border me-2" style="width:35px; height:35px; object-fit:cover;">
                                {{ $teacher->name ?? 'Teacher' }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="{{ route('teacher.profile') }}">Profile</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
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
            <div class="container my-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h3 class="mb-0">Exams for {{ $student->name }}</h3>
                        <p class="text-muted mb-0">Batch: {{ $student->batch->name ?? 'N/A' }} | ID:
                            {{ $student->stu_id }}</p>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Exam Name</th>
                                    <th>Exam Date</th>
                                    <th>Fee</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($exams as $exam)
                                    @php
                                        // Check kora hochche student enrolled kina
                                        $isEnrolled =
                                            $mainEnrollment &&
                                            in_array((string) $exam->id, $mainEnrollment->exam_ids ?? []);
                                    @endphp
                                    <tr>
                                        <td>{{ $exam->title }}</td>
                                        <td>{{ \Carbon\Carbon::parse($exam->exam_date)->format('d M Y') }}</td>
                                        <td>{{ $exam->fee > 0 ? $exam->fee . ' TK' : 'Free' }}</td>
                                        <td class="text-center">
                                            @if ($isEnrolled)
                                                <div class="d-flex justify-content-center align-items-center gap-2">
                                                    @if ($mainEnrollment->status == 'paid' || $exam->fee == 0)
                                                        <span class="badge bg-success">Enrolled & Paid</span>
                                                        <a href="{{ route('teacher.download.admit', ['code' => $mainEnrollment->admit_code]) }}"
                                                            class="btn btn-sm btn-outline-primary" target="_blank">
                                                            <i class="fas fa-print"></i> Admit Card
                                                        </a>
                                                    @else
                                                        <span class="badge bg-warning text-dark">Unpaid</span>
                                                        <form action="{{ route('teacher.mark.paid') }}" method="POST"
                                                            class="d-inline">
                                                            @csrf
                                                            <input type="hidden" name="enroll_id"
                                                                value="{{ $mainEnrollment->id }}">
                                                            <button type="submit" class="btn btn-sm btn-success">
                                                                Mark as Paid
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            @else
                                                <form action="{{ route('teacher.enroll.student') }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                    <input type="hidden" name="exam_id" value="{{ $exam->id }}">
                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-plus"></i> Add to Admit Card
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No exams available for this batch.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
