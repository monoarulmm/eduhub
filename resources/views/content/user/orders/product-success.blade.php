@extends('layouts.user')

@section('title', 'Hanif English Academy')
{{-- <base href="/public"> --}}
@section('content')
@extends('layouts.user')

@section('title', 'Order Successful | Hanif English Academy')

@section('content')
<div class="container py-5 text-center">
    <div class="card shadow-lg p-4 mx-auto" style="max-width: 600px;">
        <div class="mb-4">
            <i class="fa-solid fa-circle-check text-success" style="font-size: 60px;"></i>
        </div>
        <h2 class="mb-3 text-success">Product Order Successful!</h2>

        <p class="mb-2">Your order has been placed successfully.</p>
        <p class="fw-bold">Order ID: <span class="text-primary">{{ $orderId }}</span></p>

        <p class="mt-3 text-muted">
            Thank you for purchasing from <strong>Hanif English Academy</strong>.<br>
            Your ordered products will be processed and shipped soon.
        </p>

        <div class="mt-4">
            <a href="{{ url('/') }}" class="btn btn-primary">Back to Home</a>
            <a href="{{ url('cart') }}" class="btn btn-outline-secondary">View Cart</a>
        </div>
    </div>
</div>
@endsection


@endsection
