<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Payment Receipt (Office & Student Copy)</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 5px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            color: #000;
            background: #fff;
            position: relative;
        }

        /* ====== Common Section ====== */
        .receipt-box {
            position: relative;
            min-height: 460px;
            border: 1px solid #000;
            padding: 4px;
            overflow: hidden;
        }

        /* ====== Watermark ====== */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 350px;
            height: 350px;
            background-repeat: no-repeat;
            background-position: center center;
            background-size: contain;
            opacity: 0.05;
            transform: translate(-50%, -50%);
            z-index: 0;
        }

        /* Office copy watermark */
        .office-copy .watermark {
            background-image: url('{{ public_path('images/hea.png') }}');
        }

        /* Student copy watermark */
        .student-copy .watermark {
            background-image: url('{{ public_path('images/hea.png') }}');
        }

        /* ===== Header ===== */
        .copy-label {
            text-align: right;
            font-weight: bold;
            font-size: 10px;
            margin-bottom: 2px;
        }

        .header {
            text-align: center;
            border-bottom: 1px solid #000;
            padding-bottom: 2px;
            margin-bottom: 4px;
            position: relative;
            z-index: 1;
        }

        .header img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .header h2 {
            margin: 0;
            font-size: 12px;
        }

        .header p {
            margin: 1px 0;
            font-size: 9px;
        }

        .header h6 {
            margin: 3px 0;
            font-size: 10px;
            font-weight: bold;
        }

        /* ===== Student Section ===== */
        .student-section {
            width: 100%;
            position: relative;
            margin-bottom: 10px;
            padding-bottom: 35px;
            z-index: 1;
        }

        .student-info-details {
            width: 70%;
        }

        .student-info-details h2 {
            font-size: 14px;
            color: #0a3d62;
            margin-bottom: 5px;
        }

        .student-info-details p {
            margin: 2px 0;
            font-size: 10px;
        }

        .student-info-photo {
            position: absolute;
            right: 0;
            top: 0;
            width: 90px;
            height: 100px;
            border: 1.5px solid #0a3d62;
            border-radius: 4px;
            object-fit: cover;
        }

        /* ===== Table ===== */
        table.inner-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
            font-size: 9px;
            z-index: 1;
            position: relative;
        }

        table.inner-table th,
        table.inner-table td {
            border: 1px solid #666;
            padding: 3px 5px;
            vertical-align: middle;
        }

        table.inner-table thead {
            background: #e9ecef;
        }

        .total-row {
            font-weight: bold;
            background: #f1f1f1;
        }

        /* ===== Signatures ===== */
        .signatures {
            position: relative;
            margin-top: 60px;
            height: 100px;
            z-index: 1;
        }

        .student-signature {
            position: absolute;
            left: 50px;
            bottom: 0;
            text-align: center;
            width: 35%;
        }

        .institute-signature {
            position: absolute;
            right: 50px;
            bottom: 0;
            text-align: center;
            width: 35%;
        }

        .signature-img {
            width: 130px;
            height: 55px;
            object-fit: contain;
            display: block;
            margin: 0 auto;
            border-bottom: 1px solid #000;
        }

        .signature-label {
            margin-top: 6px;
            font-size: 10px;
            font-weight: bold;
        }

        /* ===== Footer ===== */
        .footer {
            border-top: 1px dashed #777;
            text-align: center;
            margin-top: 5px;
            padding-top: 3px;
            font-size: 8px;
            color: #555;
            z-index: 1;
            position: relative;
        }
    </style>
</head>

<body>

    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <!-- Office Copy -->
            <td style="width:49%; vertical-align:top;" class="receipt-box office-copy">
                <div class="watermark"></div>

                <div class="copy-label">Office Copy</div>
                <div class="header">
                    <img src="{{ public_path('images/hea.png') }}" alt="Logo">
                    <h1>HANIF ENGLISH ACADEMY</h1>
                    <p>Monir Chemicel Road DUET-Gazipur 1707</p>
                    <p>Contact: +880 1601612745 | www.hanifenglishacademy.com</p>
                    <h6>Payment Receipt</h6>
                </div>

                <div class="student-section">
                    <div class="student-info-details">
                        <h2>{{ $student->name }}</h2>
                        <p><strong>ID:</strong> {{ $student->stu_id }}</p>
                        <p><strong>Course:</strong> {{ $student->course->name ?? '-' }}</p>
                        <p><strong>Batch:</strong> {{ $student->Batch->name ?? '-' }}</p>
                        <p><strong>Date:</strong> {{ $payment->paid_at?->format('d-m-Y') }}</p>
                    </div>

                    @php
                        // Image logic for DomPDF
                        $photoPath = $student->image
                            ? storage_path('app/public/' . $student->image)
                            : public_path('images/profile.jpg');
                        if (!file_exists($photoPath)) {
                            $photoPath = public_path('images/profile.jpg');
                        }
                    @endphp
                    <img src="{{ $photoPath }}" class="student-info-photo" alt="Student Photo">
                </div>

                <table class="inner-table">
                    <thead>
                        <tr>
                            <th>Fee Type</th>
                            <th>Amount (Tk)</th>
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
                        @foreach ($feeTypes as $key => $label)
                            @php
                                $amt = $payments->firstWhere('fee_type', $key)->amount ?? 0;
                                $total += $amt;
                            @endphp
                            <tr>
                                <td>{{ $label }}</td>
                                <td style="text-align:right;">{{ $amt ? number_format($amt, 2) : '' }}</td>
                            </tr>
                        @endforeach
                        <tr class="total-row">
                            <td>Total</td>
                            <td style="text-align:right;">{{ number_format($total, 2) }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="student-signature">
                    @php
                        $sigPath = $student->image2 ? storage_path('app/public/' . $student->image2) : null;
                    @endphp

                    @if ($sigPath && file_exists($sigPath))
                        <img src="{{ $sigPath }}" class="signature-img" alt="Student Signature">
                    @else
                        <div style="height:55px;border-bottom:1px solid #000;width:130px;margin:0 auto;"></div>
                    @endif
                    <div class="signature-label">Student Signature</div>
                </div>

                <div class="footer">Computer generated receipt. No signature required.</div>
            </td>

            <td style="width:2%;"></td>

            <!-- Student Copy -->
            <td style="width:49%; vertical-align:top;" class="receipt-box student-copy">
                <div class="watermark"></div>

                <div class="copy-label">Student Copy</div>
                <div class="header">
                    <img src="{{ public_path('images/hea.png') }}" alt="Logo">
                    <h1>HANIF ENGLISH ACADEMY</h1>
                    <p>Monir Chemicel Road DUET-Gazipur 1707</p>
                    <p>Contact: +880 1601612745 | www.hanifenglishacademy.com</p>
                    <h6>Payment Receipt</h6>
                </div>

                <div class="student-section">
                    <div class="student-info-details">
                        <h2>{{ $student->name }}</h2>
                        <p><strong>ID:</strong> {{ $student->stu_id }}</p>
                        <p><strong>Course:</strong> {{ $student->course->name ?? '-' }}</p>
                        <p><strong>Batch:</strong> {{ $student->Batch->name ?? '-' }}</p>
                        <p><strong>Date:</strong> {{ $payment->paid_at?->format('d-m-Y') }}</p>
                    </div>

                    @php
                        $photoPathStd = $student->image
                            ? storage_path('app/public/' . $student->image)
                            : public_path('images/profile.jpg');
                        if (!file_exists($photoPathStd)) {
                            $photoPathStd = public_path('images/profile.jpg');
                        }
                    @endphp
                    <img src="{{ $photoPathStd }}" class="student-info-photo" alt="Student Photo">
                </div>

                <table class="inner-table">
                    <thead>
                        <tr>
                            <th>Fee Type</th>
                            <th>Amount (Tk)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach ($feeTypes as $key => $label)
                            @php
                                $amt = $payments->firstWhere('fee_type', $key)->amount ?? 0;
                                $total += $amt;
                            @endphp
                            <tr>
                                <td>{{ $label }}</td>
                                <td style="text-align:right;">{{ $amt ? number_format($amt, 2) : '' }}</td>
                            </tr>
                        @endforeach
                        <tr class="total-row">
                            <td>Total</td>
                            <td style="text-align:right;">{{ number_format($total, 2) }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="student-signature">
                    @php
                        $sigPathStd = $student->image2 ? storage_path('app/public/' . $student->image2) : null;
                    @endphp

                    @if ($sigPathStd && file_exists($sigPathStd))
                        <img src="{{ $sigPathStd }}" class="signature-img" alt="Student Signature">
                    @else
                        <div style="height:55px;border-bottom:1px solid #000;width:130px;margin:0 auto;"></div>
                    @endif
                    <div class="signature-label">Student Signature</div>
                </div>

                <div class="footer">Computer generated receipt. No signature required.</div>
            </td>
        </tr>
    </table>

</body>

</html>
