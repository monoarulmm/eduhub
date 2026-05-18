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

<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset('https://hanifenglishacademy.com/images/hea.png') }}" alt="HEA">
            <h2>Payment Notification</h2>
        </div>

        <div class="content">
            <h3>নতুন পেমেন্ট রিকোয়েস্ট এসেছে</h3>
            <p>আপনার সিস্টেমে একজন গেস্ট ইউজার পেমেন্ট তথ্য সাবমিট করেছেন। বিস্তারিত নিচে দেওয়া হলো:</p>

            <table class="info-table">
                <tr>
                    <td class="label">কোর্ষ:</td>
                    <td class="value">{{ $course->course }}</td>
                </tr>
                <tr>
                    <td class="label">ব্যাচ:</td>
                    <td class="value">{{ $course->batch }}</td>
                </tr>
                <tr>
                    <td class="label">নাম:</td>
                    <td class="value">{{ $course->name }}</td>
                </tr>
                <tr>
                    <td class="label">পেমেন্ট নম্বর:</td>
                    <td class="value">{{ $course->payment_number }}</td>
                </tr>
                <tr>
                    <td class="label">ট্রানজেকশন আইডি:</td>
                    <td class="value"><strong>{{ $course->transaction_id }}</strong></td>
                </tr>
                <tr>
                    <td class="label">স্ট্যাটাস:</td>
                    <td class="value"><span style="color: #e53e3e;">Unpaid (Pending)</span></td>
                </tr>
            </table>

            <p>অনুগ্রহ করে অ্যাডমিন প্যানেলে লগইন করে ট্রানজেকশনটি ভেরিফাই করুন।</p>

            <center>
                <a href="{{ url('admin/user-courses') }}" class="button">অ্যাডমিন প্যানেল দেখুন</a>
            </center>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} HEA All rights reserved.
        </div>
    </div>
</body>

</html>
