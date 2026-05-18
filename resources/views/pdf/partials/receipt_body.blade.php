<div class="header">
    <img src="{{ public_path('uploads/logo.png') }}" alt="Logo">
    <h2>ACME Coaching Center</h2>
    <p>House #12, Road #5, Dhanmondi, Dhaka</p>
    <p>Phone: 01712-345678 | Email: info@acmecoaching.com</p>
    <h5 class="mt-2">Payment Receipt</h5>
</div>

<div class="student-info">
    <div class="student-details">
        <p><strong>Name:</strong> {{ $student->name }}</p>
        <p><strong>Student ID:</strong> {{ $student->stu_id }}</p>
        <p><strong>Course:</strong> {{ $student->course->name ?? '-' }}</p>
        <p><strong>Batch:</strong> {{ $student->batch->name ?? '-' }}</p>
        <p><strong>Date:</strong> {{ $payment->paid_at ? $payment->paid_at->format('d-m-Y') : '-' }}</p>
    </div>
    @if($student->image && file_exists(public_path($student->image)))
        <img src="{{ public_path($student->image) }}" class="student-photo">
    @else
        <img src="{{ public_path('uploads/students/default.png') }}" class="student-photo">
    @endif
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Fee Type</th>
            <th class="text-end">Amount (৳)</th>
        </tr>
    </thead>
    <tbody>
        @php
            $feeTypes = [
                'admission_fee' => 'Admission Fee',
                'form_fillup_fee' => 'Form Fill-up Fee',
                'monthly_fee' => 'Monthly Fee',
                'weekly_test_fee' => 'Weekly Test Fee',
                'exam_fee' => 'Exam Fee',
                'room_rent' => 'Room Rent',
                'hostel_fee' => 'Hostel Fee',
            ];
            $total = 0;
        @endphp

        @foreach($feeTypes as $key => $label)
            @php
                $paymentRow = $payments->firstWhere('fee_type', $key);
                $amount = $paymentRow ? $paymentRow->amount : 0;
                $total += $amount;
            @endphp
            <tr>
                <td>{{ $label }}</td>
                <td class="text-end">{{ $amount ? number_format($amount, 2) : '' }}</td>
            </tr>
        @endforeach

        <tr class="total-row">
            <td>Total</td>
            <td class="text-end">{{ number_format($total, 2) }}</td>
        </tr>
    </tbody>
</table>

<div class="signature-section">
    <div class="signature-block">
        <div class="signature-line"></div>
        <div class="signature-label">Received By (Authority)</div>
    </div>
    <div class="signature-block">
        @if($student->image2 && file_exists(public_path($student->image2)))
            <img src="{{ public_path($student->image2) }}" class="signature-line" style="border-bottom:none; object-fit:contain;">
        @else
            <div class="signature-line"></div>
        @endif
        <div class="signature-label">Student Signature</div>
    </div>
</div>

<div class="footer">
    <p>This is a computer-generated receipt. No manual signature required.</p>
</div>
