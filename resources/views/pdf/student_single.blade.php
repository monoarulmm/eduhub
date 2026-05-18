<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Certificate - {{ $student->name }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 20mm;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            background: #ffffff;
            color: #222;
            margin: 0;
            padding: 0;
        }

        .certificate-container {
            border: 6px double #0a3d62;
            padding: 25px 30px 120px;
            background: #fdfdfd;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.15);
            min-height: 95vh;
            position: relative;
            overflow: hidden;
        }

        /* ===== Watermark ===== */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 350px;
            opacity: 0.08;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .watermark img {
            width: 100%;
            object-fit: contain;
        }

        /* ===== Header ===== */
        .institute-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .institute-header img.logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 5px;
        }

        .institute-header h1 {
            font-size: 22px;
            margin: 5px 0;
            text-transform: uppercase;
            color: #0a3d62;
            letter-spacing: 1px;
        }

        .institute-header p {
            font-size: 11px;
            margin: 2px 0;
            color: #555;
        }

        /* ===== Student Info ===== */
        .student-section {
            position: relative;
            margin-bottom: 15px;
            padding-bottom: 35px;
        }

        .student-details {
            width: 70%;
        }

        .student-details h2 {
            font-size: 16px;
            color: #0a3d62;
            margin-bottom: 5px;
        }

        .student-details p {
            margin: 2px 0;
            font-size: 11px;
        }

        .student-photo {
            position: absolute;
            right: 0;
            top: 0;
            width: 100px;
            height: 120px;
            border: 1px solid #0a3d62;
            border-radius: 4px;
            object-fit: cover;
        }

        /* ===== Table ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #aaa;
            padding: 6px 10px;
            text-align: left;
            font-size: 11px;
        }

        th {
            background: #f3f8ff;
            color: #0a3d62;
            width: 35%;
        }

        /* ===== Date ===== */
        .date {
            text-align: right;
            font-size: 10px;
            margin-top: 12px;
            color: #333;
        }

        /* ===== Signatures ===== */
        .signatures {
            position: relative;
            margin-top: 60px;
            height: 100px;
        }

        /* Left signature (student) */
        .student-signature {
            position: absolute;
            left: 50px;
            bottom: 0;
            text-align: center;
            width: 35%;
        }

        /* Right signature (institute) */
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
    </style>
</head>

<body>
    <div class="certificate-container">
        <!-- Watermark -->
        <div class="watermark">
            <img src="{{ public_path('images/hea.png') }}" alt="Watermark">
        </div>

        <!-- Header -->
        <div class="institute-header">
            <img src="{{ public_path('images/hea.png') }}" class="logo" alt="Institute Logo">
            <h1>HANIF ENGLISH ACADEMY</h1>
            <p>Monir Chemicel Road DUET-Gazipur 1707</p>
            <p>Contact: +880 1601612745 | www.hanifenglishacademy.com</p>
        </div>

        <!-- Student Info -->
        <div class="student-section">
            <div class="student-details">
                <h2>{{ $student->name }}</h2>
                <p><strong>Student ID:</strong> {{ $student->stu_id }}</p>
                <p><strong>Course:</strong> {{ $student->course->name ?? 'English ' }}</p>
                <p><strong>Batch:</strong> {{ $student->batch->name ?? '-' }}</p>
            </div>

            @php
                // Storage path logic for PDF
                $studentPhoto = $student->image
                    ? storage_path('app/public/' . $student->image)
                    : public_path('images/profile.jpg');

                // যদি ফাইলটি না থাকে তবে ডিফল্ট ইমেজ দেখাবে
                if (!file_exists($studentPhoto)) {
                    $studentPhoto = public_path('images/profile.jpg');
                }
            @endphp

            <img src="{{ $studentPhoto }}" class="student-photo" alt="Student Photo">
        </div>
        <!-- Info Table -->
        <table>
            <tr>
                <th>Date of Birth</th>
                <td>{{ $student->date }}</td>
            </tr>
            <tr>
                <th>Phone</th>
                <td>{{ $student->phone }}</td>
            </tr>
            <tr>
                <th>Father’s Name</th>
                <td>{{ $student->f_name }}</td>
            </tr>
            <tr>
                <th>Mother’s Name</th>
                <td>{{ $student->m_name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Guardian Phone</th>
                <td>{{ $student->g_phone ?? '-' }}</td>
            </tr>
            <tr>
                <th>National ID</th>
                <td>{{ $student->n_id ?? '-' }}</td>
            </tr>
            <tr>
                <th>Birth Certificate</th>
                <td>{{ $student->b_id ?? '-' }}</td>
            </tr>
        </table>

        <div class="date">Issued on: {{ now()->format('d M Y') }}</div>

        <!-- Signatures -->
        <div class="signatures">
            <div class="student-signature">
                @php
                    $signaturePath = $student->image2 ? storage_path('app/public/' . $student->image2) : null;
                @endphp

                @if ($signaturePath && file_exists($signaturePath))
                    <img src="{{ $signaturePath }}" class="signature-img" alt="Signature">
                @else
                    <div style="height:55px;border-bottom:1px solid #000;width:130px;margin:0 auto;"></div>
                @endif
                <div class="signature-label">Student Signature</div>
            </div>

            <div class="institute-signature">
                <div style="height:55px;border-bottom:1px solid #000;width:130px;margin:0 auto;"></div>
                <div class="signature-label">Authorized Signature</div>
            </div>
        </div>
    </div>
</body>

</html>
