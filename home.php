<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['sid'])){
    header("Location: login.html");
    exit();
}

$sid = $_SESSION['sid'];

// get room details
$sql = "SELECT * FROM room_allocation WHERE sid='$sid'";
$res = mysqli_query($conn,$sql);

$room_no = "";

if($res && mysqli_num_rows($res) > 0){
    $row = mysqli_fetch_assoc($res);
    $room_no = $row['room_no'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Home</title>
<link rel="stylesheet" href="home.css">
</head>

<body>
    <div style="margin-left:50px">
    <h2 style="color:white; margin-top:40px;">WELCOME TO</h2>
<h2 style="color:aqua; ">HOSTEL MANAGEMENT SYSTEM</h2>
<h5 style="color:white;">STUDENT PAGE</h5>
<!-- Welcome -->
</div>
<div class="welcome-line" style="color:white">
    Welcome Student : <?php echo $sid; ?>
</div>

<!-- Room Info -->
<div style="margin-left:20px; margin-top:20px; margin-left:700px; color:white">
<?php
if($room_no != ""){
    echo "<h3>My Room</h3>";
    echo "Room Number: ".$room_no;
}else{
    echo "<h3>No Room Allocated Yet</h3>";
}
?>
</div>

<!-- Image Slider -->
<div class="slider-container">
    <div class="slider">
        <img src="jntu.jpg">
        <img src="hostel4.jpg">
        <img src="hostel3.jpg">
        <img src="hostel2.jpg">
        <img src="hostel5.jpg">
        <img src="hostel6.jpg">
        <img src="hostel7.jpg">
        <img src="hostel1.jpg">
    </div>
</div>
<div style="margin-left:100px">
<div onclick="window.location.href='home.php'" class="feature-box">
        <div>
            <img src="black.jpg" alt="Graph">
            <h4 style="color:white">Home</h4>
            <p>Home Page</p>
        </div>
        </div>
        <div onclick="window.location.href='complaint.php'" class="feature-box">
        <div>
            <img src="black.jpg" alt="Graph">
            <h4 style="color:white">Complaint</h4>
            <p>Send Compalints Of The Hostel</p>
        </div>
        </div>
        <div onclick="window.location.href='feedetails.php'" class="feature-box">
        <div>
            <img src="black.jpg" alt="Graph">
            <h4 style="color:white">Fee Details</h4>
            <p>Check Fee Details And Pay The Fee</p>
        </div>
        </div>
        <div onclick="window.location.href='qr_attendencs.php'" class="feature-box">
        <div >
            <img src="black.jpg" alt="Graph">
            <h4 style="color:white">My Qr</h4>
            <p>Your QR</p>
        </div>
        </div>
        <br>
        <br>
        <div onclick="window.location.href='scanner.html'" class="feature-box" style="margin-left: 250px;">
        <div>
            <img src="black.jpg" alt="Graph">
            <h4 style="color:white">scanner</h4>
            <p>QR scanner</p>
        </div>
        </div>
        <div onclick="window.location.href='logout.php'" class="feature-box" style="margin-left: 250px;">
        <div>
            <img src="black.jpg" alt="Graph">
            <h4 style="color:red">LogOut</h4>
            <p>Logout From Your Account</p>
        </div>
        </div>
</body>
</html>