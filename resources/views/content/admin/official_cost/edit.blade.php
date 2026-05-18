@extends('layouts.admin')

@section('title', 'Edit Official Cost')
@section('page-title', 'Edit Official Cost')

@section('content')
<div class="bg-white shadow rounded-lg p-6">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- ✅ Header + Back Button --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-3">
        <h2 class="text-lg sm:text-xl font-bold">Edit Cost #{{ $officialCost->id }}</h2>
        <a href="{{ route('official_costs.index') }}"
            class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 text-sm sm:text-base font-medium rounded hover:bg-gray-300 transition">
            ← Back
        </a>
    </div>

    <form method="POST" action="{{ route('official_costs.update', $officialCost) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium mb-1">Title</label>
            <input type="text" name="title" value="{{ old('name', $officialCost->title) }}" class="w-full border rounded p-2">
            @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>


         <div>
            <label class="block font-medium mb-1">Fee Type</label>
            <select name="fee_type" class="w-full border rounded p-2">
                <option value="Room-Rent">Room-Rent</option>
                <option value="Electricity">Electricity</option>
                <option value="Daily-Cost">Daily Cost</option>
                <option value="Others">Others</option>
            </select>
        </div>
        <div>
            <label class="block font-medium mb-1">Description</label>
            <textarea name="fee_desc" class="w-full border rounded p-2" rows="3">{{ old('fee_desc', $officialCost->fee_desc) }}</textarea>
            @error('fee_desc') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-medium mb-1">Amount</label>
            <input type="number" step="0.01" name="amount" value="{{ old('amount', $officialCost->amount) }}" class="w-full border rounded p-2">
            @error('amount') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
        </div>

      <div>
    <label class="block font-medium mb-1">Month</label>
    <select name="month" class="w-full border rounded p-2">
        @php
            $months = [
                'January','February','March','April','May','June',
                'July','August','September','October','November','December'
            ];
        @endphp

        <option value="">-- Select Month --</option>

        @foreach($months as $month)
            <option value="{{ $month }}" 
                {{ old('month', $officialCost->month) == $month ? 'selected' : '' }}>
                {{ $month }}
            </option>
        @endforeach
    </select>

    @error('month')
        <p class="text-red-600 text-sm">{{ $message }}</p>
    @enderror
</div>


        <button type="submit" class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
            Update Cost
        </button>
    </form>
</div>
@endsection
