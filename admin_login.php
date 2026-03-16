<?php
session_start();
include('config/db.php');

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM admin WHERE username='$user' AND password='$pass'";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res) == 1){

        $_SESSION['admin'] = $user;

        header("Location: admin_home1.html");
        exit();

    } else {

        echo "<script>
                alert('Invalid Login');
                window.location='admin_login.html';
              </script>";
    }
}
?>