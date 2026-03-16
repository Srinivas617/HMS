<?php
session_start();

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.html");
    exit();
}
?>

<h2>Admin Panel</h2>
<a href="admin_fee.php">Add Fee</a><br>
<a href="view_complaints.php">Complaints</a><br>
<a href="room_allocation.php">Rooms</a><br>
<a href="feedetails.php">Fee</a><br>
<a href="admin_attendance.php">Logout</a><br>
<a href="admin_logout.php">Logout</a>
