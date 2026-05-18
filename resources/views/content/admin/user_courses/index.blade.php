@extends('layouts.admin')

@section('title', 'User Courses Management')

@section('content')
<div class="container mx-auto py-6 px-4">
    <h3 class="text-2xl font-bold mb-4">User Courses</h3>

    <div class="overflow-x-auto bg-white rounded-lg shadow-md">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment Info</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment Status</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($userCourses as $usercourse)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $usercourse->id }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $usercourse->email ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $usercourse->name ?? 'N/A' }}</td>

                    {{-- Payment Info --}}
                    <td class="px-6 py-4 text-sm text-gray-700">
                        <div>
                            <p><strong>Number:</strong> {{ $usercourse->payment_number ?? '-' }}</p>
                            <p><strong>Transaction ID:</strong> {{ $usercourse->transaction_id ?? '-' }}</p>
                        </div>
                    </td>

                    {{-- Payment Status --}}
                    <td class="px-6 py-4 text-sm">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                            @if($usercourse->status=='unpaid') bg-yellow-100 text-yellow-800
                            @elseif($usercourse->status=='paid') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ ucfirst($usercourse->status) }}
                        </span>
                    </td>

                    {{-- Action --}}
                    <td class="px-6 py-4 text-center space-y-2">
                        {{-- Update Payment --}}
                        <form action="{{ route('admin.orders.updateStatusCourse', $usercourse->id) }}" method="POST" class="inline-block w-full">
                            @csrf
                            <select name="status" class="form-select border-gray-300 rounded text-sm" onchange="this.form.submit()">
                                <option value="unpaid" {{ $usercourse->status=='unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="paid" {{ $usercourse->status=='paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </form>

                        {{-- Delete Button --}}
                        <form action="{{ route('admin.orders.deleteCourse', $usercourse->id) }}" method="POST" class="inline-block w-full" onsubmit="return confirm('Are you sure you want to delete this record?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1 rounded shadow w-full">
                                <i class="bi bi-trash3-fill me-1"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($userCourses->isEmpty())
            <div class="p-4 text-center text-gray-500">No user courses found.</div>
        @endif
    </div>
</div>
@endsection
