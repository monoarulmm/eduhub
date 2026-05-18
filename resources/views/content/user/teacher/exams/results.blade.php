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
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-0">📊 Results for: {{ $exam->title }}</h3>
        <a href="{{ route('teacher.exams.index') }}" class="btn btn-outline-secondary">
            ⬅️ Back to Exams
        </a>
    </div>

    {{-- Exam Info --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="text-dark mb-2"><strong>Course:</strong> {{ $exam->course->name ?? '-' }}</h5>
            <p class="mb-1"><strong>Batch:</strong> {{ $exam->batch->name ?? '-' }}</p>
            <p class="mb-1"><strong>Date:</strong> {{ \Carbon\Carbon::parse($exam->exam_date)->format('d M Y') }}</p>
            <p class="mb-0"><strong>Total Marks:</strong> {{ $exam->total_marks }}</p>
        </div>
    </div>

    {{-- Results Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">🎯 Student Results</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-striped align-middle">
                <thead class="table-success">
                    <tr>
                        <th>#</th>
                        <th>Student Name</th>
                        <th>Student ID</th>
                        <th>Marks</th>
                        <th>Percentage</th>
                        <th>Grade</th>
                        <th>Submitted At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $index => $result)
                        @php
                            $percentage = ($result->marks_obtained / $exam->total_marks) * 100;
                            $grade = $percentage >= 80 ? 'A+' :
                                     ($percentage >= 70 ? 'A' :
                                     ($percentage >= 60 ? 'B' :
                                     ($percentage >= 50 ? 'C' : 'F')));
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $result->student->name ?? 'Unknown' }}</td>
                            <td>{{ $result->student->stu_id ?? '-' }}</td>
                            <td><span class="badge bg-primary">{{ $result->marks_obtained }}</span></td>
                            <td>{{ number_format($percentage, 2) }}%</td>
                            <td>
                                @if($grade == 'A+' || $grade == 'A')
                                    <span class="badge bg-success">{{ $grade }}</span>
                                @elseif($grade == 'B')
                                    <span class="badge bg-info text-dark">{{ $grade }}</span>
                                @elseif($grade == 'C')
                                    <span class="badge bg-warning text-dark">{{ $grade }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $grade }}</span>
                                @endif
                            </td>
                            <td>{{ $result->created_at ? $result->created_at->format('d M Y, h:i A') : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">
                                No results have been submitted yet 😔
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>



@endsection
