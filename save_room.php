<?php
include("config/db.php");

$sid = $_POST['sid'];
$room = $_POST['room_no'];

// check student exists
$checkStudent = mysqli_query($conn,"SELECT * FROM students WHERE sid='$sid'");

if(!$checkStudent){
    die(mysqli_error($conn));
}

if(mysqli_num_rows($checkStudent) == 0){

echo "<script>
alert('Student ID not found');
window.location='room_allocation.php';
</script>";
exit();

}

// check room
$roomCheck = mysqli_query($conn,"SELECT * FROM rooms WHERE room_no='$room'");

if(!$roomCheck){
    die(mysqli_error($conn));
}

$roomData = mysqli_fetch_assoc($roomCheck);

if($roomData['filled'] >= $roomData['capacity']){

echo "<script>
alert('Room Full');
window.location='room_allocation.php';
</script>";
exit();

}

// allocate room
mysqli_query($conn,"INSERT INTO room_allocation(sid,room_no)
VALUES('$sid','$room')");

// update filled count
mysqli_query($conn,"UPDATE rooms SET filled = filled + 1 WHERE room_no='$room'");

echo "<script>
alert('Room Allocated Successfully');
window.location='room_allocation.php';
</script>";
?>