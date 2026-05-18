@extends('layouts.admin')

@section('title', 'Official Costs')
@section('page-title', 'Official Cost Manager')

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
        <h2 class="text-lg sm:text-xl font-bold">Add Official Cost</h2>
    </div>

    {{-- Create Form --}}
    <form method="POST" action="{{ route('official_costs.store') }}" class="mb-8 space-y-4">
        @csrf
        <div>
            <label class="block font-medium mb-1">Title</label>
            <input type="text" name="title" class="w-full border rounded p-2" placeholder="Enter Name">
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
            <label class="block font-medium mb-1">Fee Description</label>
            <textarea name="fee_desc" class="w-full border rounded p-2" rows="3" placeholder="Enter Fee Description"></textarea>
        </div>

        <div>
            <label class="block font-medium mb-1">Amount</label>
            <input type="number" step="0.01" name="amount" class="w-full border rounded p-2" placeholder="Enter Amount">
        </div>

       <div>
    <label class="block text-sm font-medium mb-1">Month (Optional)</label>
    <select name="month" class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300">
        <option value="">-- Select Month --</option>
        <option value="January">January</option>
        <option value="February">February</option>
        <option value="March">March</option>
        <option value="April">April</option>
        <option value="May">May</option>
        <option value="June">June</option>
        <option value="July">July</option>
        <option value="August">August</option>
        <option value="September">September</option>
        <option value="October">October</option>
        <option value="November">November</option>
        <option value="December">December</option>
    </select>
</div>


        <button type="submit" class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded w-full sm:w-auto">
            Save Cost
        </button>
    </form>


   
</div>
@endsection
