<?php
include("config/db.php");
include("config/user_session.php");
include("config/auto_release.php");

$user_id = $_SESSION['user_id'];

$query = "SELECT b.*, r.room_number, r.room_type, r.image
          FROM bookings b
          JOIN rooms r ON b.room_id = r.room_id
          WHERE b.user_id='$user_id'
          ORDER BY b.booking_id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{ background:#f4f7fb; }

.booking-card{
  background:#fff;
  border-radius:20px;
  box-shadow:0 15px 40px rgba(0,0,0,.1);
  padding:20px;
}
.room-img{
  width:110px;
  height:80px;
  object-fit:cover;
  border-radius:12px;
}
.badge{
  padding:6px 14px;
  border-radius:30px;
}

/* HEADER */
.hotel-header{
  background:#111;
  color:#fff;
  text-align:center;
  padding:10px;
  font-weight:bold;
}

/* FOOTER */
.footer-rich{
  background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
  color:#fff;
  margin-top:60px;
  border-radius:30px 30px 0 0;
}
.footer-rich a{ color:#ddd; text-decoration:none; }
.footer-rich a:hover{ color:#ffc107; }
</style>
</head>

<body>

<!-- 🔥 HOTEL NAME -->
<div class="hotel-header">
  🏨 MyHotel - Luxury Stay
</div>

<!-- 🔥 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
<div class="container">
<a class="navbar-brand" href="dashboard.php">MyHotel</a>

<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="nav">
<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="dashboard.php">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="rooms.php">Rooms</a>
</li>

<li class="nav-item">
<a class="nav-link active" href="#">My Bookings</a>
</li>

<li class="nav-item">
<a class="nav-link text-warning" href="logout.php">Logout</a>
</li>

</ul>
</div>
</div>
</nav>

<div class="container my-5">

<h2 class="text-center mb-4">My Bookings</h2>

<?php if(mysqli_num_rows($result)>0){ ?>
<div class="row g-4">

<?php while($row=mysqli_fetch_assoc($result)){ 

$checkin=strtotime($row['check_in']);
$checkout=strtotime($row['check_out']);
$nights=($checkout-$checkin)/(60*60*24);

// TIMER
$remaining_seconds=0;

if($row['status']=='Approved' && $row['approved_at']){
$approved_time=strtotime($row['approved_at']);
$current_time=time();
$elapsed=$current_time-$approved_time;
$remaining_seconds=3600-$elapsed;
}
?>

<div class="col-md-6">
<div class="booking-card">

<div class="row">
<div class="col-4">
<img src="uploads/rooms/<?php echo $row['image']; ?>" class="room-img">
</div>

<div class="col-8">
<h5>Room <?php echo $row['room_number']; ?></h5>
<p><?php echo $row['room_type']; ?></p>

<small><?php echo $row['check_in']; ?> → <?php echo $row['check_out']; ?></small><br>
<small><?php echo $nights; ?> Nights</small>

<h6 class="mt-2">₹<?php echo $row['total_amount']; ?></h6>
</div>
</div>

<hr>

<div class="d-flex justify-content-between">

<!-- STATUS -->
<div>
<?php
if($row['status']=='Pending'){
echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($row['status']=='Approved'){

if($remaining_seconds<=0){
echo "<span class='badge bg-danger'>Cancelled</span>";
}else{
echo "<span class='badge bg-info'>Approved</span>";
}

}
elseif($row['status']=='Paid' || $row['status']=='Booked'){
echo "<span class='badge bg-success'>Confirmed</span>";
}
elseif($row['status']=='Cancelled'){
echo "<span class='badge bg-danger'>Cancelled</span>";
}
?>

<br>

<small>
Payment: <?= $row['payment_status'] ?? 'Pending' ?>
</small>

</div>

<!-- ACTION -->
<div>

<?php if($row['status']=='Approved'){ ?>

<?php if($remaining_seconds<=0){ ?>

<span class="text-danger fw-bold">❌ Cancelled</span>
<br><small>Book again</small>

<?php } else { ?>

<a href="payment.php?booking_id=<?php echo $row['booking_id']; ?>"
class="btn btn-primary btn-sm">
Pay Now
</a>

<br>
<small class="text-danger fw-bold">
⏳ <span id="timer_<?php echo $row['booking_id']; ?>"></span>
</small>

<script>
startTimer(<?php echo $row['booking_id']; ?>, <?php echo $remaining_seconds; ?>);
</script>

<?php } ?>

<?php } elseif($row['status']=='Paid' || $row['status']=='Booked'){ ?>

<a href="invoice.php?booking_id=<?php echo $row['booking_id']; ?>"
class="btn btn-success btn-sm">
Invoice
</a>

<?php } else { ?>

<span>No Action</span>

<?php } ?>

</div>

</div>

</div>
</div>

<?php } ?>

</div>

<?php } else { ?>

<div class="text-center">
<h5>No bookings found</h5>
<a href="rooms.php" class="btn btn-primary">Browse Rooms</a>
</div>

<?php } ?>

</div>

<!-- 🔥 FOOTER -->
<footer class="footer-rich text-center p-4">
<p>© 2026 MyHotel | Luxury • Comfort • Trust</p>
</footer>

<!-- TIMER -->
<script>
function startTimer(id,seconds){
function update(){
let m=Math.floor(seconds/60);
let s=seconds%60;

document.getElementById("timer_"+id).innerHTML =
m+"m "+(s<10?"0"+s:s)+"s";

if(seconds>0){
seconds--;
setTimeout(update,1000);
}else{
document.getElementById("timer_"+id).innerHTML="Expired";
setTimeout(()=>location.reload(),1500);
}
}
update();
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>