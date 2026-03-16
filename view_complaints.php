<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.html");
    exit();
}

/* DELETE COMPLAINT */
if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    // Get image name
    $img_query = mysqli_query($conn, "SELECT photo FROM complaints WHERE id='$id'");
    $img_row = mysqli_fetch_assoc($img_query);

    if($img_row && !empty($img_row['photo'])){
        $image_path = "uploads/" . $img_row['photo'];

        if(file_exists($image_path)){
            unlink($image_path);
        }
    }

    mysqli_query($conn, "DELETE FROM complaints WHERE id='$id'");

    echo "<script>
            alert('Complaint Solved & Deleted');
            window.location='view_complaints.php';
          </script>";
}

$result = mysqli_query($conn, "SELECT * FROM complaints ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Complaints</title>
</head>
<body style="background-color:black">

<h2 style="color:aqua;">All Complaints</h2>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div style="border:1px solid black; padding:15px; margin:15px;">

    <p style="color:white;"><b>Student ID:</b> <?php echo $row['student_id']; ?></p>
    <p style="color:white;"><b>Complaint:</b> <?php echo $row['complaint']; ?></p>
    <p style="color:white;"><b>Date:</b> <?php echo $row['created_at']; ?></p>

    <?php if(!empty($row['photo'])) { ?>
        <img src="uploads/<?php echo $row['photo']; ?>" 
             width="200" 
             style="border-radius:8px; border:1px solid gray;">
        <br><br>
    <?php } ?>

    <a href="view_complaints.php?delete=<?php echo $row['id']; ?>" 
       onclick="return confirm('Are you sure to mark as solved?')"
       style="background:red; color:white; padding:5px 10px; text-decoration:none;">
       Mark as Solved
    </a>

</div>

<?php } ?>

</body>
</html>