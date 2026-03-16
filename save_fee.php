<?php
include "db.php";

$sid=$_POST['sid'];
$total=$_POST['total'];
$paid=$_POST['paid'];

$due=$total-$paid;

$check=mysqli_query($conn,
"SELECT * FROM fees WHERE student_id='$sid'");

if(mysqli_num_rows($check)>0){

$sql="UPDATE fees SET
total='$total',
paid='$paid',
due='$due'
WHERE student_id='$sid'";

}else{

$sql="INSERT INTO fees(student_id,total,paid,due)
VALUES('$sid','$total','$paid','$due')";
}

mysqli_query($conn,$sql);

echo "Fee Saved";
?>
