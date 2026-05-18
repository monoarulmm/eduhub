@extends('layouts.admin')
@section('title', 'All Users')

@section('content')
<div class="bg-white p-6 rounded shadow-md max-w-7xl mx-auto">
    
    {{-- Success & Error Alerts --}}
    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 border border-green-200 rounded">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-700 border border-red-200 rounded">
            {{ session('error') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-3">
        <h2 class="text-xl font-semibold text-gray-800">👥 All Users</h2>
        <a href="{{ route('users.create') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
            + Add User
        </a>
    </div>

    {{-- Responsive Table --}}
    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="min-w-full border-collapse text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="border px-4 py-2 text-left">#</th>
                    <th class="border px-4 py-2 text-left">Name</th>
                    <th class="border px-4 py-2 text-left">Email</th>
                    <th class="border px-4 py-2 text-left">Role</th>
                    <th class="border px-4 py-2 text-left">Student ID</th>
                    <th class="border px-4 py-2 text-left">Teacher ID</th>
                    <th class="border px-4 py-2 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="border px-4 py-2 font-medium text-gray-800">{{ $user->name }}</td>
                        <td class="border px-4 py-2">{{ $user->email }}</td>
                        <td class="border px-4 py-2 capitalize">
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                @if($user->role === 'admin') bg-blue-100 text-blue-700 
                                @elseif($user->role === 'teacher') bg-green-100 text-green-700
                                @else bg-gray-100 text-gray-700 @endif">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="border px-4 py-2">{{ $user->student_id ?? '-' }}</td>
                        <td class="border px-4 py-2">{{ $user->teacher_id ?? '-' }}</td>
                        <td class="border px-4 py-2 text-center">
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this user?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-gray-500">
                            No users found 😅
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
