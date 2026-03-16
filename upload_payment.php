<?php
session_start();
include('config/db.php');

$sid = $_SESSION['sid'];
$amount = $_POST['amount'];

$filename = $_FILES['screenshot']['name'];
$tmp = $_FILES['screenshot']['tmp_name'];

$folder = "payments/".$filename;

move_uploaded_file($tmp,$folder);

$sql = "INSERT INTO payments(student_id,amount,screenshot)
        VALUES('$sid','$amount','$filename')";

if(mysqli_query($conn,$sql)){

echo "<script>
alert('Payment submitted. Waiting for admin approval.');
window.location='feedetails.php';
</script>";

}else{
echo "Error";
}
?>