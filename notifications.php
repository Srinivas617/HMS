<?php
session_start();
include "db.php";

$sid=$_SESSION['sid'];

$res=mysqli_query($conn,
"SELECT * FROM notifications
WHERE student_id='$sid'
ORDER BY id DESC");
?>

<h2>My Notifications</h2>

<?php while($row=mysqli_fetch_assoc($res)){ ?>

<p><?php echo $row['message']; ?></p>

<?php } ?>
