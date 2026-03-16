<?php
$conn = new mysqli("localhost", "root", "", "hostel_management");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- HANDLE APPROVAL/REJECTION ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    $new_status = ($action == 'approve') ? 'Approved' : 'Rejected';

    // Update payment status
    $update_sql = "UPDATE payments SET status = '$new_status' WHERE id = '$id'";
    
    if ($conn->query($update_sql)) {
        // If approved, update student's fee status in the students table
        if ($action == 'approve') {
            $res = $conn->query("SELECT student_id FROM payments WHERE id = '$id'");
            $p_data = $res->fetch_assoc();
            $sid = $p_data['student_id'];
            $conn->query("UPDATE students SET fee_status = 'Paid' WHERE sid = '$sid'");
        }
        echo "<script>alert('Status updated to $new_status'); window.location='view_payments.php';</script>";
    }
}

// --- FETCH DATA ---
// We join with the students table to ensure the SID is valid
$sql = "SELECT p.*, s.sid FROM payments p JOIN students s ON p.student_id = s.sid ORDER BY p.id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Received Payments</title>
    <style>
        body { font-family: sans-serif; background: #f8f9fa; padding: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #dee2e6; text-align: center; }
        th { background: #343a40; color: white; }
        .screenshot-thumb { width: 100px; height: auto; border-radius: 4px; border: 1px solid #ddd; cursor: pointer; }
        .btn { padding: 5px 10px; border-radius: 4px; text-decoration: none; color: white; font-size: 12px; margin: 2px; display: inline-block; }
        .approve { background: #28a745; }
        .reject { background: #dc3545; }
        .status-Pending { color: #856404; font-weight: bold; }
        .status-Approved { color: #155724; font-weight: bold; }
        .status-Rejected { color: #721c24; font-weight: bold; }
    </style>
</head>
<body style="background-color:black">

<h2 style="color:aqua;">Received Payments</h2>

<table>
    <thead>
        <tr>
            <th>Student SID</th>
            <th>Amount</th>
            <th>UTR Number</th>
            <th>Screenshot</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) { 
        ?>
        <tr>
            <td><?php echo $row['sid']; ?></td>
            <td>₹<?php echo $row['amount']; ?></td>
            <td><code><?php echo $row['utr_number']; ?></code></td>
            <td>
                <?php if(!empty($row['screenshot'])): ?>
                    <a href="uploads/<?php echo $row['screenshot']; ?>" target="_blank">
                        <img src="uploads/<?php echo $row['screenshot']; ?>" class="screenshot-thumb" alt="Proof">
                    </a>
                <?php else: ?>
                    No Image
                <?php endif; ?>
            </td>
            <td><span class="status-<?php echo $row['status']; ?>"><?php echo $row['status']; ?></span></td>
            <td>
                <?php if($row['status'] == 'Pending'): ?>
                    <a href="view_payments.php?action=approve&id=<?php echo $row['id']; ?>" class="btn approve">Approve</a>
                    <a href="view_payments.php?action=reject&id=<?php echo $row['id']; ?>" class="btn reject">Reject</a>
                <?php else: ?>
                    Completed
                <?php endif; ?>
            </td>
        </tr>
        <?php 
            } 
        } else {
            echo "<tr><td colspan='6'>No payment records found in database.</td></tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>