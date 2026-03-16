<?php
include('config/db.php');

if(isset($_POST['submit'])){

    $sid   = $_POST['student_id'];
    $total = $_POST['total_fee'];

    // Check if student exists
    $check = mysqli_query($conn,"SELECT * FROM students WHERE sid='$sid'");

    if(mysqli_num_rows($check)==0){
        echo "<script>alert('Student Not Found');</script>";
    } 
    else {

        // Check if fee already exists
        $res = mysqli_query($conn,"SELECT * FROM fees WHERE student_id='$sid'");

        if(mysqli_num_rows($res)>0){

            // Update fee
            mysqli_query($conn,"
            UPDATE fees 
            SET total_fee='$total',
                due_fee='$total'
            WHERE student_id='$sid'
            ");

            echo "<script>alert('Fee Updated');</script>";

        } 
        else {

            // Insert fee
            mysqli_query($conn,"
            INSERT INTO fees(student_id,total_fee,paid_fee,due_fee)
            VALUES('$sid','$total',0,'$total')
            ");

            echo "<script>alert('Fee Added');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Add Fee</title>
</head>

<body>

<h2>Admin - Add / Update Student Fee</h2>

<form method="post">

    Student ID:<br>
    <input type="text" name="student_id" required><br><br>

    Total Hostel Fee:<br>
    <input type="number" name="total_fee" required><br><br>

    <input type="submit" name="submit" value="Save Fee">

</form>

</body>
</html>
