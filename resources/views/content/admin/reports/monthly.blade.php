@extends('layouts.admin')

@section('title', 'Monthly Finance Report')
@section('page-title', 'Monthly Finance Report')

@section('content')
<div class="bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold mb-4">Monthly Report</h2>

    <!-- Month Selector Form -->
    <form method="GET" action="{{ route('reports.monthly') }}" class="mb-6 flex gap-2">
        <select name="month" class="form-select border p-2 rounded">
            @foreach($months as $month)
                <option value="{{ $month }}" {{ $selectedMonth == $month ? 'selected' : '' }}>
                    {{ $month }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">View</button>
    </form>

    <!-- Report Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-blue-100 p-4 rounded shadow">
            <h3 class="text-lg font-bold text-blue-700">Total Official Costs ({{ $selectedMonth }})</h3>
            <p class="text-2xl font-semibold">{{ number_format($monthlyCosts, 2) }} ৳</p>
        </div>

        <div class="bg-green-100 p-4 rounded shadow">
            <h3 class="text-lg font-bold text-green-700">Total Student Payments ({{ $selectedMonth }})</h3>
            <p class="text-2xl font-semibold">{{ number_format($monthlyPayments, 2) }} ৳</p>
        </div>

        <div class="bg-yellow-100 p-4 rounded shadow">
            <h3 class="text-lg font-bold text-yellow-700">Balance</h3>
            <p class="text-2xl font-semibold">{{ number_format($balance, 2) }} ৳</p>
        </div>
    </div>
</div>
@endsection
