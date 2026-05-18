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
                <a href="{{ route('admin.attendance.index') }}"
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

                {{-- Summary Cards --}}
                <div class="row g-3 mb-4 text-center">
                    @php
                        $summary = [
                            ['title' => 'Total Batch', 'value' => $totalBatchAccess, 'color' => 'success'],
                            // ['title'=>'Total Batch','value'=>$totalBatchAccess,'color'=>'success'],
                        ];
                    @endphp

                    @foreach ($summary as $item)
                        <div class="col-6 col-md-3">
                            <div class="card shadow-sm border-0 bg-{{ $item['color'] }} text-white h-100">
                                <div class="card-body">
                                    <h6 class="fw-semibold">{{ $item['title'] }}</h6>
                                    <h3 class="fw-bold mb-0">{{ $item['value'] }}</h3>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Batch List --}}
                <div class="card mt-4">
                    <div class="card-header">
                        <h5>My Batches</h5>
                    </div>
                    <div class="card-body">
                        @if ($batches->count())
                            <ul class="list-group">
                                {{-- @foreach ($batches as $batch)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $batch->name }} ({{ $batch->course?->name ?? '-' }})
                                    <span class="badge bg-primary rounded-pill">
                                        {{ $batch->students()->count() ?? 0 }} Students
                                    </span>
                                </li>
                            @endforeach --}}
                                @foreach ($batches as $batch)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        {{ $batch->name }} ({{ $batch->course?->name ?? '-' }})

                                        <a href="{{ route('batches.students', $batch->id) }}" class="text-decoration-none">
                                            <span class="badge bg-primary rounded-pill">
                                                {{ $batch->students()->count() }} Students
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-center text-muted">No batches assigned.</p>
                        @endif
                    </div>
                </div>



                {{-- Quick Actions --}}
                <div class="row g-3">
                    @php
                        $actions = [
                            [
                                'icon' => 'bi-plus-circle',
                                'color' => 'primary',
                                'title' => 'Create Exam',
                                'route' => 'teacher.exams.create',
                                'text' => 'Add',
                            ],
                            [
                                'icon' => 'bi-calendar-check',
                                'color' => 'success',
                                'title' => 'Mark Attendance',
                                'route' => 'admin.attendance.create',
                                'text' => 'Go',
                            ],
                            [
                                'icon' => 'bi-megaphone',
                                'color' => 'warning',
                                'title' => 'Post Notice',
                                'route' => 'notices.create',
                                'text' => 'Add',
                            ],
                            [
                                'icon' => 'bi-journal-text',
                                'color' => 'info',
                                'title' => 'Add Online Class',
                                'route' => 'education.index',
                                'text' => 'Go',
                            ],
                        ];
                    @endphp
                    @foreach ($actions as $a)
                        <div class="col-6 col-md-3">
                            <div class="card text-center shadow-sm border-0 p-3 h-100">
                                <h3 class="text-{{ $a['color'] }}"><i class="bi {{ $a['icon'] }}"></i></h3>
                                <h6 class="fw-bold mt-2 mb-2">{{ $a['title'] }}</h6>
                                <a href="{{ route($a['route']) }}"
                                    class="btn btn-outline-{{ $a['color'] }} btn-sm w-100">{{ $a['text'] }}</a>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>

@endsection
