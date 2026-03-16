<?php
include "db.php";

$id=$_GET['id'];
$sid=$_GET['sid'];

mysqli_query($conn,
"UPDATE complaints SET status='Solved'
WHERE id='$id'");

/* Notify student */
mysqli_query($conn,
"INSERT INTO notifications(student_id,message)
VALUES('$sid','Your complaint is solved')");

header("Location: view_complaints.php");
?>
