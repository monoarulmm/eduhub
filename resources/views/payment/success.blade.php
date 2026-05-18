<!DOCTYPE html>
<html>
<head>
    <title>Payment Success</title>
</head>
<body>

    <h2 style="color:green;">✅ Payment Successful</h2>

    <p><b>Name:</b> {{ $name }}</p>
    <p><b>Address:</b> {{ $address }}</p>
    <p><b>Amount:</b> {{ $amount }} BDT</p>

    <hr>

    <p>Thank you for your payment via bKash.</p>

    <a href="/bkash">Make Another Payment</a>

</body>
</html>
