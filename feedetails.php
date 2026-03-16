<?php
session_start();
include('config/db.php');

if(!isset($_SESSION['sid'])){
    header("Location: login.html");
    exit();
}

$sid = $_SESSION['sid'];

$sql = "SELECT * FROM fees WHERE student_id='$sid'";
$res = mysqli_query($conn, $sql);

if(mysqli_num_rows($res) == 0){
    $noFee = true;
}else{
    $row = mysqli_fetch_assoc($res);

    $total = $row['total'];
    $paid  = $row['paid'];
    $due   = $row['due'];

    $noFee = false;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Fee Details</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    background-color:black;
     background-repeat: no-repeat;
}

.rib {
    background-color: black;
    height: 50px;
    display: flex;
    align-items: center;
    padding-left: 20px;
}

.rib a {
    color: white;
    text-decoration: none;
    margin-right: 40px;
    font-weight: bold;
}

.rib a:hover {
    color: yellow;
}

.container{
width:70%;
margin:auto;
text-align:center;
margin-top:40px;
}

.card{
display:flex;
justify-content:space-around;
margin-top:30px;
}

.box{
padding:25px;
border-radius:10px;
width:150px;
color:white;
}

.total{
background:#3498db;
}

.paid{
background:#2ecc71;
}

.due{
background:#e74c3c;
}

.box p{
font-size:22px;
font-weight:bold;
}

.pay-btn{
display:inline-block;
margin-top:30px;
padding:12px 25px;
background:#27ae60;
color:white;
text-decoration:none;
border-radius:8px;
font-weight:bold;
}

.no-fee{
color:red;
font-size:18px;
margin-top:40px;
}

</style>

</head>
<body>

<div class="container">

<h1 style="color:white;">💳 My Fee Details</h1>

<?php if($noFee){ ?>

<div class="no-fee">
No Fee Assigned Yet. Contact Admin.
</div>

<?php } else { ?>

<div class="card">

<div class="box total">
<h3>Total Fee</h3>
<p>₹ <?php echo $total; ?></p>
</div>
<div class="box paid">
    <h3>Paid</h3>
    <p>₹ <?php echo $paid; ?></p>
</div>
<div class="box due">
<h3>Due</h3>
<p>₹ <?php echo $due; ?></p>
</div>

</div>

<?php if($due > 0){ ?>

<a href="pay_fee.php" class="pay-btn">Pay Now</a>

<?php } ?>

<?php } ?>

</div>
<h2 style="color:white; margin-top:40px;">Payment History</h2>

<table border="1" width="70%" align="center" style="margin-top:20px; background:white;">
<tr>
<th>Amount Paid</th>
<th>Date</th>
</tr>

<?php

$history = mysqli_query($conn,"SELECT * FROM payment_history 
WHERE student_id='$sid' ORDER BY payment_date DESC");

if(mysqli_num_rows($history) > 0){

while($h = mysqli_fetch_assoc($history)){

echo "<tr>";
echo "<td>₹ ".$h['amount']."</td>";
echo "<td>".$h['payment_date']."</td>";
echo "</tr>";

}

}else{

echo "<tr><td colspan='2'>No Payment History</td></tr>";

}

?>

</table>
</body>
</html>