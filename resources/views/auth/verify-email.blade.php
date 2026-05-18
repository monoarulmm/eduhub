@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold mb-4 text-center">Verify Your Email</h2>
<p class="mb-4 text-center">We have sent a verification link to your email address.</p>

<form method="POST" action="{{ route('verification.send') }}" class="text-center">
    @csrf
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Resend Verification Email</button>
</form>
@endsection