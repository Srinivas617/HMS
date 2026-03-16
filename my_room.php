<?php
session_start();
include("config/db.php");

$sid = $_SESSION['sid'];

$sql = "SELECT * FROM room_allocation WHERE sid='$sid'";
$res = mysqli_query($conn,$sql);

if(mysqli_num_rows($res) > 0){

$row = mysqli_fetch_assoc($res);

echo "<h2>My Room</h2>";
echo "Room Number: ".$row['room_no'];

}else{

echo "<h2>No Room Allocated Yet</h2>";

}
?>