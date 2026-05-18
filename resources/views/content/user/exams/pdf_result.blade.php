<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Result - {{ $guest->admit_code }}</title>

<style>
@font-face {
    font-family: 'DejaVu Sans';
    src: url('{{ public_path('fonts/DejaVuSans.ttf') }}') format('truetype');
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'DejaVu Sans', sans-serif;
    background: #eef2f7;
    font-size: 12px;
}

/* Wrapper */
.wrapper {
    width: 700px;
    margin: 20px auto;
    background: #fff;
    border: 2px solid #0d2ecb;
    border-radius: 12px;
    padding: 25px 30px;
}

/* Header */
.header {
    text-align: center;
    border-bottom: 2px solid #18a312;
    padding-bottom: 15px;
    margin-bottom: 20px;
}

.header img {
    width: 80px;
}

.header h1 {
    font-size: 24px;
    color: #1027a5;
    font-weight: bold;
}

.header p {
    font-size: 13px;
    color: #333;
}

.meta {
    margin-top: 8px;
    font-size: 12px;
}

/* Section title */
.section-title {
    font-size: 15px;
    font-weight: bold;
    color: #0b2fa3;
    border-bottom: 1px solid #0b2fa3;
    margin: 18px 0 10px;
    padding-bottom: 4px;
}

/* Info table */
.info-table {
    width: 100%;
}

.info-table td {
    padding: 6px 4px;
}

.label {
    width: 20%;
    font-weight: bold;
    color: #0d259f;
}

/* Result table */
.result-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 8px;
}

.result-table th {
    background: #0d2ecb;
    color: #fff;
    border: 1px solid #0d2ecb;
    padding: 8px;
    font-size: 12px;
}

.result-table td {
    border: 1px solid #0d2ecb;
    padding: 7px;
    text-align: center;
}

.subject {
    text-align: left;
    font-weight: bold;
}

/* Status */
.passed {
    background: #d1e7dd;
    color: #0f5132;
    padding: 3px 8px;
    border-radius: 4px;
    font-weight: bold;
}

.failed {
    background: #f8d7da;
    color: #842029;
    padding: 3px 8px;
    border-radius: 4px;
    font-weight: bold;
}

/* Footer */
.footer {
    margin-top: 40px;
    text-align: right;
}

.sign {
    width: 200px;
    border-top: 1px solid #000;
    margin-left: auto;
    padding-top: 6px;
    font-size: 12px;
}
</style>
</head>

<body>

<div class="wrapper">

    <!-- Header -->
    <div class="header">
        <img src="{{ public_path('images/hea.png') }}">
        <h1>{{ $page->title ?? 'Hanif English Academy' }}</h1>
        <p>{{ $page->address ?? 'Monir Chemical Road, DUET-Gazipur' }}</p>
        <p><strong>Academic Result</strong></p>

        <div class="meta">
            <p><strong>Admit Code:</strong> {{ $guest->admit_code }}</p>
            <p>Date: {{ now()->format('d M, Y') }}</p>
        </div>
    </div>

    <!-- Candidate Info -->
    <div class="section-title">Candidate Information</div>
    <table class="info-table">
        <tr>
            <td class="label">Name</td>
            <td>{{ $guest->name }}</td>
            <td class="label">Phone</td>
            <td>{{ $guest->phone }}</td>
        </tr>
        <tr>
            <td class="label">Department</td>
            <td colspan="3">{{ strtoupper($guest->dept) }}</td>
        </tr>
    </table>

    <!-- Results -->
    @foreach ($marksData as $examId => $examData)
        @php $exam = $resultExams[$examId] ?? null; @endphp
        @if($exam)

        <div class="section-title">Exam: {{ $exam->translated_title }}</div>

        <table class="result-table">
            <thead>
            <tr>
                <th>Subject</th>
                <th>Full</th>
                <th>MCQ</th>
                <th>Written</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
            </thead>

            <tbody>
            @foreach ($examData as $subject => $m)
                @if ($subject !== 'summary')
                <tr>
                    <td class="subject">{{ $subject }}</td>
                    <td>{{ $m['full_mark'] ?? '-' }}</td>
                    <td>{{ $m['mcq'] ?? 0 }}</td>
                    <td>{{ $m['written'] ?? 0 }}</td>
                    <td><b>{{ $m['total'] ?? 0 }}</b></td>
                    <td>
                        <span class="{{ $m['status'] === 'Passed' ? 'passed' : 'failed' }}">
                            {{ strtoupper($m['status']) }}
                        </span>
                    </td>
                </tr>
                @endif
            @endforeach
            </tbody>

            @if(isset($examData['summary']))
            <tfoot>
            <tr>
                <td colspan="4" style="text-align:right;"><b>Grand Total</b></td>
                <td><b>{{ $examData['summary']['grand_total'] }}</b></td>
                <td>
                    <span class="{{ $examData['summary']['result'] === 'Passed' ? 'passed' : 'failed' }}">
                        {{ strtoupper($examData['summary']['result']) }}
                    </span>
                </td>
            </tr>
            </tfoot>
            @endif
        </table>

        @endif
    @endforeach

    <!-- Signature -->
    <div class="footer">
        <div class="sign">Authorized Signature</div>
    </div>

</div>

</body>
</html>
