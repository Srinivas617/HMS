<?php
include("config/db.php");

$sql = "SELECT students.sid, students.name, COUNT(attendance.sid) AS total
        FROM students
        LEFT JOIN attendance ON students.sid = attendance.sid
        GROUP BY students.sid";

$result = mysqli_query($conn,$sql);
?>

<h2 style="color:aqua;">Attendance Report</h2>

<table border="1" cellpadding="10">
<tr>
<th style="color:white;">Student ID</th>
<th style="color:white;">Name</th>
<th style="color:white;">Scan Count</th>
<th style="color:white;">Amount</th>
<th style="color:white;">Action</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($result)){

$count = $row['total'];
$amount = $count * 80;

echo "<tr>";
echo "<td class='name'>".$row['sid']."</td>";
echo "<td class='name'>".$row['name']."</td>";
echo "<td class='name'>".$count."</td>";
echo "<td class='name'>".$amount."</td>";

echo "<td class='name'>
<a href='reset_attendance.php?sid=".$row['sid']."'>
<button class='b'>Refresh</button>
</a>
</td>";

echo "</tr>";
}
?>

</table>
<style>
        body{
                background-color:black;
        }
        .name{
                color:white;
        }
        .b{
                background-color: rgb(5, 122, 255);
        }
        .b:hover{
                 background-color: rgb(61, 145, 235);
        }
        .b:active{
            background-color: rgb(17, 0, 255);
        }
</style>