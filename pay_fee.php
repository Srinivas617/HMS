<?php
session_start();
$amount = "";
$qr = "";

// Check if student is logged in. If not, redirect to login or show error.
if(!isset($_SESSION['sid'])){
    // For now, let's assume a test ID if no session exists
    // Replace '1' with your actual login logic later
    $_SESSION['sid'] = 1; 
}

$student_sid = $_SESSION['sid']; 

if(isset($_POST['amount'])){
    $amount = $_POST['amount'];
    $name = "Chandu";
    $upi = "chanducherala1@oksbi";
    
    $upi_link = "upi://pay?pa=".$upi."&pn=".$name."&am=".$amount."&cu=INR";
    $qr = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($upi_link);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Fee Payment</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .box { border: 1px solid #ccc; padding: 20px; max-width: 400px; border-radius: 8px; }
    </style>
    <link rel="stylesheet" href="pay_fee.css">
</head>
<body>

<div class="box">
    <h3>Step 1: Payment</h3>
    <form method="POST">
        <input type="number" name="amount" placeholder="Enter Amount" required>
        <button type="submit">Generate QR</button>
    </form>

    <?php if($amount != ""){ ?>
        <div style="text-align:center; margin: 20px 0;">
            <img src="<?php echo $qr; ?>" alt="QR">
            <p>Scan to Pay ₹<?php echo $amount; ?></p>
        </div>

        <h3>Step 2: Submit Proof</h3>
        <p>Logged in as SID: <b><?php echo $student_sid; ?></b></p>
        
        <form action="upload_proof.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="sid" value="<?php echo $student_sid; ?>">
            <input type="hidden" name="paid_amount" value="<?php echo $amount; ?>">
            
            <label>Enter UTR Number:</label>
            <input type="text" name="utr_number" placeholder="UTR Number" required style="width:100%; margin: 10px 0;">

            <label>Upload Screenshot:</label>
            <input type="file" name="screenshot" accept="image/*" required>

            <br><br>
            <button type="submit" name="upload" style="background:green; color:white; border:none; padding:10px; cursor:pointer; width:100%;">Submit Proof</button>
        </form>
    <?php } ?>
</div>

</body>
</html>