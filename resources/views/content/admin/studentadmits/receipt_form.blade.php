@extends('layouts.admin')

@section('title', 'Generate Receipt')
@section('page-title', 'Generate Payment Receipt')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-lg font-bold mb-4">Generate Payment Receipt</h2>

    {{-- Payment form --}}
    <form id="receiptForm" method="POST" action="{{ route('studentadmits.receipt.generate') }}">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            {{-- <div>
                <label class="block text-sm font-medium">Select Student</label>
                <select id="studentSelect" name="studentadmit_id" required class="w-full border p-2 rounded">
                    <option value="">-- Select student --</option>
                    @if(isset($student))
                        <option value="{{ $student->id }}" selected 
                            data-stu_id="{{ $student->stu_id }}" 
                            data-batch="{{ $student->batch->name ?? '' }}" 
                            data-course="{{ $student->course->name ?? '' }}">
                            {{ $student->name }} ({{ $student->stu_id }})
                        </option>
                    @endif
                    @foreach($students ?? [] as $s)
                        <option value="{{ $s->id }}" 
                            data-stu_id="{{ $s->stu_id }}" 
                            data-batch="{{ $s->batch->name ?? '' }}" 
                            data-course="{{ $s->course->name ?? '' }}">
                            {{ $s->name }} — {{ $s->stu_id }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium">Student ID</label>
                <input id="stu_id_field" type="text" readonly class="w-full border p-2 rounded bg-gray-50">
            </div>

            <div>
                <label class="block text-sm font-medium">Batch / Course</label>
                <input id="batch_course_field" type="text" readonly class="w-full border p-2 rounded bg-gray-50">
            </div> --}}

            <div>
                <label class="block text-sm font-medium">Amount (৳)</label>
                <input name="amount" type="number" step="0.01" required class="w-full border p-2 rounded">
            </div>

            <div>
                <label class="block text-sm font-medium">Payment Date</label>
                <input name="payment_date" type="date" required class="w-full border p-2 rounded" value="{{ date('Y-m-d') }}">
            </div>

            <div>
                <label class="block text-sm font-medium">Payment Method</label>
                <select name="payment_method" required class="w-full border p-2 rounded">
                    <option value="Cash">Cash</option>
                    <option value="Bkash">Bkash</option>
                    <option value="Nagad">Nagad</option>
                    <option value="Bank">Bank</option>
                    <option value="Card">Card</option>
                </select>
            </div>

            <div class="md:col-span-3">
                <label class="block text-sm font-medium">Reference / Transaction ID (optional)</label>
                <input name="reference" class="w-full border p-2 rounded">
            </div>

            <div class="md:col-span-3">
                <label class="block text-sm font-medium">Notes (optional)</label>
                <textarea name="notes" rows="3" class="w-full border p-2 rounded"></textarea>
            </div>
        </div>

        <div class="mt-4 flex gap-2">
            <input type="hidden" name="action" id="actionField" value="download">
            <button type="button" id="downloadBtn" class="bg-green-600 text-white px-4 py-2 rounded">Download PDF</button>
            <button type="button" id="printBtn" class="bg-purple-600 text-white px-4 py-2 rounded">Print PDF</button>
        </div>
    </form>
</div>

<script>
    // populate readonly fields when student selected
    document.getElementById('studentSelect').addEventListener('change', function(){
        var opt = this.options[this.selectedIndex];
        document.getElementById('stu_id_field').value = opt.dataset.stu_id || '';
        var batch = opt.dataset.batch || '';
        var course = opt.dataset.course || '';
        document.getElementById('batch_course_field').value = batch + (batch && course ? ' / ' : '') + course;
    });

    // handle download & print buttons:
    const form = document.getElementById('receiptForm');
    const actionField = document.getElementById('actionField');

    document.getElementById('downloadBtn').addEventListener('click', function(){
        actionField.value = 'download';
        form.target = '_self'; // same tab
        form.submit();
    });

    document.getElementById('printBtn').addEventListener('click', function(){
        actionField.value = 'print';
        form.target = '_blank'; // new tab
        form.submit();
    });
</script>
@endsection
