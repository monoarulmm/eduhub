<!-- ========================= HEADER START ========================= -->

<style>
    /* Navbar Dropdown Hover Effect */
    .nav-item.dropdown:hover>.dropdown-menu {
        display: block;
        animation: fadeIn 0.2s ease-in-out;
    }

    /* Optional: Smooth fadeIn */
    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    /* Make dropdown menu always visible on hover for desktop & mobile */
    @media (max-width: 991px) {
        .nav-item.dropdown:hover>.dropdown-menu {
            display: block;
            position: static;
            /* keep it in flow */
            float: none;
            width: 100%;
            margin-top: 0;
        }
    }
</style>

<div class="full-width-header" style="background: #FFFFF0;">
    <!-- Toolbar -->
    <div class="rs-toolbar bg-dark text-white py-1 fixed-top" style="z-index:1040;">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('cart') }}" class="position-relative text-white">
                    <i class="fa fa-shopping-cart"></i>
                    @php $cartCount = session('cart') ? count(session('cart')) : 0; @endphp
                    @if ($cartCount > 0)
                        <span
                            class="badge bg-danger text-white position-absolute top-0 start-100 translate-middle rounded-pill">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
                <span><a href="{{ url('/') }}" class="text-white">Hanif English Academy</a></span>
            </div>
            <div class="toolbar-right d-flex align-items-center gap-3">
                <a href="{{ $page->facebook }}"><i class="fa fa-facebook text-white"></i></a>
                <a href="{{ route('user.notices') }}" class="btn btn-outline-secondary p-2 position-relative">
                    <i class="fa fa-bell"></i>
                    @php
                        use App\Models\Notice;
                        $noticeCount = Notice::whereNull('batch_id')
                            ->where('created_at', '>=', now()->subDay()) // গত ২৪ ঘন্টার মধ্যে
                            ->count();
                    @endphp

                    @if ($noticeCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $noticeCount }}
                        </span>
                    @endif
                </a>

                <a href="https://wa.me/8801408098261" target="_blank"
                    class="btn btn-light btn-sm px-2 py-0 text-success fw-bold rounded-pill">
                    <i class="fa fa-whatsapp me-1"></i> Join
                </a>

            </div>
        </div>
    </div>



    <!-- ===== Navbar ===== -->
    <header id="rs-header" class="rs-header" style="margin-top:40px;">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top" style="top:40px; z-index:1030;">
            <div class="container py-2">

                <!-- Logo -->
                <a class="navbar-brand fw-bold d-flex align-items-center" href="/">
                    <img src="{{ asset('storage/' . $page->logo) }}" alt="logo" width="45" height="45"
                        class="me-2">
                    HEA
                </a>

                <!-- Mobile Icons -->
                <div class="d-flex align-items-center gap-2 d-lg-none ms-auto">
                    <button class="btn btn-outline-secondary btn-sm" id="mobileSearchBtn"><i
                            class="fa fa-search"></i></button>
                    @guest
                        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#authModal"><i
                                class="fa fa-user"></i></button>
                    @endguest
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>

                <!-- Menu -->
                <div class="collapse navbar-collapse" id="mainMenu">
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-semibold">
                        <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('about.hea') }}">About</a></li>
                        {{-- <li class="nav-item"><a class="nav-link" href="{{ route('course.teacher') }}">Teacher</a></li> --}}

                        {{-- <li class="nav-item"><a class="nav-link" href="{{ route('guest.exams') }}">Offline Exam</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admit.search') }}">Offline Admit</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('exam.attempt.search') }}">Online  Exam</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('exam/result/search') }}">Online Exam Result</a> 
                         </li> --}}

                        <!-- Result Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="javascript:void(0)" id="resultDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Result
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="resultDropdown">
                                <li><a class="dropdown-item" href="{{ url('result-search') }}">Offline Result</a></li>
                                <li><a class="dropdown-item" href="{{ url('exam/result/search') }}">Online Result</a>
                                </li>
                            </ul>
                        </li>

                        <!-- Exam Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="javascript:void(0)" id="examDropdown"
                                role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Exam
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="examDropdown">
                                <li><a class="dropdown-item" href="{{ route('guest.exams') }}">Offline Exam List</a>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('admit.search') }}">Offline Exam Admit</a>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('exam.attempt.search') }}">Online Exam
                                        Participant</a></li>
                            </ul>
                        </li>









                        <li class="nav-item"><a class="nav-link" href="{{ route('gallery.hea') }}">Gallery</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('review.hea') }}">Review</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('contact') }}">Contact</a></li>
                        {{-- ✅ শুধুমাত্র তখন দেখাও যখন session-এ order বা course আছে --}}
                        @if (session()->has('email'))
                            <li class="nav-item"><a class="nav-link" href="{{ route('my.orders') }}">My Orders</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('my.courses') }}">My Courses</a>
                            </li>
                        @endif
                    </ul>

                    <!-- Desktop Search -->
                    <div class="position-relative d-none d-lg-block" style="width:250px;">
                        <input type="text" id="liveSearchInput" class="form-control rounded-pill"
                            placeholder="Search...">
                        <div id="searchResults" class="list-group position-absolute shadow-sm"
                            style="top:45px; width:100%; max-height:300px; overflow-y:auto; display:none; z-index:1050;">
                        </div>
                    </div>

                    <!-- Login -->
                    @guest
                        <a href="#" class="btn btn-primary btn-sm ms-3 rounded-pill" data-bs-toggle="modal"
                            data-bs-target="#authModal">
                            <i class="fa fa-user me-1"></i> Login
                        </a>
                    @endguest

                    @auth
                        <div class="dropdown ms-3">
                            <a href="#"
                                class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
                                data-bs-toggle="dropdown">
                                <img src="{{ asset('images/avatar.jpg') }}" class="rounded-circle me-2" width="36"
                                    height="36" alt="avatar">
                                <span>{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if (Auth::user()->role === 'admin')
                                    <li><a class="dropdown-item" href="{{ url('dashboard') }}">Admin Dashboard</a></li>
                                @elseif(Auth::user()->student_id)
                                    <li><a class="dropdown-item" href="{{ url('student/dashboard') }}">Student
                                            Dashboard</a></li>
                                @elseif(Auth::user()->teacher_id)
                                    <li><a class="dropdown-item" href="{{ url('teacher/dashboard') }}">Teacher
                                            Dashboard</a></li>
                                @endif
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <!-- ===== Mobile Search Overlay ===== -->
    <div id="mobileSearchOverlay" class="position-fixed top-0 start-0 w-100 h-100 bg-white p-3 d-none"
        style="z-index:1050;">
        <form class="d-flex mb-3">
            <input type="text" id="mobileSearchInput" class="form-control rounded-start" placeholder="Search...">
            <button type="button" class="btn btn-outline-secondary ms-2" id="closeSearch"><i
                    class="fa fa-times"></i></button>
        </form>
        <div id="mobileSearchResults" class="list-group"></div>
    </div>

</div>
<!-- ========================= HEADER END ========================= -->


<!-- Login Modal -->
<div class="modal fade" id="authModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Login</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    {{-- Role select --}}
                    <div class="mb-3">
                        <label for="role-select" class="form-label">Login as</label>
                        <select name="role" class="form-select" id="role-select" required>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                            <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                        </select>
                    </div>

                    {{-- Admin: Email --}}
                    <div id="admin-field" style="display:none;" class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control">
                    </div>

                    {{-- Student: student_id --}}
                    <div id="student-field" style="display:none;" class="mb-3">
                        <label class="form-label">Student ID</label>
                        <input type="text" name="student_id" value="{{ old('student_id') }}"
                            class="form-control">
                    </div>

                    {{-- Teacher: teacher_id --}}
                    <div id="teacher-field" style="display:none;" class="mb-3">
                        <label class="form-label">Teacher ID</label>
                        <input type="text" name="teacher_id" value="{{ old('teacher_id') }}"
                            class="form-control">
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>

                        @if ($errors->any())
                            <div class="text-danger mt-1">{{ $errors->first() }}</div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                <p class="text-center mt-4">
                    <a href="{{ route('password.request') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                        Forgot Password?
                    </a>
                </p>

            </div>
        </div>
    </div>
</div>

<!-- ========================= JS ========================= -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {

        // ======== Live Search ========
        function doLiveSearch(query, resultContainer) {
            if (query.length < 1) {
                $(resultContainer).hide();
                return;
            }
            $.ajax({
                url: "{{ route('home.search') }}",
                type: "GET",
                data: {
                    q: query
                },
                success: function(res) {
                    let html = '';
                    if (res.courses.length) {
                        html +=
                            '<div class="list-group-item list-group-item-secondary fw-bold">Courses</div>';
                        res.courses.forEach(c => {
                            html +=
                                `<a href="${c.url}" class="list-group-item list-group-item-action">${c.name}</a>`
                        });
                    }
                    if (res.products.length) {
                        html +=
                            '<div class="list-group-item list-group-item-secondary fw-bold">Products</div>';
                        res.products.forEach(p => {
                            html +=
                                `<a href="${p.url}" class="list-group-item list-group-item-action d-flex align-items-center"><img src="/storage/${p.image}" class="me-2" width="40" height="40" alt="${p.title}"><span>${p.title} - ৳${p.price}</span></a>`
                        });
                    }
                    if (res.batches.length) {
                        html +=
                            '<div class="list-group-item list-group-item-secondary fw-bold">Batches</div>';
                        res.batches.forEach(b => {
                            html +=
                                `<a href="${b.url}" class="list-group-item list-group-item-action">${b.name}</a>`
                        });
                    }
                    if (!html) html = '<div class="list-group-item">No results found</div>';
                    $(resultContainer).html(html).show();
                }
            });
        }

        $('#liveSearchInput').on('keyup', function() {
            doLiveSearch($(this).val(), '#searchResults');
        });
        $('#mobileSearchInput').on('keyup', function() {
            doLiveSearch($(this).val(), '#mobileSearchResults');
        });

        $('#mobileSearchBtn').on('click', function() {
            $('#mobileSearchOverlay').removeClass('d-none');
        });
        $('#closeSearch').on('click', function() {
            $('#mobileSearchOverlay').addClass('d-none');
        });

        $(document).click(function(e) {
            if (!$(e.target).closest(
                    '#liveSearchInput, #searchResults, #mobileSearchInput, #mobileSearchResults')
                .length) {
                $('#searchResults, #mobileSearchResults').hide();
            }
        });

        // ======== Auth Modal Reset ========
        const resetModal = () => {
            $('#loginForm')[0].reset();
            $('#registerForm')[0].reset();
            $('#login-tab').tab('show');
            $('#student-field').hide();
            $('#teacher-field').hide();
        }

        $('[data-bs-target="#authModal"]').on('click', function() {
            resetModal();
        });

        // ======== Role Toggle ========
        $('#role-select').on('change', function() {
            $('#student-field').toggle(this.value === 'student');
            $('#teacher-field').toggle(this.value === 'teacher');
        });

    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-open modal on error
        @if ($errors->any())
            var authModal = new bootstrap.Modal(document.getElementById('authModal'));
            authModal.show();
        @endif

        // Toggle student/teacher fields based on role
        const roleSelect = document.getElementById('role-select');
        const studentField = document.getElementById('student-field');
        const teacherField = document.getElementById('teacher-field');

        function toggleFields() {
            if (roleSelect.value === 'student') {
                studentField.style.display = 'block';
                teacherField.style.display = 'none';
            } else if (roleSelect.value === 'teacher') {
                teacherField.style.display = 'block';
                studentField.style.display = 'none';
            } else {
                studentField.style.display = 'none';
                teacherField.style.display = 'none';
            }
        }

        roleSelect.addEventListener('change', toggleFields);
        toggleFields(); // initial call for old() value
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleSelect = document.getElementById('role-select');
        const adminField = document.getElementById('admin-field');
        const studentField = document.getElementById('student-field');
        const teacherField = document.getElementById('teacher-field');

        function toggleFields() {
            if (roleSelect.value === 'admin') {
                adminField.style.display = 'block';
                studentField.style.display = 'none';
                teacherField.style.display = 'none';
            } else if (roleSelect.value === 'student') {
                adminField.style.display = 'none';
                studentField.style.display = 'block';
                teacherField.style.display = 'none';
            } else if (roleSelect.value === 'teacher') {
                adminField.style.display = 'none';
                studentField.style.display = 'none';
                teacherField.style.display = 'block';
            }
        }

        roleSelect.addEventListener('change', toggleFields);
        toggleFields(); // old value অনুযায়ী init
    });
</script>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Desktop Hover & Mobile Touch Dropdown
        const dropdowns = document.querySelectorAll('.nav-item.dropdown');

        dropdowns.forEach(drop => {
            const link = drop.querySelector('a.dropdown-toggle');
            const menu = drop.querySelector('.dropdown-menu');

            // Mobile touch toggle
            link.addEventListener('touchstart', function(e) {
                if (window.innerWidth < 992) {
                    e.preventDefault();
                    menu.classList.toggle('show');

                    // Close other menus
                    dropdowns.forEach(d => {
                        if (d !== drop) {
                            d.querySelector('.dropdown-menu').classList.remove('show');
                        }
                    });
                }
            });

            // Desktop hover (CSS handles display)
        });

        // Click outside closes dropdown
        document.addEventListener('click', function(e) {
            dropdowns.forEach(drop => {
                const menu = drop.querySelector('.dropdown-menu');
                if (!drop.contains(e.target)) {
                    menu.classList.remove('show');
                }
            });
        });

        // Window resize: close mobile dropdowns on desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 992) {
                dropdowns.forEach(drop => {
                    drop.querySelector('.dropdown-menu').classList.remove('show');
                });
            }
        });

        // Mobile Search Toggle
        const mobileSearchBtn = document.getElementById('mobileSearchBtn');
        const mobileSearchOverlay = document.getElementById('mobileSearchOverlay');
        const closeSearch = document.getElementById('closeSearch');

        mobileSearchBtn.addEventListener('click', function() {
            mobileSearchOverlay.classList.remove('d-none');
        });

        closeSearch.addEventListener('click', function() {
            mobileSearchOverlay.classList.add('d-none');
        });

    });
</script>
