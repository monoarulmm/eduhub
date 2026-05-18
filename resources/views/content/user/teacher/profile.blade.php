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
            <div class="container-fluid py-4" style="margin-top: 70px;">

                {{-- Teacher Info --}}
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-body d-flex flex-column flex-md-row align-items-center justify-content-between">
                        <div>
                            <h4 class="text-primary fw-bold mb-1">{{ $teacher->name ?? '-' }}</h4>
                            <p class="mb-0"><strong>ID:</strong> {{ $teacher->th_id ?? '-' }}</p>
                        </div>

                        {{-- Profile Image --}}
                        <img src="{{ $teacher->image ? asset('storage/' . $teacher->image) : asset('assets/images/default-avatar.png') }}"
                            alt="Profile" class="rounded-circle border mt-3 mt-md-0"
                            style="width:80px;height:80px;object-fit:cover;">
                    </div>
                </div>

                <div class="container py-4">
                    <h2 class="mb-4 text-center">My Profile</h2>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('teacher.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row gx-4 gy-3 justify-content-center">

                            <!-- Left Column: Personal Info -->
                            <div class="col-lg-6 col-md-8 col-12">
                                <div class="card shadow-sm p-3">
                                    <h5 class="mb-3">Personal Information</h5>

                                    <div class="mb-3">
                                        <label class="form-label">Name*</label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name', $teacher->name) }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description*</label>
                                        <input type="text" name="description" class="form-control"
                                            value="{{ old('name', $teacher->description) }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Facebook</label>
                                        <input type="text" name="facebook" class="form-control"
                                            value="{{ old('facebook', $teacher->facebook) }}">
                                    </div>

                                </div>
                            </div>

                            <!-- Right Column: Images -->
                            <div class="col-lg-6 col-md-8 col-12">
                                <div class="card shadow-sm p-3">
                                    <h5 class="mb-3">Profile Image</h5>

                                    <div class="mb-4 text-center">
                                        <label class="form-label d-block">Profile Image</label>
                                        <div class="image-preview mb-2">
                                            <img src="{{ $teacher->image ? asset('storage/' . $teacher->image) : asset('assets/images/default-avatar.png') }}"
                                                alt="Profile" class="rounded-circle border shadow-sm"
                                                style="width:150px; height:150px; object-fit:cover;">
                                        </div>
                                        <input type="file" name="image" class="form-control" id="profileImage">
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Update Profile</button>
                        </div>
                    </form>

                </div>




            </div>
        </div>
    </div>

@endsection
