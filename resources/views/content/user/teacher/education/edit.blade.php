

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
            <a href="{{ route('notices.index') }}" class="list-group-item list-group-item-action bg-dark text-white">📢 Notices</a>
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

    <h1 class="mb-4">Edit Education</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('education.update', $education->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" 
                   value="{{ old('title', $education->title) }}" required>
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
                <input type="text" name="f_video" class="form-control" 
                       value="{{ old('f_video', $education->f_video) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">YouTube Video Link</label>
                <input type="text" name="y_video" class="form-control" 
                       value="{{ old('y_video', $education->y_video) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Google Drive Video</label>
                <input type="text" name="g_video" class="form-control" 
                       value="{{ old('g_video', $education->g_video) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Zoom Video</label>
                <input type="text" name="z_video" class="form-control" 
                       value="{{ old('z_video', $education->z_video) }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control">
            @if ($education->image)
                <img src="{{ asset($education->image) }}" alt="Current Image" class="img-thumbnail mt-2" style="width:128px; height:128px; object-fit:cover;">
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Update Education</button>
    </form>
</div>
    </div>
</div>


@endsection  

