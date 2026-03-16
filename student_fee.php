<?php
include "db.php";

$sid = "S101";   // Example student id (later from login)

$sql = "SELECT * FROM fees WHERE student_id='$sid'";

$result = mysqli_query($conn,$sql);

$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Fee</title>
</head>

<body>

<h2>My Hostel Fee</h2>

<p>Total: ₹<?php echo $data['total']; ?></p>
<p>Paid: ₹<?php echo $data['paid']; ?></p>
<p>Due: ₹<?php echo $data['due']; ?></p>

<a href="qr.php">Pay Now</a>

</body>
</html>
