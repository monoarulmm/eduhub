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
            <a href="{{ route('notice.index') }}" class="list-group-item list-group-item-action bg-dark text-white">📢 Notices</a>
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

<div class="container my-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">{{ isset($notice) ? 'Edit Notice' : 'Add Notice' }}</h4>
        </div>
        <div class="card-body">

            <form id="noticeForm" action="{{ isset($notice) ? route('notices.update', $notice) : route('notices.store') }}" 
                  method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($notice))
                    @method('PUT')
                @endif

                <!-- Title -->
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" value="{{ old('title', $notice->title ?? '') }}" 
                           class="form-control @error('title') is-invalid @enderror" required>
                    @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="4" 
                              class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $notice->description ?? '') }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Type -->
                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="result" @selected(old('type', $notice->type ?? '')=='result')>Result</option>
                        <option value="admit_card" @selected(old('type', $notice->type ?? '')=='admit_card')>Admit Card</option>
                        <option value="others" @selected(old('type', $notice->type ?? '')=='others')>Others</option>
                    </select>
                    @error('type')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Batch -->
                <div class="mb-3">
                    <label class="form-label">Batch</label>
                    <select name="batch_id" class="form-select @error('batch_id') is-invalid @enderror">
                        <option value="">Select Batch</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" @selected(old('batch_id', $notice->batch_id ?? '') == $batch->id)>{{ $batch->name }}</option>
                        @endforeach
                    </select>
                    @error('batch_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- File Upload -->
                <div class="mb-3">
                    <label class="form-label">PDF File</label>
                    <input type="file" name="file" class="form-control @error('file') is-invalid @enderror">
                    @if(isset($notice) && $notice->file_path)
                        <small class="text-muted">
                            Current file: 
                            <a href="{{ route('notices.download', $notice) }}">{{ $notice->file_name ?? 'Download' }}</a>
                        </small>
                    @endif
                    @error('file')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="mt-4">
                    <button id="submitBtn" type="submit" class="btn btn-primary">
                        {{ isset($notice) ? 'Update' : 'Save' }}
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>



@endsection
