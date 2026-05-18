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
                                <img src="{{ asset($student->image ?? 'assets/images/default-avatar.png') }}"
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

            <div class="container py-4">
                <h2 class="mb-4 text-center">My Profile</h2>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row gx-4 gy-3 justify-content-center">

                        <!-- Left Column: Personal Info -->
                        <div class="col-lg-6 col-md-8 col-12">
                            <div class="card shadow-sm p-3">
                                <h5 class="mb-3">Personal Information</h5>

                                <div class="mb-3">
                                    <label class="form-label">Name*</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name', $student->name) }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email*</label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email', $student->email) }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ old('phone', $student->phone) }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Father's Name</label>
                                    <input type="text" name="f_name" class="form-control"
                                        value="{{ old('f_name', $student->f_name) }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Mother's Name</label>
                                    <input type="text" name="m_name" class="form-control"
                                        value="{{ old('m_name', $student->m_name) }}">
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Images -->
                        <div class="col-lg-6 col-md-8 col-12">
                            <div class="card shadow-sm p-3">
                                <h5 class="mb-3">Profile Images</h5>

                                <!-- Profile Image -->
                                <div class="mb-4 text-center">
                                    <label class="form-label d-block">Profile Image</label>
                                    <div class="image-preview mb-2">
                                        <img id="profilePreview"
                                            src="{{ $student->image ? asset('storage/' . $student->image) : asset('images/profile.jpg') }}"
                                            alt="Profile Image" class="rounded-circle border shadow-sm"
                                            style="width:150px; height:150px; object-fit:cover;">
                                    </div>
                                    <input type="file" name="image" class="form-control" id="profileImage">
                                </div>

                                <!-- Signature -->
                                <div class="mb-4 text-center">
                                    <label class="form-label d-block">Signature</label>
                                    <div class="image-preview mb-2">
                                        <img id="signaturePreview"
                                            src="{{ $student->image2 ? asset('storage/' . $student->image2) : asset('images/profile.jpg') }}"
                                            alt="Signature" class="border shadow-sm"
                                            style="width:200px; height:70px; object-fit:contain;">
                                    </div>
                                    <input type="file" name="image2" class="form-control" id="signatureImage">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Update Profile</button>
                    </div>
                </form>
            </div>
        @endsection

        @section('scripts')
            <script>
                // Profile Image Preview
                document.getElementById('profileImage').addEventListener('change', function(e) {
                    const [file] = this.files;
                    if (file) {
                        document.getElementById('profilePreview').src = URL.createObjectURL(file);
                    }
                });

                // Signature Preview
                document.getElementById('signatureImage').addEventListener('change', function(e) {
                    const [file] = this.files;
                    if (file) {
                        document.getElementById('signaturePreview').src = URL.createObjectURL(file);
                    }
                });
            </script>
        @endsection

        <style>
            /* Mobile First Adjustments */
            @media (max-width: 480px) {
                .image-preview img {
                    width: 120px !important;
                    height: 120px !important;
                }

                #signaturePreview {
                    width: 160px !important;
                    height: 50px !important;
                }
            }

            /* Tablet adjustments */
            @media (max-width: 768px) {
                .image-preview img {
                    width: 140px !important;
                    height: 140px !important;
                }

                #signaturePreview {
                    width: 180px !important;
                    height: 60px !important;
                }
            }
        </style>
