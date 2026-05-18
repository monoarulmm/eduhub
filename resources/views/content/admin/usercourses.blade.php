@extends('layouts.admin')

@section('title', 'Hero Section')
@section('page-title', 'Hero Section Manager')

@section('content')
<div class="container mx-auto px-2 sm:px-4 py-6">

    {{-- Page Title --}}
    <h1 class="text-2xl sm:text-3xl font-bold mb-6 text-center sm:text-left">User Courses</h1>

    {{-- Success Message --}}
    @if(session('success'))
        <div id="toast-success" class="fixed top-4 right-2 sm:right-4 bg-green-500 text-white px-4 py-2 rounded shadow-lg flex items-center z-50 text-sm sm:text-base">
            <span>{{ session('success') }}</span>
            <button class="ml-4 text-lg sm:text-xl" onclick="document.getElementById('toast-success').remove()">×</button>
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div id="toast-error" class="fixed top-4 right-2 sm:right-4 bg-red-500 text-white px-4 py-2 rounded shadow-lg flex items-center z-50 text-sm sm:text-base">
            <span>{{ session('error') }}</span>
            <button class="ml-4 text-lg sm:text-xl" onclick="document.getElementById('toast-error').remove()">×</button>
        </div>
    @endif

    {{-- User Courses Table --}}
    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full border-collapse text-sm sm:text-base w-full">
            <thead class="bg-gray-100 sticky top-0">
                <tr>
                    <th class="border px-2 sm:px-3 py-2 text-left">#</th>
                    <th class="border px-2 sm:px-3 py-2 text-left">User</th>
                    <th class="border px-2 sm:px-3 py-2 text-left">Course</th>
                    <th class="border px-2 sm:px-3 py-2 text-left">Status</th>
                    <th class="border px-2 sm:px-3 py-2 text-left">Start Date</th>
                    <th class="border px-2 sm:px-3 py-2 text-left">End Date</th>
                    <th class="border px-2 sm:px-3 py-2 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($user_courses as $key => $uc)
                    <tr class="hover:bg-gray-50">
                        <td class="border px-2 sm:px-3 py-2 text-center">{{ $key + 1 }}</td>
                        <td class="border px-2 sm:px-3 py-2">{{ $uc->user->name ?? 'N/A' }}</td>
                        <td class="border px-2 sm:px-3 py-2">{{ $uc->course->name ?? 'N/A' }}</td>
                        <td class="border px-2 sm:px-3 py-2">{{ ucfirst($uc->status) ?? 'Pending' }}</td>
                        <td class="border px-2 sm:px-3 py-2">{{ \Carbon\Carbon::parse($uc->start_date)->format('d M Y') ?? '-' }}</td>
                        <td class="border px-2 sm:px-3 py-2">{{ \Carbon\Carbon::parse($uc->end_date)->format('d M Y') ?? '-' }}</td>
                        <td class="border px-2 sm:px-3 py-2 text-center">
                            <div class="flex flex-col sm:flex-row justify-center gap-2">
                                <a href="{{ route('user_courses.edit', $uc->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-center w-full sm:w-auto text-xs sm:text-sm">Edit</a>
                                <form action="{{ route('user_courses.destroy', $uc->id) }}" method="POST" onsubmit="return confirm('Are you sure?')" class="w-full sm:w-auto">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded w-full text-xs sm:text-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-gray-500">No user courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $user_courses->links() }}
    </div>
</div>

{{-- Extra Small Screens CSS --}}
<style>
@media (max-width: 330px) {
    table, thead, tbody, th, td, tr { display: block; width: 100%; }
    thead tr { display: none; }
    td { border: none !important; padding-left: 50% !important; position: relative !important; text-align: left !important; }
    td::before {
        position: absolute;
        left: 0;
        width: 45%;
        padding-left: 0.5rem;
        font-weight: bold;
        white-space: nowrap;
    }
    td:nth-of-type(1)::before { content: "#"; }
    td:nth-of-type(2)::before { content: "User"; }
    td:nth-of-type(3)::before { content: "Course"; }
    td:nth-of-type(4)::before { content: "Status"; }
    td:nth-of-type(5)::before { content: "Start Date"; }
    td:nth-of-type(6)::before { content: "End Date"; }
    td:nth-of-type(7)::before { content: "Action"; }
    .flex-col.sm\:flex-row > * { flex: 1 1 100% !important; margin-bottom: 0.25rem; }
}
</style>
@endsection
