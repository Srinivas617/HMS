<?php
session_start();

if(!isset($_SESSION['sid'])){
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Complaint</title>
<link rel="stylesheet" href="complaint.css">
</head>

<body>
<style>
body{ 
    background-color:black;
    font-family: Arial; 
    background: #f2f2f2; 
    text-align: center; 
    } 
.box{
     background: white;
    width: 400px;
    margin: auto; 
    padding: 20px; 
    border-radius: 10px;
     box-shadow: 0 0 10px gray;
     background-color:black;
}
    input, textarea{ 
        width: 90%; 
        padding: 10px; 
        margin: 10px 0; 
        font-size: 15px; 
    }
    button{ 
        padding: 10px 20px;
         background: green;
          color: white; 
          border: none;
           font-size: 16px; 
           cursor: pointer;
         } 
         button:hover{
             background: darkgreen;
             }
    </style>
    
<div class="home">
    <h2 style="padding:20px; color:aqua; margin-bottom:650px;">Complaint</h2>
<div class="box">

<h2 style="color:white">Hostel Complaint / Feedback</h2>

<form action="submit_complaint.php" method="POST" enctype="multipart/form-data">

    <!-- Hidden Student ID -->
    <input type="hidden" name="student_id" value="<?php echo $_SESSION['sid']; ?>">

    <!-- Complaint Text -->
    <textarea name="complaint" rows="5" placeholder="Write your complaint here..." required></textarea>

    <br><br>

    <!-- Upload Image -->
    <input type="file" style="color:white" name="photo" accept="image/*" required>

    <br><br>

    <button type="submit" class="but">Submit Complaint</button>

</form>

</div>
</div>

</body>
</html>