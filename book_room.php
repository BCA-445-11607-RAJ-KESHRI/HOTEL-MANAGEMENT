<?php
include("config/db.php");
include("config/user_session.php");

if(!isset($_GET['room_id'])){
    echo "Room ID missing";
    exit;
}

$room_id = $_GET['room_id'];
$user_id = $_SESSION['user_id'];

$room = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM rooms WHERE room_id='$room_id'"));
$price = $room['price'];

if(isset($_POST['book'])){

    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];

    $days = (strtotime($check_out) - strtotime($check_in)) / (60*60*24);

    if($days <= 0){
        echo "<script>alert('Invalid Date');</script>";
    } else {

        // Conflict check
        $conflict = mysqli_query($conn,"
        SELECT * FROM bookings 
        WHERE room_id='$room_id'
        AND status!='Cancelled'
        AND check_in < '$check_out'
        AND check_out > '$check_in'
        ");

        if(mysqli_num_rows($conflict)>0){
            echo "<script>alert('Room already booked for selected dates');</script>";
        } else {

            $total = $days * $price;

            mysqli_query($conn,"
            INSERT INTO bookings 
            (user_id, room_id, check_in, check_out, total_amount, status)
            VALUES ('$user_id','$room_id','$check_in','$check_out','$total','Pending')
            ");

            // ✅ AUTO CLOSE + REDIRECT
            echo "<script>
            alert('🎉 Booking Request Sent!');
            window.location.href='rooms.php';
            </script>";
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Room</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* ===== BACKGROUND BLUR ===== */
body{
  background: url('uploads/rooms/<?php echo $room['image']; ?>') center/cover no-repeat;
}

/* DARK OVERLAY */
.overlay{
  position:fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  backdrop-filter: blur(8px);
  background: rgba(0,0,0,0.5);
}

/* POPUP CARD */
.popup{
  position:fixed;
  top:50%;
  left:50%;
  transform:translate(-50%,-50%);
  width:400px;
  background:#fff;
  border-radius:20px;
  padding:25px;
  box-shadow:0 25px 60px rgba(0,0,0,0.4);
}

/* CLOSE BUTTON */
.close-btn{
  position:absolute;
  top:10px;
  right:15px;
  font-size:20px;
  cursor:pointer;
}

</style>
</head>

<body>

<div class="overlay"></div>

<div class="popup">

<span class="close-btn" onclick="goBack()">✖</span>

<h4 class="text-center mb-3">Book Room</h4>

<p><b>Room:</b> <?= $room['room_number'] ?> (<?= $room['room_type'] ?>)</p>
<p><b>Price:</b> ₹<?= $price ?> / night</p>

<form method="POST">

<input type="date" name="check_in" id="check_in" class="form-control mb-2" required onchange="calc()">

<input type="date" name="check_out" id="check_out" class="form-control mb-2" required onchange="calc()">

<input type="text" id="total" class="form-control mb-3" placeholder="Total Amount" readonly>

<button name="book" class="btn btn-primary w-100">Confirm Booking</button>

</form>

</div>

<script>

// Calculate total
function calc(){
let i=document.getElementById("check_in").value;
let o=document.getElementById("check_out").value;

if(i && o){
let d=(new Date(o)-new Date(i))/(1000*60*60*24);
document.getElementById("total").value = d>0 ? d * <?= $price ?> : 0;
}
}

// Close popup
function goBack(){
window.location.href="rooms.php";
}

</script>

</body>
</html>