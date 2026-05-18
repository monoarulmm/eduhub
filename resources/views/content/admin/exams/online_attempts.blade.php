@extends('layouts.admin')

@section('content')
<div class="container mx-auto py-10">
    <h3 class="text-2xl font-bold mb-6">💰 Exam Attempts</h3>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">#ID</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Exam</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Guest Name</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Payment Number</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Transaction ID</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($attempts as $attempt)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-2 text-sm text-gray-700">{{ $attempt->id }}</td>
                    <td class="px-4 py-2 text-sm text-gray-700">{{ $attempt->exam->title ?? '-' }}</td>
                    <td class="px-4 py-2 text-sm text-gray-700">{{ $attempt->guest_name }}</td>
                    <td class="px-4 py-2 text-sm text-gray-700">{{ $attempt->guest_phone }}</td>
                    <td class="px-4 py-2 text-sm text-gray-700">{{ $attempt->payment_number }}</td>
                    <td class="px-4 py-2 text-sm text-gray-700">{{ $attempt->transaction_id }}</td>
                    <td class="px-4 py-2">
                        @if($attempt->payment_status == 'paid')
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Paid</span>
                        @elseif($attempt->payment_status == 'pending')
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 flex flex-col gap-2">
                        {{-- Update Status --}}
                        <form action="{{ route('admin.exam.attempt.update-status', $attempt->id) }}" method="POST" class="flex gap-2">
                            @csrf
                            <select name="payment_status" class="border border-gray-300 rounded px-2 py-1 text-sm">
                                <option value="pending" {{ $attempt->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $attempt->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-3 py-1 rounded">
                                Update
                            </button>
                        </form>

                        {{-- Delete --}}
                        <form action="{{ route('admin.exam.attempt.delete', $attempt->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this attempt?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-3 py-1 rounded w-full">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
