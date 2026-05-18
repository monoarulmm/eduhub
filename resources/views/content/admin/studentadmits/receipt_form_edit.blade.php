@extends('layouts.admin')

@section('title', 'Edit Payment Receipt')
@section('page-title', 'Edit Payment Receipt')

@section('content')
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

        <h2 class="text-lg font-bold mb-4">Edit Payment Receipt</h2>

        {{-- Payment form --}}
        <form id="receiptForm" method="POST" action="{{ route('paymentreceipts.updatePdf', $payment->id) }}">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <!-- Student Info (readonly) -->
                <div>
                    <label class="block text-sm font-medium">Student</label>
                    <input type="text" readonly class="w-full border p-2 rounded bg-gray-50"
                        value="{{ $payment->student->name }}">
                </div>

                <div>
                    <label class="block text-sm font-medium">Student ID</label>
                    <input id="stu_id_field" type="text" readonly class="w-full border p-2 rounded bg-gray-50"
                        value="{{ $payment->student->stu_id }}">
                </div>
                <div>
                    <label class="block text-sm font-medium">Course</label>
                    <input id="stu_id_field" type="text" readonly class="w-full border p-2 rounded bg-gray-50"
                        value="{{ $payment->student->course }}">
                </div>
                <div>
                    <label class="block text-sm font-medium">Batch</label>
                    <input id="stu_id_field" type="text" readonly class="w-full border p-2 rounded bg-gray-50"
                        value="{{ $payment->student->batch }}">
                </div>

               

                <!-- Payment Fields -->
                <div>
                    <label class="block text-sm font-medium">Amount (৳)</label>
                    <input name="amount" type="number" step="0.01" required class="w-full border p-2 rounded"
                        value="{{ old('amount', $payment->amount) }}">
                </div>

                <div>
                    <label class="block text-sm font-medium">Payment Date</label>
                    <input name="payment_date" type="date" required class="w-full border p-2 rounded"
                        value="{{ old('payment_date', \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d')) }}">

                </div>

                <div>
                    <label class="block text-sm font-medium">Payment Method</label>
                    <select name="payment_method" required class="w-full border p-2 rounded">
                        @foreach (['Cash', 'Bkash', 'Nagad', 'Bank', 'Card'] as $method)
                            <option value="{{ $method }}" {{ $payment->payment_method == $method ? 'selected' : '' }}>
                                {{ $method }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label class="block text-sm font-medium">Reference / Transaction ID (optional)</label>
                    <input name="reference" class="w-full border p-2 rounded"
                        value="{{ old('reference', $payment->reference) }}">
                </div>

                <div class="md:col-span-3">
                    <label class="block text-sm font-medium">Notes (optional)</label>
                    <textarea name="notes" rows="3" class="w-full border p-2 rounded">{{ old('notes', $payment->notes) }}</textarea>
                </div>
            </div>

            <!-- Buttons -->
            <div class="mt-4 flex gap-2">
                <input type="hidden" name="action" id="actionField" value="download">
                <button type="button" id="downloadBtn" class="bg-green-600 text-white px-4 py-2 rounded">
                    Update & Download PDF
                </button>
                <button type="button" id="printBtn" class="bg-purple-600 text-white px-4 py-2 rounded">
                    Update & Print PDF
                </button>
                <a href="{{ route('studentadmits.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancel</a>
            </div>
        </form>
    </div>

    <script>
        const form = document.getElementById('receiptForm');
        const actionField = document.getElementById('actionField');

        document.getElementById('downloadBtn').addEventListener('click', function() {
            actionField.value = 'download';
            form.target = '_self';
            form.submit();
        });

        document.getElementById('printBtn').addEventListener('click', function() {
            actionField.value = 'print';
            form.target = '_blank';
            form.submit();
        });
    </script>
@endsection
