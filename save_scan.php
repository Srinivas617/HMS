<?php

include("config/db.php");

$sid = $_GET['sid'];

$sql = "INSERT INTO attendance (sid) VALUES ('$sid')";
mysqli_query($conn,$sql);

echo "Scan Saved";

?>