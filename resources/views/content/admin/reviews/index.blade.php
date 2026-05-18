@extends('layouts.admin')

@section('title', 'Manage Reviews')

@section('content')
<div class="container mx-auto mt-6 px-4">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Pending Reviews</h2>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded shadow">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white rounded-lg shadow border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">#</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Reviewer</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Course</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Student ID</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Comment</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Rating</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Status</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($reviews as $review)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-2 text-sm text-gray-600">{{ $loop->iteration }}</td>

                    {{-- Student --}}
                    <td class="px-4 py-2 flex items-center text-gray-700 space-x-2">
                     
                        <span>{{ $review->student?->name ?? 'N/A' }}</span>
                    </td>

                    {{-- Course --}}
                    <td class="px-4 py-2 text-gray-700">{{ $review->course?->name ?? 'N/A' }}</td>
                    <td class="px-4 py-2 text-gray-700">{{ $review->student->student_id ?? 'N/A' }}</td>

                    {{-- Rating --}}
                    <td class="px-4 py-2 text-yellow-500">
                  
                          <p>{{ $review->rating }}</p>  
                      
                    </td>

                    {{-- Comment --}}
                    <td class="px-4 py-2 text-gray-600">{{ $review->comment }}</td>

                    {{-- Status --}}
                    <td class="px-4 py-2">
                        <span class="px-2 py-1 text-xs font-semibold rounded 
                            {{ $review->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : ($review->status == 'approved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                            {{ ucfirst($review->status) }}
                        </span>
                    </td>

                    {{-- Actions --}}
                    <td class="px-4 py-2">
                        @if($review->status == 'pending')
                        <div class="flex space-x-2">
                            <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700 transition">
                                    Approve
                                </button>
                            </form>
                            <form action="{{ route('admin.reviews.reject', $review->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700 transition">
                                    Reject
                                </button>
                            </form>
                        </div>
                        @else
                            <span class="text-gray-400 text-sm">No Actions</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">No pending reviews.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
