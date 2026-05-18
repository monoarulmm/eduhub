@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto mt-8 px-4">
    <h2 class="text-2xl font-semibold text-gray-800 mb-6">📋 Offline Exam Fee Setup</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Offline Exam Table --}}
    <div class="overflow-x-auto bg-white shadow-md rounded-lg">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100 text-gray-700 text-sm uppercase">
                <tr>
                    <th class="px-4 py-2 text-left border">Exam Title</th>
                    <th class="px-4 py-2 text-left border">Exam Date</th>
                    <th class="px-4 py-2 text-left border">Type</th>
                    <th class="px-4 py-2 text-left border">Fee (Tk)</th>
                    <th class="px-4 py-2 text-center border">Action</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700 divide-y divide-gray-200">
                @forelse($exams as $exam)
                    <tr class="hover:bg-gray-50">
                        <form action="{{ route('admin.offline_exam.updateFee', $exam->id) }}" method="POST" class="contents">
                            @csrf
                            <td class="px-4 py-2 border">{{ $exam->title }}</td>
                            <td class="px-4 py-2 border">{{ $exam->exam_date ?? 'N/A' }}</td>
                            <td class="px-4 py-2 border capitalize">{{ $exam->type }}</td>
                            <td class="px-4 py-2 border">
                                <input type="number" name="fee" step="0.01"
                                       class="w-24 md:w-32 px-2 py-1 border border-gray-300 rounded focus:outline-none focus:ring focus:ring-blue-200"
                                       value="{{ $exam->fee }}">
                            </td>
                            <td class="px-4 py-2 text-center border">
                                <button type="submit"
                                        class="bg-blue-600 text-white px-3 py-1.5 rounded hover:bg-blue-700 transition">
                                    Update
                                </button>
                            </td>
                        </form>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">No offline exams found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Divider --}}
    <div class="my-8 border-t border-gray-300"></div>

    {{-- Full Exam Discount Section --}}
    <div class="bg-white p-6 shadow-md rounded-lg">
        <h3 class="text-lg font-semibold text-gray-800 mb-3">💰 Full Exam Discount Price</h3>
        <form action="{{ route('admin.offline_exam.discount') }}" method="POST" class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
            @csrf
            <input type="number" name="full_exam_discount"
                   value="{{ $setting->full_exam_discount ?? '' }}"
                   class="w-full sm:w-60 px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring focus:ring-blue-200"
                   placeholder="e.g. 1500">
            <button type="submit"
                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                Update Discount
            </button>
        </form>
    </div>
</div>
@endsection
