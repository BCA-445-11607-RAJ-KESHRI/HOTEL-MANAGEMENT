<?php
include("config/db.php");
include("config/user_session.php");

if(!isset($_GET['booking_id']) || !is_numeric($_GET['booking_id'])){
    echo "Invalid request";
    exit();
}

$booking_id = intval($_GET['booking_id']);

$stmt = $conn->prepare("
SELECT b.*, r.room_number, r.room_type, r.price, r.image
FROM bookings b
JOIN rooms r ON b.room_id = r.room_id
WHERE b.booking_id=?
");
$stmt->bind_param("i",$booking_id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

$checkin = strtotime($data['check_in']);
$checkout = strtotime($data['check_out']);
$nights = ($checkout - $checkin)/(60*60*24);
$total = $nights * $data['price'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

/* ===== BACKGROUND IMAGE ===== */
body{
  background: url('uploads/rooms/<?php echo $data['image']; ?>') center/cover no-repeat;
}

/* ===== OVERLAY BLUR ===== */
.overlay{
  position:fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  backdrop-filter: blur(8px);
  background: rgba(0,0,0,0.5);
}

/* ===== POPUP CARD ===== */
.payment-card{
  position:fixed;
  top:50%;
  left:50%;
  transform:translate(-50%,-50%);
  width:420px;
  background: rgba(255,255,255,0.95);
  border-radius:20px;
  padding:25px;
  box-shadow:0 30px 70px rgba(0,0,0,0.4);
}

/* CLOSE BUTTON */
.close-btn{
  position:absolute;
  top:10px;
  right:15px;
  font-size:20px;
  cursor:pointer;
}

/* PAYMENT BOX */
.pay-box{
  border-radius:12px;
  transition:.3s;
}
.pay-box:hover{
  transform:scale(1.03);
  box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

</style>
</head>

<body>

<div class="overlay"></div>

<div class="payment-card">

<span class="close-btn" onclick="goBack()">✖</span>

<h4 class="text-center mb-3">Payment</h4>

<table class="table table-sm">
<tr><td>Room</td><td><?= $data['room_number'] ?></td></tr>
<tr><td>Dates</td><td><?= $data['check_in'] ?> → <?= $data['check_out'] ?></td></tr>
<tr><td>Nights</td><td><?= $nights ?></td></tr>
<tr><td>Total</td><td><b>₹<?= $total ?></b></td></tr>
</table>

<!-- CASH -->
<div class="pay-box border p-3 mb-3 text-center">
<h5>Pay at Hotel</h5>
<p class="text-muted">Pay during check-in</p>

<a href="payment_success.php?booking_id=<?= $booking_id ?>&method=cash&amount=<?= $total ?>"
class="btn btn-danger w-100">
Pay Cash
</a>
</div>

<!-- ONLINE -->
<div class="pay-box border p-3 text-center">
<h5>Pay Online</h5>
<p class="text-muted">Secure Payment</p>

<button id="rzp-button" class="btn btn-success w-100">
Pay ₹<?= $total ?>
</button>
</div>

</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>

// BACK BUTTON
function goBack(){
    window.location.href="my_bookings.php";
}

// Razorpay
var options = {
    "key": "rzp_test_SbPDSbulDsgHug",
    "amount": "<?= $total * 100 ?>",
    "currency": "INR",
    "name": "MyHotel",
    "description": "Room Booking",

    "handler": function (response){
        window.location.href =
        "payment_success.php?payment_id=" + response.razorpay_payment_id +
        "&booking_id=<?= $booking_id ?>&amount=<?= $total ?>&method=online";
    }
};

var rzp1 = new Razorpay(options);

document.getElementById('rzp-button').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}

</script>

</body>
</html>