{{-- @extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold text-center mb-6">Forgot Password</h2>

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-4">
        <label class="block mb-1">Email</label>
        <input type="email" name="email" class="w-full border rounded p-2" required>
    </div>

    <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded">Send Reset Link</button>
</form>
@endsection --}}

@extends('layouts.app')

@section('content')
<h2 class="text-2xl font-bold text-center mb-6">Forgot Password</h2>

{{-- Success Message --}}
@if (session('status'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('status') }}
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div class="mb-4">
        <label class="block mb-1">Email</label>
        <input type="email" name="email" class="w-full border rounded p-2 @error('email') border-red-500 @enderror" value="{{ old('email') }}" required>
        @error('email')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded">Send Reset Link</button>
</form>
@endsection
