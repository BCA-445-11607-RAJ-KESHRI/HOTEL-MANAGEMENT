<?php
session_start();
include("config/db.php");

// FILTERS
$check_in  = $_GET['check_in'] ?? '';
$check_out = $_GET['check_out'] ?? '';
$room_type = $_GET['room_type'] ?? '';

// SECURITY
$room_type = mysqli_real_escape_string($conn, $room_type);
$check_in  = mysqli_real_escape_string($conn, $check_in);
$check_out = mysqli_real_escape_string($conn, $check_out);

// CONDITIONS
$conditions = [];

if ($room_type != '') {
    $conditions[] = "r.room_type = '$room_type'";
}

// DATE FILTER
if ($check_in && $check_out) {
    $conditions[] = "r.room_id NOT IN (
        SELECT b.room_id FROM bookings b
        WHERE b.status IN ('Pending','Approved','Paid','Booked')
        AND b.check_in < '$check_out'
        AND b.check_out > '$check_in'
    )";
}

$where = "";
if (!empty($conditions)) {
    $where = "WHERE " . implode(" AND ", $conditions);
}

// QUERY
$query = "
SELECT r.*,
(
  SELECT COUNT(*) FROM bookings b
  WHERE b.room_id = r.room_id
  AND b.status IN ('Pending','Approved','Paid','Booked')
  AND b.check_out >= CURDATE()
) AS is_booked
FROM rooms r
$where
ORDER BY r.room_id DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Rooms | MyHotel</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <!-- ✅ FOOTER CSS -->
  <style>
  .footer-rich{
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    color: #fff;
    margin-top: 60px;
    border-top-left-radius: 40px;
    border-top-right-radius: 40px;
  }
  .footer-divider{
    border-color: rgba(255,255,255,0.2);
  }
  .footer-rich a{
    color: #ddd;
    text-decoration: none;
  }
  .footer-rich a:hover{
    color: #ffc107;
  }
  .footer-icon{
    display: inline-block;
    width: 40px;
    height: 40px;
    line-height: 40px;
    text-align: center;
    border-radius: 50%;
    background: rgba(255,255,255,0.1);
  }
  .footer-icon:hover{
    background: #ffc107;
    color: #000;
  }
  </style>
</head>

<body>

<!-- NAVBAR (UNCHANGED ✅) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
  <div class="container">

    <a class="navbar-brand fw-bold" href="dashboard.php">
      <i class="bi bi-building"></i> MyHotel
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>" href="dashboard.php">
            <i class="bi bi-house"></i> Home
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='rooms.php'?'active':'' ?>" href="rooms.php">
            <i class="bi bi-door-open"></i> Rooms
          </a>
        </li>

        <?php if(isset($_SESSION['user_id'])){ ?>
        <li class="nav-item">
          <a class="nav-link" href="my_bookings.php">
            <i class="bi bi-calendar-check"></i> My Bookings
          </a>
        </li>
        <?php } ?>

        <?php if(isset($_SESSION['user_id'])){ ?>
          <li class="nav-item">
            <a class="nav-link text-warning" href="logout.php">
              <i class="bi bi-box-arrow-right"></i> Logout
            </a>
          </li>
        <?php } else { ?>
          <li class="nav-item">
            <a class="nav-link text-info" href="login.php">
              <i class="bi bi-person"></i> Login
            </a>
          </li>
        <?php } ?>

      </ul>
    </div>
  </div>
</nav>

<div class="container my-5">

<h2 class="text-center mb-4">Find Your Room</h2>

<!-- FILTER -->
<form method="GET" class="row g-3 mb-5">

  <div class="col-md-3">
    <input type="date" name="check_in" class="form-control" value="<?= $check_in ?>">
  </div>

  <div class="col-md-3">
    <input type="date" name="check_out" class="form-control" value="<?= $check_out ?>">
  </div>

  <div class="col-md-3">
    <select name="room_type" class="form-select">
      <option value="">All Types</option>

      <?php
      $types = mysqli_query($conn,"SELECT DISTINCT room_type FROM rooms");
      while($t=mysqli_fetch_assoc($types)){
        $sel = ($room_type==$t['room_type'])?"selected":"";
        echo "<option $sel>{$t['room_type']}</option>";
      }
      ?>
    </select>
  </div>

  <div class="col-md-3">
    <button class="btn btn-primary w-100">Search</button>
  </div>

</form>

<!-- ROOMS -->
<div class="row g-4">

<?php if(mysqli_num_rows($result)>0){
while($row=mysqli_fetch_assoc($result)){ ?>

<div class="col-md-4">
  <div class="card shadow h-100">

    <img src="<?= $row['image'] ? 'uploads/rooms/'.$row['image'] : 'https://via.placeholder.com/400x250' ?>"
         class="card-img-top" style="height:200px;object-fit:cover;">

    <div class="card-body d-flex flex-column">

      <h5>Room <?= $row['room_number'] ?></h5>
      <p><?= $row['room_type'] ?></p>
      <p>₹<?= $row['price'] ?> / night</p>

      <!-- STATUS -->
      <?php if(!$check_in && !$check_out){ ?>
        <?php if($row['is_booked'] > 0){ ?>
          <span class="badge bg-danger mb-2">Booked</span>
        <?php } else { ?>
          <span class="badge bg-success mb-2">Available</span>
        <?php } ?>
      <?php } ?>

      <!-- BUTTON -->
      <div class="mt-auto">

      <?php 
      if(!$check_in && !$check_out){

          if($row['is_booked'] == 0){

              if(isset($_SESSION['user_id'])){ ?>
                  <a href="book_room.php?room_id=<?= $row['room_id'] ?>"
                     class="btn btn-primary w-100">
                     Book Now
                  </a>
              <?php } else { ?>
                  <a href="login.php" class="btn btn-outline-primary w-100">
                     Login to Book
                  </a>
              <?php }

          } else {
              echo '<button class="btn btn-secondary w-100" disabled>Booked</button>';
          }

      } else {

          if(isset($_SESSION['user_id'])){ ?>
              <a href="book_room.php?room_id=<?= $row['room_id'] ?>&check_in=<?= $check_in ?>&check_out=<?= $check_out ?>"
                 class="btn btn-primary w-100">
                 Book Now
              </a>
          <?php } else { ?>
              <a href="login.php" class="btn btn-outline-primary w-100">
                 Login to Book
              </a>
          <?php }

      }
      ?>

      </div>

    </div>
  </div>
</div>

<?php }} else { ?>

<div class="text-center">
  <h5>No rooms available</h5>
</div>

<?php } ?>

</div>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer-rich pt-5">
  <div class="container">

    <div class="row text-center mb-4">
      <div class="col-md-4">
        <i class="bi bi-star-fill fs-2 text-warning"></i>
        <h6>Premium</h6>
      </div>
      <div class="col-md-4">
        <i class="bi bi-shield-check fs-2 text-warning"></i>
        <h6>Secure</h6>
      </div>
      <div class="col-md-4">
        <i class="bi bi-clock-history fs-2 text-warning"></i>
        <h6>24×7 Support</h6>
      </div>
    </div>

    <hr class="footer-divider">

    <div class="row text-center text-md-start">
      <div class="col-md-4">
        <h4>MyHotel</h4>
        <p>Luxury • Comfort • Trust</p>
      </div>

      <div class="col-md-4">
        <h6>Quick Links</h6>
        <a href="dashboard.php" class="d-block">Home</a>
        <a href="rooms.php" class="d-block">Rooms</a>
        <a href="my_bookings.php" class="d-block">My Bookings</a>
      </div>

      <div class="col-md-4">
        <h6>Follow Us</h6>
        <a href="#" class="footer-icon me-2"><i class="bi bi-facebook"></i></a>
        <a href="#" class="footer-icon me-2"><i class="bi bi-instagram"></i></a>
        <a href="#" class="footer-icon"><i class="bi bi-twitter"></i></a>
      </div>
    </div>

    <hr class="footer-divider">

    <div class="text-center small pb-3">
      © 2026 <strong>MyHotel</strong>. All Rights Reserved.
    </div>

  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>