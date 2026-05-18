@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold text-center mb-6">Reset Password</h2>

<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ request()->route('token') }}">

    <div class="mb-4">
        <label class="block mb-1">Email</label>
        <input type="email" name="email" value="{{ request()->email }}" class="w-full border rounded p-2" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">New Password</label>
        <input type="password" name="password" class="w-full border rounded p-2" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Confirm Password</label>
        <input type="password" name="password_confirmation" class="w-full border rounded p-2" required>
    </div>

    <button type="submit" class="w-full bg-green-600 text-white p-2 rounded">Reset Password</button>
</form>
@endsection