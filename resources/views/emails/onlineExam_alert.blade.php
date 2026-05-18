<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #1a202c;
            padding: 20px;
            text-align: center;
            color: #ffffff;
        }

        .header img {
            max-height: 50px;
            margin-bottom: 10px;
        }

        .content {
            padding: 30px;
            line-height: 1.6;
            color: #333333;
        }

        .content h3 {
            color: #2d3748;
            margin-top: 0;
            border-bottom: 2px solid #edf2f7;
            padding-bottom: 10px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .info-table td {
            padding: 12px;
            border-bottom: 1px solid #edf2f7;
        }

        .label {
            font-weight: bold;
            color: #4a5568;
            width: 40%;
        }

        .value {
            color: #1a202c;
        }

        .footer {
            background-color: #f7fafc;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #718096;
        }

        .button {
            display: inline-block;
            padding: 12px 25px;
            background-color: #3182ce;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            font-weight: bold;
        }
    </style>
</head>
<title>New Payment Notification</title>
</head>

<body>
    <h2>নতুন পেমেন্ট রিকোয়েস্ট এসেছে</h2>
    <p>একজন পরীক্ষার্থী পেমেন্ট তথ্য সাবমিট করেছে। বিস্তারিত নিচে দেওয়া হলো:</p>

    <ul>
        <li><strong>নাম:</strong> {{ $attempt->guest_name }}</li>
        <li><strong>ফোন নম্বর:</strong> {{ $attempt->guest_phone }}</li>
        <li><strong>পেমেন্ট নম্বর:</strong> {{ $attempt->payment_number }}</li>
        <li><strong>ট্রানজেকশন আইডি:</strong> {{ $attempt->transaction_id }}</li>
        <li><strong>পরীক্ষার নাম:</strong> {{ $attempt->exam->title ?? 'N/A' }}</li>
        <li><strong>অ্যাটেম্পট কোড:</strong> {{ $attempt->attempt_code }}</li>
    </ul>

    <p>দয়া করে অ্যাডমিন প্যানেলে লগইন করে পেমেন্টটি ভেরিফাই করুন।</p>
    <center>
        <a href="{{ url('exam-attempts') }}" class="button">অ্যাডমিন প্যানেল দেখুন</a>
    </center <div class="footer">
    &copy; {{ date('Y') }} HEA All rights reserved.
    </div>
</body>

</html>
