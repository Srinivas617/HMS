<?php
include('config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $sid = mysqli_real_escape_string($conn,$_POST['sid']);
    $add_fee = (int)$_POST['fee'];
    $reduce = (int)$_POST['reduction'];

    $check = mysqli_query($conn,"SELECT * FROM fees WHERE student_id='$sid'");

    if(mysqli_num_rows($check) > 0){

        $row = mysqli_fetch_assoc($check);

        $total = $row['total'];
        $paid  = $row['paid'];
        $due   = $row['due'];

        /* ADD FEE */
        $new_total = $total + $add_fee;
        $new_due   = $due + $add_fee;

        /* REDUCE FEE (Student Payment) */
        $new_paid = $paid + $reduce;
        $new_due  = $new_due - $reduce;

        if($new_due < 0){
            $new_due = 0;
        }

        mysqli_query($conn,"UPDATE fees 
        SET total='$new_total', paid='$new_paid', due='$new_due' 
        WHERE student_id='$sid'");

        /* SAVE PAYMENT HISTORY WHEN PAYMENT HAPPENS */
        if($reduce > 0){

            mysqli_query($conn,"INSERT INTO payment_history(student_id,amount) 
            VALUES('$sid','$reduce')");
        }

    } 
    else {

        $total = $add_fee;

        mysqli_query($conn,"INSERT INTO fees(student_id,total,paid,due)
        VALUES('$sid','$total',0,'$total')");
    }

    echo "<script>
    alert('Fee Updated Successfully');
    window.location='admin_home1.php';
    </script>";
}
?>