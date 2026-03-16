<?php

include("config/db.php");

$sid = "SELECT sid FROM ATTENDENCE";

$sql = "SELECT COUNT(*) as total FROM attendance WHERE sid='$sid'";
$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

echo "Total Scans: ".$row['total'];

?>