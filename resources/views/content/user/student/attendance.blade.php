@extends('layouts.user')
<base href="/public">

@section('title', 'Student Dashboard')

@section('content')

    <div class="d-flex" id="wrapper">

        {{-- Sidebar --}}
        <div class="bg-dark border-end text-white" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-3 border-bottom bg-primary">
                <h5 class="mb-0">🎓 Student Panel</h5>
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('student.dashboard') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">🏠 Dashboard</a>
                <a href="{{ route('student.result.index') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">📊 Results</a>
                <a href="{{ route('student.class.index') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">📊 My-Online Live Class</a>
                <a href="{{ route('student.attendance.index') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">🕒 Attendance</a>
                <a href="{{ route('student.notices.index') }}"
                    class="list-group-item list-group-item-action bg-dark text-white">📢 Notices</a>
            </div>
        </div>

        {{-- Page Content --}}
        <div id="page-content-wrapper" class="flex-grow-1">

            {{-- Fixed Top Navbar --}}
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm fixed-top">
                <div class="container-fluid">
                    <button class="btn btn-outline-primary me-2" id="menu-toggle">☰</button>
                    <h5 class="mb-0 fw-bold d-none d-md-block">Student Dashboard</h5>

                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown me-3">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ $student->image ? asset('storage/' . $student->image) : asset('images/profile.jpg') }}"
                                    class="rounded-circle border me-2" style="width:35px; height:35px; object-fit:cover;">
                                {{ $student->name ?? 'Student' }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="{{ route('student.profile') }}">Profile</a></li>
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
            <div class="container-fluid py-4" style="margin-top: 70px;"> {{-- space below fixed navbar --}}

                {{-- Student Info --}}
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-between">
                        <div>
                            <h4 class="mb-0 text-primary">{{ $student->name ?? '-' }}</h4>
                            <p class="mb-0"><strong>Student ID:</strong> {{ $student->stu_id ?? '-' }}</p>
                            <p class="mb-0"><strong>Batch:</strong> {{ $myBatch->name ?? '-' }}</p>
                            <p class="mb-0"><strong>Courses:</strong> {{ $myCourses->pluck('name')->join(', ') ?? '-' }}
                            </p>
                        </div>
                        <img src="{{ $student->image ? asset('storage/' . $student->image) : asset('images/profile.jpg') }}"
                            class="rounded-circle border mt-3 mt-md-0" style="width:70px;height:70px;object-fit:cover;">
                    </div>
                </div>




                {{-- Attendance Table --}}
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">🕒 Attendance Record</h5>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Batch</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendances as $att)
                                    <tr>
                                        <td>{{ $att->date ? \Carbon\Carbon::parse($att->date)->format('d M Y') : '-' }}
                                        </td>
                                        <td>{{ $att->batch->name ?? '-' }}</td>
                                        <td>
                                            @if ($att->status == 'Present')
                                                <span class="badge bg-success">Present</span>
                                            @else
                                                <span class="badge bg-danger">Absent</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">No attendance records</td>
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
