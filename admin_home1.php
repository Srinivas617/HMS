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
    <link rel="stylesheet" href="admin_home1.css">
</head>
<body>
    <div class="box">
    <h2>WELCOME TO </h2>
    <h2 style="color: aqua;">HOSTEL MANAGEMENT SYSTEM</h2>
    <h5>ADMIN PAGE</h5>

        <br>
        <br>




        <div onclick="window.location.href='room_allocation.php'" class="feature-box">
        <div class=".feature-box">
            <img src="black.jpg" alt="Graph">
            <h4>Room Allocation</h4>
            <p>Room Allocation For Student</p>
        </div>
        </div>
        <div onclick="window.location.href='add_fee.html'" class="feature-box">
        <div class=".feature-box">
            <img src="black.jpg" alt="Graph">
            <h4>Add Fee</h4>
            <p>Adding And Reducing Fee For students</p>
        </div>
        </div>
        <div onclick="window.location.href='view_complaints.php'" class="feature-box">
        <div class=".feature-box">
            <img src="black.jpg" alt="Graph">
            <h4>Complaints</h4>
            <p>View Complaints Here</p>
        </div>
        </div>
        <div onclick="window.location.href='admin_attendance.php'" class="feature-box">
        <div class=".feature-box">
            <img src="black.jpg" alt="Graph">
            <h4>Attendence</h4>
            <p>View Attendence Of Student</p>
        </div>
        </div>
        <br>
        <br>
        <div onclick="window.location.href='scanner.html'" class="feature-box" style="margin-left: 250px;">
        <div class=".feature-box">
            <img src="black.jpg" alt="Graph">
            <h4>scanner</h4>
            <p>QR scanner</p>
        </div>
        </div>
        <div onclick="window.location.href='view_payments.php'" class="feature-box" style="margin-left: 250px;">
        <div class=".feature-box">
            <img src="black.jpg" alt="Graph">
            <h4>Verify Payments</h4>
            <p>Verify Payments Of Students</p>
        </div>
        </div>
    </div>
</div>
</body>
</html>