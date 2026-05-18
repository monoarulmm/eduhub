@extends('layouts.user')
<base href="/public">

@section('title', 'Student Dashboard')

@section('content')
    <div class="container-fluid py-4" style="margin-top: 70px;"> {{-- space below fixed navbar --}}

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
                {{-- Fixed Top Navbar --}}
                <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm fixed-top">
                    <div class="container-fluid">
                        <button class="btn btn-outline-primary me-2" id="menu-toggle">☰</button>
                        <h5 class="mb-0 fw-bold d-none d-md-block">Student Dashboard</h5>

                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item dropdown me-3">
                                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                                    id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="{{ $student->image ? asset('storage/' . $student->image) : asset('images/profile.jpg') }}"
                                        class="rounded-circle border me-2"
                                        style="width:35px; height:35px; object-fit:cover;">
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














                <section class="demo-class py-5">
                    <div class="container">
                        <div class="section-title mb-5 d-flex justify-content-between align-items-start position-relative">
                            <div>
                                <h2 class="fw-bold mb-2">🎥 Recent Class
                                </h2>


                            </div>
                        </div>

                        <div class="row g-4">
                            @foreach ($educations as $index => $class)
                                <div class="col-12 col-md-6 col-lg-4">
                                    <div class="card border-0 shadow-sm h-100 demo-card overflow-hidden position-relative">
                                        <div
                                            class="position-absolute top-0 start-0 bg-danger text-white px-3 py-1 fw-semibold zindex-tooltip">
                                            Paid </div>
                                        <div class="card-body text-center">
                                            <p class="small mb-3">{{ $class->title }}</p>

                                            {{-- ✅ Conditional video embed --}}
                                            @if ($class->y_video)
                                                {{-- 🎬 YouTube Video --}}
                                                <div class="video-wrapper">
                                                    <iframe
                                                        src="{{ $class->y_video }}?origin={{ url('/') }}&iv_load_policy=3&modestbranding=1&rel=0&showinfo=0&controls=1"
                                                        allowfullscreen allow="autoplay; encrypted-media">
                                                    </iframe>
                                                </div>
                                            @elseif ($class->f_video)
                                                {{-- 🎬 Facebook Video --}}
                                                <div class="video-wrapper">
                                                    <iframe
                                                        src="https://www.facebook.com/plugins/video.php?href={{ urlencode($class->f_video) }}&show_text=false&width=500"
                                                        scrolling="no" frameborder="0" allowfullscreen
                                                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                                                    </iframe>
                                                </div>
                                            @else
                                                {{-- ❌ No Video --}}
                                                <div class="p-5 text-muted border rounded bg-light">
                                                    <i class="fas fa-video-slash fa-2x mb-2"></i>
                                                    <p class="mb-0">No video available</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>


                    </div>
                </section>

                <style>
                    /* === General Section === */
                    .demo-class {
                        background-color: #f8f9fa;
                        color: #212529;
                    }

                    .demo-card {
                        border-radius: 12px;
                        background-color: #ffffff;
                        color: #212529;
                        transition: all 0.3s ease-in-out;
                    }

                    .demo-card:hover {
                        transform: translateY(-6px);
                        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.25);
                    }

                    /* === Responsive 16:9 Video Wrapper === */
                    .video-wrapper {
                        position: relative;
                        width: 100%;
                        padding-top: 56.25%;
                        /* 16:9 Aspect Ratio */
                        overflow: hidden;
                        border-radius: 10px;
                    }

                    .video-wrapper iframe {
                        position: absolute;
                        top: 0;
                        left: 0;
                        width: 100%;
                        height: 100%;
                        border: none;
                        border-radius: 10px;
                    }

                    /* === Dark Mode === */
                    [data-bs-theme="dark"] .demo-class {
                        background-color: #121212;
                        color: #f8f9fa;
                    }

                    [data-bs-theme="dark"] .demo-card {
                        background-color: #1e1e1e;
                        color: #f8f9fa;
                        box-shadow: 0 8px 20px rgba(255, 255, 255, 0.05);
                    }

                    [data-bs-theme="dark"] .demo-card:hover {
                        box-shadow: 0 12px 28px rgba(255, 255, 255, 0.08);
                    }

                    /* === Responsive Design === */
                    @media (max-width: 768px) {
                        .section-title {
                            flex-direction: column;
                            align-items: flex-start;
                        }
                    }
                </style>
            </div>
        </div>

    @endsection
