@extends('layouts.admin')

@section('title', 'Students')
@section('page-title', 'Student List')

@section('content')
    <div class="max-w-7xl mx-auto p-4 sm:p-6 bg-white shadow rounded">

        <h2 class="text-xl sm:text-2xl font-bold mb-4">Student List</h2>

        <!-- 🔍 Search, Filter & PDF Buttons -->
        <form method="GET" action="{{ route('studentadmits.index') }}"
            class="mb-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-6 gap-3">

            <!-- Search -->
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Name, ID, Phone, Email"
                class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500">

            <!-- Batch Filter -->
            <select name="batch" class="w-full border rounded p-2">
                <option value="">All Batches</option>
                @foreach ($batchess as $batch)
                    <option value="{{ $batch->id }}" {{ request('batch') == $batch->id ? 'selected' : '' }}>
                        {{ $batch->name }}
                    </option>
                @endforeach
            </select>

            <!-- Course Filter -->
            <select name="course" class="w-full border rounded p-2">
                <option value="">All Courses</option>
                @foreach ($coursess as $course)
                    <option value="{{ $course->id }}" {{ request('course') == $course->id ? 'selected' : '' }}>
                        {{ $course->name }}
                    </option>
                @endforeach
            </select>

            <!-- Apply Filter -->
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white rounded p-2 transition-colors">
                Apply
            </button>

            <!-- PDF Buttons -->
            <a href="{{ route('studentadmits.exportPdf', array_merge(request()->all(), ['action' => 'download'])) }}"
                class="bg-green-600 hover:bg-green-700 text-white rounded p-2 text-center">
                Download PDF
            </a>
            <a href="{{ route('studentadmits.exportPdf', array_merge(request()->all(), ['action' => 'print'])) }}"
                class="bg-purple-600 hover:bg-purple-700 text-white rounded p-2 text-center">
                Print PDF
            </a>
        </form>

        <!-- Student Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full border text-sm sm:text-base">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-2 sm:px-3 py-2 text-left">#</th>
                        <th class="border px-2 sm:px-3 py-2 text-left">Name</th>
                        <th class="border px-2 sm:px-3 py-2 text-left">Student ID</th>
                        <th class="border px-2 sm:px-3 py-2 text-left">Phone</th>
                        <th class="border px-2 sm:px-3 py-2 text-left">Action</th>
                        <th class="border px-2 sm:px-3 py-2 text-left">Payment_Recipt</th>
                        <th class="border px-2 sm:px-3 py-2 text-left">Payment</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        @php
                            $payment = $student->paymentReceipts->first(); // latest / first payment
                        @endphp

                        <tr class="hover:bg-gray-50">
                            <td class="border px-2 sm:px-3 py-2">
                                {{ $loop->iteration + ($students->currentPage() - 1) * $students->perPage() }}
                            </td>
                            <td class="border px-2 sm:px-3 py-2">{{ $student->name }}</td>
                            <td class="border px-2 sm:px-3 py-2">{{ $student->stu_id }}</td>
                            <td class="border px-2 sm:px-3 py-2">{{ $student->phone }}</td>
                            {{-- <td class="border px-2 sm:px-3 py-2 flex flex-col sm:flex-row gap-2">
                                <!-- Edit -->
                                <a href="{{ route('studentadmits.edit', $student->id) }}"
                                    class="bg-yellow-500 text-white px-2 py-1 rounded text-xs sm:text-sm text-center">Edit</a>

                                <!-- Delete -->
                                <form action="{{ route('studentadmits.destroy', $student->id) }}" method="POST"
                                    class="inline-block">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Are you sure?')"
                                        class="bg-red-600 text-white px-2 py-1 rounded text-xs sm:text-sm text-center">Delete</button>
                                </form>

                                <!-- PDF Download -->
                                <a href="{{ route('studentadmits.singlePdf', ['id' => $student->id, 'action' => 'download']) }}"
                                    class="bg-green-600 text-white px-2 py-1 rounded text-xs sm:text-sm text-center">
                                    Download PDF
                                </a>

                                <!-- PDF Print -->
                                <a href="{{ route('studentadmits.singlePdf', ['id' => $student->id, 'action' => 'print']) }}"
                                    class="bg-purple-600 text-white px-2 py-1 rounded text-xs sm:text-sm text-center"
                                    target="_blank">
                                    Print PDF
                                </a>
                                <a href="{{ route('studentadmits.receipt.for_student', $student->id) }}"
                                    class="bg-indigo-600 text-white px-2 py-1 rounded text-xs">Receipt</a>



                            </td> --}}


                            <td class="border px-2 sm:px-3 py-2 flex flex-col sm:flex-row gap-2">
                                <!-- Existing buttons -->
                                <a href="{{ route('studentadmits.edit', $student->id) }}"
                                    class="bg-yellow-500 text-white px-2 py-1 rounded text-xs sm:text-sm text-center">Edit</a>

                                <form action="{{ route('studentadmits.destroy', $student->id) }}" method="POST"
                                    class="inline-block">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Are you sure?')"
                                        class="bg-red-600 text-white px-2 py-1 rounded text-xs sm:text-sm text-center">Delete</button>
                                </form>

                                <a href="{{ route('studentadmits.singlePdf', ['id' => $student->id, 'action' => 'download']) }}"
                                    class="bg-green-600 text-white px-2 py-1 rounded text-xs sm:text-sm text-center">
                                    Download PDF
                                </a>

                                <a href="{{ route('studentadmits.singlePdf', ['id' => $student->id, 'action' => 'print']) }}"
                                    class="bg-purple-600 text-white px-2 py-1 rounded text-xs sm:text-sm text-center"
                                    target="_blank">
                                    Print PDF
                                </a>
                            </td>
                            <td class="border px-2 sm:px-3 py-2 ">

                                @if ($payment)
                                    <!-- Payment already exists → Edit/Update -->
                                    <a href="{{ route('paymentreceipts.edit', $payment->id) }}"
                                        class="bg-orange-600 text-white px-2 py-1 rounded text-xs sm:text-sm text-center">
                                        Edit Payment
                                    </a>

                                    <!-- New payment yet → Add -->
                                    <a href="{{ route('studentadmits.receipt.for_student', $student->id) }}"
                                        class="bg-indigo-600 text-white px-2 py-1 rounded text-xs sm:text-sm text-center">
                                        New Add Payment
                                    </a>
                                @else
                                    <!-- No payment yet → Add -->
                                    <a href="{{ route('studentadmits.receipt.for_student', $student->id) }}"
                                        class="bg-indigo-600 text-white px-2 py-1 rounded text-xs sm:text-sm text-center">
                                        Add Payment
                                    </a>
                                @endif



                            </td>

                            <td class="border px-2 sm:px-3 py-2">
                                {{ number_format($student->payment_receipts_sum_amount, 2) ?? '0.00' }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-500">No students found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $students->appends(request()->query())->links('pagination::tailwind') }}
        </div>
    </div>
@endsection
