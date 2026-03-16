<?php

include("config/db.php");

$sid = $_GET['sid'];

$sql = "DELETE FROM attendance WHERE sid='$sid'";
mysqli_query($conn,$sql);

header("Location: admin_attendance.php");

?>