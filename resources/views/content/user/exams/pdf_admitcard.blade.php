<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admit Card - {{ $guest->admit_code }}</title>
<style>
@font-face {
    font-family: 'DejaVu Sans';
    src: url('{{ public_path('fonts/DejaVuSans.ttf') }}') format('truetype');
}

/* Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html, body {
    margin: 0 !important;
    padding: 0 !important;
    background: #eef2f7;
    font-family: 'DejaVu Sans', sans-serif;
}

/* Wrapper */
.admit-wrapper {
    width: 620px;
    background: #ffffff;
    border: 2px solid #0d2ecb;
    border-radius: 12px;
    padding: 25px 30px;
    margin: 20px auto;
    box-shadow: 0 4px 18px rgba(0,0,0,0.12);
    position: relative;
}

/* Watermark */
/* Uncomment if needed
.watermark {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 240px;
    opacity: 0.05;
    transform: translate(-50%, -50%);
    z-index: 0;
} */

.admit-wrapper * {
    position: relative;
    z-index: 10;
}

/* Header */
.header {
    text-align: center;
    border-bottom: 2px solid #18a312;
    padding-bottom: 15px;
    margin-bottom: 20px;
}
.header .logo {
    width: 85px;
    margin-bottom: 5px;
}
.header .title h1 {
    font-size: 24px;
    font-weight: 800;
    color: #1027a5;
    text-transform: uppercase;
}
.header .title p {
    font-size: 13px;
    margin-top: 3px;
    color: #333;
}
.meta p {
    font-size: 12px;
    margin-top: 4px;
    color: #444;
}

/* Candidate Info */
.info h2 {
    font-size: 15px;
    font-weight: bold;
    color: #0b2fa3;
    border-bottom: 1px solid #0b2fa3;
    padding-bottom: 4px;
    margin-bottom: 12px;
}
.info table {
    width: 100%;
}
.info td {
    padding: 6px 0;
    font-size: 13px;
}
.label {
    width: 30%;
    font-weight: bold;
    color: #0d259f;
}

/* Exam Table */
.exam-table h2 {
    font-size: 15px;
    font-weight: bold;
    color: #04185f;
    border-bottom: 1px solid #04185f;
    padding-bottom: 4px;
    margin: 20px 0 10px;
}
.exam-table table {
    width: 100%;
    border-collapse: collapse;
}
.exam-table th, .exam-table td {
    border: 1px solid #0d2ecb;
    padding: 8px 6px;
    font-size: 12.5px;
}
.exam-table th {
    background: #0d2ecb;
    color: white;
}
.exam-table td {
    background: #fdfdfd;
}

/* Signature */
.signatures {
    margin-top: 50px;
    text-align: right;
}
.sign-line {
    width: 200px;
    border-top: 1px solid #000;
    float: right;
}
.sign-label {
    font-size: 12px;
    margin-top: 6px;
    color: #222;
}

/* Footer */
.footer {
    margin-top: 40px;
    text-align: center;
    font-size: 12px;
    color: #444;
    line-height: 1.6;
    border-top: 1px dashed #bbbbbb;
    padding-top: 10px;
}

/* Print Fix */
@media print {
    @page { margin: 0 !important; }
    html, body { background: #fff !important; }
    .admit-wrapper {
        width: 100% !important;
        margin: 0 auto !important;
        border: none !important;
        border-radius: 0 !important;
        box-shadow: none !important;
    }
}
</style>
</head>
<body>

<div class="admit-wrapper">

    <!-- Header -->
    <div class="header">
        <img src="{{ public_path('images/hea.png') }}" class="logo">
        <div class="title">
            <h1>{{ $page->title ?? 'Hanif English Academy' }}</h1>
            <p>{{ $page->address ?? 'Monir Chemical Road, DUET-Gazipur' }}</p>
            <p><strong>Admit Card</strong></p>
        </div>
        <div class="meta">
            <p><strong>Admit Code:</strong> {{ $guest->admit_code }}</p>
            <p>{{ now()->format('d M, Y') }}</p>
        </div>
    </div>

    <!-- Candidate Info -->
    <div class="info">
        <h2>Candidate Information</h2>
        <table>
            <tr><td class="label">Name:</td><td>{{ $guest->name }}</td></tr>
            <tr><td class="label">Phone:</td><td>{{ $guest->phone }}</td></tr>
            <tr><td class="label">Education:</td><td>{{ $guest->dept }}</td></tr>
        </table>
    </div>

    <!-- Exam Table -->
    <div class="exam-table">
        <h2>Selected Exams</h2>
        <table>
            <thead>
            <tr>
                <th>SL</th>
                <th>Exam Title</th>
                <th>Exam Date</th>
                <th>Time</th>
                <th>Fee (TK)</th>
            </tr>
            </thead>
            <tbody>
            @foreach($exams as $index => $exam)
                <tr>
                    <td style="text-align:center;">{{ $index + 1 }}</td>
                    <td>{{ $exam->title }}</td>
                    <td style="text-align:center;">{{ \Carbon\Carbon::parse($exam->date)->format('d M, Y') }}</td>
                    <td style="text-align:center;">2:30 PM</td>
                    <td style="text-align:right;">{{ number_format($exam->fee, 2) }}</td>
                </tr>
            @endforeach
            <tr>
                <td colspan="4" style="text-align:right; font-weight:bold;">Total Paid:</td>
                <td style="text-align:right; font-weight:bold;">{{ number_format($guest->total_fee, 2) }} TK</td>
            </tr>
            </tbody>
        </table>
    </div>

    <!-- Signature -->
    <div class="signatures">
        <div class="sign-line"></div>
        <div class="sign-label">Authorized Signature</div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p><strong>Note:</strong> Exam details will be sent via SMS.</p>
        <p><strong>You will be notified via SMS if the time changes.</strong></p>
    </div>

</div>

</body>
</html>
