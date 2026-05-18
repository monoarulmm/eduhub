<!DOCTYPE html>
<html>
<head>
    <title>Payment Failed</title>
</head>
<body>

    <h2 style="color:red;">❌ Payment Failed</h2>

    <p><b>Name:</b> {{ $name }}</p>
    <p><b>Address:</b> {{ $address }}</p>
    <p><b>Amount:</b> {{ $amount }} BDT</p>

    <hr>

    <p>Unfortunately, your payment via bKash could not be processed.</p>

    <a href="/bkash">Try Again</a>

</body>
</html>
