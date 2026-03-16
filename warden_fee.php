<!DOCTYPE html>
<html>
<head>
<title>Warden Fee Upload</title>
</head>

<body>

<h2>Upload Student Fee</h2>

<form action="save_fee.php" method="POST">

    Student ID <br>
    <input type="text" name="sid" required><br><br>

    Total Fee <br>
    <input type="number" name="total" required><br><br>

    Paid Amount <br>
    <input type="number" name="paid" required><br><br>

    <button type="submit">Save Fee</button>

</form>

</body>
</html>
