<?php
session_start();
include('config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $sid  = mysqli_real_escape_string($conn, $_POST['sid']);
    $password = $_POST['password'];

    // Check if SID already exists
    $checkQuery = "SELECT * FROM students WHERE sid='$sid'";
    $result = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>
                alert('Student ID already registered');
                window.location='register.html';
              </script>";
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert into database
    $insertQuery = "INSERT INTO students (name, sid, password)
                    VALUES ('$name', '$sid', '$hashed_password')";

    if (mysqli_query($conn, $insertQuery)) {

        $_SESSION['sid'] = $sid;

        echo "<script>
                alert('Registration Successful');
                window.location='home.php';
              </script>";
        exit();

    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>