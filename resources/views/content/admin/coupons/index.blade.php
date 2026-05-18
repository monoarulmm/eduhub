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
    <h1 class="text-2xl md:text-3xl font-bold mb-6 text-center md:text-left">Coupons Management</h1>

    <!-- Add New Coupon Form -->
    <div class="bg-white shadow rounded p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Add New Coupon</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded mb-4 text-sm md:text-base">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('coupons.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-1 font-semibold">Coupon Code</label>
                <input type="text" name="code" value="{{ old('code') }}" class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-300" required>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 font-semibold">Discount</label>
                    <input type="number" name="discount" value="{{ old('discount') }}" class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-300" required>
                </div>
                <div>
                    <label class="block mb-1 font-semibold">Type</label>
                    <select name="type" class="w-full border rounded p-2 focus:ring focus:ring-blue-300" required>
                        <option value="product" {{ old('type') == 'product' ? 'selected' : '' }}>Product</option>
                        <option value="course" {{ old('type') == 'course' ? 'selected' : '' }}>Course</option>
              
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <label class="block mb-1 font-semibold">Expiry Date</label>
                <input type="date" name="expiry_date" value="{{ old('expiry_date') }}" class="w-full border rounded px-3 py-2 focus:ring focus:ring-blue-300">
            </div>

            <div class="mt-2 flex items-center gap-2">
                <input type="checkbox" name="active" value="1" {{ old('active', true) ? 'checked' : '' }}>
                <label class="font-semibold">Active</label>
            </div>

            <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mt-4">
                Add Coupon
            </button>
        </form>
    </div>

    <!-- Coupons List -->
    <div>
        <h2 class="text-xl font-semibold mb-4">All Coupons</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($coupons as $coupon)
                <div class="bg-white rounded shadow p-4 flex flex-col">
                    <h2 class="text-lg font-bold">{{ $coupon->code }}</h2>
                    <p class="text-gray-600 text-sm">Discount: 
                        {{ $coupon->discount }} {{ $coupon->type == 'product' || $coupon->type == 'course' ? '$' : '%' }}
                    </p>
                    <p class="text-gray-600 text-sm">Type: {{ ucfirst($coupon->type) }}</p>
                    <p class="text-gray-600 text-sm">Expiry: {{ $coupon->expiry_date ?? '-' }}</p>
                    <p class="text-gray-600 text-sm">Status: {{ $coupon->active ? 'Active' : 'Inactive' }}</p>

                    <div class="flex flex-col sm:flex-row mt-4 gap-2">
                        <a href="{{ route('coupons.edit', $coupon->id) }}" class="flex-1 text-center bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">Edit</a>
                        <form action="{{ route('coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirm('Are you sure?');" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 col-span-full text-center">No Coupons Found</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
