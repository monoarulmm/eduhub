@extends('layouts.user')
<base href="/public">

@section('content')
<div class="container py-5">
    <h3 class="text-center fw-bold text-danger mb-3">💰 Pay for {{ $exam->title }}</h3>

    <div class="card shadow-lg border-0 p-4 mx-auto" style="max-width: 500px;">
        <p><strong>Exam Fee:</strong> {{ $exam->fee }} ৳</p>
        <p>Pay via <strong>bKash</strong> (Merchant No: 01601612745)</p>

        {{-- ✅ Success & Error Messages --}}
        @if(session('success'))
            <div class="alert alert-success text-center mb-3">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger text-center mb-3">{{ session('error') }}</div>
        @endif

        {{-- ================== STEP LOGIC ================== --}}
        @if(empty($guest) || ($guest->status === 'unpaid' && !$guest->payment_number))
            {{-- 💸 Step 1: Payment Form --}}
            <div class="alert alert-info text-center">
                💳 Please complete your payment via <strong>bKash</strong> and fill the form below.
            </div>

            {{-- Payment Form --}}
            <form action="{{ route('confirm.payment', $exam->id) }}" method="POST">
                @csrf
                <input type="text" name="name" class="form-control mb-2" placeholder="Your Name" required>
                <input type="text" name="phone" class="form-control mb-2" placeholder="Phone Number" required>
                <input type="text" name="payment_number" class="form-control mb-2" placeholder="bKash Number OR Reference " required>
                <input type="text" name="transaction_id" class="form-control mb-2" placeholder="Transaction ID" required>

                <button class="btn btn-danger w-100 fw-bold">✅ Confirm Payment</button>
            </form>

        @elseif($guest->status === 'unpaid' && $guest->payment_number)
            {{-- ⏳ Step 2: Waiting for verification --}}
            <div class="alert alert-warning text-center">
                ⏳ Payment info submitted successfully!<br>
                Please wait for admin verification.
            </div>

            <div class="text-center mt-3">
                <button class="btn btn-secondary w-100 fw-semibold" disabled>
                    🕒 Pending Verification
                </button>
            </div>

        @elseif($guest->status === 'paid')
            {{-- ✅ Step 3: Payment verified --}}
            <div class="alert alert-success text-center">
                ✅ Payment Verified! You can now start your exam.
            </div>

            <div class="text-center">
                <a href="{{ route('guest.start.exam', ['code' => $guest->admit_code]) }}"
                   class="btn btn-primary fw-bold px-4">
                    🚀 Start Exam
                </a>
            </div>
        @endif
    </div>
</div>

{{-- Simple Styling --}}
<style>
    .card {
        border-radius: 15px;
    }
    .btn {
        border-radius: 10px;
    }
</style>
@endsection
