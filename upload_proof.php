<?php
// 1. Start session to access the logged-in student's info
session_start();

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "hostel_management";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Process only if the 'Submit Proof' button was clicked
if (isset($_POST['upload'])) {
    
    // Get student ID from session (Automatic Identification)
    // If session is empty, we use a fallback or redirect to login
    if (!isset($_SESSION['sid'])) {
        die("Error: Student not logged in. Please log in to submit payment proof.");
    }
    
    $sid = $_SESSION['sid']; 
    $amount = $_POST['paid_amount'] ?? 0;
    $utr = $_POST['utr_number'] ?? '';
    $status = "Pending";

    // 3. Handle File Upload
    $target_dir = "uploads/";
    
    // Create folder if it doesn't exist
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Rename file to prevent overwriting (Format: SID_TIMESTAMP_FILENAME)
    $file_extension = pathinfo($_FILES["screenshot"]["name"], PATHINFO_EXTENSION);
    $file_name = "SID_" . $sid . "_" . time() . "." . $file_extension;
    $target_file = $target_dir . $file_name;

    // Check if file is a valid image
    $check = getimagesize($_FILES["screenshot"]["tmp_name"]);
    
    if ($check !== false) {
        if (move_uploaded_file($_FILES["screenshot"]["tmp_name"], $target_file)) {
            
            // 4. Insert into database
            // 'student_id' column stores the 'sid' from the students table
            $sql = "INSERT INTO payments (student_id, amount, utr_number, screenshot, status) 
                    VALUES ('$sid', '$amount', '$utr', '$file_name', '$status')";

            try {
                if ($conn->query($sql) === TRUE) {
                    echo "<div style='text-align:center; font-family:sans-serif; margin-top:50px;'>";
                    echo "<h2 style='color:green;'>Submission Successful!</h2>";
                    echo "<p>Your payment for <b>₹$amount</b> is under review.</p>";
                    echo "<p>UTR: <b>$utr</b> | Student ID: <b>$sid</b></p>";
                    echo "<br><a href='pay_fee.php' style='padding:10px; background:#007bff; color:white; text-decoration:none; border-radius:4px;'>Go Back</a>";
                    echo "</div>";
                }
            } catch (mysqli_sql_exception $e) {
                echo "<div style='text-align:center; font-family:sans-serif; margin-top:50px;'>";
                // Handle duplicate UTR error (Code 1062)
                if ($e->getCode() == 1062) {
                    echo "<h3 style='color:red;'>Error: This UTR ($utr) has already been submitted!</h3>";
                } else {
                    echo "<h3 style='color:red;'>Error: " . $e->getMessage() . "</h3>";
                }
                echo "<br><a href='pay_fee.php'>Try Again</a></div>";
            }
        } else {
            echo "Error: Could not save the uploaded file.";
        }
    } else {
        echo "Error: The uploaded file is not a valid image.";
    }
}

$conn->close();
?>