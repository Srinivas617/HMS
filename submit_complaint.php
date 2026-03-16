<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include('config/db.php');

if(!isset($_SESSION['sid'])){
    header("Location: login.html");
    exit();
}

$sid  = $_SESSION['sid'];
$name = $_SESSION['name'];
$complaint = $_POST['complaint'];
$date = date("Y-m-d H:i:s");

/* IMAGE UPLOAD */
$photo_name = $_FILES['photo']['name'];
$photo_tmp  = $_FILES['photo']['tmp_name'];

$new_photo_name = "";

if(!empty($photo_name)){

    $folder = "uploads/";

    // Create uploads folder if not exists
    if(!is_dir($folder)){
        mkdir($folder, 0777, true);
    }

    // Create unique file name
    $new_photo_name = time() . "_" . basename($photo_name);

    move_uploaded_file($photo_tmp, $folder . $new_photo_name);
}

/* INSERT INTO DATABASE */
$sql = "INSERT INTO complaints (student_id, name, complaint, photo, created_at)
        VALUES ('$sid', '$name', '$complaint', '$new_photo_name', '$date')";

if(mysqli_query($conn, $sql)){
    echo "<script>
            alert('Complaint Submitted Successfully');
            window.location='complaint.php';
          </script>";
}else{
    echo "Error: " . mysqli_error($conn);
}
?>