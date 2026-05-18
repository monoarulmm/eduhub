@extends('layouts.admin')

@section('title', 'Add Payment')
@section('content')
    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow mt-6">
        <h2 class="text-2xl font-bold mb-6">Add Payment for {{ $student->name }}</h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 mb-6 rounded">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('payments.store', $student) }}" method="POST" class="space-y-4">
            @csrf

            <!-- Fee Type -->
            <div>
                <label class="block text-sm font-medium mb-1">Fee Type</label>
                <select name="fee_type" class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300"
                    required>
                    <option value="">-- Select Fee Type --</option>
                    <option value="admission_fee">Admission Fee</option>
                    <option value="monthly_fee">Room Rent Fee</option>
                    <option value="form_fillup_fee">Form Fill-up Fee</option>
                    <option value="exam_fee">Exam Fee</option>
                    <option value="weekly_test_fee">Weekly Test Fee</option>
                    <option value="weekly_test_fee">Model Test Fee</option>
                    <option value="weekly_test_fee">Green Card fee</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <!-- Amount -->
            <div>
                <label class="block text-sm font-medium mb-1">Amount</label>
                <input type="number" name="amount" step="0.01"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" required>
            </div>

            <!-- Year -->
            <div>
                <label class="block text-sm font-medium mb-1">Year</label>
                <input type="number" name="year" value="{{ date('Y') }}"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300" required>
            </div>

            <!-- Month -->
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

            <!-- Week -->
            <div>
                <label class="block text-sm font-medium mb-1">Week (Optional)</label>
                <input type="number" name="week" min="1" max="4"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300">
            </div>

            <!-- Paid At -->
            <div>
                <label class="block text-sm font-medium mb-1">Payment Date</label>
                <input type="date" name="paid_at" value="{{ date('Y-m-d') }}"
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300">
            </div>

            <!-- Payment Method -->
            <div>
                <label class="block text-sm font-medium mb-1">Payment Method (Optional)</label>
                <input type="text" name="payment_method" placeholder="Cash, Bkash, Bank..."
                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300">
            </div>

            <!-- Buttons -->
            <div class="flex space-x-2 mt-4">
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Save
                    Payment</button>
                <a href="{{ route('payments.index', $student) }}"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back</a>
            </div>
        </form>
    </div>
@endsection
