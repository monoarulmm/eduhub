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

    {{-- ✅ Header + Add Button --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-3">
        <h2 class="text-lg sm:text-xl font-bold">All Official Costs</h2>
        <a href="{{ route('official_costs.create') }}"
            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm sm:text-base font-medium rounded hover:bg-blue-700 transition">
            + Add New
        </a>
    </div>

    {{-- Desktop / Laptop View (Table) --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full border border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-3 py-2 text-sm">ID</th>
                    <th class="border px-3 py-2 text-sm">Title</th>          
                    <th class="border px-3 py-2 text-sm">Fee Type</th>
                    <th class="border px-3 py-2 text-sm">Description</th>
                    <th class="border px-3 py-2 text-sm">Amount</th>
                    <th class="border px-3 py-2 text-sm">Month</th>
                    <th class="border px-3 py-2 text-sm">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($costs as $cost)
                <tr class="hover:bg-gray-50">
                    <td class="border px-3 py-2 text-center">{{ $cost->id }}</td>
                    <td class="border px-3 py-2">{{ $cost->title }}</td>
               
                    <td class="border px-3 py-2">{{ $cost->fee_type }}</td>
                    <td class="border px-3 py-2">{{ $cost->fee_desc }}</td>
                    <td class="border px-3 py-2 text-right">{{ number_format($cost->amount, 2) }}</td>
                    <td class="border px-3 py-2">{{ $cost->month }}</td>
                    <td class="border px-3 py-2 flex flex-col sm:flex-row gap-2 justify-center">
                        <a href="{{ route('official_costs.edit', $cost) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-center">Edit</a>
                        <form action="{{ route('official_costs.destroy', $cost) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Are you sure?')" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded w-full">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Mobile / Tablet View (Cards) --}}
    <div class="grid grid-cols-1 gap-4 md:hidden">
        @foreach($costs as $cost)
        <div class="border rounded-lg p-4 shadow-sm bg-gray-50">
            <h3 class="font-semibold text-lg mb-2">#{{ $cost->id }} - {{ $cost->title }}</h3>
     
            <p class="text-sm"><strong>Fee Type:</strong> {{ $cost->fee_type }}</p>
            <p class="text-sm"><strong>Description:</strong> {{ $cost->fee_desc }}</p>
            <p class="text-sm"><strong>Amount:</strong> {{ number_format($cost->amount, 2) }}</p>
            <p class="text-sm"><strong>Month:</strong> {{ $cost->month }}</p>

            <div class="mt-3 flex gap-2">
                <a href="{{ route('official_costs.edit', $cost) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-center flex-1">Edit</a>
                <form action="{{ route('official_costs.destroy', $cost) }}" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Are you sure?')" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded w-full">
                        Delete
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $costs->links() }}
    </div>
</div>
@endsection
