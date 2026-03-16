<?php
session_start();
include("config/db.php");
include("phpqrcode/qrlib.php");

$sid = $_SESSION['sid'];

$file = "uploads/".$sid.".png";

QRcode::png($sid,$file);
?>

<!DOCTYPE html>
<html>
<head>
<title>Student QR</title>

<style>

body{
background:#f2f2f2;
text-align:center;
font-family:Arial;
}

.qrbox{
margin-top:100px;
background:white;
padding:30px;
display:inline-block;
border-radius:10px;
box-shadow:0px 0px 10px gray;
}

img{
width:300px;
height: 300px;
}

</style>

</head>

<body>

<div class="qrbox">
<h2>Your Attendance QR</h2>

<?php
echo "<img src='$file'>";
?>

</div>

</body>
<style>
    body{
        background-color:black;
    }
    </style>
</html>