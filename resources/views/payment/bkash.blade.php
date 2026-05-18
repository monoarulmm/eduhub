<!DOCTYPE html>
<html>
<head>
    <title>bKash Payment Form</title>
</head>
<body>

<h2>bKash Payment (Demo)</h2>

<form action="{{ route('bkash.create') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Address:</label><br>
    <textarea name="address" required></textarea><br><br>

    <label>Amount (BDT):</label><br>
    <input type="number" name="amount" required><br><br>

    <label>Phone:</label><br>
    <input type="number" name="phone" required><br><br>

    <button type="submit">Pay with bKash</button>
</form>

</body>
</html>
