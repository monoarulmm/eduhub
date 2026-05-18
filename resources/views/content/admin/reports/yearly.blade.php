@extends('layouts.admin')

@section('title', 'Yearly Report')
@section('page-title', 'Yearly Report')

@section('content')
<div class="bg-white shadow rounded-lg p-6">

    <form method="GET" action="{{ route('reports.yearly') }}" class="flex gap-4 mb-6">
        <div>
            <label class="block text-sm font-medium">Year</label>
            <input type="number" name="year" value="{{ $year }}" class="border rounded p-2 w-28">
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Filter</button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
        <div class="bg-gray-100 p-4 rounded">
            <h3 class="font-bold">Total Costs</h3>
            <p class="text-xl text-red-600">{{ number_format($yearlyCosts, 2) }} ৳</p>
        </div>
        <div class="bg-gray-100 p-4 rounded">
            <h3 class="font-bold">Total Payments</h3>
            <p class="text-xl text-green-600">{{ number_format($yearlyPayments, 2) }} ৳</p>
        </div>
        <div class="bg-gray-100 p-4 rounded">
            <h3 class="font-bold">Balance</h3>
            <p class="text-xl {{ $balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ number_format($balance, 2) }} ৳
            </p>
        </div>
    </div>
</div>
@endsection
