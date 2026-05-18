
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
       
<div class="container py-5">

    <!-- Success Toast -->
    @if(session('success'))
        <div class="toast show position-fixed top-0 end-0 m-3 bg-success text-white" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <!-- Page Title -->
    <h1 class="mb-4">Education Management</h1>

    <!-- Add New Education -->
    <div class="card mb-5">
        <div class="card-body">
            <h5 class="card-title mb-4">Add New Education</h5>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('education.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                </div>

               
                      {{-- 🧩 Batch Select (teacher assigned batches only) --}}
                        <div class="form-group mb-4">
                            <label for="batch_id" class="form-label fw-semibold text-primary">Select Batch</label>
                            <select id="batch_id" name="batch_id" class="form-control shadow-sm" required>
                                <option value="">Select Batch</option>
                                @foreach ($batches as $batch)
                                    <option value="{{ $batch->id }}">{{ $batch->name }} ({{ $batch->course->name ?? 'N/A' }})</option>
                                @endforeach
                            </select>
                        </div>    
                     

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">First Video Link</label>
                        <input type="text" name="f_video" class="form-control" value="{{ old('f_video') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">YouTube Video Link</label>
                        <input type="text" name="y_video" class="form-control" value="{{ old('y_video') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Google Drive Video</label>
                        <input type="text" name="g_video" class="form-control" value="{{ old('g_video') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Zoom Video</label>
                        <input type="text" name="z_video" class="form-control" value="{{ old('z_video') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Add Education</button>
            </form>
        </div>
    </div>

    <!-- Education List -->
    <div>
        <h5 class="mb-3">All Educations</h5>

        <div class="row g-4">
            @forelse($educations as $education)
                <div class="col-md-4">
                    <div class="card h-100">
                        @if ($education->image)
                            <img src="{{ asset($education->image) }}" class="card-img-top" alt="{{ $education->title }}" style="height:200px; object-fit:cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height:200px;">
                                <span class="text-muted">No Image</span>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $education->name }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($education->description, 80) }}</p>

                            <div class="mt-auto d-flex gap-2">
                                <a href="{{ route('education.edit', $education->id) }}" class="btn btn-warning flex-fill">Edit</a>
                                <form action="{{ route('education.destroy', $education->id) }}" method="POST" onsubmit="return confirm('Are you sure?');" class="flex-fill">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger w-100">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted text-center col-12">No Education Records Found</p>
            @endforelse
        </div>
    </div>
</div>
    </div>
</div>


@endsection  

