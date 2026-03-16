<?php
session_start();
include('config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $sid = mysqli_real_escape_string($conn, $_POST['sid']);
    $password = $_POST['password'];

    // Check if student exists
    $query = "SELECT * FROM students WHERE sid='$sid'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $row['password'])) {

            $_SESSION['sid'] = $sid;

            echo "<script>
                    alert('Login Successful');
                    window.location='home.php';
                  </script>";
            exit();

        } else {
            echo "<script>
                    alert('Wrong Password');
                    window.location='login.html';
                  </script>";
        }

    } else {
        echo "<script>
                alert('Student ID not found');
                window.location='login.html';
              </script>";
    }
}
?>