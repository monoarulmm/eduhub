@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">

    <!-- Toast Messages -->
    @if(session('success'))
        <div class="fixed top-4 right-4 bg-green-500 text-white px-4 py-3 rounded shadow-lg z-50 flex items-center">
            {{ session('success') }}
            <button class="ml-4 text-xl" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    @if(session('error'))
        <div class="fixed top-4 right-4 bg-red-500 text-white px-4 py-3 rounded shadow-lg z-50 flex items-center">
            {{ session('error') }}
            <button class="ml-4 text-xl" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    <!-- Page Title -->
    <h1 class="text-2xl md:text-3xl font-bold mb-6 text-center md:text-left">Edit Coupon</h1>

    <div class="bg-white shadow rounded p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Update Coupon</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4 text-sm md:text-base">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('coupons.update', $coupon->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1 font-semibold">Coupon Code</label>
                <input type="text" name="code" value="{{ old('code', $coupon->code) }}" class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-300" required>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 font-semibold">Discount</label>
                    <input type="number" name="discount" value="{{ old('discount', $coupon->discount) }}" class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-300" required>
                </div>
                <div>
                    <label class="block mb-1 font-semibold">Type</label>
                    <select name="type" class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
                        <option value="product" {{ old('type', $coupon->type) == 'product' ? 'selected' : '' }}>Product</option>
                        <option value="course" {{ old('type', $coupon->type) == 'course' ? 'selected' : '' }}>Course</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <label class="block mb-1 font-semibold">Expiry Date</label>
                <input type="date" name="expiry_date" value="{{ old('expiry_date', $coupon->expiry_date) }}" class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-300">
            </div>

            <div class="mt-2 flex items-center gap-2">
                <input type="checkbox" name="active" value="1" {{ old('active', $coupon->active) ? 'checked' : '' }}>
                <label class="font-semibold">Active</label>
            </div>

            <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mt-4">
                Update Coupon
            </button>
        </form>
    </div>

</div>
@endsection
