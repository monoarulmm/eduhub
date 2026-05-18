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
                <h5 class="mb-0 fw-bold d-none d-md-block">Teacher Dashboard</h5>

                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown me-3">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            {{-- Profile Image --}}
                            <img src="{{ $teacher->image ? asset('storage/'.$teacher->image) : asset('assets/images/default-avatar.png') }}"
                                 class="rounded-circle border me-2" style="width:35px; height:35px; object-fit:cover;">
                            {{ $teacher->name ?? 'Teacher' }}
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

<div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0">📢 All Notices</h3>
        <a href="{{ route('notices.create') }}" class="btn btn-primary">
            ➕ Create New Notice
        </a>
    </div>

    <!-- Notices Table -->
    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            @if($notices->isEmpty())
                <div class="text-center text-muted py-4">
                    <p class="mb-0">No notices found!</p>
                </div>
            @else
                <table class="table table-striped align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Batch</th>
                            <th>Date</th>
                            <th>File</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                <tbody>
@foreach($notices as $index => $notice)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $notice->title }}</td>
        <td class="text-capitalize">{{ $notice->type }}</td>
<td>{{ $notice->batch ? $notice->batch->name : 'Public / All' }}</td>
        <td>{{ $notice->created_at->format('d M Y') }}</td>
        <td>
            @if($notice->file_path)
                <a href="{{ route('notices.download', $notice) }}" class="btn btn-sm btn-outline-success">
                    📄 Download
                </a>
            @else
                <span class="text-muted">No file</span>
            @endif
        </td>
        <td>
            <a href="{{ route('notices.edit', $notice) }}" class="btn btn-sm btn-warning">
                ✏️ Edit
            </a>

            <form action="{{ route('notices.destroy', $notice) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Are you sure you want to delete this notice?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">🗑️ Delete</button>
            </form>
        </td>
    </tr>
@endforeach
</tbody>

                </table>
            @endif
        </div>
    </div>
</div>

@endsection
