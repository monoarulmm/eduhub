@extends('layouts.user')
@section('title', 'Admit Card')
<base href="/public">

@section('content')

    @include('content.user.section.header')
    <div class="container py-5">

        <div class="text-center mb-4">
            <h3 class="fw-bold text-primary">🎫 Admit Card</h3>
            <p class="text-muted">Please review your exam details and complete payment if pending.</p>
        </div>

        <div class="card shadow-lg border-0 rounded-3 p-4 mx-auto" style="max-width: 600px;">
            <div class="text-center mb-3">
                <img src="{{ asset('images/hea.png') }}" alt="Admit" width="60">
            </div>

            <h5 class="fw-bold text-center text-dark">{{ $guest->name }}</h5>
            <p class="text-center mb-1">📱 {{ $guest->phone }}</p>
            <p class="text-center mb-3">🧾 Admit Code: <strong class="text-primary">{{ $guest->admit_code }}</strong></p>

            <div class="border-top pt-3">
                <p><strong>🏫 Department:</strong> {{ $guest->dept }}</p>

                <h6 class="fw-semibold mt-3 mb-2">🧮 Selected Exams:</h6>
                <ul class="list-group mb-3">
                    @foreach ($exams as $exam)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $exam->title }}
                            <span class="badge bg-primary rounded-pill">{{ $exam->fee }}৳</span>
                        </li>
                    @endforeach
                </ul>

                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total Fee:</span>
                    <span class="text-success">{{ $guest->total_fee }}৳</span>
                </div>
            </div>

            {{-- Alerts --}}
            @if (session('success'))
                <div class="alert alert-success mt-3">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger mt-3">{{ session('error') }}</div>
            @endif

            <hr class="my-4">

            {{-- 3-Step Logic --}}
            @if ($guest->status == 'paid')
                {{-- ✅ Step 3: Payment verified --}}
                <div class="text-center">
                    <div class="alert alert-success mb-3">
                        ✅ Payment Verified! You can now download your admit card.
                    </div>
                    @php
                        // রাউট নির্ধারণ: যদি ইউজার লগইন থাকে তবে স্টুডেন্ট রাউট, নাহলে গেস্ট রাউট
                        $pdfRoute = Auth::check() ? 'student.admit.pdf' : 'guest.admit.pdf';
                    @endphp

                    <a href="{{ route($pdfRoute, ['code' => $guest->admit_code]) }}" class="btn btn-outline-primary px-4">
                        <i class="fas fa-file-pdf"></i> Download Admit PDF
                    </a>
                </div>
            @elseif($guest->payment_number && $guest->transaction_id && $guest->status == 'unpaid')
                {{-- ⏳ Step 2: Waiting for admin verification --}}
                <div class="alert alert-warning mt-3 text-center">
                    ⏳ Payment info submitted.<br>
                    Waiting for admin verification.
                </div>
            @else
                {{-- 💸 Step 1: Payment Form --}}
                <div class="text-center">
                    <div class="alert alert-info">
                        💸 Please complete your payment via <strong>bKash</strong> and submit the details below.
                    </div>

                    {{-- bKash QR Section --}}
                    <div class="bg-light rounded p-3 mb-3">
                        <h6 class="fw-bold text-dark mb-2">📱 Scan QR to Pay</h6>
                        <img src="{{ asset('images/bKash-QR.png') }}" alt="bKash QR" class="rounded shadow-sm mb-2"
                            width="200">
                        <p class="small text-muted">Merchant Number: <strong>01601612745</strong></p>
                    </div>

                    {{-- Payment Form --}}
                    <form action="{{ route('guest.confirm.payment', $guest->id) }}" method="POST" class="mt-3 text-start">
                        @csrf
                        <label class="fw-semibold">Payment Number OR Reference</label>
                        <input type="text" name="payment_number" class="form-control mb-3"
                            placeholder="Payment Number/ Reference" required>

                        <label class="fw-semibold">Transaction ID</label>
                        <input type="text" name="transaction_id" class="form-control mb-3" placeholder="e.g. TXN12345"
                            required>

                        <button type="submit" class="btn btn-success w-100">
                            🚀 Submit Payment Info
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection
