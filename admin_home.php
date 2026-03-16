<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.html");
    exit();
}
?>

<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Home</title>
    <link rel="stylesheet" href="admin_home.css">
</head>
<body id="home">
    <div class="r">
        <a href="room_allocation.php" class="ra">Room Allocation</a>
        <a href="add_fee.html">Add Fee</a>
        <a href="view_complaints.php">Complaints</a>
        <a href="admin_attendance.php">Attendence</a><br>
        <a href="scanner.html">Scan</a>
        <a href="view_payments.php">Verify Payments</a>
    </div>
</body>
</html>
