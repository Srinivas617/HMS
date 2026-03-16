<?php
session_start();
include('config/db.php');

if(!isset($_SESSION['sid'])){
    header("Location: login.html");
    exit;
}

$sid     = $_SESSION['sid'];
$amount  = $_POST['amount'];
$random  = $_POST['random'];

// Check correct amount
if($amount != $random){
    echo "<script>
    alert('Enter the exact suggested amount!');
    window.location='feedetails.php';
    </script>";
    exit;
}

// Get current fee
$res = mysqli_query($conn,"SELECT * FROM fees WHERE student_id='$sid'");
$row = mysqli_fetch_assoc($res);

$paid = $row['paid_fee'] + $amount;
$due  = $row['total_fee'] - $paid;

// Update
mysqli_query($conn,"
UPDATE fees
SET paid_fee='$paid',
    due_fee='$due'
WHERE student_id='$sid'
");

echo "<script>
alert('Payment Successful!');
window.location='feedetails.php';
</script>";
?>
