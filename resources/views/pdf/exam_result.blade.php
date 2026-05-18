<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Official Exam Result - {{ $result->exam->title ?? 'Report' }}</title>
    <style>
        /* PDF এর জন্য ফ্রন্ট সাপোর্ট */
        @font-face {
            font-family: 'DejaVu Sans';
            src: url('{{ public_path('fonts/DejaVuSans.ttf') }}') format('truetype');
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        .container {
            padding: 30px;
        }

        /* হেডার ডিজাইন */
        .header {
            text-align: center;
            border-bottom: 3px solid #0d6efd;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }

        .header img {
            height: 70px;
            margin-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            color: #0d6efd;
            font-size: 26px;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0;
            font-size: 14px;
            color: #555;
        }

        .report-title {
            text-align: center;
            background: #f0f4f8;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 25px;
            font-weight: bold;
            font-size: 18px;
            color: #2c3e50;
        }

        /* স্টুডেন্ট ইনফো কার্ড */
        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }

        .info-column {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }

        .info-item {
            margin-bottom: 8px;
            font-size: 13px;
        }

        .info-item strong {
            color: #555;
            width: 120px;
            display: inline-block;
        }

        /* রেজাল্ট টেবিল */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background-color: #0d6efd;
            color: white;
            text-align: left;
            padding: 12px;
            font-size: 13px;
        }

        td {
            border: 1px solid #dee2e6;
            padding: 10px;
            font-size: 13px;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* স্ট্যাটাস ব্যাজ */
        .status-pass {
            color: #198754;
            font-weight: bold;
        }

        /* ফুটার এবং সিগনেচার */
        .footer {
            margin-top: 50px;
        }

        .signature-table {
            width: 100%;
            margin-top: 60px;
        }

        .signature-box {
            text-align: center;
            border-top: 1px solid #333;
            width: 200px;
            padding-top: 5px;
            font-size: 12px;
        }

        .watermark {
            position: absolute;
            top: 40%;
            left: 25%;
            transform: rotate(-45deg);
            font-size: 80px;
            color: rgba(13, 110, 253, 0.05);
            z-index: -1;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="watermark">HEA ACADEMY</div>

        <div class="header">
            <img src="{{ public_path('images/hea.png') }}" alt="Academy Logo">
            <h1>Hanif English Academy</h1>
            <p>DUET School,
                Monir Chemical Road ,Gazipur</p>
            <p>Contact: +880 1408-098261 | Email: support@hanifenglishacademy.com</p>
        </div>

        <div class="report-title">
            ACADEMIC TRANSCRIPT (MCQ + WRITTEN)
        </div>

        <div class="info-section">
            <div class="info-column">
                <div class="info-item"><strong>Student Name:</strong>
                    {{ $result->guest_name ?? ($result->student->name ?? 'N/A') }}</div>
                <div class="info-item"><strong>Email Address:</strong>
                    {{ $result->guest_email ?? ($result->student->email ?? 'N/A') }}</div>
                <div class="info-item"><strong>Phone Number:</strong>
                    {{ $result->guest_phone ?? ($result->student->phone ?? 'N/A') }}</div>
            </div>
            <div class="info-column" style="padding-left: 40px;">
                <div class="info-item"><strong>Exam Title:</strong> {{ $result->exam->title ?? 'N/A' }}</div>
                <div class="info-item"><strong>Grade/Class:</strong>
                    {{ $result->grade ?? ($result->student->grade ?? 'N/A') }}</div>
                <div class="info-item"><strong>Date:</strong> {{ date('d M, Y') }}</div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 60%;">Assessment Description</th>
                    <th style="text-align: center;">Maximum Marks</th>
                    <th style="text-align: center;">Marks Obtained</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Combined Assessment (MCQ + Written)</td>
                    <td style="text-align: center; font-weight: bold;">
                        {{ $result->exam->questions->sum('marks') ?? 0 }}</td>

                    <td style="text-align: center; font-weight: bold;">
                        {{ $result->marks ?? ($result->student->marks ?? 'N/A') }}</td>

                </tr>
            </tbody>
            <tfoot>
                <tr style="background: #f1f1f1; font-weight: bold;">
                    <td style="text-align: right;">Final Achievement:</td>
                    <td colspan="2" style="text-align: center; color: #0d6efd; font-size: 15px;">
                        {{ $result->exam->questions->sum('marks') ?? 0 }} Out of
                        {{ $result->marks ?? ($result->student->marks ?? 'N/A') }}
                    </td>
                </tr>
            </tfoot>
        </table>

        <table class="signature-table">
            <tr>
                <td style="border: none; text-align: left;">
                    <div class="signature-box">Controller of Examinations</div>
                </td>
                <td style="border: none; text-align: right;">
                    <div class="signature-box" style="margin-left: auto;">Director / Principal</div>
                </td>
            </tr>
        </table>

        <div
            style="margin-top: 30px; text-align: center; font-size: 11px; color: #888; border-top: 1px dashed #ccc; padding-top: 10px;">
            This is a computer-generated document. No signature is required for digital verification.
        </div>
    </div>

</body>

</html>
