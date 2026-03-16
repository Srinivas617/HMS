<?php
include("config/db.php");
?>

<h2 style="color:aqua; padding:40px;" >Room Allocation</h2>
<div class="box">
<div class="room">
    <h2 style="color:white" >Room Allocation</h2>
    <form action="save_room.php" method="POST">

    <label style="color:white; margin-left: 20px;">Student ID</label>
    <br><br>
    <input type="text" placeholder="Student ID" name="sid" class="f" required>

<br><br>

    <label style="color:white; margin-left: 20px;">Room Number</label>
    <br><br>
    <select name="room_no" class="f"required>

    <option value="">Select Room</option>

<?php
$rooms = mysqli_query($conn,"SELECT * FROM rooms");

while($room = mysqli_fetch_assoc($rooms)){

$full = $room['filled'] >= $room['capacity'];
?>

<option value="<?php echo $room['room_no']; ?>"
<?php if($full) echo "disabled"; ?>

style="<?php if($full) echo 'color:gray;'; ?>">

Room <?php echo $room['room_no']; ?>

<?php if($full) echo "(FULL)"; ?>

</option>

<?php } ?>

</select>

<br><br>

<button type="submit" class="add">Allocate Room</button>

</form>
</div>
</div>
<style>
    body{
        background-color:black;
    }
    .f{
    width:250px;
    height:30px;
    margin-left:50px;
    color:black;
    border:none;
    border-radius:3px;
    padding-left:5px;
}
    .room{
        
        border:solid;
        border-radius: 0.5px;
        border-color: rgb(61, 61, 61);
        width: 350px;
        height: 450px;
    }
    .box{
        background-color:black;
        display:flex;
        align-items:center;
        justify-content:center;
        border-radius:solid;
        border-color:
    }
    .add{
        margin-top:100px;
        background-color: rgb(5, 122, 255);
        font-weight: bold;
        color: rgb(0, 0, 0);
        width: 250px;
        height:30px ;
        margin-left:50px;
        border: none;
        border-radius: 2px;
        cursor: pointer;
    }
    .add:hover{
        background-color: rgb(61, 145, 235);
    }
    .add:active{
        background-color: rgb(17, 0, 255);
    }
</style>