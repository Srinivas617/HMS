<?php
include('config/db.php');

$student_id = $_POST['student_id'];
$room_no = $_POST['room_no'];

/* Check room availability */
$check = mysqli_query($conn,"SELECT * FROM rooms WHERE room_no='$room_no'");
$room = mysqli_fetch_assoc($check);

if($room['occupied'] < $room['capacity']){

    // Insert allocation
    mysqli_query($conn,"INSERT INTO room_allocation (student_id, room_no)
                        VALUES ('$student_id','$room_no')");

    // Update occupied count
    mysqli_query($conn,"UPDATE rooms 
                        SET occupied = occupied + 1 
                        WHERE room_no='$room_no'");

    echo "<script>
            alert('Room Allocated Successfully');
            window.location='room_allocation.php';
          </script>";

}else{

    echo "<script>
            alert('Room Full!');
            window.location='room_allocation.php';
          </script>";
}
?>