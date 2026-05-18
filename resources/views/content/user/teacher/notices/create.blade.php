@extends('layouts.user')
<base href="/public">

@section('title', isset($notice) ? 'Edit Notice' : 'Add Notice')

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

            {{-- Fixed Navbar --}}
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm fixed-top">
                <div class="container-fluid">
                    <button class="btn btn-outline-primary me-2" id="menu-toggle">☰</button>
                    <h5 class="mb-0 fw-bold d-none d-md-block">{{ isset($notice) ? 'Edit Notice' : 'Add Notice' }}</h5>

                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown me-3">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="{{ $teacher->image ? asset('storage/' . $teacher->image) : asset('assets/images/default-avatar.png') }}"
                                    class="rounded-circle border me-2" style="width:35px; height:35px; object-fit:cover;">
                                {{ $teacher->name ?? 'Teacher' }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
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
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif


            {{-- Main Content --}}
            <div class="container my-5 pt-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">{{ isset($notice) ? 'Edit Notice' : 'Add Notice' }}</h4>
                    </div>
                    <div class="card-body">

                        <form action="{{ isset($notice) ? route('notices.update', $notice->id) : route('notices.store') }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            @if (isset($notice))
                                @method('PUT')
                            @endif

                            {{-- Title --}}
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" value="{{ old('title', $notice->title ?? '') }}"
                                    class="form-control @error('title') is-invalid @enderror" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Description --}}
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $notice->description ?? '') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Type --}}
                            <div class="mb-3">
                                <label class="form-label">Type</label>
                                <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="result" @selected(old('type', $notice->type ?? '') == 'result')>Result</option>
                                    <option value="admit_card" @selected(old('type', $notice->type ?? '') == 'admit_card')>Admit Card</option>
                                    <option value="others" @selected(old('type', $notice->type ?? '') == 'others')>Others</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 🧩 Batch Select (teacher assigned batches only) --}}
                            <div class="form-group mb-4">
                                <label for="batch_id" class="form-label fw-semibold text-primary">Select Batch</label>
                                <select id="batch_id" name="batch_id" class="form-control shadow-sm">
                                    <option value="">Public / All Notice</option>
                                    @foreach ($batches as $batch)
                                        <option value="{{ $batch->id }}" @selected(old('batch_id', $notice->batch_id ?? '') == $batch->id)>
                                            {{ $batch->name }} ({{ $batch->course->name ?? 'N/A' }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Leave blank to make it a public notice.</small>


                            </div>

                            {{-- PDF File --}}
                            <div class="mb-3">
                                <label
                                    class="form-label">{{ isset($notice) ? 'Replace File (Optional)' : 'Upload PDF File' }}</label>
                                <input type="file" name="file"
                                    class="form-control @error('file') is-invalid @enderror"
                                    {{ isset($notice) ? '' : 'required' }}>
                                @error('file')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                @if (isset($notice) && $notice->file_path)
                                    <div class="mt-2">
                                        <small class="text-muted">Current file:</small><br>
                                        <a href="{{ route('notices.download', $notice) }}"
                                            class="btn btn-outline-success btn-sm mt-1">
                                            📄 {{ $notice->file_name ?? 'Download' }}
                                        </a>
                                    </div>
                                @endif
                            </div>

                            {{-- Submit --}}
                            <div class="mt-4">
                                <button type="submit"
                                    class="btn btn-primary">{{ isset($notice) ? 'Update' : 'Save' }}</button>
                                <a href="{{ route('notices.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>

                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>

@endsection
