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

            <div class="container mt-5">

                <h3 class="mb-4">{{ $notice->title }}</h3>

                @if ($notice->file_path)
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <p>{{ $notice->description }}</p>

                            <h5 class="mt-4 mb-2">📄 PDF Preview:</h5>
                            <div class="ratio ratio-16x9">
                                <iframe src="{{ asset('storage/' . $notice->file_path) }}" frameborder="0"></iframe>
                            </div>

                            {{-- Optional download button --}}
                            <a href="{{ asset('storage/' . $notice->file_path) }}" class="btn btn-primary mt-3"
                                target="_blank">
                                Download PDF
                            </a>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">
                        No PDF attached for this notice.
                    </div>
                @endif

            </div>
        @endsection
