<?php
include('config/db.php');

$id = $_GET['id'];

$res = mysqli_query($conn,"SELECT * FROM payments WHERE id='$id'");
$row = mysqli_fetch_assoc($res);

$sid = $row['student_id'];
$amount = $row['amount'];

/* Update fee */

mysqli_query($conn,"
UPDATE fees 
SET paid = paid + $amount,
    due = due - $amount
WHERE student_id='$sid'
");

/* Update payment status */

mysqli_query($conn,"
UPDATE payments
SET status='Approved'
WHERE id='$id'
");

echo "<script>
alert('Payment Approved');
window.location='view_payments.php';
</script>";
?>