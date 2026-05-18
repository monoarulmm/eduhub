@extends('layouts.user') {{-- আপনার মাস্টার লেআউট অনুযায়ী --}}
<base href="/public">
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
                                <img src="{{ $student->image ? asset('storage/' . $student->image) : asset('images/profile.jpg') }}"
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


            {{-- Main Content --}}

            <div class="container py-5">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="card shadow border-0">
                            <div class="card-header bg-primary text-white text-center">
                                <h4 class="mb-0">Payment for Exam</h4>
                            </div>
                            <div class="card-body p-4">
                                <div class="alert alert-info text-center">
                                    <h5>Total Amount: <strong>৳{{ $enrollment->total_fee }}</strong></h5>
                                    <h6 class="fw-bold text-dark mb-2">📱 Scan QR to Pay</h6>
                                    <img src="{{ asset('images/bKash-QR.png') }}" alt="bKash QR"
                                        class="rounded shadow-sm mb-2" width="200">
                                    <p class="small text-muted">Merchant Number: <strong>01601612745</strong></p>
                                </div>

                                <form action="{{ route('student.payment.submit', $enrollment->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="transaction_id" class="form-label font-weight-bold">Payment
                                            Number</label>
                                        <input type="number" name="payment_number" id="transaction_id"
                                            class="form-control form-control-lg @error('transaction_id') is-invalid @enderror"
                                            placeholder="015-------" required>
                                        @error('transaction_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-3">
                                        <label for="transaction_id" class="form-label font-weight-bold">Transaction
                                            ID</label>
                                        <input type="text" name="transaction_id" id="transaction_id"
                                            class="form-control form-control-lg @error('transaction_id') is-invalid @enderror"
                                            placeholder="Enter Bkash/ TxnID" required>
                                        @error('transaction_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-success btn-lg">
                                            <i class="fas fa-check-circle"></i> Submit Payment
                                        </button>
                                        <a href="{{ url()->previous() }}" class="btn btn-light">Go Back</a>
                                    </div>
                                </form>
                            </div>
                            <div class="card-footer text-muted text-center small">
                                After submitting, you can download your admit card immediately.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
